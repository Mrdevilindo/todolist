<?php

namespace App\Controllers;

use App\Models\User;

class Auth extends BaseController
{
    protected $userModel;
    
    public function __construct()
    {
        $this->userModel = new User();
        helper(['form', 'url']);
    }
    
    public function index()
    {
        // Redirect ke login jika mengakses /auth
        return redirect()->to('/auth/login');
    }
    
    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        
        $data = [
            'title' => 'Login',
            'validation' => \Config\Services::validation()
        ];
        
        return view('auth/login', $data);
    }
    
    public function authenticate()
    {
        // Validasi input
        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->to('/auth/login')->withInput()->with('validation', $this->validator);
        }
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        // Cek user berdasarkan username
        $user = $this->userModel->getUserByUsername($username);
        
        if ($user) {
            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                // Set session
                $sessionData = [
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'logged_in' => true
                ];
                
                session()->set($sessionData);
                return redirect()->to('/dashboard');
            } else {
                return redirect()->to('/auth/login')->with('error', 'Password salah!');
            }
        } else {
            return redirect()->to('/auth/login')->with('error', 'Username tidak ditemukan!');
        }
    }
    
    public function logout()
    {
        // Hapus session
        session()->destroy();
        return redirect()->to('/auth/login')->with('success', 'Berhasil logout!');
    }
}