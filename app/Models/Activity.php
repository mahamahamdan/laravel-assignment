<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'remark',
        'status',
        'updated_by', // Track who updated
    ];

    // User who created the activity
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // User who last updated the activity
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
