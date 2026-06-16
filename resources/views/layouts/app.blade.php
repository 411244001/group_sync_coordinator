<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Sync</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fb;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 270px;
            background: #15295A;
            color: white;
            padding: 25px 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            font-size: 20px;
            font-weight: 700;
        }

        .logo i {
            color: #FDBB2D;
            font-size: 24px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #9DA8C3;
            text-decoration: none;
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 8px;
            transition: .3s;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, .08);
            color: white;
        }

        .menu-item.active {
            background: rgba(255, 255, 255, .12);
            color: #FDBB2D;
            border-left: 4px solid #FDBB2D;
            border-radius: 0 10px 10px 0;
        }

        .menu-item i {
            font-size: 20px;
        }

        .content {
            flex: 1;
            padding: 30px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #1c2b4a;
        }

        .card-dashboard {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }
    </style>
</head>

<body>

    <div class="wrapper">

        <!-- Sidebar -->
        <aside class="sidebar">

            <div class="logo">
                <i class="bi bi-send"></i>
                <span>Group Sync</span>
            </div>

            <nav>

                <a href="{{ route('dashboard') }}"
                    class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    Dashboard
                </a>

                <a href="{{ route('groups') }}"
                    class="menu-item {{ request()->routeIs('groups') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Groups
                </a>

                <a href="{{ route('members') }}"
                    class="menu-item {{ request()->routeIs('members') ? 'active' : '' }}">
                    <i class="bi bi-person"></i>
                    Members
                </a>

                <a href="{{ route('agendas') }}"
                    class="menu-item {{ request()->routeIs('agendas') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i>
                    Agendas
                </a>


            </nav>

        </aside>

        <!-- Content -->
        <main class="content">
            @yield('content')
        </main>

    </div>

</body>

</html>