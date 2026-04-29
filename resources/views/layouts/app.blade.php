<!DOCTYPE html>
<html>
<head>
    <title>Arsip Surat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            background: #1e3a8a;
            color: white;
            padding: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px;
            margin-bottom: 10px;
            text-decoration: none;
            border-radius: 10px;
        }

        .sidebar a:hover {
            background: #3b82f6;
        }

        .content {
            margin-left: 260px;
            padding: 20px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .btn {
            border-radius: 10px;
        }
        
    </style>
</head>

<body>

<div class="sidebar">
    <h4 class="mb-4">📂 Arsip</h4>

    <a href="/logout" class="btn btn-danger mt-3">Logout</a>
    <a href="/disposisi"><i class="bi bi-list"></i> Disposisi</a>
    <a href="/"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/surat-masuk"><i class="bi bi-inbox"></i> Surat Masuk</a>
    <a href="/surat-keluar"><i class="bi bi-send"></i> Surat Keluar</a>
</div>

<div class="content">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')

</div>

</body>
</html>