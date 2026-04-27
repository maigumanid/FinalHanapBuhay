<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/dashboard-main.css')
</head>
<body>

    <div class="dashboard-main-container">

        <div class="dashboard-heading">
            <h1>Dashboard</h1>
            <p>Plan, prioritize, and accomplish your tasks with ease.</p>
        </div>

        <div class="card-container">
                <div class="custom-card">
                    <p>Completed Jobs</p>
                    <div class="custom-number">
                        <p>1000</p>
                        <img src="{{ asset('images/up-arrow (4).png') }}" alt="" class="custom-arrow-img">
                    </div>
                    <div class="custom-trend">
                        <img src="{{ asset('images/trend.png') }}" alt="" class="trend-img">
                        <p>20% Today</p>
                        <button>Detail</button>
                    </div>
                </div>
                <div class="custom-card2">
                    <p>Accepted Jobs</p>
                    <div class="custom-number">
                        <p>1000</p>
                        <img src="{{ asset('images/up-arrow (4).png') }}" alt="" class="custom-arrow-img">
                    </div>
                    <div class="custom-trend">
                        <img src="{{ asset('images/trend (1).png') }}" alt="" class="trend-img">
                        <p>20% Today</p>
                        <button>Detail</button>
                    </div>
                </div>
                <div class="custom-card2">
                    <p>Pending Request</p>
                    <div class="custom-number">
                        <p>1000</p>
                        <img src="{{ asset('images/up-arrow (4).png') }}" alt="" class="custom-arrow-img">
                    </div>
                    <div class="custom-trend">
                        <img src="{{ asset('images/trend (1).png') }}" alt="" class="trend-img">
                        <p>20% Today</p>
                        <button>Manage</button>
                    </div>
                </div>
                <div class="custom-card2">
                    <p>Reviews</p>
                    <div class="custom-number">
                        <p>4.5 ⭐</p>
                        <img src="{{ asset('images/up-arrow (4).png') }}" alt="" class="custom-arrow-img">
                    </div>
                    <div class="custom-trend">
                        <p>Average Reviews</p>
                        <button>Detail</button>
                    </div>
                </div>
        </div>

        <div class="low-section">
            <div class="chart-container">

            </div>
            <div class="activity-container">
                <div class="booking-container">
                    <div class="booking-head">
                        <p>Booking status</p>
                        <button>Clear</button>
                    </div>
                    <div class="mock-data">
                        <p>Cameraman <br> <span style="opacity:0.5;">pending</span></p>
                        <p>April 1, 2026</p>
                    </div>
                    <div class="mock-data">
                        <p>Cameraman <br> <span style="opacity:0.5;">pending</span></p>
                        <p>April 1, 2026</p>
                    </div>
                </div>
                <div class="recent-container">
                    <div class="booking-head">
                        <p>Recent Activity</p>
                        <button>Clear</button>
                    </div>
                    <div class="mock-data">
                        <p>John Doe <br> <span style="opacity:0.5;">Completed</span></p>
                        <p>April 1, 2026</p>
                    </div>
                    <div class="mock-data">
                        <p>John Doe <br> <span style="opacity:0.5;">Completed</span></p>
                        <p>April 1, 2026</p>
                    </div>
                    
                </div>
            </div>
        </div>

    </div>
    
</body>
</html>