<?php

namespace App\Models;

use CodeIgniter\Model;

class WeddingEventModel extends Model
{
    protected $table = 'wedding_events';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['wedding_id', 'name', 'date', 'time', 'location', 'address', 'map_url', 'order'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
