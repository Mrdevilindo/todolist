<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class ListController extends BaseController
{
    public function index()
    {
        // Inisialisasi model
        $model = new \App\Models\Todolist();
        
        // Mengambil semua data todo dari database
        // Menggunakan metode getAllTodos dari model
        $todos = $model->getAllTodos();
        
        // Mengirim data ke view
        return view('template/header')
            . view('template/sidebar')
            . view('content/list', ['todos' => $todos])
            . view('template/footer');
    }

    public function store()
    {
        $model = new \App\Models\Todolist();

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'description' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $model->insert($data);

        return redirect()->to('/todolist')->with('success', 'Todo created successfully');
    }
}