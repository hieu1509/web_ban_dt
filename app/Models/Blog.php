<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    protected $table = 'blogs';
    protected $fillable = ['name', 'image', 'content', 'status'];

    public static function getAllBlog()
    {
        return self::all();
    }

    public static function getAllBlogUser($perPage = 4, $status = null)
    {
        $query = self::orderBy('id', 'asc');

        if (!is_null($status)) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage);
    }

    public function createBlog($data)
    {
        $this->fill($data);
        $this->save();
        return $this;
    }

    public static function editBlog($id)
    {
        return self::findOrFail($id);
    }

    public function updateBlog($id, $data)
    {
        $blog = self::findOrFail($id);
        return $blog->update($data);
    }

    public function deleteBlog($id)
    {
        $blog = self::findOrFail($id);
        return $blog->delete();
    }
}
