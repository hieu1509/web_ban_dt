@extends('Layout.LayoutAdmin.Master')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center mt-5">
                <h5 class="card-title mb-0">Thêm sản phẩm</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <!-- Cột bên trái -->
                        <div class="col-md-6">
                            <!-- Tên sản phẩm -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Tên sản phẩm</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Nhập tên sản phẩm">
                                @error('name')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Slug -->
                            <div class="mb-3">
                                <label for="slug" class="form-label">Slug</label>
                                <input type="text" id="slug" name="slug" readonly
                                    value="{{ old('slug', $product->slug) }}"
                                    class="form-control @error('slug') is-invalid @enderror"
                                    placeholder="Slug sẽ được tạo tự động">
                                @error('slug')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>


                            <!-- Giá -->
                            <div class="mb-3">
                                <label for="price" class="form-label">Giá</label>
                                <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}"
                                    class="form-control @error('price') is-invalid @enderror"
                                    placeholder="Nhập giá sản phẩm">
                                @error('price')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Cột bên phải -->
                        <div class="col-md-6">


                            <!-- Danh mục -->
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Danh mục</label>
                                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">-- Chọn danh mục --</option>
                                    @foreach($category as $cat)
                                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Sản phẩm hot -->
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_hot" name="is_hot" {{ $product->is_hot ? 'checked' : '' }} onchange="updateRoleLabel()">
                                    <span id="role-label" class="ms-2 fw-bold text-primary">Sản phẩm hot</span>
                                </div>
                            </div>

                            <!-- Trạng thái -->
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="status" {{ $product->status ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexSwitchCheckChecked">Trạng thái</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Biến thể sản phẩm --}}
                    <div id="variants-container">
                        @foreach($product->productDetail as $index => $detail)
                        <div class="variant-group border rounded p-3 mb-4">
                            <h6 class="fw-bold mb-3">Biến thể</h6>
                            <div class="row">
                                <!-- Màu sắc -->
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Màu sắc</label>
                                    <select name="variants[{{ $index }}][color_id]" class="form-select">
                                        <option value="">-- Chọn màu --</option>
                                        @foreach($color as $c)
                                        <option value="{{ $c->id }}" {{ $detail->color_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('variants.0.color_id')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- RAM -->
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">RAM</label>
                                    <select name="variants[{{ $index }}][ram_id]" class="form-select">
                                        <option value="">-- Chọn RAM --</option>
                                        @foreach($ram as $r)
                                        <option value="{{ $r->id }}" {{ $detail->ram_id == $r->id ? 'selected' : '' }}>{{ $r->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('variants.0.ram_id')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Dung lượng -->
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Dung lượng</label>
                                    <select name="variants[{{ $index }}][storage_id]" class="form-select">
                                        <option value="">-- Chọn dung lượng --</option>
                                        @foreach($storage as $s)
                                        <option value="{{ $s->id }}" {{ $detail->storage_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('variants.0.storage_id')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Số lượng -->
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Số lượng</label>
                                    <input type="number" name="variants[{{ $index }}][quantity]" class="form-control" value="{{ $detail->quantity ?? 0 }}" min="0">
                                    @error('variants.0.quantity')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>



                    <!-- Nút thêm biến thể -->
                    <div class="mb-4">
                        <button type="button" class="btn btn-outline-primary" onclick="addVariant()">+ Thêm biến thể</button>
                    </div>



                    {{-- Hình ảnh và mô tả --}}
                    <div class="col-md-12">
                        <!-- Hình ảnh     -->
                        <div class="mb-3">
                            <label for="images" class="form-label">Hình ảnh sản phẩm</label>
                            <input type="file" name="images[]" multiple
                                class="form-control @error('images') is-invalid @enderror">
                            <div class="mt-2">
                                @php
                                $images = json_decode($product->image, true);
                                @endphp
                                @if ($images)
                                @foreach ($images as $img)
                                <img src="{{ asset('storage/' . $img) }}" width="50" class="me-1 mb-1">
                                @endforeach
                                @endif
                            </div>
                            {{-- Hiển thị lỗi tổng quát --}}
                            @error('images')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror

                            {{-- Lỗi từng ảnh nếu có --}}
                            @foreach($errors->get('images.*') as $messages)
                            @foreach($messages as $message)
                            <p class="text-danger">{{ $message }}</p>
                            @endforeach
                            @endforeach
                        </div>
                        <!-- Mô tả ngắn -->
                        <div class="mb-3">
                            <label for="short_descrip" class="form-label">Mô tả ngắn</label>
                            <textarea name="short_descrip" id="short_descrip" rows="2"
                                class="form-control">{{ old('short_descrip', $product->short_descrip) }}</textarea>
                            @error('short_descrip')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Mô tả chi tiết -->
                        <div class="mb-3">
                            <label for="long_descrip" class="form-label">Mô tả chi tiết</label>
                            <textarea name="long_descrip" id="long_descrip" rows="5"
                                class="form-control">{{ old('long_descrip', $product->long_descrip) }}</textarea>
                            @error('long_descrip')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary mb-5">Cập nhật</button>
                    </div>
            </div>
            </form>
        </div>
    </div>
</div>
</div>

{{-- Script tạo slug từ tên --}}
<script>
    document.getElementById("name").addEventListener("input", function() {
        let nameValue = this.value.trim().toLowerCase();

        let slug = nameValue
            .normalize("NFD").replace(/[\u0300-\u036f]/g, "")
            .replace(/đ/g, "d").replace(/Đ/g, "D")
            .replace(/\s+/g, "-")
            .replace(/[^a-z0-9-]/g, "")
            .replace(/-+/g, "-")
            .replace(/^-+|-+$/g, "");

        document.getElementById("slug").value = slug;
    });

    const switchInput = document.getElementById('is_hot');
    const roleLabel = document.getElementById('role-label');

    function updateRoleLabel() {
        if (switchInput.checked) {
            roleLabel.textContent = 'Sản phẩm hot';
            roleLabel.classList.remove('text-secondary');
            roleLabel.classList.add('text-primary');
        } else {
            roleLabel.textContent = 'Sản phẩm không hot';
            roleLabel.classList.remove('text-primary');
            roleLabel.classList.add('text-secondary');
        }
    }

    // Gọi hàm khi trang load để đồng bộ label với trạng thái checkbox
    document.addEventListener('DOMContentLoaded', updateRoleLabel);

    // Gọi khi trang vừa load để đồng bộ label ban đầu (nếu bạn không hardcode sẵn)
    document.addEventListener('DOMContentLoaded', updateRoleLabel);

    function addVariant() {
        const container = document.getElementById('variants-container');
        const variantGroups = container.querySelectorAll('.variant-group');
        const variantIndex = variantGroups.length;

        const firstGroup = variantGroups[0];
        const clone = firstGroup.cloneNode(true);

        // Clear values & update name attributes
        clone.querySelectorAll('select').forEach(select => {
            select.value = '';

            let name = select.getAttribute('name');
            name = name.replace(/\[\d+\]/, `[${variantIndex}]`);
            select.setAttribute('name', name);
        });

        container.appendChild(clone);
    }
</script>
@endsection