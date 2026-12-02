<?php

namespace App\Libraries;

use App\Models\UserModel;

class Account
{
    private bool $loaded = false;
    private ?array $user = null;

    public function current(): ?array
    {
        if (! $this->loaded) {
            $this->loaded = true;
            $id = session()->get('cinelog_user');
            if ($id !== null) {
                $row = (new UserModel())->select('id, name, role')->find($id);
                if ($row !== null && in_array($row['role'], ['admin', 'user'], true)) {
                    $this->user = $row;
                }
            }
        }

        return $this->user;
    }

    public function destination(array $user): string
    {
        return $user['role'] === 'admin' ? 'admin.dashboard' : 'account';
    }
}
