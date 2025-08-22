<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $table = 'categorys';
    protected $fillable = ['name','slug','status'];

    public static function GetAllCategory(){
        return self::all();
    }

    public function CreateCategory($data){
        $this -> fill($data);
        $this -> save();
        return $this;
    }

    public static function EditCategory($id){
        return self::findOrFail($id);
    }

    public function UpdateCategory($id, $data){
        $category = self::findOrFail($id);
        return $category -> update($data);
    }

    public function DeleteCategory($id){
        $category = self::findOrFail($id);
        return $category->delete();
    }
}
