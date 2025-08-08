<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CallerId extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'phone_number',
        'description',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the users that have this caller ID.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_caller_ids', 'caller_id', 'user_id');
    }

    /**
     * Get the messages sent from this caller ID.
     * This is a virtual relationship based on from_number.
     */
    public function messages()
    {
        return Message::where('from_number', $this->phone_number);
    }

    /**
     * Get the display name for this caller ID.
     * Uses description if available, otherwise phone number.
     */
    public function getDisplayNameAttribute()
    {
        return $this->description ?: $this->phone_number;
    }

    /**
     * Scope a query to only include active caller IDs.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive caller IDs.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }
}