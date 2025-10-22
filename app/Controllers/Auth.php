<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\Cookie\Cookie;

class Auth extends Controller
{
    public function login()
    {
        helper(['form', 'cookie']);

        // Check for remember me cookie
        if (!session()->get('isLoggedIn')) {
            $rememberToken = $this->request->getCookie('remember_me');
            if ($rememberToken) {
                $userModel = new UserModel();
                $user = $userModel->getUserByRememberToken($rememberToken);
                if ($user) {
                    // Auto-login user
                    session()->set([
                        'isLoggedIn' => true,
                        'user_id' => $user['id'],
                        'username' => $user['username'],
                        'role' => $user['role']
                    ]);
                    return redirect()->to('/dashboard');
                } else {
                    // Invalid token, clear cookie
                    $this->response->deleteCookie('remember_me');
                }
            }
        }

        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function processLogin()
    {
        helper(['cookie']);
        $session = session();
        $userModel = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember');

        $user = $userModel->getUserByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            if (!isset($user['id'])) {
                log_message('error', 'User ID is missing for username: ' . $username);
                return redirect()->back()->with('error', 'Internal server error');
            }

            // Set session data
            $session->set([
                'isLoggedIn' => true,
                'user_id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role']
            ]);

            // Handle "Remember Me"
            if ($remember) {
                // Generate a secure random token
                $token = bin2hex(random_bytes(32));
                // Store token in database
                $data = ['remember_token' => $token];
                if ($userModel->update($user['id'], $data) === false) {
                    log_message('error', 'Failed to update remember_token for user ID: ' . $user['id']);
                    return redirect()->back()->with('error', 'Failed to set remember me');
                }
                // Set cookie (30 days expiry)
                $cookie = new Cookie(
                    'remember_me',
                    $token,
                    [
                        'expires' => time() + (30 * 24 * 60 * 60), // 30 days
                        'secure' => env('app.forceGlobalSecure') ? true : false, // Use HTTPS if enabled
                        'httponly' => true // Prevent JavaScript access
                    ]
                );
                $this->response->setCookie($cookie);
            }

            return redirect()->to('/dashboard');
        } else {
            return redirect()->back()->with('error', 'Username atau password salah!');
        }
    }

    public function logout()
    {
        helper(['cookie']);
        $userModel = new UserModel();
        $userId = session()->get('user_id');

        // Clear remember token in database
        if ($userId) {
            $data = ['remember_token' => null];
            if ($userModel->update($userId, $data) === false) {
                log_message('error', 'Failed to clear remember_token for user ID: ' . $userId);
            }
        }

        // Clear remember me cookie
        $this->response->deleteCookie('remember_me');

        // Destroy session
        session()->destroy();
        return redirect()->to('/auth/login');
    }
}
