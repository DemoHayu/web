<?php namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class KeranjangApi extends ResourceController
{
    protected $modelName = 'App\\Models\\KeranjangModel';
    protected $format = 'json';

    protected function cors()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }

    public function index()
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') {
            return $this->respond(null, 204);
        }
        $userId = $this->request->getGet('user_id')
                ?? $this->request->getGet('id_user')
                ?? $this->request->getGet('userId');
        $q = $this->model->where('status', 'active')->orderBy('id', 'desc');
        if ($userId) $q = $q->where('id_user', $userId);
        return $this->respond($q->findAll());
    }

    public function user($id)
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') {
            return $this->respond(null, 204);
        }
        $q = $this->model->where('id_user', $id)->where('status', 'active')->orderBy('id', 'desc');
        return $this->respond($q->findAll());
    }

    public function create()
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') {
            return $this->respond(null, 204);
        }
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $idUser = $payload['id_user']
            ?? $payload['user_id']
            ?? $payload['userId']
            ?? $payload['user']
            ?? null;
        $idLayanan = $payload['id_layanan']
            ?? $payload['layanan_id']
            ?? $payload['service_id']
            ?? $payload['id_service']
            ?? $payload['id']
            ?? null;
        $idUser = $idUser !== null ? (int)$idUser : null;
        $idLayanan = $idLayanan !== null ? (int)$idLayanan : null;
        $qty = isset($payload['qty']) ? max(1, (int)$payload['qty']) : 1;
        $catatan = $payload['catatan'] ?? null;

        if (!$idUser || !$idLayanan) {
            return $this->failValidationErrors('id_user dan id_layanan wajib diisi');
        }

        // Ambil harga layanan jika tidak dikirim
        $harga = $payload['harga'] ?? null;
        if ($harga === null) {
            $layanan = (new \App\Models\LayananModel())->find($idLayanan);
            $harga = $layanan['harga'] ?? null;
        }

        // Gabungkan item jika sudah ada di keranjang (status active)
        $existing = $this->model->where('id_user', $idUser)
                                ->where('id_layanan', $idLayanan)
                                ->where('status', 'active')
                                ->first();
        if ($existing) {
            $newQty = (int)$existing['qty'] + $qty;
            $this->model->update($existing['id'], ['qty' => $newQty, 'harga' => $harga, 'catatan' => $catatan]);
            $updated = $this->model->find($existing['id']);
            return $this->respond($updated);
        }

        $data = [
            'id_user' => $idUser,
            'id_layanan' => $idLayanan,
            'qty' => $qty,
            'harga' => $harga,
            'status' => 'active',
            'catatan' => $catatan,
        ];
        if (!$this->model->insert($data)) {
            return $this->failValidationErrors($this->model->errors());
        }
        $id = $this->model->getInsertID();
        return $this->respondCreated($this->model->find($id));
    }

    public function summary($id = null)
    {
        $this->cors();
        if (strtoupper($this->request->getMethod()) === 'OPTIONS') {
            return $this->respond(null, 204);
        }
        $userId = $id
            ?? $this->request->getGet('user_id')
            ?? $this->request->getGet('id_user')
            ?? $this->request->getGet('userId');
        if (! $userId) {
            return $this->failValidationErrors('user_id diperlukan');
        }
        $items = $this->model->where('id_user', (int)$userId)->where('status', 'active')->orderBy('id', 'desc')->findAll();
        if (! $items) {
            return $this->respond(['user_id' => (int)$userId, 'items' => [], 'total' => 0]);
        }
        $serviceIds = array_values(array_unique(array_map(fn($r) => (int)$r['id_layanan'], $items)));
        $services = [];
        if ($serviceIds) {
            $svcRows = (new \App\Models\LayananModel())->whereIn('id', $serviceIds)->findAll();
            foreach ($svcRows as $s) { $services[(int)$s['id']] = $s; }
        }
        $sum = 0;
        $out = [];
        foreach ($items as $it) {
            $svc = $services[(int)$it['id_layanan']] ?? [];
            $harga = $it['harga'] ?? ($svc['harga'] ?? 0);
            $qty = (int)($it['qty'] ?? 1);
            $subtotal = (float)$harga * $qty;
            $sum += $subtotal;
            $out[] = [
                'id' => (int)$it['id'],
                'id_layanan' => (int)$it['id_layanan'],
                'qty' => $qty,
                'harga' => (float)$harga,
                'subtotal' => $subtotal,
                'catatan' => $it['catatan'] ?? null,
                'nama_layanan' => $svc['nama_layanan'] ?? null,
                'picture' => $svc['picture'] ?? null,
                'category' => $svc['category'] ?? null,
                // alias for mobile consumers
                'name' => $svc['nama_layanan'] ?? null,
                'price' => (float)$harga,
                'image' => $svc['picture'] ?? null,
            ];
        }
        return $this->respond(['user_id' => (int)$userId, 'items' => $out, 'total' => $sum]);
    }
}
