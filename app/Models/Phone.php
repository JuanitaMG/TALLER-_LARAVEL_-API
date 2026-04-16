<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;
use App\Models\Category; 

class Phone extends Model
{
    use HasFactory; 

    protected $primaryKey = 'id_phone';

    protected $fillable = [
        'phone_brand',
        'phone_model',
        'phone_price',
        'phone_display_size',
        'phone_is_smartphone',
        'category_id', 
        'barcode'      
    ];

    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}