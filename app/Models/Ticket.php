<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'body', 'status', 'client_id', 'current_assignee_id',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function currentAssignee()
    {
        return $this->belongsTo(User::class, 'current_assignee_id');
    }

    public function photos()
    {
        return $this->hasMany(TicketPhoto::class);
    }

    public function comments()
    {
        return $this->hasMany(TicketComment::class);
    }

    public function assignments()
    {
        return $this->hasMany(TicketAssignment::class);
    }
}
