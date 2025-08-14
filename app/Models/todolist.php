<?php

namespace App\Models;

use CodeIgniter\Model;

class Todolist extends Model
{
    protected $table = 'todolist';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'description', 'status', 'created_at', 'updated_at'];

    /**
     * Get all todo items.
     *
     * @return array
     */
    public function getAllTodos()
    {
        // Menambahkan pengurutan berdasarkan created_at secara descending (terbaru dulu)
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Get a todo item by its ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getTodoById(int $id)
    {
        return $this->where('id', $id)->first();
    }
}
