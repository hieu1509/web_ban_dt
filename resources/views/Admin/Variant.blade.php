@extends('Layout.LayoutAdmin.Master')

@section('content')
<div class="row mt-5 mb-5">
    <div class="col-xl-12">

        {{-- COLOR --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center mt-3">
                <h5 class="card-title mb-0">Color</h5>
                @if (session('success_color'))
                    <div class="alert alert-primary" id="success-alert">
                        {{ session('success_color') }}
                    </div>
                @endif
                @if (session('error_color'))
                    <div class="alert alert-danger" id="error-alert">
                        {{ session('error_color') }}
                    </div>
                @endif
                <a href="{{ route('admin.color.create') }}" class="btn btn-success">Thêm màu mới</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="colorTable" class="table table-bordered table-striped align-middle w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Color code</th>
                                <th>Slug</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($color as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->color_code }}</td>
                                    <td>{{ $item->slug }}</td>
                                    <td>
                                        <a href="{{ route('admin.color.edit', $item->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                                        <form action="{{ route('admin.color.destroy', $item->id) }}" method="post" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa không?')">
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
            </div>
        </div>

        {{-- RAM --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Ram</h5>
                @if (session('success_ram'))
                    <div class="alert alert-primary" id="success-alert">
                        {{ session('success_ram') }}
                    </div>
                @endif
                @if (session('error_ram'))
                    <div class="alert alert-danger" id="error-alert">
                        {{ session('error_ram') }}
                    </div>
                @endif
                <a href="{{ route('admin.ram.create') }}" class="btn btn-success">Thêm ram mới</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="ramTable" class="table table-bordered table-striped align-middle w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ram as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->slug }}</td>
                                    <td>
                                        <a href="{{ route('admin.ram.edit', $item->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                                        <form action="{{ route('admin.ram.destroy', $item->id) }}" method="post" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa không?')">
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
            </div>
        </div>

        {{-- STORAGE --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Storage</h5>
                 @if (session('success_storage'))
                    <div class="alert alert-primary" id="success-alert">
                        {{ session('success_storage') }}
                    </div>
                @endif
                @if (session('error_storage'))
                    <div class="alert alert-danger" id="error-alert">
                        {{ session('error_storage') }}
                    </div>
                @endif
                <a href="{{ route('admin.storage.create') }}" class="btn btn-success">Thêm dung lượng mới</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="storageTable" class="table table-bordered table-striped align-middle w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($storage as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->slug }}</td>
                                    <td>
                                        <a href="{{ route('admin.storage.edit', $item->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                                        <form action="{{ route('admin.storage.destroy', $item->id) }}" method="post" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa không?')">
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
            </div>
        </div>

    </div>
</div>

{{-- Alert timeout --}}
<script>
    // Ẩn thông báo sau 5 giây
    setTimeout(function () {
        let successAlert = document.getElementById('success-alert');
        if (successAlert) {
            successAlert.style.display = 'none';
        }

        let errorAlert = document.getElementById('error-alert');
        if (errorAlert) {
            errorAlert.style.display = 'none';
        }
    }, 5000);
</script>
@endsection
