<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class UserController extends BaseController
{
    use ResponseTrait;

    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $users = $this->userModel->findAll();
        return $this->respond(['data' => $users], ResponseInterface::HTTP_OK);
    }

    public function show($id = null)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->failNotFound('User not found');
        }
        return $this->respond(['data' => $user], ResponseInterface::HTTP_OK);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'password' => 'required|min_length[8]',
            'role'     => 'required|in_list[admin,wakil direktur]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $userData = [
            'username' => $data['username'],
            'password' => $data['password'], // Will be hashed by UserModel
            'role'     => $data['role'] ?? 'wakil direktur',
        ];

        if ($this->userModel->save($userData)) {
            return $this->respondCreated(['message' => 'User created successfully']);
        }
        return $this->failServerError('Failed to create user');
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        $existingUser = $this->userModel->find($id);
        if (!$existingUser) {
            return $this->failNotFound('User not found');
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username,id,' . $id . ']',
            'role'     => 'required|in_list[admin,wakil direktur]',
        ];

        // Only validate password if provided
        if (!empty($data['password'])) {
            $rules['password'] = 'min_length[8]';
        }

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $userData = [
            'id'       => $id,
            'username' => $data['username'],
            'role'     => $data['role'],
        ];

        if (!empty($data['password'])) {
            $userData['password'] = $data['password']; // Will be hashed by UserModel
        }

        if ($this->userModel->save($userData)) {
            return $this->respond(['message' => 'User updated successfully'], ResponseInterface::HTTP_OK);
        }
        return $this->failServerError('Failed to update user');
    }

    public function delete($id = null)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->failNotFound('User not found');
        }

        if ($this->userModel->delete($id)) {
            return $this->respondDeleted(['message' => 'User deleted successfully']);
        }
        return $this->failServerError('Failed to delete user');
    }

    public function data()
    {
        $postData = $this->request->getPost();
        $draw = $postData['draw'] ?? 1;
        $start = $postData['start'] ?? 0;
        $length = $postData['length'] ?? 10;
        $searchValue = $postData['search']['value'] ?? '';

        $builder = $this->userModel->builder();

        if (!empty($searchValue)) {
            $builder->like('username', $searchValue);
        }

        // Sorting
        $order = $postData['order'][0] ?? null;
        if ($order) {
            $columnIdx = $order['column'];
            $column = $postData['columns'][$columnIdx]['data'];
            $dir = $order['dir'];
            $builder->orderBy($column, $dir);
        }

        $totalRecords = $this->userModel->countAllResults(false);
        $builder->limit($length, $start);
        $users = $builder->get()->getResultArray();

        $response = [
            'draw'            => (int)$draw,
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data'            => $users,
        ];

        return $this->respond($response, ResponseInterface::HTTP_OK);
    }

    public function deleteAll()
    {
        $ids = $this->request->getPost('ids');
        if (empty($ids) || !is_array($ids)) {
            return $this->failValidationErrors('No IDs provided for deletion');
        }

        $this->userModel->whereIn('id', $ids)->delete();
        return $this->respondDeleted(['message' => 'Selected users deleted successfully']);
    }
}
