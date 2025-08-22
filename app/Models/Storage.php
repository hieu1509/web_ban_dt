<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Storage extends Model
{
    use HasFactory;
    protected $table = 'storage';
    protected $fillable = ['name', 'slug'];

    public static function getAllStorage(){
        return self::all();
    }

    public function createStorage($data){
        $this -> fill($data);
        $this -> save();
        return $this;
    }

    public static function editStorage($id){
        return self::findOrFail($id);
    }

    public function updateStorage($id, $data){
        $storage = self::findOrFail($id);
        return $storage -> update($data);
    }

    public function deleteStorage($id){
        $storage = self::findOrFail($id);
        return $storage -> delete();
    }
}
