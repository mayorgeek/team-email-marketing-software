<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmtpSetting extends Model
{
    protected $fillable = [
        'user_id', 'name', 'mailer', 'host', 'port', 'encryption',
        'username', 'password', 'from_address', 'from_name',
        'is_default', 'is_shared'
    ];

    protected $hidden = ['password'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }
}
