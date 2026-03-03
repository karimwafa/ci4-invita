<?php

namespace App\Models;

use CodeIgniter\Model;

class WeddingModel extends Model
{
    protected $table = 'weddings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['user_id', 'slug', 'title', 'template', 'active_until', 'is_active', 'status', 'deadline'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Cast configuration - removed to fix CI4 compatibility
    // is_active will be handled manually in code

    public function isExpired($wedding)
    {
        if (empty($wedding['active_until'])) return false;
        return strtotime($wedding['active_until']) < time();
    }

    public function getSettings($weddingId)
    {
        $settingModel = new WeddingSettingModel();
        return $settingModel->where('wedding_id', $weddingId)->first();
    }

    public function getGuests($weddingId)
    {
        $guestModel = new GuestModel();
        return $guestModel->where('wedding_id', $weddingId)->findAll();
    }

    public function getRsvps($weddingId)
    {
        $rsvpModel = new RsvpModel();
        return $rsvpModel->where('wedding_id', $weddingId)->orderBy('created_at', 'DESC')->findAll();
    }

    public function getWishes($weddingId)
    {
        $wishModel = new WishModel();
        return $wishModel->where('wedding_id', $weddingId)->orderBy('created_at', 'DESC')->findAll();
    }

    public function getEvents($weddingId)
    {
        $eventModel = new WeddingEventModel();
        return $eventModel->where('wedding_id', $weddingId)->orderBy('order', 'ASC')->findAll();
    }

    public function getGalleries($weddingId)
    {
        $galleryModel = new GalleryModel();
        return $galleryModel->where('wedding_id', $weddingId)->orderBy('created_at', 'DESC')->findAll();
    }

    public function getLoveStories($weddingId)
    {
        $storyModel = new LoveStoryModel();
        return $storyModel->where('wedding_id', $weddingId)->orderBy('order', 'ASC')->findAll();
    }

    public function getGifts($weddingId)
    {
        $giftModel = new GiftModel();
        return $giftModel->where('wedding_id', $weddingId)->findAll();
    }
}
