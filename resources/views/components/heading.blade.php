<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/dashboard-head.css')
</head>
<body>


    <div class="custom-head">

        <form action="/search" method="GET">
            <input type="search" name="query" placeholder="Search..." class="custom-search" size="40"/>
        </form>

        <div class="head-profile">
            <div class="custom-status">
                <p>status: active</p>
                <img src="{{ asset('images/bell.png') }}" alt="" class="notif-img">
                <img src="{{ asset('images/profile.png') }}" alt="" class="custom-profile-img">
            </div>
            <div class="custom-name">
                <p>Karl Jun Calizar</p>
                <p class="custom-email">k.calizar@gmailcom</p>
            </div>
        </div>


    </div>
    
</body>
</html>