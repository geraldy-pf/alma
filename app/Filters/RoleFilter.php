<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('alma_user');
        if (! is_array($user)) {
            return redirect()->to(base_url('login'));
        }

        if (! empty($arguments)) {
            $allowed = false;
            foreach ($arguments as $permOrRole) {
                if (($user['role_slug'] ?? '') === $permOrRole || ! empty($user['permissions'][$permOrRole])) {
                    $allowed = true;
                    break;
                }
            }

            if (! $allowed) {
                if ($request->isAJAX()) {
                    return service('response')
                        ->setStatusCode(403)
                        ->setJSON([
                            'success' => false,
                            'message' => 'Anda tidak memiliki hak akses untuk tindakan ini.',
                        ]);
                }
                return redirect()->back()->with('error', 'Akses ditolak: Role Anda tidak memiliki izin untuk fitur tersebut.');
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
