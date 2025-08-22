@extends('Layout.LayoutAdmin.Master')
@section('content')
<div class="row mt-5">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-2">Bài Viết</h5>
                            @if (session('success'))
                            <div class="alert alert-primary col-3 mt-2 ms-2" id="success-alert">
                                {{ session('success') }}
                            </div>
                            @endif


                            @if (session('error'))
                            <div class="alert alert-danger col-3 mt-2 ms-2" id="success-alert">
                                {{ session('error') }}
                            </div>
                            @endif
                            <a href="{{ route('admin.blog.create') }}" class="btn btn-success ml-auto">Thêm bài viết mới</a>
                        </div>
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Image</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($blog as $item)
                            <tr>
                                <td scope="row">{{ $item->id ?? "" }}</td>
                                <td>{{ $item->name ?? "" }}</td>
                                <td>
                                    @php $images = json_decode($item->image, true); @endphp
                                    @if ($images)
                                    @foreach ($images as $img)
                                    <img src="{{ asset('storage/' . $img) }}" width="150" class="me-1 mb-1">
                                    @endforeach
                                    @endif
                                </td>
                                <td>{!! $item->status=='1'?'<span class="badge bg-primary">Hiện</span>':'<span class="badge bg-danger">Ẩn</span>' !!}</td>
                                <td>
                                    <a href="{{ route('admin.blog.edit', $item->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                                    <a href="{{ route('admin.blog.detail', $item->id) }}" class="btn btn-info  btn-sm">Detail</a>
                                    <form action="{{ route('admin.blog.destroy', $item->id) }}" method="post" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa không?')">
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

<script>
    // Ẩn thông báo sau 5 giây
    setTimeout(function() {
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