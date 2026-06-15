<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>Dashboard - Gapala</title>
        <link rel="stylesheet" href="{{ asset("css/dashboard.css") }}" />
    </head>
    <body>
        <nav class="navbar">
            <h1>Gapala</h1>
            <div class="user-info">
                <span>Halo, {{ Auth::user()->name ?? "User" }}</span>
                <form
                    action="{{ route("logout") }}"
                    method="POST"
                    style="display: inline"
                >
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </nav>

        <div class="container">
            <div class="welcome-card">
                <h2>Selamat Datang di Gapala</h2>
                <p>Sistem Manajemen Gadai</p>
                <p>Anda telah berhasil login</p>
            </div>
        </div>
    </body>
</html>
