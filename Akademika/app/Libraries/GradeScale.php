<?php

namespace App\Libraries;

class GradeScale
{
    private const WEIGHTS = [
        'A'  => 4.00,
        'A-' => 3.75,
        'B+' => 3.50,
        'B'  => 3.00,
        'B-' => 2.75,
        'C+' => 2.50,
        'C'  => 2.00,
        'D'  => 1.00,
        'E'  => 0.00,
    ];

    public static function letterFromNumeric(?float $score): ?string
    {
        if ($score === null) {
            return null;
        }

        return match (true) {
            $score >= 86.0 => 'A',
            $score >= 81.0 => 'A-',
            $score >= 76.0 => 'B+',
            $score >= 71.0 => 'B',
            $score >= 66.0 => 'B-',
            $score >= 61.0 => 'C+',
            $score >= 56.0 => 'C',
            $score >= 41.0 => 'D',
            default        => 'E',
        };
    }

    public static function resolveLetter(?string $finalGrade, mixed $numericScore): string
    {
        $letter = is_string($finalGrade) ? strtoupper(trim($finalGrade)) : '';
        if ($letter !== '' && isset(self::WEIGHTS[$letter])) {
            return $letter;
        }
        if (is_numeric($numericScore)) {
            return self::letterFromNumeric((float) $numericScore) ?? 'E';
        }

        return 'E';
    }

    public static function weight(string $letter): float
    {
        return self::WEIGHTS[strtoupper(trim($letter))] ?? 0.00;
    }

    public static function summarize(array $records): array
    {
        $rows = [];
        $totalSks = 0;
        $totalScore = 0.0;

        foreach ($records as $record) {
            $sks = max(0, (int) ($record['credit'] ?? 0));
            $letter = self::resolveLetter($record['final_grade'] ?? null, $record['numeric_score'] ?? null);
            $weight = self::weight($letter);
            $quality = $sks * $weight;

            $totalSks += $sks;
            $totalScore += $quality;

            $rows[] = $record + [
                'resolved_letter' => $letter,
                'weight'          => $weight,
                'quality_points'  => $quality,
            ];
        }

        $gpa = $totalSks > 0 ? round($totalScore / $totalSks, 2) : 0.00;

        return [
            'rows'        => $rows,
            'total_sks'   => $totalSks,
            'total_score' => round($totalScore, 2),
            'gpa'         => $gpa,
            'predicate'   => self::predicate($gpa, $totalSks),
        ];
    }

    public static function predicate(float $gpa, int $totalSks): string
    {
        if ($totalSks === 0) {
            return 'Belum ada nilai final';
        }

        return match (true) {
            $gpa >= 3.51 => 'Dengan Pujian (Cum Laude)',
            $gpa >= 3.01 => 'Sangat Memuaskan',
            $gpa >= 2.76 => 'Memuaskan',
            default      => 'Cukup',
        };
    }
}
