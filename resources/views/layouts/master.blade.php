<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản lý khóa học')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Inter', sans-serif;
            color: #334155;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #0f172a;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar a {
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 20px;
            margin: 4px 12px;
            display: flex;
            align-items: center;
            border-radius: 8px;
            transition: all 0.2s ease-in-out;
            font-weight: 500;
        }
        .sidebar a i {
            margin-right: 12px;
            font-size: 1.15rem;
        }
        .sidebar a:hover,
        .sidebar a.active {
            color: #ffffff;
            background-color: #1e293b;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            transform: translateX(4px);
        }
        .sidebar .brand {
            color: #f8fafc;
            font-size: 1.4rem;
            font-weight: 700;
            padding: 24px 20px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            letter-spacing: 0.5px;
        }
        .sidebar .brand i {
            margin-right: 10px;
            font-size: 1.6rem;
            color: #3b82f6;
        }
        /* Custom UI enhancements */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
            margin-bottom: 1.5rem;
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-2px);
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
            padding: 1rem 1.25rem;
            font-weight: 600;
            color: #1e293b;
        }
        .table {
            margin-bottom: 0;
        }
        .table-light {
            background-color: #f8fafc;
        }
        table.table-bordered {
            border-color: #e2e8f0;
        }
        .table>:not(caption)>*>* {
            padding: 1rem 1.25rem;
        }
        /* Gradient backgrounds for dashboard cards */
        .bg-primary { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important; }
        .bg-success { background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important; }
        .bg-warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important; }
        .bg-info { background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%) !important; }
        /* Add some padding to main content */
        main {
            padding: 2rem !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">

            <nav class="col-md-2 d-none d-md-block sidebar p-0">
                <div class="brand">
                    <i class="bi bi-book"></i> CourseMS
                </div>

                <a href="{{ url('/') }}"
                   class="{{ request()->is('/') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                <a href="{{ route('courses.index') }}"
                   class="{{ request()->is('courses') || request()->is('courses/create') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i> Khóa học
                </a>

                <a href="{{ route('courses.trashed') }}"
                   class="{{ request()->is('courses-trashed') ? 'active' : '' }}">
                    <i class="bi bi-trash"></i> Đã xóa
                </a>

                <a href="{{ route('enrollments.create') }}"
                   class="{{ request()->is('enrollments/*') ? 'active' : '' }}">
                    <i class="bi bi-person-plus"></i> Đăng ký học
                </a>
            </nav>

            <main class="col-md-10 ms-sm-auto px-4 py-3">

                @if(session('success'))
                    <x-alert type="success" :message="session('success')" />
                @endif

                @if(session('error'))
                    <x-alert type="danger" :message="session('error')" />
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
