<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\StorageCreateRequest;
use App\Http\Requests\Admin\StorageUpdateRequest;
use App\Models\Storage;
use Illuminate\Http\Request;

class StorageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $storage = Storage::getAllStorage();
        return view('admin.storage.list', compact('storage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.storage.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorageCreateRequest $request)
    {
        try{
            $data=[
                'name' => $request -> name,
                'slug' => $request -> slug
            ];
            $storage = new Storage();
            $storage -> createStorage($data);
            return redirect() -> route('admin.variant.index') -> with('success_storage', 'Dung lượng đã được thêm thành công!');
        } catch(\Exception $e){
            return redirect() -> route('admin.variant.index') -> with('error_storage', 'Lỗi khi thêm dung lượng: ' . $e->getMessage());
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
         $storage = Storage::editStorage($id);
        return view('Admin.Storage.Edit', compact('storage'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StorageUpdateRequest $request, string $id)
    {
        try{
            $data=[
                'name' => $request -> name,
                'slug' => $request -> slug
            ];
            $storage = Storage::editStorage($id);
            if($storage){
                $storage = new Storage();
                $storage -> updateStorage($id, $data);
                return redirect() -> route('admin.variant.index') -> with('success_storage', 'Dung lượng đã được sửa thành công!');
            }else{
                return redirect() -> route('admin.variant.index') -> with('error_storage', 'Không tìm thấy dung lượng này');
            }
            
        } catch(\Exception $e){
            return redirect() -> route('admin.variant.index') -> with('error_storage', 'Lỗi khi sửa dung lượng: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $storage = Storage::editStorage($id);
            if($storage){
                $storage = new Storage();
                $storage -> deleteStorage($id);
                return redirect() -> route('admin.variant.index') -> with('success_storage', 'Dung lượng đã được xóa thành công!');
            }else{
                return redirect() -> route('admin.variant.index') -> with('error_storage', 'Không tìm thấy dung lượng này');
            }
            
        } catch(\Exception $e){
            return redirect() -> route('admin.variant.index') -> with('error_storage', 'Lỗi khi xóa dung lượng: ' . $e->getMessage());
        }
    }
}
