<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Board extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
    ];

    /**
     * Relationships
     */

    // Each board belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Each board has many columns (e.g. Todo, In Progress, Done)
    public function columns()
    {
        return $this->hasMany(Column::class);
    }
}
