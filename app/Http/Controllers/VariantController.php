<?php

namespace App\Http\Controllers;

use App\Models\Color;
use App\Models\Ram;
use App\Models\Storage;
use Illuminate\Http\Request;

class VariantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $color = Color::getAllColor();
        $ram = Ram::getAllRam();
        $storage = Storage::getAllStorage();
        if (auth()->check() && auth()->user()->role == 1) {
            return view('admin.variant', compact('color', 'ram', 'storage'));
        }
        return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
    }

    public function indexHome()
    {
        if (auth()->check() && auth()->user()->role == 1) {
            return view('admin.home');
        }

        // Không phải admin thì redirect về trang chủ hoặc báo lỗi
        return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
