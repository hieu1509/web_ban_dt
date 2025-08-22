@extends('Layout.LayoutUser.Master')
@section('content')
<main>
    <!-- breadcrumb area start -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb-wrap">
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-home"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Blog</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb area end -->

    <!-- blog main wrapper start -->
    <div class="blog-main-wrapper section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="blog-item-wrapper">
                        <!-- blog item wrapper end -->
                        <div class="row mbn-30">
                            @foreach ($blog as $item)
                            <div class="col-md-6">
                                <!-- blog post item start -->
                                <div class="blog-post-item mb-30">
                                    <figure class="blog-thumb">
                                        <a href="{{ route('detailBlog', $item->id) }}">
                                            <img src="{{ Storage::url(json_decode($item->image, true)[0]) }}" alt="">
                                        </a>
                                    </figure>
                                    <div class="blog-content">
                                        <div class="blog-meta">
                                            <p>{{ $item->created_at->format('d/m/Y') }}</p>
                                        </div>
                                        <h4 class="blog-title">
                                            <a href="{{ route('detailBlog', $item->id) }}">{{ $item->name }}</a>
                                        </h4>
                                    </div>
                                </div>
                                <!-- blog post item end -->
                            </div>
                            @endforeach
                        </div>
                        <!-- blog item wrapper end -->

                        <!-- start pagination area -->
                        <div class="paginatoin-area text-center">
                            {{ $blog->links('pagination::bootstrap-5') }}
                        </div>
                        <!-- end pagination area -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- blog main wrapper end -->
</main>
@endsection