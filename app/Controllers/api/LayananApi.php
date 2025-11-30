<?php namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\LayananModel;

class LayananApi extends ResourceController
{
    protected $modelName = 'App\\Models\\LayananModel';
    protected $format = 'json';

    protected function cors()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }

        public function index()
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') {
            return $this->respond(null, 204);
        }

        $q = $this->model->orderBy('id', 'desc');
        
        $search = $this->request->getGet('q');
        if ($search) $q = $q->like('nama_layanan', $search);

        $kategori = $this->request->getGet('kategori');
        if ($kategori) {
            $db = \Config\Database::connect();
            $fields = $db->getFieldNames('layanan');
            $hasCategory = in_array('category', $fields, true);
            if ($hasCategory) {
                $q = $q->groupStart()
                       ->like('category', $kategori)
                       ->orLike('category', strtolower($kategori))
                       ->orWhere('category', null)
                       ->groupEnd();
            }
        }

        $items = $q->findAll();
        return $this->respond($items);
    }

    public function create()
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') {
            return $this->respond(null, 204);
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $data = [
            'nama_layanan' => $payload['nama_layanan'] ?? $payload['name'] ?? null,
            'deskripsi' => $payload['deskripsi'] ?? $payload['description'] ?? null,
            'harga' => $payload['harga'] ?? $payload['price'] ?? null,
            'picture' => $payload['picture'] ?? $payload['image'] ?? null,
        ];
        $db = \Config\Database::connect();
        $fields = $db->getFieldNames('layanan');
        if (in_array('category', $fields, true)) {
            $data['category'] = $payload['category'] ?? $payload['kategori'] ?? null;
        }
        
        $file = $this->request->getFile('picture');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $dir = FCPATH . 'uploads/layanan';
            if (! is_dir($dir)) { @mkdir($dir, 0775, true); }
            $name = $file->getRandomName();
            $file->move($dir, $name);
            $data['picture'] = 'uploads/layanan/' . $name;
        }
        
        if (! $this->model->insert($data)) {
            return $this->failValidationErrors($this->model->errors());
        }
        $id = $this->model->getInsertID();
        return $this->respondCreated($this->model->find($id));
    }

    public function show($id = null)
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') {
            return $this->respond(null, 204);
        }
        $data = $this->model->find($id);
        if (! $data) return $this->failNotFound();
        return $this->respond($data);
    }

    public function reviews($id = null)
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') {
            return $this->respond(null, 204);
        }
        return $this->respond([]);
    }
}
