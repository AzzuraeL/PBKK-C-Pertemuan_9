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
        $requirement = $arguments[0] ?? 'authenticated';

        if ($requirement === 'guest') {
            if ($user !== null) {
                return redirect()->route(service('account')->destination($user))->noCache();
            }

            return null;
        }

        if ($user === null) {
            return redirect()->route('login')->noCache();
        }

        if ($requirement !== 'authenticated' && $user['role'] !== $requirement) {
            return service('response')->setStatusCode(403)->noCache()->setBody(view('auth/forbidden'));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response->noCache();
    }
}
