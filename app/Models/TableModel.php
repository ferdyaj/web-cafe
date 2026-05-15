<?php

namespace App\Models;

use CodeIgniter\Model;

class TableModel extends Model
{
    protected $table            = 'tables';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['table_number', 'qr_token', 'capacity', 'is_active'];

    public function generateToken(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getByToken(string $token)
    {
        return $this->where('qr_token', $token)
                    ->where('is_active', 1)
                    ->first();
    }
}
