<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;

class DbLock
{
    public static function forUpdate(BaseConnection $db, string $sql, array $binds = []): ?array
    {
        if ($db->DBDriver === 'MySQLi') {
            $sql .= ' FOR UPDATE';
        }

        return $db->query($sql, $binds)->getRowArray();
    }
}
