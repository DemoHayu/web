<?php namespace App\Controllers\Api;

use App\Models\NotifikasiModel;
use CodeIgniter\RESTful\ResourceController;

class NotifikasiApi extends ResourceController
{
    protected function cors()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }
    public function user($id)
    {
        $this->cors();
        if ($this->request->getMethod() === 'options') return $this->respond(null, 204);
        return $this->respond((new NotifikasiModel())->where('id_user', $id)->orderBy('id', 'desc')->findAll());
    }
}
