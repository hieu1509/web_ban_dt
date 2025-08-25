@extends('Layout.LayoutAdmin.Master')
@section('content')
<div class="row mt-5">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-2">Danh sách sản phẩm</h5>

                        @if (session('success'))
                        <div class="alert alert-primary col-3 mt-2 ms-2" id="success-alert">
                            {{ session('success') }}
                        </div>
                        @endif

                        @if (session('error'))
                        <div class="alert alert-danger col-3 mt-2 ms-2" id="error-alert">
                            {{ session('error') }}
                        </div>
                        @endif

                        <a href="{{ route('admin.product.create') }}" class="btn btn-success ml-auto">Thêm sản phẩm mới</a>
                    </div>

                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên</th>
                                <th>Slug</th>
                                <th>Giá</th>
                                <th>Hình ảnh</th>
                                <th>Danh mục</th>
                                <th>Biến thể</th>
                                <th>Trạng thái</th>
                                <th>Sản phẩm hot</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($product as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->slug }}</td>
                                <td>{{ number_format($item->price) }} VND</td>
                                <td>
                                    @php $images = json_decode($item->image, true); @endphp
                                    @if ($images)
                                    @foreach ($images as $img)
                                    <img src="{{ asset('storage/' . $img) }}" width="50" class="me-1 mb-1">
                                    @endforeach
                                    @endif
                                </td>
                                <td>{{ $item->Category->name ?? '' }}</td>
                                <!-- <td>
                                    @foreach ($item->productDetail as $detail)
                                    <div>
                                        <strong>Màu:</strong> {{ $detail->Color->name ?? '' }}<br>
                                        <strong>RAM:</strong> {{ $detail->Ram->name ?? '' }}<br>
                                        <strong>Dung lượng:</strong> {{ $detail->Storage->name ?? '' }}<br>
                                        <strong>Số lượng:</strong> {{ $detail->quantity ?? '' }}<br>
                                        <hr>
                                    </div>
                                    @endforeach
                                </td> -->
                                <td>
                                    @php $detailCount = $item->productDetail->count(); @endphp

                                    <div id="variant-container-{{ $item->id }}">
                                        @foreach ($item->productDetail as $index => $detail)
                                        <div class="variant-item"
                                            style="{{ $index > 0 ? 'display: none;' : '' }}">
                                            <strong>Màu:</strong> {{ $detail->Color->name ?? '' }}<br>
                                            <strong>RAM:</strong> {{ $detail->Ram->name ?? '' }}<br>
                                            <strong>Dung lượng:</strong> {{ $detail->Storage->name ?? '' }}<br>
                                            <strong>Số lượng:</strong> {{ $detail->quantity ?? '' }}<br>
                                            <hr>
                                        </div>
                                        @endforeach
                                    </div>

                                    @if($detailCount > 1)
                                    <button class="btn btn-sm btn-primary toggle-btn mt-2"
                                        data-id="{{ $item->id }}"
                                        onclick="toggleVariants({{ $item->id }})">
                                        Xem tất cả
                                    </button>
                                    @endif
                                </td>
                                <td>
                                    {!! $item->status == '1'
                                    ? '<span class="badge bg-primary">Hiện</span>'
                                    : '<span class="badge bg-danger">Ẩn</span>' !!}
                                </td>
                                <td>
                                    {!! $item->is_hot == '1'
                                    ? '<span class="badge bg-warning text-dark">Hot</span>'
                                    : '<span class="badge bg-secondary">Không</span>' !!}
                                </td>
                                <td>
                                    <a href="{{ route('admin.product.edit', $item->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                                    <a href="{{ route('admin.product.detail', $item->slug) }}" class="btn btn-info  btn-sm">Detail</a>
                                    <form action="{{ route('admin.product.destroy', $item->id) }}" method="post" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa không?')">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-4">
                        {{ $product->links('pagination::bootstrap-5') }}
                    </div>

                    <style>
                        .pagination .page-item {
                            margin: 0 5px;
                        }
                    </style>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    setTimeout(function() {
        let successAlert = document.getElementById('success-alert');
        if (successAlert) successAlert.style.display = 'none';

        let errorAlert = document.getElementById('error-alert');
        if (errorAlert) errorAlert.style.display = 'none';
    }, 5000);

    function toggleVariants(id) {
        const container = document.querySelector(`#variant-container-${id}`);
        const button = document.querySelector(`button[data-id="${id}"]`);
        const variants = container.querySelectorAll('.variant-item');
        const isCollapsed = variants[1]?.style.display === 'none';

        if (isCollapsed) {
            // Hiện tất cả
            variants.forEach(v => v.style.display = 'block');
            button.textContent = 'Thu gọn';
        } else {
            // Ẩn bớt, chỉ để lại 1 biến thể đầu tiên
            variants.forEach((v, i) => {
                v.style.display = i === 0 ? 'block' : 'none';
            });
            button.textContent = 'Xem tất cả';
        }
    }
</script>
@endsection