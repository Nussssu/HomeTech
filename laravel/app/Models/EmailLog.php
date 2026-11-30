<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailLog extends Model
{
    protected $guarded = [];

    public const TEMPLATES = [
        'lead_alert' => 'New enquiry alert',
        'auto_reply' => 'Auto-reply to visitor',
        'lead_reply' => 'Reply to lead',
        'test' => 'Test email',
        'preview' => 'Template preview',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
