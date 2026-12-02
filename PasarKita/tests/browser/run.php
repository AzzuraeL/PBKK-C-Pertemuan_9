<?php

declare(strict_types=1);

use Tests\Support\Fixture;

chdir(dirname(__DIR__, 2));
require 'vendor/codeigniter4/framework/system/Test/bootstrap.php';

$chrome = getenv('PASARKITA_CHROME');
if (! $chrome || ! is_file($chrome) || ! extension_loaded('sqlite3') || ! extension_loaded('gd') || ! extension_loaded('curl')) {
    fwrite(STDERR, "Set PASARKITA_CHROME to Chrome or Chromium and enable SQLite3, GD, and cURL.\n");
    exit(1);
}

$fixture = new Fixture();
$status = 1;
try {
    $child = proc_open(
        ['node', 'tests/browser/smoke.cjs', $fixture->url, $fixture->directory],
        [0 => ['pipe', 'r'], 1 => STDOUT, 2 => STDERR],
        $pipes,
        ROOTPATH,
        array_replace(getenv(), [
            'PASARKITA_ACCOUNTS' => json_encode($fixture->accounts, JSON_THROW_ON_ERROR),
            'PASARKITA_CAPTURE'  => in_array('--capture', $argv, true) ? '1' : '0',
        ]),
    );
    if (! is_resource($child)) {
        throw new RuntimeException('Could not start Chrome smoke test.');
    }
    fclose($pipes[0]);
    $status = proc_close($child);
} finally {
    $fixture->close();
}
exit($status);
