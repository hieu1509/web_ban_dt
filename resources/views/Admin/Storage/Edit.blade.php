@extends('Layout.LayoutAdmin.Master')
@section('content')
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center mt-5">
                    <h5 class="card-title mb-0">Sửa storage mới</h5>
                    <a href="{{ route('admin.storage.index') }}" class="btn btn-success ml-auto">List storage</a>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12 ">
                            <form action="{{ route('admin.storage.update', $storage->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Storage</label>
                                            <input type="text" id="name" class="form-control @error('name') is-invalid @enderror" 
                                                   name="name" value="{{ $storage -> name }}">
                                            @error('name')
                                                <p class="text-danger">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="slug" class="form-label">Slug</label>
                                                <input type="text" id="slug" class="form-control @error('slug') is-invalid @enderror" 
                                                       name="slug" value="{{ $storage -> slug }}" readonly>
                                                @error('slug')
                                                    <p class="text-danger">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary justify-content-center">Sửa</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("name").addEventListener("input", function () {
        let nameValue = this.value.trim().toLowerCase();
    
        // Thay đổi thành slug
        let slug = nameValue
            .normalize("NFD").replace(/[\u0300-\u036f]/g, "") // Loại bỏ dấu tiếng Việt
            .replace(/đ/g, "d").replace(/Đ/g, "D") // Chuyển đổi đ -> d
            .replace(/\s+/g, "-") // Thay khoảng trắng thành dấu "-"
            .replace(/[^a-z0-9-]/g, "") // Xóa ký tự đặc biệt
            .replace(/-+/g, "-") // Xóa dấu "-" trùng nhau
            .replace(/^-+|-+$/g, ""); // Xóa dấu "-" ở đầu và cuối
    
        // Gán slug vào input slug
        document.getElementById("slug").value = slug;
    });
    </script>

@endsection