<div id="scrollbar">
    <div class="container-fluid">

        <div id="two-column-menu">
        </div>
        <ul class="navbar-nav" id="navbar-nav">
            <li class="menu-title"><span data-key="t-menu">Menu</span></li>

            <!-- Thống kê -->
            <li class="nav-item">
                <a class="nav-link menu-link" href="{{ route('admin.indexHome') }}">
                    <i class="ri-dashboard-2-line"></i>
                    <span data-key="t-dashboards">Dashboards</span>
                </a>
            </li>

            <!-- Danh mục -->
            <li class="nav-item">
                <a class="nav-link menu-link" href="#sidebarCategory" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarCategory">
                    <i class="ri-apps-2-line"></i> <span data-key="t-apps">Danh mục</span>
                </a>
                <div class="collapse menu-dropdown" id="sidebarCategory">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="{{ route('admin.category.index') }}" class="nav-link" data-key="t-chat"> List </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.category.create') }}" class="nav-link" data-key="t-chat"> Add </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Thuộc tính -->
            <li class="nav-item">
                <a class="nav-link menu-link" href="{{ route('admin.variant.index') }}">
                    <i class="ri-apps-2-line"></i>
                    <span data-key="t-dashboards">Thuộc tính</span>
                </a>
            </li>

            <!-- Sản phẩm -->
            <li class="nav-item">
                <a class="nav-link menu-link" href="#sidebarProduct" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarProduct">
                    <i class="ri-apps-2-line"></i> <span data-key="t-apps">Sản phẩm</span>
                </a>
                <div class="collapse menu-dropdown" id="sidebarProduct">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="{{ route('admin.product.index') }}" class="nav-link" data-key="t-chat"> List </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.product.create') }}" class="nav-link" data-key="t-chat"> Add </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Người dùng -->
            <li class="nav-item">
                <a class="nav-link menu-link" href="#sidebarUser" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarUser">
                    <i class="ri-apps-2-line"></i> <span data-key="t-apps">Người dùng</span>
                </a>
                <div class="collapse menu-dropdown" id="sidebarUser">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="{{ route('admin.user.index') }}" class="nav-link" data-key="t-chat"> List </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.user.create') }}" class="nav-link" data-key="t-chat"> Add </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Blog -->
            <li class="nav-item">
                <a class="nav-link menu-link" href="#sidebarBlog" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarBlog">
                    <i class="ri-apps-2-line"></i> <span data-key="t-apps">Bài viết</span>
                </a>
                <div class="collapse menu-dropdown" id="sidebarBlog">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="{{ route('admin.blog.index') }}" class="nav-link" data-key="t-chat"> List </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.blog.create') }}" class="nav-link" data-key="t-chat"> Add </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Comment -->
            <li class="nav-item">
                <a class="nav-link menu-link" href="#">
                    <i class="ri-apps-2-line"></i>
                    <span data-key="t-dashboards">Bình luận</span>
                </a>
            </li>
        </ul>
    </div>
    <!-- Sidebar -->
</div>