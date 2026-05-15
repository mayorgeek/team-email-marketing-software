<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'user_id', 'name', 'email', 'phone', 'website', 'company',
        'address', 'city', 'state', 'zip', 'country', 'custom_fields'
    ];

    protected $casts = [
        'custom_fields' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function campaigns()
    {
        return $this->belongsToMany(Campaign::class, 'campaign_client')
            ->withPivot(['status', 'error_message', 'sent_at'])
            ->withTimestamps();
    }
}
