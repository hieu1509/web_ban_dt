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
                                <li class="breadcrumb-item active" aria-current="page">my-account</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb area end -->

    <!-- my account wrapper start -->
    <div class="my-account-wrapper section-padding">
        <div class="container">
            <div class="section-bg-color">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- My Account Page Start -->
                        <div class="myaccount-page-wrapper">
                            <!-- My Account Tab Menu Start -->
                            <div class="row">
                                <div class="col-lg-3 col-md-4">
                                    <div class="myaccount-tab-menu nav" role="tablist">
                                        <a href="#account-info" class="active" data-bs-toggle="tab"><i class="fa fa-user"></i> Account
                                            Details</a>

                                        <a href="#orders" data-bs-toggle="tab"><i class="fa fa-cart-arrow-down"></i>
                                            Orders</a>

                                        <!-- Nút truy cập admin chỉ hiện với admin -->
                                        @if (Auth::check() && Auth::user()->role == 1)
                                        <a href="{{ route('admin.indexHome') }}">
                                            <i class="fa fa-shield"></i> Truy cập Admin
                                        </a>
                                        @endif

                                        <!-- Nút logout gọi form ẩn -->
                                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="fa fa-sign-out"></i> Logout
                                        </a>

                                        <!-- Form ẩn logout -->
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </div>
                                </div>
                                <!-- My Account Tab Menu End -->

                                <!-- My Account Tab Content Start -->
                                <div class="col-lg-9 col-md-8">
                                    <div class="tab-content" id="myaccountContent">
                                        <!-- Single Tab Content Start -->
                                        <div class="tab-pane fade" id="orders" role="tabpanel">
                                            <div class="myaccount-content">
                                                <h5>Orders</h5>
                                                <div class="myaccount-table table-responsive text-center">
                                                    <table class="table table-bordered">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th>Order</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Total</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>Aug 22, 2018</td>
                                                                <td>Pending</td>
                                                                <td>$3000</td>
                                                                <td><a href="cart.html" class="btn btn-sqr">View</a>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>2</td>
                                                                <td>July 22, 2018</td>
                                                                <td>Approved</td>
                                                                <td>$200</td>
                                                                <td><a href="cart.html" class="btn btn-sqr">View</a>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>3</td>
                                                                <td>June 12, 2017</td>
                                                                <td>On Hold</td>
                                                                <td>$990</td>
                                                                <td><a href="cart.html" class="btn btn-sqr">View</a>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Single Tab Content End -->

                                        <!-- Single Tab Content Start -->
                                        <div class="tab-pane fade show active" id="account-info" role="tabpanel">
                                            <div class="myaccount-content">
                                                <h5>Account Details</h5>
                                                <div class="account-details-form">
                                                    <form action="{{ route('updateMyAccount', $userMyAccount->id) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')

                                                        <!-- username -->
                                                        <div class="single-input-item">
                                                            <label for="username" class="required">Username</label>
                                                            <input type="text" id="username" name="username" value="{{ $userMyAccount->username }}" required />
                                                            @error('username')
                                                            <p class="text-danger">{{ $message }}</p>
                                                            @enderror
                                                        </div>

                                                        <!-- Email -->
                                                        <div class="single-input-item">
                                                            <label for="email" class="required">Email</label>
                                                            <input type="email" id="email" name="email" value="{{ $userMyAccount->email }}" required />
                                                            @error('email')
                                                            <p class="text-danger">{{ $message }}</p>
                                                            @enderror
                                                        </div>

                                                        <!-- Address -->
                                                        <div class="single-input-item">
                                                            <label for="address" class="required">Address</label>
                                                            <input type="text" id="address" name="address" value="{{ $userMyAccount->address }}" />
                                                            @error('address')
                                                            <p class="text-danger">{{ $message }}</p>
                                                            @enderror
                                                        </div>

                                                        <!-- Phone -->
                                                        <div class="single-input-item">
                                                            <label for="phone" class="required">Phone</label>
                                                            <input type="text" id="phone" name="phone" value="{{ $userMyAccount->phone }}" />
                                                            @error('phone')
                                                            <p class="text-danger">{{ $message }}</p>
                                                            @enderror
                                                        </div>

                                                        <!-- Password -->
                                                        <div class="single-input-item">
                                                            <label for="phone" class="required">Password</label>
                                                            <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                                                                name="password" placeholder="Nhập mật khẩu mới nếu muốn đổi">
                                                            @error('password')
                                                            <p class="text-danger">{{ $message }}</p>
                                                            @enderror
                                                        </div>

                                                        <div class="single-input-item">
                                                            <button type="submit" class="btn btn-sqr">Save Changes</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Single Tab Content End -->
                                    </div>
                                </div> <!-- My Account Tab Content End -->
                            </div>
                        </div> <!-- My Account Page End -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- my account wrapper end -->
</main>
@endsection