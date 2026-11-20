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


    /* ===== CSS HALAMAN LAPORAN ===== */
    .main-content h3 {
        color: #45677D;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .main-content h5 {
        color: #45677D;
        font-weight: 600;
    }

    .main-content .card {
        background: #FFFFFF;
        border: 1px solid #E1E8ED;
        border-radius: 12px;
    }

    .main-content .card h6 {
        color: #8999A5;
        font-size: 14px;
        font-weight: 600;
    }

    .main-content .card h2 {
        color: #4B9BC5;
        font-weight: 700;
        margin-top: 8px;
    }

    .main-content .form-label {
        color: #617989;
        font-weight: 600;
        font-size: 14px;
    }

    .main-content .btn-primary {
        background: #6CB9DF;
        border-color: #6CB9DF;
    }

    .main-content .btn-primary:hover {
        background: #4B9BC5;
        border-color: #4B9BC5;
    }

    .main-content .table {
        color: #617989;
        vertical-align: middle;
    }

    .main-content .table thead th {
        background: #E4F2F9;
        color: #45677D;
        font-weight: 600;
        white-space: nowrap;
    }

.main-content .table td,
.main-content .table th {
    padding: 12px;
}

.main-content .table-striped > tbody > tr:nth-of-type(odd) > * {
    background-color: #F7FAFC;
}

.main-content .table-bordered {
    border-color: #E1E8ED;
}

@media (max-width: 768px) {
    .main-content {
        margin-left: 0;
        padding: 20px;
    }

    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }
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

            <a href="{{ route('manajer.laporan.index') }}"
                class="{{ request()->routeIs('manajer.laporan.*') ? 'active' : '' }}">
                Laporan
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
