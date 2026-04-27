<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/messages-main.css')
</head>
<body>

    <div class="message-main">
        <!-- first half -->
        <div class="search-message-container">
            <div class="search-section">
                <form action="">
                    <input type="search" placeholder="search" name="" id="">
                </form>
            </div>

        <!-- group section with sample data -->
            <div class="groups-section">
                <p class="group-head">Groups</p>
                <div class="message-data">
                    <img src="{{ asset('images/profile.png') }}" alt="">
                    <div class="message-text">
                        <p>GEGE Boys</p>
                        <p style="opacity: 0.5;">message</p>
                    </div>
                    <p class="message-time">last seen 2:02pm</p>
                </div>
                <div class="message-line"></div>
                <div class="message-data">
                    <img src="{{ asset('images/profile.png') }}" alt="">
                    <div class="message-text">
                        <p>GAng ni</p>
                        <p style="opacity: 0.5;">message</p>
                    </div>
                    <p class="message-time">last seen 2:02pm</p>
                </div>
                <div class="message-line"></div>
                                <div class="message-data">
                    <img src="{{ asset('images/profile.png') }}" alt="">
                    <div class="message-text">
                        <p>Sukarap</p>
                        <p style="opacity: 0.5;">message</p>
                    </div>
                    <p class="message-time">last seen 2:02pm</p>
                </div>
                <div class="message-line"></div>
            </div>

            <!-- people section with sample data -->
            <div class="people-section">
                <p class="group-head">People</p>
                <div class="message-data">
                    <img src="{{ asset('images/profile.png') }}" alt="">
                    <div class="message-text">
                        <p>Rufa Quintz</p>
                        <p style="opacity: 0.5;">message</p>
                    </div>
                </div>
                <div class="message-line"></div>
            </div>
        </div>
        <!-- second half -->
        <div class="chat-box">
            <div class="chat-head">
                <div class="sub">
                    <img src="{{ asset('images/profile.png') }}" alt="">
                    <div class="chat-info">
                        <span>Rufa Quintz</span>
                        <span class="sub-info">Online > last seen 2:02pm</span>
                    </div>
                </div>
                <div class="communication">
                    <a href=""><img src="{{ asset('images/phone-call.png') }}" class="phone-img1" style="width:30px; height:30px" alt=""></a>
                    <a href=""><img src="{{ asset('images/video-camera (1).png') }}" class="phone-img2" style="width:35px; height:35px" alt=""></a>
                    <a href=""><img src="{{ asset('images/menu-dots (1).png') }}" class="phone-img3" style="width:30px; height:30px" alt=""></a>
                </div>
            </div>
             <div class="chat-line"></div>
             <div class="read-message">
                <img src="{{ asset('images/profile.png') }}" alt="">
                <span class="other-message">hey yo!!</span>
             </div>
             <div class="send-message">
                <span class="my-message">i-send imohang location ug date kanus a nimo gusto!!!!</span>
                <img src="{{ asset('images/profile.png') }}" alt="">
             </div>
              <div class="read-message">
                <img src="{{ asset('images/profile.png') }}" alt="">
                <span class="other-message">hey yo!!</span>
             </div>
             <div class="send-message">
                <span class="my-message">i-send imohang location ug date kanus a nimo gusto!!!!</span>
                <img src="{{ asset('images/profile.png') }}" alt="">
             </div>
              <div class="read-message">
                <img src="{{ asset('images/profile.png') }}" alt="">
                <span class="other-message">hey yo!!</span>
             </div>
             <div class="send-message">
                <span class="my-message">i-send imohang location ug date kanus a nimo gusto!!!!</span>
                <img src="{{ asset('images/profile.png') }}" alt="">
             </div>
              <div class="read-message">
                <img src="{{ asset('images/profile.png') }}" alt="">
                <span class="other-message">hey yo!!</span>
             </div>
             <div class="send-message">
                <span class="my-message">i-send imohang location ug date kanus a nimo gusto!!!!</span>
                <img src="{{ asset('images/profile.png') }}" alt="">
             </div>
              <div class="read-message">
                <img src="{{ asset('images/profile.png') }}" alt="">
                <span class="other-message">hey yo!!</span>
             </div>
             <div class="send-message">
                <span class="my-message">i-send imohang location ug date kanus a nimo gusto!!!!</span>
                <img src="{{ asset('images/profile.png') }}" alt="">
             </div>
             <div class="enter-message">
                <form action="">
                    <input type="text" placeholder="enter message...">
                    <button>Send</button>
                </form>
             </div>
        </div>

    </div>
</body>
</html>