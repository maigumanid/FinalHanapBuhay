<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    @vite("resources/css/admin-sidebar.css")
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
</head>
<body>
    <div class="row">
            <div class="row-1">
                <div class="title-header">
                    <button class="burger-btn" id="openSidebar">☰</button>
                    <a href="#"> <img src="{{ asset("images/logogogo.png")}}" width="40px" alt="logo"> Hanap Buhay </a>
                </div>
                <div class="custom-end">
                    <div class="search-container">
                        <input type="search" class="search" name="search" id="" placeholder="Search">
                    </div>
                    <div class="profile-upper">
                        <a href="#" class="bell"><img src="{{ asset("images/bell.png")}}" width="28px" alt="notif"></a>
                        <a href="#" class="profile"><img src="{{ asset("images/profile.png")}}" width="40px" alt="profile"></a>
                        <div class="profile-details">
                            <h5>admin</h5>
                            <p>admin.gmail.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <div class="overlay" id="overlay"></div>
    <div>
        <aside id="sidebar">
            <div class="title-header">
                <button class="burger-btn" id="closeSidebar">☰</button>
                    <a href="#"> <img src="{{ asset("images/logogogo.png")}}" width="40px" alt="logo"> Hanap Buhay </a>
            </div>
            <div class="sidebar-container">
                <nav class="sidenav">
                    <a href="/admin-dashboard" class="active">Dashboard</a>
                    <a href="/admin-approval">Approval</a>
                    <a href="/admin-user-management">User Management</a>
                    <a href="/admin-report-profile">Reported Profiles</a>
                </nav>
            </div>
            <div class="learn-more">
                <a href="#"><img src="assets/atikatik.png" alt=""></a>
            </div>
            <div class="logout">
                <a href="#">Logout</a>
            </div>
        </aside>
   </div>
   <script>
        const openBtn = document.getElementById("openSidebar");
        const closeBtn = document.getElementById("closeSidebar");
        const sidebar = document.getElementById("sidebar");
        const overlay = document.getElementById("overlay");
        function toggleSidebar() { sidebar.classList.toggle("active"); overlay.classList.toggle("show"); }

        // OPEN sidebar
        openBtn.addEventListener("click", () => {
            sidebar.classList.add("active");
        });

        // CLOSE sidebar
        closeBtn.addEventListener("click", () => {
            sidebar.classList.remove("active");
        });
    </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
{{ $slot }}
</body>
</html>