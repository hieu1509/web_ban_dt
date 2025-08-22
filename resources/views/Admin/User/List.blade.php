@extends('Layout.LayoutAdmin.Master')
@section('content')
<div class="row mt-5">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body mt-3">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <!-- <h5 class="card-title">Danh sách Admin</h5> -->
                    <a href="{{ route('admin.user.create') }}" class="btn btn-success">Thêm người dùng mới</a>
                    @if (session('success'))
                    <div class="alert alert-primary" id="success-alert">
                        {{ session('success') }}
                    </div>
                    @endif
                    @if (session('error'))
                    <div class="alert alert-danger" id="error-alert">
                        {{ session('error') }}
                    </div>
                    @endif
                    
                </div>

                {{-- BẢNG ADMIN --}}
                <h5 class="card-title">Danh sách Admin</h5>
                <div class="table-responsive mb-5">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Address</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Password</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($userAdmin as $item1)
                            <tr>
                                <td>{{ $item1->id }}</td>
                                <td>{{ $item1->username }}</td>
                                <td>{{ $item1->address }}</td>
                                <td>{{ $item1->email }}</td>
                                <td>{{ $item1->phone }}</td>
                                <td>{{ $item1->password }}</td>
                                <td><span class="badge bg-primary">Admin</span></td>
                                <td>
                                    <a href="{{ route('admin.user.edit', $item1->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                                    <form action="{{ route('admin.user.destroy', $item1->id) }}" method="post" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa không?')">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- BẢNG USER --}}
                <h5 class="card-title">Danh sách User</h5>
                <div class="table-responsive mb-5">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Address</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Password</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($userUser as $item2)
                            <tr>
                                <td>{{ $item2->id }}</td>
                                <td>{{ $item2->username }}</td>
                                <td>{{ $item2->address }}</td>
                                <td>{{ $item2->email }}</td>
                                <td>{{ $item2->phone }}</td>
                                <td>{{ $item2->password }}</td>
                                <td><span class="badge bg-danger">User</span></td>
                                <td>
                                    <a href="{{ route('admin.user.edit', $item2->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                                    <form action="{{ route('admin.user.destroy', $item2->id) }}" method="post" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa không?')">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- BẢNG USER BỊ XÓA --}}
                <h5 class="card-title">Danh sách người dùng bị xóa</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Address</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Password</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($userDelete as $item3)
                            <tr>
                                <td>{{ $item3->id }}</td>
                                <td>{{ $item3->username }}</td>
                                <td>{{ $item3->address }}</td>
                                <td>{{ $item3->email }}</td>
                                <td>{{ $item3->phone }}</td>
                                <td>{{ $item3->password }}</td>
                                <td><span class="badge bg-danger">User</span></td>
                                <td>
                                    <form action="{{ route('admin.user.refund', $item3->id) }}" method="post" class="d-inline" onsubmit="return confirm('Bạn có muốn khôi phục user này không?')">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-primary btn-sm">Khôi phục</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    // Ẩn thông báo sau 5 giây
    setTimeout(function() {
        let successAlert = document.getElementById('success-alert');
        let errorAlert = document.getElementById('error-alert');
        if (successAlert) successAlert.style.display = 'none';
        if (errorAlert) errorAlert.style.display = 'none';
    }, 5000);
</script>
@endsection