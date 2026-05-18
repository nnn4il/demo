<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentRequest extends Model
{
    protected $table = 'requests';

    protected $fillable = [
        'user_id',
        'course_name',
        'desired_date',
        'payment_method',
        'status',
        'review',
        'review_published_at',
    ];

    protected function casts(): array
    {
        return [
            'desired_date' => 'date',
            'review_published_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function canLeaveReview(): bool
    {
        return $this->status === 'completed' && empty($this->review);
    }
}
