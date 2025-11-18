<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketPhoto extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'ticket_id', 'path', 'uploaded_by', 'created_at'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
