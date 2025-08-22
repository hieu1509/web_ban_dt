<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    use HasFactory;

    protected $table = 'color';
    protected $fillable = ['name', 'color_code', 'slug'];

    public static function getAllColor(){
        return self::all();
    }

    public function createColor($data){
        $this -> fill($data);
        $this -> save();
        return $this;
    }

    public static function editColor($id){
        return self::findOrFail($id);
    }

    public function updateColor($id, $data){
        $color = self::findOrFail($id);
        return $color -> update($data);
    }

    public function deleteColor($id){
        $color = self::findOrFail($id);
        return $color -> delete();
    }
}
