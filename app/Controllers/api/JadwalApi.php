<?php namespace App\Controllers\Api;

use App\Models\JadwalModel;
use CodeIgniter\RESTful\ResourceController;

class JadwalApi extends ResourceController
{
    protected function cors()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }

    public function available()
    {
        $this->cors();
        if ($this->request->getMethod() === 'options') return $this->respond(null, 204);
        $date = $this->request->getGet('date');
        $m = new JadwalModel();
        $q = $m->where('status', 'tersedia');
        if ($date) $q = $q->where('tanggal', $date);
        $rows = $q->orderBy('tanggal', 'asc')->orderBy('waktu_mulai', 'asc')->findAll();
        return $this->respond($rows);
    }

    public function slots()
    {
        $this->cors();
        if ($this->request->getMethod() === 'options') return $this->respond(null, 204);
        $date = $this->request->getGet('date');
        $m = new JadwalModel();
        $q = $m->where('status', 'tersedia');
        if ($date) $q = $q->where('tanggal', $date);
        $rows = $q->orderBy('waktu_mulai', 'asc')->findAll();
        $groups = ['morning' => [], 'afternoon' => [], 'evening' => []];
        foreach ($rows as $r) {
            $hour = (int)substr($r['waktu_mulai'], 0, 2);
            $slot = substr($r['waktu_mulai'], 0, 5);
            if ($hour < 12) $groups['morning'][] = $slot; elseif ($hour < 18) $groups['afternoon'][] = $slot; else $groups['evening'][] = $slot;
        }
        return $this->respond(['date' => $date, 'slots' => $groups]);
    }
}
