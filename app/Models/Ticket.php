<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = 'Tickets';

    public $timestamps = false;

    public const CATEGORIES = [
        'Software',
        'Hardware',
        'Network',
        'UI/UX',
        'Database',
        'Security',
        'Performance',
        'Other',
    ];

    protected $fillable = [
        'user_id',
        'assigned_to',
        'Title',
        'Description',
        'Category',
        'Priority',
        'Status',
    ];

    public function user(){

        return $this->belongsTo(User::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function comments()
    {
        return $this->hasMany(TicketComment::class)->oldest();
    }
}