<?php

namespace Config;

use App\Libraries\AccountAuth;
use CodeIgniter\Config\BaseService;

class Services extends BaseService
{
    public static function account(bool $getShared = true): AccountAuth
    {
        return $getShared ? static::getSharedInstance('account') : new AccountAuth();
    }
}
