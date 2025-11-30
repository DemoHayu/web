<?php namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class NotifikasiController extends ResourceController
{
    protected $modelName = 'App\\Models\\NotifikasiModel';
    protected $format = 'json';

    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) {
            return $this->failNotFound();
        }
        return $this->respond($data);
    }

    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        if (!$this->model->insert($data)) {
            return $this->failValidationErrors($this->model->errors());
        }
        $id = $this->model->getInsertID();
        return $this->respondCreated($this->model->find($id));
    }

    public function update($id = null)
    {
        $payload = $this->request->getJSON(true) ?? $this->request->getRawInput();
        if (!$this->model->update($id, $payload)) {
            return $this->failValidationErrors($this->model->errors());
        }
        return $this->respond($this->model->find($id));
    }

    public function delete($id = null)
    {
        if (!$this->model->delete($id)) {
            return $this->failServerError();
        }
        return $this->respondDeleted(['id' => $id]);
    }
}