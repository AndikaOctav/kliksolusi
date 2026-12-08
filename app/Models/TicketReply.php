<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketReply extends Model
{
    protected $fillable = [
        'ticket_id',
        'user_id',
        'sender_name',
        'sender_role_label',
        'message',
        'attachment_path',
        'attachment_caption',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(VolunteerTicket::class, 'ticket_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
