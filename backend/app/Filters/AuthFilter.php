<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');
        
        if (!$header) {
            return $this->unauthorized('Token required');
        }

        $token = str_replace('Bearer ', '', $header);
        
        $db = db_connect();
        $authToken = $db->table('auth_tokens')
            ->where('token', $token)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->get()
            ->getRow();

        if (!$authToken) {
            return $this->unauthorized('Invalid or expired token');
        }

        // Store user info in request for later use
        $request->user = $db->table('users')
            ->where('id', $authToken->user_id)
            ->get()
            ->getRow();
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }

    private function unauthorized($message)
    {
        $response = service('response');
        $response->setStatusCode(401);
        $response->setJSON([
            'status' => 'error',
            'message' => $message
        ]);
        return $response;
    }
}
