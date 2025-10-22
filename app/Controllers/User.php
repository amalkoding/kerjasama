<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class User extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'User Management',
            'users' => $this->userModel->findAll(),
        ];
        return view('user/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New User',
            'validation' => \Config\Services::validation(),
        ];
        return view('user/create', $data);
    }

    public function edit($id = null)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('User not found');
        }

        $data = [
            'title' => 'Edit User',
            'user' => $user,
            'validation' => \Config\Services::validation(),
        ];
        return view('user/edit', $data);
    }
}
