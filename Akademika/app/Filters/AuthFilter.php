<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    private const VALID_ROLES = ['admin', 'dosen', 'mahasiswa'];

    public function before(RequestInterface $request, $arguments = null)
    {
        $session = service('session');
        $auth    = $session->get('auth');

        if (! is_array($auth) || ! isset($auth['user_id']) || ! is_numeric($auth['user_id'])) {
            return redirect()->to(site_url('login'));
        }

        try {
            $user = (new UserModel())
                ->select('users.id, users.email, users.status, roles.name AS role')
                ->join('roles', 'roles.id = users.role_id')
                ->where('users.id', (int) $auth['user_id'])
                ->first();
        } catch (DatabaseException) {
            log_message('error', 'Authentication filter could not verify the current user.');

            return service('response')->setStatusCode(503)->setBody('Layanan autentikasi sedang tidak tersedia.');
        }

        if (
            ! is_array($user)
            || ($user['status'] ?? null) !== 'active'
            || ! is_string($user['role'] ?? null)
            || ! in_array($user['role'], self::VALID_ROLES, true)
        ) {
            $session->destroy();

            return redirect()->to(site_url('login'));
        }

        $session->set('auth', [
            'user_id' => (int) $user['id'],
            'email'   => $user['email'],
            'role'    => $user['role'],
        ]);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->setHeader('Pragma', 'no-cache');
        $response->setHeader('Expires', '0');

        return null;
    }
}
