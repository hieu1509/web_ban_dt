<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\ProCreateRequest;
use App\Http\Requests\Admin\ProUpdateRequest;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Ram;
use App\Models\Storage;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::getAllProduct();
        return view('admin.product.list', compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = Category::all();
        $color = Color::all();
        $ram = Ram::all();
        $storage = Storage::all();
        return view('Admin.Product.Add', compact('category', 'color', 'ram', 'storage'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProCreateRequest $request)
    {
        try {
            $imagePath = [];

            // Lưu ảnh
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('uploads/product', 'public');
                    $imagePath[] = $path;
                }
            }

            // Tạo dữ liệu sản phẩm chính
            $data = [
                'name'           => $request->name,
                'price'          => $request->price,
                'image'          => json_encode($imagePath),
                'slug'           => $request->slug,
                'is_hot'         => $request->has('is_hot') ? true : false,
                'short_descrip'  => $request->short_descrip,
                'long_descrip'   => $request->long_descrip,
                'category_id'    => $request->category_id,
                'status'         => $request->has('status') ? true : false,
            ];

            $product = new Product();
            $product->createProduct($data);

            $variants = $request->input('variants', []);

            foreach ($variants as $index => $variant) {
                // Kiểm tra biến thể trùng
                $exists = \App\Models\ProductDetail::whereHas('Product', function ($query) use ($request) {
                    $query->where('slug', $request->slug);
                })
                    ->where('color_id', $variant['color_id'])
                    ->where('ram_id', $variant['ram_id'])
                    ->where('storage_id', $variant['storage_id'])
                    ->first();

                if ($exists) {
                    return redirect()->back()->withInput()->with('error', "Biến thể tại dòng thứ " . ($index + 1) . " đã tồn tại!");
                }

                // Lưu biến thể
                $product->productDetail()->create([
                    'color_id'   => $variant['color_id'],
                    'ram_id'     => $variant['ram_id'],
                    'storage_id' => $variant['storage_id'],
                    'quantity' => $variant['quantity'],
                ]);
            }

            return redirect()->route('admin.product.index')->with('success', 'Sản phẩm và các biến thể đã được thêm thành công!');
        } catch (\Exception $e) {
            \Log::error('Lỗi khi thêm sản phẩm: ' . $e->getMessage());
            return redirect()->route('admin.product.index')->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage());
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
        $product = Product::editProduct($id);
        $category = Category::all();
        $color = Color::all();
        $ram = Ram::all();
        $storage = Storage::all();
        return view('admin.product.edit', compact('product', 'category', 'color', 'ram', 'storage'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProUpdateRequest $request, string $id)
    {
        try {
            $product = Product::editProduct($id);

            if (!$product) {
                return redirect()->route('admin.product.index')->with('error', 'Không tìm thấy sản phẩm cần cập nhật!');
            }

            // Xử lý ảnh
            $imagePath = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('uploads/product', 'public');
                    $imagePath[] = $path;
                }
            } else {
                $imagePath = json_decode($product->image, true) ?? [];
            }

            // Cập nhật dữ liệu sản phẩm
            $data = [
                'name' => $request->name,
                'price' => $request->price,
                'image' => json_encode($imagePath),
                'slug' => $request->slug,
                'is_hot' => $request->has('is_hot'),
                'short_descrip' => $request->short_descrip,
                'long_descrip' => $request->long_descrip,
                'category_id' => $request->category_id,
                'status' => $request->has('status'),
            ];

            $model = new Product();
            $model->updateProduct($id, $data);

            // Lấy lại sản phẩm sau khi cập nhật
            $product = Product::with('productDetail')->findOrFail($id);
            $existingVariants = $product->productDetail;
            $variants = $request->input('variants', []);

            foreach ($variants as $index => $variant) {
                // Kiểm tra bị trùng trong form (ở dòng trước)
                for ($i = 0; $i < $index; $i++) {
                    if (
                        $variants[$i]['color_id'] == $variant['color_id'] &&
                        $variants[$i]['ram_id'] == $variant['ram_id'] &&
                        $variants[$i]['storage_id'] == $variant['storage_id']
                    ) {
                        return redirect()->back()->withInput()->with('error', "Biến thể tại dòng thứ " . ($index + 1) . " bị trùng trong form.");
                    }
                }

                // Tìm xem biến thể đã tồn tại trong DB chưa
                $existingVariant = $existingVariants->first(function ($item) use ($variant) {
                    return $item->color_id == $variant['color_id']
                        && $item->ram_id == $variant['ram_id']
                        && $item->storage_id == $variant['storage_id'];
                });

                if ($existingVariant) {
                    // Nếu quantity thay đổi => cập nhật
                    if ($existingVariant->quantity != $variant['quantity']) {
                        $existingVariant->update([
                            'quantity' => $variant['quantity'],
                        ]);
                    }
                } else {
                    // Nếu chưa có => tạo mới
                    $product->productDetail()->create([
                        'color_id' => $variant['color_id'],
                        'ram_id' => $variant['ram_id'],
                        'storage_id' => $variant['storage_id'],
                        'quantity' => $variant['quantity'],
                    ]);
                }
            }

            return redirect()->route('admin.product.index')->with('success', 'Sản phẩm đã được cập nhật thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.product.index')->with('error', 'Lỗi khi cập nhật sản phẩm: ' . $e->getMessage());
        }
    }

    public function detail($slug)
    {
        // Tìm sản phẩm theo ID (hoặc bạn có thể dùng slug)
        $product = Product::with(['category', 'productDetail.color', 'productDetail.ram', 'productDetail.storage'])->where('slug', $slug)->firstOrFail();

        return view('admin.product.detail', compact('product'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            // Tìm sản phẩm theo ID
            $product = \App\Models\Product::findOrFail($id);

            // Xóa các biến thể liên quan (nếu có)
            $product->productDetail()->delete();

            // Xóa ảnh sản phẩm khỏi thư mục nếu muốn (tuỳ chọn)
            $images = json_decode($product->image, true);
            if ($images && is_array($images)) {
                foreach ($images as $imgPath) {
                    $fullPath = storage_path('app/public/' . $imgPath);
                    if (file_exists($fullPath)) {
                        unlink($fullPath); // Xóa file
                    }
                }
            }

            // Xóa sản phẩm
            $product->delete();

            return redirect()->route('admin.product.index')->with('success', 'Đã xóa sản phẩm thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.product.index')->with('error', 'Lỗi khi xóa sản phẩm: ' . $e->getMessage());
        }
    }
}
