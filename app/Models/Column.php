<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Column extends Model
{
    use HasFactory;

    protected $fillable = [
        'board_id',
        'name',
        'position',
    ];

    /**
     * Relationships
     */

    // Each column belongs to a board
    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    // Each column has many tasks
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
