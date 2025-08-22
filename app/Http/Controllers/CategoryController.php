<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\CateCreateRequest;
use App\Http\Requests\Admin\CateUpdateRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category = Category::GetAllCategory();
        return view('Admin.Category.List', compact('category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CateCreateRequest $request)
    {
        try {
            $data = [
                'name' => $request->name,
                'slug' => $request->slug,
                'status' => $request->has('status') ? true : false,
            ];

            $category = new Category();
            $category -> CreateCategory($data);

            return redirect()->route('admin.category.index')->with('success', 'Danh mục đã được thêm thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.category.index')->with('error', 'Lỗi khi thêm danh mục: ' . $e->getMessage());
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
        $category = Category::EditCategory($id);
        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CateUpdateRequest $request, string $id)
    {
        try {
            $data = [
                'name' => $request->name,
                'slug' => $request->slug,
                'status' => $request->has('status') ? true : false,
            ];
            $category = Category::EditCategory($id);
            if ($category) {
                $category = new Category();
                $category->UpdateCategory($id, $data);
                return redirect()->route('admin.category.index')->with('success', 'Danh mục đã được cập nhật thành công!');
            } else {
                return redirect()->route('admin.category.index')->with('error', 'Không tìm thấy danh mục ');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.category.index')->with('error', 'Lỗi khi sửa danh mục: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $category = Category::EditCategory($id);
            if ($category) {
                $category = new Category();
                $category->DeleteCategory($id);
                return redirect()->route('admin.category.index')->with('success', 'Danh mục đã được xóa thành công!');
            } else {
                return redirect()->route('admin.category.index')->with('error', 'Không tìm thấy danh mục ');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.category.index')->with('error', 'Lỗi khi xóa danh mục: ' . $e->getMessage());
        }
    }
}
