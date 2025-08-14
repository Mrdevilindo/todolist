<?php

namespace App\Models;

use CodeIgniter\Model;

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'email', 'password', 'fullname', 'bio', 'profile_image', 'created_at', 'updated_at'];

    /**
     * Get user by ID
     *
     * @param int $id
     * @return array|null
     */
    public function getUserById(int $id)
    {
        return $this->where('id', $id)->first();
    }

    /**
     * Get user by username
     *
     * @param string $username
     * @return array|null
     */
    public function getUserByUsername(string $username)
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Get user by email
     *
     * @param string $email
     * @return array|null
     */
    public function getUserByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }
}