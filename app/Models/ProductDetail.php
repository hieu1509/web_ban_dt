<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetail extends Model
{
    use HasFactory;
    protected $table = 'product_detail';
    protected $fillable = ['color_id', 'ram_id', 'storage_id', 'product_id', 'quantity'];

    public function Color(){
        return $this->belongsTo(Color::class, 'color_id');
    }

    public function Ram(){
        return $this -> belongsTo(Ram::class, 'ram_id');
    }

    public function Storage(){
        return $this -> belongsTo(Storage::class, 'storage_id');
    }

    public function Product(){
        return $this -> belongsTo(Product::class, 'product_id');
    }
}
