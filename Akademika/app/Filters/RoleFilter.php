<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $auth = service('session')->get('auth');

        if (! is_array($auth) || ! isset($auth['role'])) {
            return redirect()->to(site_url('login'));
        }

        if (! is_array($arguments) || ! in_array($auth['role'], $arguments, true)) {
            return service('response')->setStatusCode(403)->setBody(view('errors/forbidden'));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
