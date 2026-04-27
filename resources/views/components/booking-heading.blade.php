<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/booking-heading.css')
</head>
<body>


    <div class="custom-head">

        <div class="logo">
            <a href=""><img src="{{ asset('images/logogogo.png') }}" width="45px" alt="">  Hanap Buhay</a>
        </div>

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