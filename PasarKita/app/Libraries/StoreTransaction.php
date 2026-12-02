<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\BaseConnection;
use RuntimeException;
use Throwable;

final class StoreTransaction
{
    public function __construct(private readonly BaseConnection $db)
    {
    }

    public function run(callable $operation): mixed
    {
        $this->db->transException(true);
        if (! $this->db->transBegin()) {
            throw new RuntimeException('Transaksi toko tidak dapat dimulai.');
        }

        try {
            $result = $operation();
            if (! $this->db->transStatus() || ! $this->db->transCommit()) {
                throw new RuntimeException('Transaksi toko gagal diselesaikan.');
            }

            return $result;
        } catch (Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }
    }

    public function lockRow(BaseBuilder $builder, bool $shared = false): ?array
    {
        $sql = $builder->getCompiledSelect();
        if ($this->db->DBDriver === 'MySQLi') {
            $sql .= $shared ? ' LOCK IN SHARE MODE' : ' FOR UPDATE';
        }

        return $this->db->query($sql)->getRowArray();
    }
}
