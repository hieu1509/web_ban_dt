<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\ColorCreateRequest;
use App\Http\Requests\Admin\ColorUpdateRequest;
use App\Models\Color;
use Exception;
use Illuminate\Http\Request;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;

class ColorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $color = Color::getAllColor();
        return view('Admin.Color.List', compact('color'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.Color.Add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ColorCreateRequest $request)
    {
        try{
            $data=[
                'name' => $request -> name,
                'color_code' => $request -> color_code,
                'slug' => $request -> slug
            ];
            $color = new Color();
            $color -> createColor($data);
            return redirect()->route('admin.variant.index')->with('success_color', 'Màu đã được thêm thành công!');
        } catch(\Exception $e){
            return redirect()->route('admin.variant.index')->with('error_color', 'Lỗi khi thêm Màu: ' . $e->getMessage());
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
        $color = Color::editColor($id);
        return view('Admin.Color.Edit', compact('color'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ColorUpdateRequest $request, string $id)
    {
        try{
            $data=[
                'name' => $request -> name,
                'color_code' => $request -> color_code,
                'slug' => $request -> slug
            ];
            $color = Color::editColor($id);
            if($color){
                $color = new Color();
                $color -> updateColor($id, $data);
                return redirect()->route('admin.variant.index')->with('success_color', 'Màu đã được sửa thành công!');
            }else{
                return redirect()->route('admin.variant.index')->with('error_color', 'Không tìm thấy màu này');
            }
        } catch(\Exception $e){
            return redirect()->route('admin.variant.index')->with('error_color', 'Lỗi khi sửa màu: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $color = Color::editColor($id);
            if($color){
                $color = new Color();
                $color -> deleteColor($id);
                return redirect()->route('admin.variant.index')->with('success_color', 'Màu đã được xóa thành công!');
            }else{
                return redirect()->route('admin.variant.index')->with('error_color', 'Không tìm thấy màu này');
            }
        } catch(\Exception $e){
            return redirect()->route('admin.variant.index')->with('error_color', 'Lỗi khi xóa màu: ' . $e->getMessage());
        }
    }
}
