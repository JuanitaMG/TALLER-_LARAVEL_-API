<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Phone; 

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'priority',
        'status'
    ];

    
    public function phones()
    {
        return $this->hasMany(Phone::class, 'category_id', 'id');
    }
}