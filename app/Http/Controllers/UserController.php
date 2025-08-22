<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\UserCreateRequest;
use App\Http\Requests\Admin\UserUpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Collection;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::getAllUser();
        $userAdmin = User::getAllUser() -> where('role', 1);
        $userUser = User::getAllUser() -> where('role', 0);
        $userDelete = User::onlyTrashed()->get();
        // dd($userDelete);
        return view('admin.user.list', compact('user', 'userAdmin', 'userUser', 'userDelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserCreateRequest $request)
    {
        try {
            $data = [
                'username' => $request->username,
                'role' => $request->has('role') ? true : false,
                'address' => $request->address,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => $request->password,
            ];
            $user = new User();
            $user->createUser($data);
            return redirect()->route('admin.user.index')->with('success', 'Người dùng đã được thêm thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.user.index')->with('error', 'Lỗi khi thêm người dùng: ' . $e->getMessage());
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
        $user = User::editUser($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request, string $id)
    {
        try {
            $data = [
                'username' => $request->username,
                'role' => $request->has('role') ? true : false,
                'address' => $request->address,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => $request->password,
            ];

            $user = User::editUser($id);

            // ✅ Nếu có nhập mật khẩu mới → mã hóa
            if ($request->filled('password')) {
                $data['password'] = \Hash::make($request->password);
            } else {
                $data['password'] = $user->password; // giữ nguyên mật khẩu cũ
            }
            if ($user) {
                $user = new User();
                $user->updateUser($id, $data);
                return redirect()->route('admin.user.index')->with('success', 'Người dùng đã được cập nhật thành công!');
            } else {
                return redirect()->route('admin.user.index')->with('error', 'không tìm thấy người dùng ');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.user.index')->with('error', 'Lỗi khi cập nhật người dùng: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $user = User::editUser($id);
            if ($user) {
                $user = new User();
                $user->deleteUser($id);
                return redirect()->route('admin.user.index')->with('success', 'Người dùng đã được xóa thành công!');
            } else {
                return redirect()->route('admin.user.index')->with('error', 'không tìm thấy người dùng ');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.user.index')->with('error', 'Lỗi khi xóa người dùng: ' . $e->getMessage());
        }
    }

    public function refund(string $id)
    {
        try {
            $user = User::withTrashed() -> find($id); // Lấy cả user đã bị soft delete
            if ($user) {
                $user->restore(); // Laravel tự set deleted_at = null
                return redirect()->route('admin.user.index')->with('success', 'Người dùng đã được khôi phục thành công!');
            } else {
                return redirect()->route('admin.user.index')->with('error', 'không tìm thấy người dùng ');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.user.index')->with('error', 'Lỗi khi khôi phục người dùng: ' . $e->getMessage());
        }
    }
}
