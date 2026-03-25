<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'description',
        'is_completed',
        'priority',
        'due_date',
    ];

    /**
     * Cast attributes to proper types.
     */
    protected $casts = [
        'is_completed' => 'boolean',
        'due_date'     => 'date',
    ];

    /**
     * Scope: only pending tasks.
     */
    public function scopePending($query)
    {
        return $query->where('is_completed', false);
    }

    /**
     * Scope: only completed tasks.
     */
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }
}