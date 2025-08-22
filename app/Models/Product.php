<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table = 'products';
    protected $fillable = ['category_id', 'name', 'price', 'image', 'slug', 'is_hot', 'status', 'short_descrip', 'long_descrip'];

    public function Category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function productDetail()
    {
        return $this->hasMany(ProductDetail::class);
    }

        public function commentPro()
    {
        return $this->hasMany(Comment::class);
    }

    // public static function getAllProduct(){
    //     return self::all();
    // }

    public static function getAllProduct($perPage = 10)
    {
        return self::orderBy('id', 'asc')->paginate($perPage);
    }

    public function createProduct($data)
    {
        $this->fill($data);
        $this->save();
        return $this;
    }

    public static function editProduct($id)
    {
        return self::findOrFail($id);
    }

    public function updateProduct($id, $data)
    {
        $product = self::findOrFail($id);
        return $product->update($data);
    }

    public function deleteProduct($id)
    {
        $product = self::findOrFail($id);
        return $product->delete();
    }
}
