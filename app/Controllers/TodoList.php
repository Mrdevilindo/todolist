<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class TodoList extends BaseController
{
    public function index()
    {
        $model = new \App\Models\Todolist();
        $todos = $model->orderBy('created_at', 'DESC')->findAll();

        return view('template/header')
            . view('template/sidebar')
            . view('content/todolist', ['todos' => $todos])
            . view('template/footer');
    }

    public function create()
    {
        return view('template/header')
            . view('template/sidebar')
            . view('content/createtodolist')
            . view('template/footer');
    }

    public function store()
    {
        $model = new \App\Models\Todolist();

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

    public function edit($id)
    {
        $model = new \App\Models\Todolist();
        $todo = $model->find($id);

        if (!$todo) {
            return redirect()->to('/todolist')->with('error', 'Todo not found');
        }

        return view('template/header')
            . view('template/sidebar')
            . view('content/edittodolist', ['todo' => $todo, 'id' => $id])
            . view('template/footer');
    }

    public function update($id)
    {
        $model = new \App\Models\Todolist();
        $todo = $model->find($id);

        if (!$todo) {
            return redirect()->to('/todolist')->with('error', 'Todo not found');
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $model->update($id, $data);

        return redirect()->to('/todolist')->with('success', 'Todo updated successfully');
    }

    public function delete($id)
    {
        $model = new \App\Models\Todolist();
        $todo = $model->find($id);

        if (!$todo) {
            return redirect()->to('/todolist')->with('error', 'Todo not found');
        }

        $model->delete($id);

        return redirect()->to('/todolist')->with('success', 'Todo deleted successfully');
    }

    public function toggleStatus($id)
    {
        $model = new \App\Models\Todolist();
        $todo = $model->find($id);

        if (!$todo) {
            return redirect()->to('/todolist')->with('error', 'Todo not found');
        }

        $newStatus = $todo['status'] === 'completed' ? 'pending' : 'completed';

        $model->update($id, ['status' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->to('/todolist')->with('success', 'Todo status updated');
    }
}
