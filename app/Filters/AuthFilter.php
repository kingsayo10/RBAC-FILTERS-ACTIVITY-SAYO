<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // 1. NOT LOGGED IN → go login
        if (!$session->has('user')) {
            return redirect()->to(base_url('login'));
        }

        // 2. GET USER DATA
        $user = $session->get('user');

        // EXPECTED STRUCTURE:
        // $user['role'] = 'admin' | 'teacher' | 'student'
        $role = $user['role'] ?? null;

        // 3. IF NO ROLE → force logout (bad session protection)
        if (!$role) {
            $session->destroy();
            return redirect()->to(base_url('login'));
        }

        // 4. ROLE RESTRICTION (ONLY IF ROUTE PASSES ARGUMENTS)
        if ($arguments) {

            foreach ($arguments as $arg) {

                // Example: auth filter(['teacher'])
                if ($arg === 'admin' && $role !== 'admin') {
                    return redirect()->to(base_url('unauthorized'));
                }

                if ($arg === 'teacher' && !in_array($role, ['teacher', 'admin'])) {
                    return redirect()->to(base_url('unauthorized'));
                }

                if ($arg === 'student' && $role !== 'student') {
                    return redirect()->to(base_url('unauthorized'));
                }
            }
        }

        // 5. ALLOW ACCESS
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing needed here
    }
}