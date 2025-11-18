<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class TicketAssignment extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'ticket_id', 'assigned_by', 'assigned_to', 'assigned_by_id', 'assigned_to_id', 'note', 'created_at'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function assignedBy()
    {
        $key = Schema::hasColumn('ticket_assignments', 'assigned_by_id') ? 'assigned_by_id' : 'assigned_by';
        return $this->belongsTo(User::class, $key);
    }

    public function assignedTo()
    {
        $key = Schema::hasColumn('ticket_assignments', 'assigned_to_id') ? 'assigned_to_id' : 'assigned_to';
        return $this->belongsTo(User::class, $key);
    }
}
