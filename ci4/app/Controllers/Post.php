<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ArtikelModel;

class Post extends ResourceController
{
    use ResponseTrait;

    // 1. GET /post (Menampilkan semua data)
    public function index()
    {
        $model = new ArtikelModel();
        // Mengambil semua data artikel diurutkan dari yang terbaru
        $data['artikel'] = $model->orderBy('id', 'DESC')->findAll();
        
        return $this->respond($data);
    }

    // 2. GET /post/{id} (Menampilkan satu data spesifik)
    public function show($id = null)
    {
        $model = new ArtikelModel();
        $data = $model->where('id', $id)->first();
        
        if ($data) {
            return $this->respond($data);
        } else {
            return $this->failNotFound('Data tidak ditemukan.');
        }
    }

    // 3. POST /post (Menambahkan data baru)
    public function create()
    {
        $model = new ArtikelModel();
        
        $data = [
            'judul' => $this->request->getVar('judul'),
            'isi'   => $this->request->getVar('isi'),
        ];
        
        $model->insert($data);
        
        $response = [
            'status'   => 201,
            'error'    => null,
            'messages' => [
                'success' => 'Data artikel berhasil ditambahkan.'
            ]
        ];
        
        return $this->respondCreated($response);
    }

    // 4. PUT /post/{id} (Mengubah data)
    public function update($id = null)
    {
        $model = new ArtikelModel();
        
        $data = [
            'judul' => $this->request->getVar('judul'),
            'isi'   => $this->request->getVar('isi'),
        ];
        
        $model->update($id, $data);
        
        $response = [
            'status'   => 200,
            'error'    => null,
            'messages' => [
                'success' => 'Data artikel berhasil diubah.'
            ]
        ];
        
        return $this->respond($response);
    }

    // 5. DELETE /post/{id} (Menghapus data)
    public function delete($id = null)
    {
        $model = new ArtikelModel();
        $data = $model->find($id);
        
        if ($data) {
            $model->delete($id);
            $response = [
                'status'   => 200,
                'error'    => null,
                'messages' => [
                    'success' => 'Data artikel berhasil dihapus.'
                ]
            ];
            return $this->respondDeleted($response);
        } else {
            return $this->failNotFound('Data tidak ditemukan.');
        }
    }
}