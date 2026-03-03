<?php

namespace App\Models;

use CodeIgniter\Model;

class WeddingSettingModel extends Model
{
    protected $table = 'wedding_settings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'wedding_id',
        'groom_name', 'groom_nickname', 'groom_image', 'groom_child_order', 'groom_father', 'groom_mother',
        'bride_name', 'bride_nickname', 'bride_image', 'bride_child_order', 'bride_father', 'bride_mother',
        'main_date', 'countdown_time', 'quote', 'quote_source',
        'cover_image', 'right_cover_image', 'music_url',
        'lightbox_bg_color', 'lightbox_bg_opacity',
        'theme_color'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
