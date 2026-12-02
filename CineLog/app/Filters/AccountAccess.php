<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AccountAccess implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = service('account')->current();
        if ($user === null) {
            return redirect()->route('login')->noCache();
        }
        $role = $arguments[0] ?? 'signed-in';
        if ($role !== 'signed-in' && $user['role'] !== $role) {
            return service('response')->setStatusCode(403)->noCache()->setBody(view('forbidden'));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response->noCache();
    }
}
