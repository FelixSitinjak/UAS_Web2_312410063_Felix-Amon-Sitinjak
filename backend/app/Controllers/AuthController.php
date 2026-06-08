<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class AuthController extends ResourceController
{
    protected $format = 'json';

    public function login()
    {
        $json = $this->request->getJSON();
        $username = $json->username ?? '';
        $password = $json->password ?? '';

        $userModel = new UserModel();
        $user = $userModel->authenticate($username, $password);

        if ($user) {
            $token = $userModel->generateToken($user['id']);
            
            return $this->respond([
                'status' => 'success',
                'message' => 'Login successful',
                'data' => [
                    'token' => $token,
                    'user' => [
                        'id' => $user['id'],
                        'username' => $user['username'],
                        'full_name' => $user['full_name'],
                        'email' => $user['email'],
                        'role' => $user['role']
                    ]
                ]
            ]);
        }

        return $this->failUnauthorized('Invalid credentials');
    }

    public function logout()
    {
        $header = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $header);
        
        $db = db_connect();
        $db->table('auth_tokens')->where('token', $token)->delete();

        return $this->respond([
            'status' => 'success',
            'message' => 'Logout successful'
        ]);
    }
}
