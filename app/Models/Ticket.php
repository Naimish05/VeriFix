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
        'environment',
        'steps_to_reproduce',
        'expected_result',
        'actual_result',
        'Category',
        'Priority',
        'Status',
        'attachment_path',
        'attachment_name',
    ];

    public function user()
    {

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

    public function attachmentUrl(): ?string
    {
        return $this->attachment_path ? asset('storage/'.$this->attachment_path) : null;
    }

    public function isImageAttachment(): bool
    {
        if (! $this->attachment_path) {
            return false;
        }

        $ext = strtolower(pathinfo($this->attachment_path, PATHINFO_EXTENSION));

        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
    }
}
