@extends('Layout.LayoutAdmin.Master')
@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header mt-5">
                <h5 class="card-title mb-0">Thêm bài viết mới</h5>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12 ">
                        <form action="{{ route('admin.blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Tên bài viết</label>
                                        <input type="text" id="name" class="form-control @error('name') is-invalid @enderror"
                                            name="name" value="{{ $blog->name }}">
                                        @error('name')
                                        <p class=" text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="images" class="form-label">Hình ảnh sản phẩm</label>
                                        <input type="file" name="images[]" multiple
                                            class="form-control @error('images') is-invalid @enderror">
                                        <div class="mt-2">
                                            @php
                                            $images = json_decode($blog->image, true);
                                            @endphp
                                            @if ($images)
                                            @foreach ($images as $img)
                                            <img src="{{ asset('storage/' . $img) }}" width="50" class="me-1 mb-1">
                                            @endforeach
                                            @endif
                                        </div>
                                        @error('images')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="content" class="form-label">Nội dung bài viết</label>
                                        <textarea name="content" id="content" rows="5" class="form-control">{{ old('content', $blog->content) }}</textarea>
                                    </div>

                                </div>
                            </div>

                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="status" {{ $blog->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckChecked">Trạng thái</label>
                            </div>

                            <button type="submit" class="btn btn-primary justify-content-center">Cập nhật</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById("name").addEventListener("input", function() {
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