<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\User;

class Profile extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User();
        helper(['form', 'url']);
    }

    public function index()
    {
        // Untuk demo, kita gunakan ID 1 sebagai contoh
        // Pada implementasi sebenarnya, gunakan ID dari session
        $userId = 1; // session()->get('user_id');
        $data['user'] = $this->userModel->getUserById($userId);

        return view('template/header')
            . view('template/sidebar')
            . view('content/profile', $data)
            . view('template/footer');
    }

    public function edit()
    {
        $userId = 1; // session()->get('user_id');
        $data['user'] = $this->userModel->getUserById($userId);

        return view('template/header')
            . view('template/sidebar')
            . view('content/profile_edit', $data)
            . view('template/footer');
    }

    public function update()
    {
        $userId = 1; // session()->get('user_id');
        
        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email',
            'fullname' => 'required|min_length[3]|max_length[255]',
            'bio' => 'permit_empty',
            'profile_image' => 'permit_empty|is_image[profile_image]|max_size[profile_image,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'fullname' => $this->request->getPost('fullname'),
            'bio' => $this->request->getPost('bio'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Handle profile image upload
        $profileImage = $this->request->getFile('profile_image');
        if ($profileImage->isValid() && !$profileImage->hasMoved()) {
            $newName = $profileImage->getRandomName();
            $profileImage->move(ROOTPATH . 'public/uploads/profile', $newName);
            $data['profile_image'] = $newName;
        }

        $this->userModel->update($userId, $data);

        return redirect()->to('/profile')->with('success', 'Profile updated successfully');
    }

    public function changePassword()
    {
        $userId = 1; // session()->get('user_id');
        $data['user'] = $this->userModel->getUserById($userId);

        return view('template/header')
            . view('template/sidebar')
            . view('content/change_password', $data)
            . view('template/footer');
    }

    public function updatePassword()
    {
        $userId = 1; // session()->get('user_id');
        
        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = $this->userModel->getUserById($userId);
        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');

        // Verifikasi password saat ini
        // Pada implementasi sebenarnya, gunakan password_verify()
        if ($currentPassword != $user['password']) {
            return redirect()->back()->with('error', 'Current password is incorrect');
        }

        // Update password
        // Pada implementasi sebenarnya, gunakan password_hash()
        $this->userModel->update($userId, [
            'password' => $newPassword,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/profile')->with('success', 'Password updated successfully');
    }
}