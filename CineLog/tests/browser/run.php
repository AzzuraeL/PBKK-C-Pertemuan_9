<?php

declare(strict_types=1);

use Tests\Support\Fixture;

chdir(dirname(__DIR__, 2));
require 'vendor/codeigniter4/framework/system/Test/bootstrap.php';

$chrome = getenv('CINELOG_CHROME');
if (! $chrome || ! is_file($chrome) || ! extension_loaded('sqlite3') || ! extension_loaded('gd') || ! extension_loaded('curl')) {
    fwrite(STDERR, "Set CINELOG_CHROME to Chrome or Chromium and enable SQLite3, GD, and cURL.\n");
    exit(1);
}

$fixture = new Fixture();
$status = 1;
try {
    $poster = $fixture->directory . '/lampu-dermaga.png';
    $image = imagecreatetruecolor(360, 480);
    $indigo = imagecolorallocate($image, 30, 27, 75);
    $cream = imagecolorallocate($image, 254, 243, 199);
    $amber = imagecolorallocate($image, 245, 158, 11);
    imagefill($image, 0, 0, $indigo);
    imagerectangle($image, 22, 22, 337, 457, $amber);
    imageline($image, 40, 206, 320, 206, $amber);
    imagefilledellipse($image, 180, 315, 110, 110, $amber);
    imagefilledellipse($image, 180, 315, 72, 72, $indigo);
    $font = (getenv('WINDIR') ?: 'C:/Windows') . '/Fonts/georgia.ttf';
    if (is_file($font) && function_exists('imagettftext')) {
        imagettftext($image, 36, 0, 44, 114, $cream, $font, 'Lampu');
        imagettftext($image, 36, 0, 44, 172, $cream, $font, 'Dermaga');
        imagettftext($image, 16, 0, 44, 412, $cream, $font, 'Raka Pradipta');
    } else {
        imagestring($image, 5, 44, 110, 'LAMPU DERMAGA', $cream);
        imagestring($image, 5, 44, 392, 'RAKA PRADIPTA', $cream);
    }
    imagepng($image, $poster);

    $child = proc_open(
        ['node', 'tests/browser/smoke.cjs', $fixture->url, $fixture->directory, $poster],
        [0 => ['pipe', 'r'], 1 => STDOUT, 2 => STDERR],
        $pipes,
        ROOTPATH,
        array_replace(getenv(), [
            'CINELOG_ACCOUNTS' => json_encode($fixture->accounts, JSON_THROW_ON_ERROR),
            'CINELOG_CAPTURE'  => in_array('--capture', $argv, true) ? '1' : '0',
        ]),
    );
    if (! is_resource($child)) {
        throw new RuntimeException('Could not start the Chrome test via Node.');
    }
    fclose($pipes[0]);
    $status = proc_close($child);
} finally {
    $fixture->close();
}
exit($status);
