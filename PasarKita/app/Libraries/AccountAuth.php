<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\UserModel;

final class AccountAuth
{
    public const ADMIN    = 'admin';
    public const CUSTOMER = 'customer';

    private bool $loaded = false;
    private ?array $user = null;

    public function current(): ?array
    {
        if (! $this->loaded) {
            $this->loaded = true;
            $id = session()->get('pasarkita_user_id');
            if ($id !== null) {
                $row = (new UserModel())
                    ->select('users.id, users.name, users.email, users.is_active, roles.name AS role')
                    ->join('roles', 'roles.id = users.role_id')
                    ->where('users.id', (int) $id)
                    ->where('users.is_active', 1)
                    ->first();
                if ($row !== null && in_array($row['role'], [self::ADMIN, self::CUSTOMER], true)) {
                    $this->user = $row;
                }
            }
        }

        return $this->user;
    }

    public function destination(array $user): string
    {
        return $user['role'] === self::ADMIN ? 'admin.dashboard' : 'customer.dashboard';
    }
}
