<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\RamCreateRequest;
use App\Http\Requests\Admin\RamUpdateRequest;
use App\Models\Ram;
use Illuminate\Http\Request;

class RamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ram = Ram::getAllRam();
        return view('Admin.Ram.List', compact('ram'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.Ram.Add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RamCreateRequest $request)
    {
        try{
            $data=[
                'name' => $request -> name,
                'slug' => $request -> slug
            ];
            $ram = new Ram();
            $ram -> createRam($data);
            return redirect() -> route('admin.variant.index') -> with('success_ram', 'Ram đã được thêm thành công!');
        } catch(\Exception $e){
             return redirect() -> route('admin.variant.index') -> with('error_ram', 'Lỗi khi thêm Màu: ' . $e->getMessage());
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
        $ram = Ram::editRam($id);
        return view('Admin.Ram.Edit', compact('ram'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RamUpdateRequest $request, string $id)
    {
        try{
            $data=[
                'name' => $request -> name,
                'slug' => $request -> slug
            ];
            $ram = Ram::editRam($id);
            if($ram){
                $ram = new Ram();
                $ram -> updateRam($id, $data);
                return redirect() -> route('admin.variant.index') -> with('success_ram', 'Ram đã được sửa thành công!');
            }else{
                return redirect() -> route('admin.variant.index') -> with('error_ram', 'Không tìm thấy ram này ');
            }
            
        } catch(\Exception $e){
             return redirect() -> route('admin.variant.index') -> with('error_ram', 'Lỗi khi sửa ram: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $ram = Ram::editRam($id);
            if($ram){
                $ram = new Ram();
                $ram -> deleteRam($id);
                return redirect() -> route('admin.variant.index') -> with('success_ram', 'Ram đã được xóa thành công!');
            }else{
                return redirect() -> route('admin.variant.index') -> with('error_ram', 'Không tìm thấy ram này ');
            }
            
        } catch(\Exception $e){
             return redirect() -> route('admin.variant.index') -> with('error_ram', 'Lỗi khi xóa ram: ' . $e->getMessage());
        }
    }
}
