
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manajer') - Priangan Kilat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #F1F4F7;
            color: #45677D;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: white;
            border-right: 1px solid #E1E8ED;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 5px 12px 30px;
        }

        .sidebar-brand h4 {
            color: #6CB9DF;
            font-weight: 700;
        }

        .sidebar-brand p {
            color: #8999A5;
            font-size: 13px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar-menu small,
        .sidebar-account small {
            font-size: 11px;
            font-weight: 700;
            color: #9AAAB5;
            margin: 5px 12px 12px;
        }

        .sidebar-menu a {
            text-decoration: none;
            color: #617989;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 14px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #A7D8F0;
            color: #345B73;
        }

        .sidebar-account {
            margin-top: auto;
        }

        .sidebar-account button {
            width: 100%;
            padding: 12px 14px;
            border: none;
            border-radius: 8px;
            background: #F1F4F7;
            color: #617989;
            text-align: left;
            cursor: pointer;
        }

        .sidebar-account button:hover {
            background: #E4F2F9;
            color: #4B9BC5;
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            padding: 32px;
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="sidebar-brand">
            <h4>Priangan Kilat</h4>
            <p>Express</p>
        </div>

        <div class="sidebar-menu">
            <small>MENU MANAJER</small>

            <a href="/manajer/dashboard"
               class="{{ request()->is('manajer/dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('manajer.tarif.index') }}"
               class="{{ request()->routeIs('manajer.tarif.*') ? 'active' : '' }}">
                Zona dan Tarif
            </a>
        </div>

        <div class="sidebar-account">
            <small>AKUN</small>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>

    </aside>

    <main class="main-content">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
