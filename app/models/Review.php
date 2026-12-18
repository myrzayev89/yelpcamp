<?php

namespace app\models;

use core\Model;
use RedBeanPHP\R;

// Rəy: yazmaq və silmək (təsdiq admin paneldədir)
class Review extends Model
{
    public array $attributes = [
        'campground_id' => 0,
        'rating' => 5,
        'body' => '',
    ];

    public array $rules = [
        'required' => ['campground_id', 'rating', 'body'],
        'numeric' => ['campground_id', 'rating'],
        'min' => [['body', 10]],
        'max' => [['body', 2000]],
    ];

    public array $labels = [
        'rating' => 'Ulduz',
        'body' => 'Rəy',
    ];

    // Yoxlama + bir istifadəçi bir kampa yalnız bir rəy yaza bilər
    public function validateFor(int $userId): bool
    {
        $this->validate();
        $rating = (int) $this->attributes['rating'];
        if ($rating < 1 || $rating > 5) {
            $this->addError('rating', 'Ulduz 1-dən 5-ə qədər olmalıdır');
        }
        $campId = (int) $this->attributes['campground_id'];
        if (R::count('reviews', 'campground_id = ? AND user_id = ?', [$campId, $userId])) {
            $this->addError('body', 'Siz bu düşərgəyə artıq rəy yazmısınız');
        }
        return !$this->errors;
    }

    // Kampın slug-ı (geri yönləndirmək üçün); kamp yoxdursa və ya hələ təsdiqlənməyibsə null
    // (təsdiqlənməmiş düşərgəyə rəy yazmaq olmaz)
    public function campSlug(int $campId): ?string
    {
        return R::getCell("SELECT slug FROM campgrounds WHERE id = ? AND status = 'approved'", [$campId]) ?: null;
    }

    // Yeni rəy — status "pending" (admin təsdiqləyənə qədər başqaları görmür)
    public function create(int $userId): int
    {
        $review = R::dispense('reviews');
        $review->campground_id = (int) $this->attributes['campground_id'];
        $review->user_id = $userId;
        $review->rating = (int) $this->attributes['rating'];
        $review->body = $this->attributes['body'];
        $review->status = 'pending';
        return (int) R::store($review);
    }

    // İstifadəçinin öz rəyini silir (başqasının rəyini silə bilməz). Silindisə true
    public function deleteOwn(int $id, int $userId): bool
    {
        return R::exec('DELETE FROM reviews WHERE id = ? AND user_id = ?', [$id, $userId]) > 0;
    }
}
