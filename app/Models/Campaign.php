<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'user_id', 'mail_id', 'smtp_setting_id', 'name',
        'total_recipients', 'sent_count', 'failed_count',
        'status', 'completed_at'
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mail()
    {
        return $this->belongsTo(Mail::class);
    }

    public function smtpSetting()
    {
        return $this->belongsTo(SmtpSetting::class);
    }

    public function clients()
    {
        return $this->belongsToMany(Client::class, 'campaign_client')
            ->withPivot(['status', 'error_message', 'sent_at'])
            ->withTimestamps();
    }

    public function pendingClients()
    {
        return $this->clients()->wherePivot('status', 'pending');
    }

    public function sentClients()
    {
        return $this->clients()->wherePivot('status', 'sent');
    }

    public function failedClients()
    {
        return $this->clients()->wherePivot('status', 'failed');
    }
}
