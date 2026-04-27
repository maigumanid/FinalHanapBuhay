<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Hanap Buhay Sidebar</title>
  <link rel="stylesheet" href="/CSS/dashboard.css">
  @vite('resources/css/worker-sidebar.css')
  
</head>
<body>

  <div class="sidebar">

    <!-- LOGO -->
    <!-- Replace "your-logo.png" with your logo file -->
    <div class="logo">
      <a href=""><img src="{{ asset('images/logogogo.png') }}" width="45px" alt="">  Hanap Buhay</a>
    </div>

    <!-- NAV LINKS -->
        <a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Dashboard</a>

        <a href="/bookings" class="nav-link {{ request()->is('bookings') ? 'active' : '' }}">Bookings</a>

        <a href="/messages" class="nav-link {{ request()->is('messages') ? 'active' : '' }}">Messages</a>

        <a href="/clients" class="nav-link {{ request()->is('clients') ? 'active' : '' }}">Clients</a>

        <a href="/calendar" class="nav-link {{ request()->is('calendar') ? 'active' : '' }}">Calendar</a>

        <a href="/profile" class="nav-link {{ request()->is('availability') ? 'active' : '' }}">Profile</a>

    <!-- ILLUSTRATION -->
    <!-- Replace "your-illustration.png" with your girl illustration file -->
    <div class="illustration">
      <img src="{{ asset('images/atikatik.png') }}" alt="Illustration" />
    </div>

    <!-- LOGOUT -->
    <a href="#" class="logout"> Logout</a>

  </div>
  <div>
    {{ $slot }}
  </div>

</body>
</html>