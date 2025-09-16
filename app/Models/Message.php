<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'from_number',
        'to_number',
        'content',
        'status',
        'folder',
        'sent_at',
        'delivered_at',
        'external_id',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the message.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the caller ID that sent this message.
     * This is a virtual relationship based on from_number.
     */
    public function callerId()
    {
        return CallerId::where('phone_number', $this->from_number)->first();
    }

    /**
     * Get the caller ID attribute.
     */
    public function getCallerIdAttribute()
    {
        return CallerId::where('phone_number', $this->from_number)->first();
    }

    /**
     * Get the message body attribute (alias for content).
     */
    public function getMessageBodyAttribute()
    {
        return $this->content;
    }

    /**
     * Set the message body attribute (alias for content).
     */
    public function setMessageBodyAttribute($value)
    {
        $this->attributes['content'] = $value;
    }

    /**
     * Scope a query to only include sent messages.
     */
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    /**
     * Scope a query to only include received messages.
     */
    public function scopeReceived($query)
    {
        return $query->where('status', 'received');
    }

    /**
     * Scope a query to only include draft messages.
     */
    public function scopeDrafts($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope a query to only include failed messages.
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope a query to filter by folder.
     */
    public function scopeInFolder($query, $folder)
    {
        return $query->where('folder', $folder);
    }

    /**
     * Get the total character count of the message content.
     */
    public function getCharacterCountAttribute()
    {
        return mb_strlen($this->content ?? '', 'UTF-8');
    }

    /**
     * Get a formatted date string for the message creation date.
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at ? $this->created_at->format('F j, Y') : null;
    }

    /**
     * Get a formatted time string for the message creation time.
     */
    public function getFormattedTimeAttribute()
    {
        return $this->created_at ? $this->created_at->format('g:i A') : null;
    }
}