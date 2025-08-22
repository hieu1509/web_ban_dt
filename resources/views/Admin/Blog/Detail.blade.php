@extends('Layout.LayoutAdmin.Master')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header mt-5">
                <h5 class="card-title mb-0">Chi tiết bài viết</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Tên sản phẩm:</strong> {{ $blog->name }}</p>
                        <p><strong>Trạng thái:</strong> {!! $blog->status ? '<span class="badge bg-success">Hiện</span>' : '<span class="badge bg-danger">Ẩn</span>' !!}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Hình ảnh sản phẩm:</strong></p>
                        @if ($blog->image)
                        @php
                        $images = json_decode($blog->image, true); // giải mã json ra mảng
                        $firstImage = $images ? $images[0] : null; // lấy ảnh đầu tiên
                        @endphp
                        @if ($firstImage)
                        <img src="{{ asset('storage/' . $firstImage) }}" width="150" style="border:1px solid #ddd; border-radius:4px;">
                        @else
                        <p>Chưa có hình ảnh</p>
                        @endif
                        @else
                        <p>Chưa có hình ảnh</p>
                        @endif
                    </div>
                </div>

                {{-- Mô tả chi tiết --}}
                <div class="mb-4">
                    <h6>Mô tả chi tiết</h6>
                    <p>{!! nl2br(e($blog->content)) !!}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection