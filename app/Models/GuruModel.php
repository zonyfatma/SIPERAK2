<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nip', 'nama', 'jenis_kelamin', 'alamat', 'telepon', 'email', 'foto', 'status'];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    // Validation rules
    protected $validationRules = [
        'nip' => 'required|min_length[5]|max_length[20]|is_unique[users.nip,id,{id}]',
        'nama' => 'required|min_length[3]|max_length[100]',
        'email' => 'permit_empty|valid_email|is_unique[users.email,id,{id}]'
    ];
    
    protected $validationMessages = [
        'nip' => [
            'required' => 'NIP wajib diisi',
            'min_length' => 'NIP minimal 5 karakter',
            'max_length' => 'NIP maksimal 20 karakter',
            'is_unique' => 'NIP sudah terdaftar'
        ],
        'nama' => [
            'required' => 'Nama wajib diisi',
            'min_length' => 'Nama minimal 3 karakter',
            'max_length' => 'Nama maksimal 100 karakter'
        ]
    ];
}
