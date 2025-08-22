<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ram extends Model
{
    use HasFactory;
    protected $table = 'ram';
    protected $fillable = ['name', 'slug'];

    public static function getAllRam(){
        return self::all();
    }

    public function createRam($data){
        $this -> fill($data);
        $this -> save();
        return $this;
    }

    public static function editRam($id){
        return self::findOrFail($id);
    }

    public function updateRam($id, $data){
        $ram = self::findOrFail($id);
        return $ram->update($data);
    }

    public function deleteRam($id){{
        $ram = self::findOrFail($id);
        return $ram -> delete();
    }}
}
