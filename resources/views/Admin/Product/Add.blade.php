@extends('Layout.LayoutAdmin.Master')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center mt-5">
                <h5 class="card-title mb-0">Thêm sản phẩm</h5>
                @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif
            </div>
            <div class="card-body">
                <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <!-- Cột bên trái -->
                        <div class="col-md-6">
                            <!-- Tên sản phẩm -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Tên sản phẩm</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Nhập tên sản phẩm">
                                @error('name')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="slug" class="form-label">Slug</label>
                                <input type="text" id="slug" name="slug" readonly
                                    value="{{ old('slug') }}"
                                    class="form-control @error('slug') is-invalid @enderror"
                                    placeholder="Slug sẽ được tạo tự động">
                                @error('slug')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Giá -->
                            <div class="mb-3">
                                <label for="price" class="form-label">Giá</label>
                                <input type="number" id="price" name="price" value="{{ old('price') }}"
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
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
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
                                    <input class="form-check-input" type="checkbox" id="is_hot" name="is_hot" checked onchange="updateRoleLabel()">
                                    <span id="role-label" class="ms-2 fw-bold text-primary">Sản phẩm hot</span>
                                </div>
                            </div>

                            <!-- Trạng thái -->
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="status" checked>
                                    <label class="form-check-label" for="flexSwitchCheckChecked">Trạng thái</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="variants-container">
                        <div class="variant-group card mb-4">
                            <div class="card-header bg-light fw-bold">
                                Biến thể sản phẩm
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <!-- Màu sắc -->
                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Màu sắc</label>
                                        <select name="variants[0][color_id]" class="form-select">
                                            <option value="">-- Chọn màu --</option>
                                            @foreach($color as $c)
                                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('variants.0.color_id')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- RAM -->
                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">RAM</label>
                                        <select name="variants[0][ram_id]" class="form-select">
                                            <option value="">-- Chọn RAM --</option>
                                            @foreach($ram as $r)
                                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('variants.0.ram_id')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Dung lượng -->
                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Dung lượng</label>
                                        <select name="variants[0][storage_id]" class="form-select">
                                            <option value="">-- Chọn dung lượng --</option>
                                            @foreach($storage as $s)
                                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('variants.0.storage_id')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Số lượng -->
                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Số lượng</label>
                                        <input type="number" name="variants[0][quantity]" class="form-control" min="0" placeholder="Nhập số lượng">
                                        @error('variants.0.quantity')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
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
                            <input type="file" name="images[]" multiple class="form-control @error('images') is-invalid @enderror">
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
                            <textarea name="short_descrip" id="short_descrip" rows="2" class="form-control">{{ old('short_descrip') }}</textarea>
                            @error('short_descrip')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <!-- Mô tả chi tiết -->
                        <div class="mb-3">
                            <label for="long_descrip" class="form-label">Mô tả chi tiết</label>
                            <textarea name="long_descrip" id="long_descrip" rows="5" class="form-control">{{ old('long_descrip') }}</textarea>
                            @error('long_descrip')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary mb-5">Thêm</button>
                    </div>
                </form>
            </div>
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

    let variantIndex = 1;

    function addVariant() {
        const container = document.getElementById('variants-container');
        const firstGroup = container.querySelector('.variant-group');
        const clone = firstGroup.cloneNode(true);

        // Xóa dữ liệu trong clone và cập nhật name index
        clone.querySelectorAll('select, input').forEach(input => {
            input.value = '';
            let name = input.getAttribute('name');
            name = name.replace(/\[\d+\]/, `[${variantIndex}]`);
            input.setAttribute('name', name);
        });

        container.appendChild(clone);
        variantIndex++;
    }
</script>
@endsection