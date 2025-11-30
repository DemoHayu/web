<?php namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class LaporanApi extends ResourceController
{
    protected $modelName = 'App\\Models\\LaporanModel';
    protected $format = 'json';

    protected function cors()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }

    public function index()
    {
        $this->cors();
        return parent::index();
    }
}
