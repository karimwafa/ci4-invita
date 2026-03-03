<?php

namespace App\Models;

use CodeIgniter\Model;

class LoveStoryModel extends Model
{
    protected $table = 'love_stories';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['wedding_id', 'title', 'date', 'description', 'image_path', 'order'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
