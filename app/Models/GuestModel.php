<?php

namespace App\Models;

use CodeIgniter\Model;

class GuestModel extends Model
{
    protected $table = 'guests';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['wedding_id', 'name', 'slug', 'phone_number'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getRsvp($guestId)
    {
        $rsvpModel = new RsvpModel();
        return $rsvpModel->where('guest_id', $guestId)->first();
    }

    public function getWish($guestId)
    {
        $wishModel = new WishModel();
        return $wishModel->where('guest_id', $guestId)->first();
    }
}
