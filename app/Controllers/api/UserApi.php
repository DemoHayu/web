<?php namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class UserApi extends ResourceController
{
    protected $modelName = 'App\\Models\\UserModel';
    protected $format = 'json';

    protected function cors()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }

    protected function secret(): string
    {
        return getenv('APP_SECRET') ?: ($_ENV['APP_SECRET'] ?? 'groomin-secret');
    }

    protected function userIdFromToken(): ?int
    {
        $auth = $this->request->getHeaderLine('Authorization');
        if (! $auth || stripos($auth, 'Bearer ') !== 0) return null;
        $token = substr($auth, 7);
        $raw = base64_decode($token, true);
        if (! $raw || strpos($raw, '|') === false) return null;
        [$id, $sig] = explode('|', $raw, 2);
        $expect = hash_hmac('sha256', (string)$id, $this->secret());
        if (! hash_equals($expect, $sig)) return null;
        return (int)$id;
    }

    protected function transform(array $u): array
    {
        unset($u['password']);
        $u['name'] = $u['username'] ?? null;
        return $u;
    }

    public function profile()
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') return $this->respond(null, 204);
        $id = $this->userIdFromToken();
        if (! $id) return $this->failUnauthorized('invalid token');
        $user = $this->model->find($id);
        if (! $user) return $this->failNotFound();
        return $this->respond(['user' => $this->transform($user)]);
    }

    public function updateProfile()
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') return $this->respond(null, 204);
        $id = $this->userIdFromToken();
        if (! $id) return $this->failUnauthorized('invalid token');

        $payload = $this->request->getJSON(true);
        if (! $payload) $payload = $this->request->getPost();
        if (! $payload) $payload = $this->request->getRawInput();

        $data = [
            'username' => $payload['username'] ?? null,
            'email'    => $payload['email'] ?? null,
            'phone'    => $payload['phone'] ?? ($payload['no_hp'] ?? null),
        ];
        $password = $payload['password'] ?? null;
        if ($password !== null && $password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $data = array_filter($data, fn($v) => $v !== null && $v !== '');
        if (! $this->model->update($id, $data)) {
            return $this->failValidationErrors($this->model->errors());
        }
        $user = $this->model->find($id);
        return $this->respond(['user' => $this->transform($user)]);
    }

    public function index()
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') return $this->respond(null, 204);
        $items = $this->model->orderBy('id', 'desc')->findAll();
        $items = array_map(fn($u) => $this->transform($u), $items);
        return $this->respond($items);
    }

    public function show($id = null)
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') return $this->respond(null, 204);
        $u = $this->model->find($id);
        if (! $u) return $this->failNotFound();
        return $this->respond($this->transform($u));
    }
}