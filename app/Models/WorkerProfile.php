<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkerProfile extends Model
{
    protected $fillable = [
        'user_id', 'category_id',
        'full_name', 'bio', 'address', 'barangay', 'city', 'phone',
        'years_of_experience',
        'gov_id_type', 'gov_id_number', 'gov_id_upload',
        'credential_upload', 'portfolio_images',
        'id_verified', 'average_rating', 'total_reviews',
    ];

    protected function casts(): array
    {
        return [
            'id_verified'        => 'boolean',
            'average_rating'     => 'decimal:2',
            'portfolio_images'   => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }
}
