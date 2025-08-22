<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\BlogCreateRequest;
use App\Http\Requests\Admin\BlogUpdateRequest;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blog = Blog::getAllBlog();
        return view('admin.blog.list', compact('blog'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.blog.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BlogCreateRequest $request)
    {
        try {
            $imagePath = [];

            // Lưu nhiều ảnh
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('uploads/blog', 'public');
                    $imagePath[] = $path;
                }
            }

            // Tạo dữ liệu sản phẩm chính
            $data = [
                'name'           => $request->name,
                'image'          => json_encode($imagePath),
                'content'        => $request->content,
                'status'         => $request->has('status') ? true : false,
            ];

            $blog = new Blog();
            $blog->createBlog($data);

            return redirect()->route('admin.blog.index')->with('success', 'Bài viết đã được thêm thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.blog.index')->with('error', 'Lỗi khi thêm bài viết: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $blog = Blog::editBlog($id);
        return view('admin.blog.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogUpdateRequest $request, string $id)
    {
        try {
            $blog = Blog::editBlog($id);

            // Xử lý ảnh
            $imagePath = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('uploads/product', 'public');
                    $imagePath[] = $path;
                }
            } else {
                $imagePath = json_decode($blog->image, true) ?? [];
            }

            // Tạo dữ liệu sản phẩm chính
            $data = [
                'name'           => $request->name,
                'image'          => json_encode($imagePath),
                'content'        => $request->content,
                'status'         => $request->has('status') ? true : false,
            ];

            
            if ($blog) {
                $blog = new Blog();
                $blog->updateBlog($id, $data);

                return redirect()->route('admin.blog.index')->with('success', 'Bài viết đã được cập nhật thành công!');
            } else {
                return redirect()->route('admin.blog.index')->with('error', 'Bài viết này không tồn tại ');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.blog.index')->with('error', 'Lỗi khi cập nhật bài viết: ' . $e->getMessage());
        }
    }

    public function detail($id)
    {
        $blog = Blog::findOrFail($id);

        return view('admin.blog.detail', compact('blog'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {

            $blog = Blog::editBlog($id);

            // Xóa ảnh sản phẩm khỏi thư mục nếu muốn (tuỳ chọn)
            $images = json_decode($blog->image, true);
            if ($images && is_array($images)) {
                foreach ($images as $imgPath) {
                    $fullPath = storage_path('app/public/' . $imgPath);
                    if (file_exists($fullPath)) {
                        unlink($fullPath); // Xóa file
                    }
                }
            }

            if ($blog) {
                $blog = new Blog();
                $blog->deleteBlog($id);

                return redirect()->route('admin.blog.index')->with('success', 'Bài viết đã được xóa thành công!');
            } else {
                return redirect()->route('admin.blog.index')->with('error', 'Bài viết này không tồn tại ');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.blog.index')->with('error', 'Lỗi khi xóa bài viết: ' . $e->getMessage());
        }
    }
}
