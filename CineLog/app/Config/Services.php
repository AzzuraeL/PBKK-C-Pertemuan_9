<?php

namespace Config;

use App\Libraries\Account;
use CodeIgniter\Config\BaseService;

class Services extends BaseService
{
    public static function account(bool $getShared = true): Account
    {
        return $getShared ? static::getSharedInstance('account') : new Account();
    }
}
