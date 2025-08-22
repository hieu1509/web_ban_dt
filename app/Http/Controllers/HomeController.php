<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\UserUpdateRequest;
use App\Http\Requests\Auth\SignInRequest;
use App\Http\Requests\Auth\SingUpRequest;
use App\Models\Blog;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function index()
    {
        $productUser = Product::getAllProduct();
        $userAndroid = Product::getAllProduct()->where('category_id', 1);
        $userIphone = Product::getAllProduct()->where('category_id', 2);
        $productHot = Product::getAllProduct()->where('is_hot', 1);
        $blogUser = Blog::getAllBlog();
        // dd($productUser);
        return view('User.Home', compact('productUser', 'userAndroid', 'userIphone', 'productHot', 'blogUser'));
    }

    // Sản phẩm
    public function detailProduct(string $id)
    {
        $detailProduct = Product::editProduct($id);

        // Kiểm tra nếu không tìm thấy sản phẩm
        if (!$detailProduct) {
            abort(404);
        }
        // Lấy sản phẩm liên quan (ví dụ: cùng category, trừ chính nó)
        $relatedProducts = Product::where('category_id', $detailProduct->category_id)
            ->where('id', '!=', $detailProduct->id)
            ->limit(5)
            ->get();

        return view('User.Product.ProductDetail', compact('detailProduct', 'relatedProducts'));
    }

    // Bài viết
    public function indexBlog()
    {
        $blog = Blog::getAllBlogUser(4, 1); // status = 1
        return view('User.Blog.Blog', compact('blog'));
    }

    public function detailBlog(string $id)
    {
        $detailBlog = Blog::editBlog($id);
        return view('User.Blog.BlogDetail', compact('detailBlog'));
    }

    // Liên hệ
    public function contactUs()
    {
        return view('User.ContactUs');
    }

    // Yêu thích
    public function wishList()
    {
        return view('User.WishList');
    }

    // Đăng nhập
    public function SignIn()
    {
        return view('User.Auth.SignIn');
    }

    public function login(SignInRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Nếu tài khoản đã bị soft delete
            if (!is_null($user->deleted_at)) {
                Auth::logout();
                return redirect()->back()->with('error', 'Tài khoản đã bị khóa.');
            }

            return redirect()->intended('/');
        }

        return redirect()->back()->with('error', 'Email hoặc mật khẩu không đúng.');
    }


    // Đăng ký
    public function SingUp()
    {
        return view('User.Auth.SingUp');
    }

    public function storeSingUp(SingUpRequest $request)
    {
        try {
            $data = [
                'username' => $request->username,
                'role' => $request->has('role') ? true : false,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ];
            $user = new User();
            $user->createUser($data);
            return redirect()->route('SignIn')->with('success', 'Người dùng đã được thêm thành công!');
        } catch (\Exception $e) {
            return redirect()->route('SingUp')->with('error', 'Lỗi khi thêm người dùng: ' . $e->getMessage());
        }
    }

    // Tài khoản của tôi
    public function MyAccount(string $id)
    {
        $userMyAccount = User::editUser($id);
        return view('User.Auth.MyAccount', compact('userMyAccount'));
    }

    public function updateMyAccount(UserUpdateRequest $request, string $id)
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
                return redirect()->route('MyAccount', ['id' => $id])->with('success', 'Người dùng đã được cập nhật thành công!');
            } else {
                return redirect()->route('MyAccount', ['id' => $id])->with('error', 'không tìm thấy người dùng ');
            }
        } catch (\Exception $e) {
            return redirect()->route('MyAccount', ['id' => $id])->with('error', 'Lỗi khi cập nhật người dùng: ' . $e->getMessage());
        }
    }


    // Đăng xuất
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/SignIn');
    }
}
