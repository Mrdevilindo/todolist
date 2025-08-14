<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        // Inisialisasi model Todolist
        $model = new \App\Models\Todolist();
        
        // Mengambil semua data todo dari database
        $todos = $model->getAllTodos();
        
        // Menghitung jumlah total tugas
        $totalTasks = count($todos);
        
        // Menghitung jumlah tugas yang sudah selesai
        $completedTasks = 0;
        
        // Menghitung jumlah tugas yang belum selesai
        $pendingTasks = 0;
        
        // Menghitung jumlah tugas berdasarkan status
        foreach ($todos as $todo) {
            if ($todo['status'] === 'completed') {
                $completedTasks++;
            } else {
                $pendingTasks++;
            }
        }
        
        // Mengambil 5 tugas terbaru dan mengkonversi format status
        $latestTasks = array_slice($todos, 0, 5);
        
        // Konversi format status untuk view
        foreach ($latestTasks as &$task) {
            $task['is_completed'] = ($task['status'] === 'completed');
        }
        
        // Menyiapkan data untuk dikirim ke view
        $data = [
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'pendingTasks' => $pendingTasks,
            'latestTasks' => $latestTasks
        ];
        
        // Mengirim data ke view
        return view('template/header')
            . view('template/sidebar')
            . view('content/dash', $data)
            . view('template/footer');
    }
}
