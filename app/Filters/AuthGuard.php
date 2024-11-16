<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthGuard implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        /*
         * naming url or view file rule:
         * in coordinator folder ：
         * cannot consists word student => undergraduate
         * cannot consists word supervisor => lecturer
         *
         * in student folder ：
         * cannot consists word coordinator => staff
         * cannot consists word supervisor => lecturer
         *
         * in supervisor folder ：
         * cannot consists word coordinator => staff
         * cannot consists word student => undergraduate
         *
         * */
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $roleId = session()->get('role_id');
        $uri = $request->getUri()->getPath();

        // Check if user is accessing the correct route based on their role
        if (strpos($uri, 'student') !== false && $roleId != 2) {
            return redirect()->to('/student');
        } elseif (strpos($uri, 'supervisor') !== false && $roleId != 3) {
            return redirect()->to('/supervisor');
        } elseif (strpos($uri, 'coordinator') !== false && $roleId != 1) {
            return redirect()->to('/coordinator');
        }


    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No additional processing needed after the request
    }
}
