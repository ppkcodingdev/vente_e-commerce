<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title')
    </title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    @yield('styles')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f4f7fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        .espero-soft-admin {
            min-height: 100vh;
        }

        /* SIDEBAR */
        #sidebar {
            background: linear-gradient(180deg, #111827, #1f2937);
            height: 100vh;
            position: fixed;
            width: 260px;
            padding: 20px;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);

            overflow-y: auto;
            overflow-x: hidden;
        }

        /* SCROLLBAR */
        #sidebar::-webkit-scrollbar {
            width: 10px;
        }

        #sidebar::-webkit-scrollbar-track {
            background: #111827;
        }

        #sidebar::-webkit-scrollbar-thumb {
            background: #f59e0b;
            border-radius: 20px;
        }

        #sidebar::-webkit-scrollbar-thumb:hover {
            background: #f97316;
        }

        .logo {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo h2 {
            color: white;
            font-weight: bold;
            font-size: 32px;
            letter-spacing: 2px;
        }

        .logo span {
            color: #f59e0b;
        }

        .sidebar-sticky a {
            text-decoration: none;
        }

        .nav {
            gap: 10px;
        }

        .nav-item {
            width: 100%;
        }

        .nav-link {
            color: #d1d5db;
            padding: 14px 18px;
            border-radius: 14px;
            transition: 0.3s;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, #f59e0b, #f97316);
            color: white;
            box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
        }

        /* MAIN CONTENT */
        #main-content {
            margin-left: 260px;
            padding: 25px;
            width: calc(100% - 260px);
        }

        /* TOPBAR */
        .dashboard-header {
            background: white;
            border-radius: 20px;
            padding: 20px 30px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
        }

        .dashboard-header h2 {
            margin: 0;
            font-weight: bold;
            color: #111827;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-profile img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
        }

        .admin-profile .name {
            font-weight: 600;
            color: #111827;
        }

        /* CONTENT BOX */
        .content-wrapper {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
        }

        /* BUTTON */
        .btn {
            border-radius: 12px;
            padding: 10px 18px;
            font-weight: 600;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        /* TABLE */
        table {
            border-radius: 15px;
            overflow: hidden;
        }

        .table thead {
            background: #111827;
            color: white;
        }

        /* RESPONSIVE */
        @media(max-width: 991px) {
            #sidebar {
                width: 90px;
                padding: 15px 10px;
            }

            .logo h2 {
                font-size: 22px;
            }

            .nav-link span {
                display: none;
            }

            .nav-link {
                justify-content: center;
            }

            #main-content {
                margin-left: 90px;
                width: calc(100% - 90px);
            }
        }

        @media(max-width: 768px) {
            #sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            #main-content {
                margin-left: 0;
                width: 100%;
            }

            .dashboard-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }

        .sidebar-sticky {
            padding-bottom: 120px;
        }
    </style>
</head>

<body>

    <div class="container-fluid espero-soft-admin">
        <div class="row">

            <!-- SIDEBAR -->
            <nav id="sidebar">

                <div class="sidebar-sticky">

                    <a href="{{ route('home') }}" class="logo">
                        <h2>S<span>B</span></h2>
                    </a>

                    <ul class="nav flex-column">

                        <li class="nav-item">
                            <a class="nav-link active" href="#">
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.category.index') }}">
                                <i class="bi bi-tags-fill"></i>
                                <span>Categories</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.product.index') }}">
                                <i class="bi bi-box-seam"></i>
                                <span>Products</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.user.index') }}">
                                <i class="bi bi-people-fill"></i>
                                <span>Users</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.banner.index') }}">
                                <i class="bi bi-image-fill"></i>
                                <span>Banners</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.collection.index') }}">
                                <i class="bi bi-collection-fill"></i>
                                <span>Collections</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.page.index') }}">
                                <i class="bi bi-file-earmark-text-fill"></i>
                                <span>Pages</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.tag.index') }}">
                                <i class="bi bi-hash"></i>
                                <span>Tags</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.megacollection.index') }}">
                                Megacollections
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.setting.index') }}">
                                Settings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.social.index') }}">
                                Socials
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.contact.index') }}">
                                Contacts
                            </a>
                        </li>
                    </ul>

                </div>

            </nav>

            <!-- MAIN CONTENT -->
            <main id="main-content">

                <!-- TOP HEADER -->
                <div class="dashboard-header">

                    <div>
                        <h2>Dashboard</h2>
                        <p class="text-muted m-0">
                            Welcome to your ecommerce administration panel
                        </p>
                    </div>

                    <div class="admin-profile">
                        <div>
                            <div class="name">Admin</div>
                            <small class="text-muted">Administrator</small>
                        </div>

                        <img src="https://i.pravatar.cc/100" alt="">
                    </div>

                </div>

                <!-- CONTENT -->
                <div class="content-wrapper">

                    @yield('content')

                </div>

            </main>

        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    @yield('scripts')

</body>

</html>
