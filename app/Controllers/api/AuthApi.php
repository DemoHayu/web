<?php namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\UserModel;

class AuthApi extends ResourceController
{
    protected $modelName = UserModel::class;
    protected $format = 'json';

    protected function cors()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }
    
    protected function secret(): string
    {
        return getenv('APP_SECRET') ?: ($_ENV['APP_SECRET'] ?? 'groomin-secret');
    }

    protected function transform(array $u): array
    {
        unset($u['password']);
        $u['name'] = $u['username'] ?? null;
        return $u;
    }

    public function login()
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') {
            return $this->respond(null, 204);
        }

        $ct = $this->request->getHeaderLine('Content-Type');
        if (stripos($ct, 'application/json') !== false) {
            $payload = $this->request->getJSON(true) ?? [];
        } else {
            $payload = $this->request->getPost();
            if (!$payload) $payload = $this->request->getRawInput();
        }

        $email = $payload['email'] ?? null;
        $password = $payload['password'] ?? null;
        if (!$email || !$password) {
            return $this->failValidationErrors(['email' => 'required', 'password' => 'required']);
        }

        $user = $this->model->where('email', $email)->first();
        if (!$user || !password_verify($password, $user['password'])) {
            return $this->failUnauthorized('Email atau password salah');
        }

        $id = (int) $user['id'];
        $sig = hash_hmac('sha256', (string)$id, $this->secret());
        $token = base64_encode($id . '|' . $sig);

        return $this->respond(['token' => $token, 'user' => $this->transform($user)]);
    }

    public function register()
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') {
            return $this->respond(null, 204);
        }

        $payload = $this->request->getJSON(true);
        if (!$payload) $payload = $this->request->getPost();
        if (!$payload) $payload = $this->request->getRawInput();

        $data = [
            'username' => $payload['name'] ?? $payload['username'] ?? null,
            'email'    => $payload['email'] ?? null,
            'phone'    => $payload['phone'] ?? null,
            'password' => isset($payload['password']) ? password_hash($payload['password'], PASSWORD_DEFAULT) : null,
        ];
        $data = array_filter($data, fn($v) => $v !== null && $v !== '');
        if (!isset($data['email'], $data['password'])) {
            return $this->failValidationErrors(['email' => 'required', 'password' => 'required']);
        }

        $id = $this->model->insert($data, true);
        if (!$id) return $this->failValidationErrors($this->model->errors());

        $user = $this->model->find($id);
        $sig = hash_hmac('sha256', (string)$id, $this->secret());
        $token = base64_encode($id . '|' . $sig);

        return $this->respond(['token' => $token, 'user' => $this->transform($user)], 201);
    }

    public function logout()
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') {
            return $this->respond(null, 204);
        }
        return $this->respond(['message' => 'logged out']);
    }
}