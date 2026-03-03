<?php

namespace App\Models;

use CodeIgniter\Model;

class GiftModel extends Model
{
    protected $table = 'gifts';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['wedding_id', 'bank_name', 'account_number', 'account_holder'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
