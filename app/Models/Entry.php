<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entry extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'amount', 'staff_id', 'image_path'];

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}