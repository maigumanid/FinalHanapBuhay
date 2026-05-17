<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceCategory extends Model
{
    protected $fillable = ['name', 'description', 'icon'];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'category_id');
    }

    public function workerProfiles(): HasMany
    {
        return $this->hasMany(WorkerProfile::class, 'category_id');
    }
}
