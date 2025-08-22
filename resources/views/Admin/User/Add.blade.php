@extends('Layout.LayoutAdmin.Master')
@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header mt-5">
                <h5 class="card-title mb-0">Thêm người dùng mới</h5>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12 ">
                        <form action="{{ route('admin.user.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Tên người dùng</label>
                                        <input type="text" id="username" class="form-control @error('username') is-invalid @enderror"
                                            name="username" value="{{ old('username') }}" placeholder="Nhập tên người dùng ">
                                        @error('username')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" class="form-label">Địa chỉ</label>
                                        <input type="text" id="address" class="form-control @error('address') is-invalid @enderror"
                                            name="address" value="{{ old('address') }}" placeholder="Nhập địa chỉ ">
                                        @error('address')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="text" id="email" class="form-control @error('email') is-invalid @enderror"
                                            name="email" value="{{ old('email') }}" placeholder="Nhập email ">
                                        @error('email')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Phone</label>
                                        <input type="text" id="phone" class="form-control @error('phone') is-invalid @enderror"
                                            name="phone" value="{{ old('phone') }}" placeholder="Nhập phone ">
                                        @error('phone')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" id="name" class="form-control @error('password') is-invalid @enderror"
                                            name="password" value="{{ old('password') }}" placeholder="Nhập mật khẩu ">
                                        @error('password')
                                        <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                </div>
                            </div>

                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="role" checked>
                                <span id="role-label" class="ms-2 fw-bold text-primary">Admin</span>
                            </div>

                            <button type="submit" class="btn btn-primary justify-content-center mb-5">Thêm</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // document.getElementById("name").addEventListener("input", function() {
    //     let nameValue = this.value.trim().toLowerCase();

    //     // Thay đổi thành slug
    //     let slug = nameValue
    //         .normalize("NFD").replace(/[\u0300-\u036f]/g, "") // Loại bỏ dấu tiếng Việt
    //         .replace(/đ/g, "d").replace(/Đ/g, "D") // Chuyển đổi đ -> d
    //         .replace(/\s+/g, "-") // Thay khoảng trắng thành dấu "-"
    //         .replace(/[^a-z0-9-]/g, "") // Xóa ký tự đặc biệt
    //         .replace(/-+/g, "-") // Xóa dấu "-" trùng nhau
    //         .replace(/^-+|-+$/g, ""); // Xóa dấu "-" ở đầu và cuối

    //     // Gán slug vào input slug
    //     document.getElementById("slug").value = slug;
    // });

    const switchInput = document.getElementById('flexSwitchCheckChecked');
    const roleLabel = document.getElementById('role-label');

    function updateRoleLabel() {
        if (switchInput.checked) {
            roleLabel.textContent = 'Admin';
            roleLabel.classList.remove('text-secondary');
            roleLabel.classList.add('text-primary');
        } else {
            roleLabel.textContent = 'User';
            roleLabel.classList.remove('text-primary');
            roleLabel.classList.add('text-secondary');
        }
    }

    // Khởi tạo nội dung ban đầu
    updateRoleLabel();

    // Gắn sự kiện thay đổi
    switchInput.addEventListener('change', updateRoleLabel);
</script>

@endsection