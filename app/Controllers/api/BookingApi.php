<?php namespace App\Controllers\Api;

use App\Models\BookingModel;
use App\Models\JadwalModel;
use CodeIgniter\RESTful\ResourceController;

class BookingApi extends ResourceController
{
    protected $modelName = 'App\\Models\\BookingModel';
    protected $format = 'json';

    public function user($id)
    {
        header('Access-Control-Allow-Origin: *');
        return $this->respond((new BookingModel())->where('id_user', $id)->orderBy('id', 'desc')->findAll());
    }

    public function create()
    {
        header('Access-Control-Allow-Origin: *');
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $data = [
            'status' => $payload['status'] ?? 'pending',
            'tanggal' => $payload['tanggal'] ?? ($payload['date'] ?? null),
            'catatan' => $payload['catatan'] ?? ($payload['note'] ?? null),
            'id_user' => (int)($payload['id_user'] ?? $payload['user_id'] ?? 0),
            'id_layanan' => (int)($payload['id_layanan'] ?? $payload['service_id'] ?? 0),
            'id_jadwal' => (int)($payload['id_jadwal'] ?? 0),
        ];
        if (! $data['id_jadwal'] && isset($payload['date'], $payload['time'])) {
            $jm = new JadwalModel();
            $slot = $jm->where('tanggal', $payload['date'])->where('waktu_mulai', $payload['time'])->first();
            if (! $slot) {
                $jm->insert([
                    'tanggal' => $payload['date'],
                    'waktu_mulai' => $payload['time'],
                    'waktu_selesai' => $payload['time'],
                    'status' => 'tersedia',
                    'keterangan' => 'auto',
                ]);
                $slot = $jm->find($jm->getInsertID());
            }
            $data['id_jadwal'] = (int)$slot['id'];
        }
        if (! $this->model->insert($data)) {
            return $this->failValidationErrors($this->model->errors());
        }
        $id = $this->model->getInsertID();
        return $this->respondCreated($this->model->find($id));
    }
}
