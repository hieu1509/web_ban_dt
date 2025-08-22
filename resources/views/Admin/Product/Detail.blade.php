@extends('Layout.LayoutAdmin.Master')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header mt-5">
                <h5 class="card-title mb-0">Chi tiết sản phẩm</h5>
            </div>
            <div class="card-body">
                {{-- Thông tin sản phẩm --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Tên sản phẩm:</strong> {{ $product->name }}</p>
                        <p><strong>Slug:</strong> {{ $product->slug }}</p>
                        <p><strong>Giá:</strong> {{ number_format($product->price) }} VNĐ</p>
                        <p><strong>Danh mục:</strong> {{ $product->category->name ?? 'Chưa có' }}</p>
                        <p><strong>Sản phẩm hot:</strong> {!! $product->is_hot ? '<span class="badge bg-primary">Có</span>' : '<span class="badge bg-secondary">Không</span>' !!}</p>
                        <p><strong>Trạng thái:</strong> {!! $product->status ? '<span class="badge bg-success">Hiện</span>' : '<span class="badge bg-danger">Ẩn</span>' !!}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Hình ảnh sản phẩm:</strong></p>
                        <div>
                            @php
                            $images = json_decode($product->image, true);
                            @endphp
                            @if ($images)
                            @foreach ($images as $img)
                            <img src="{{ asset('storage/' . $img) }}" width="100" class="me-2 mb-2" style="border:1px solid #ddd; border-radius:4px;">
                            @endforeach
                            @else
                            <p>Chưa có hình ảnh</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Mô tả --}}
                <div class="mb-4">
                    <h6>Mô tả ngắn</h6>
                    <p>{{ $product->short_descrip }}</p>
                </div>
                <div class="mb-4">
                    <h6>Mô tả chi tiết</h6>
                    <p>{!! nl2br(e($product->long_descrip)) !!}</p>
                </div>

                {{-- Biến thể sản phẩm --}}
                <div>
                    <h5>Biến thể sản phẩm</h5>
                    @if($product->productDetail->count() > 0)
                    <table class="table table-bordered mt-3">
                        <thead>
                            <tr>
                                <th>Màu sắc</th>
                                <th>RAM</th>
                                <th>Dung lượng</th>
                                <th>Số lượng</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product->productDetail as $detail)
                            <tr>
                                <td>{{ $detail->color->name ?? 'N/A' }}</td>
                                <td>{{ $detail->ram->name ?? 'N/A' }}</td>
                                <td>{{ $detail->storage->name ?? 'N/A' }}</td>
                                <td>{{ $detail->quantity ?? 0 }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <p>Chưa có biến thể sản phẩm</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection