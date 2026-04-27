<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/booking-main.css')
</head>
<body>

    <div class="booking-main-container">

        <div class="booking-heading">
            <div>
                <div class="headdd">
                    <span>Bookings</span>
                    <p>Manage all your work details here.</p>
                </div>

                <div class="card-container">
                    <div class="custom-card">
                        <p>100</p>
                        <span>Pending Requests</span>
                    </div>
                    <div class="custom-card">
                        <p>100</p>
                        <span>Pending Requests</span>
                    </div>
                    <div class="custom-card">
                        <p>100</p>
                        <span>Pending Requests</span>
                    </div>
                    <div class="custom-card">
                        <p>100</p>
                        <span>Pending Requests</span>
                    </div>
                </div>

                <div class="filler">
                    <div class="filler-detail">
                        <p class="head">Manage Bookings with Confidence</p>
                        <p class="head2">Review, approve, and organize requests all in one place.</p>
                    </div>
                    <div class="filler-img">
                        <img src="{{ asset("images/girllalouu - Copy(1).png") }}" alt="">
                    </div>
                </div>

                <div class="booking-table-head">
                    <div>
                        <span>Today’s Bookings</span>
                    </div>
                    <div class="table-filter">
                        <form action="">
                            <input type="search" placeholder="Search" size="35" name="" id="">
                        </form>
                        <select name="filter" id="">
                            <option value="">Filter by</option>
                            <option value="">Date</option>
                        </select>
                    </div>
                </div>
                <div class="table">
                    <div class="th">
                        <p>CLIENT NAME</p>
                        <p>SERVICE</p>
                        <p>DATE</p>
                        <p>TIME</p>
                        <p>STATUS</p>
                        <p>ACTION</p>
                    </div>
                    <div class="table-data">
                        <p>Karl</p>
                        <p>Cameraman</p>
                        <p>April 6, 2026</p>
                        <p>2:00pm</p>
                        <p>active</p>
                        <p>
                            <button class="accept-btn">Accept</button>
                            <button class="reject-btn">Reject</button>
                        </p>
                    </div>
                                        <div class="table-data">
                        <p>Karl</p>
                        <p>Cameraman</p>
                        <p>April 6, 2026</p>
                        <p>2:00pm</p>
                        <p>active</p>
                        <p>
                            <button class="accept-btn">Accept</button>
                            <button class="reject-btn">Reject</button>
                        </p>
                    </div>
                                        <div class="table-data">
                        <p>Karl</p>
                        <p>Cameraman</p>
                        <p>April 6, 2026</p>
                        <p>2:00pm</p>
                        <p>active</p>
                        <p>
                            <button class="accept-btn">Accept</button>
                            <button class="reject-btn">Reject</button>
                        </p>
                    </div>
                                        <div class="table-data">
                        <p>Karl</p>
                        <p>Cameraman</p>
                        <p>April 6, 2026</p>
                        <p>2:00pm</p>
                        <p>active</p>
                        <p>
                            <button class="accept-btn">Accept</button>
                            <button class="reject-btn">Reject</button>
                        </p>
                    </div>
                                        <div class="table-data">
                        <p>Karl</p>
                        <p>Cameraman</p>
                        <p>April 6, 2026</p>
                        <p>2:00pm</p>
                        <p>active</p>
                        <p>
                            <button class="accept-btn">Accept</button>
                            <button class="reject-btn">Reject</button>
                        </p>
                    </div>
                                        <div class="table-data">
                        <p>Karl</p>
                        <p>Cameraman</p>
                        <p>April 6, 2026</p>
                        <p>2:00pm</p>
                        <p>active</p>
                        <p>
                            <button class="accept-btn">Accept</button>
                            <button class="reject-btn">Reject</button>
                        </p>
                    </div>
                    
                    
                </div>
            </div>

        </div>
<!-- right side -->
             <div class="right-side">
                <div class="right-head">
                    <span>Schedule Calendar</span>
                    <button>May</button>
                </div>
                <div class="days">
                    <div class="time">
                        <span>Mon</span>
                        <p>23</p>
                    </div>
                    <div class="time">
                        <span>Tue</span>
                        <p>23</p>
                    </div>
                    <div class="time-selected">
                        <span class="selected">Wed</span>
                        <p class="selected">23</p>
                    </div>
                    <div class="time">
                        <span>Thu</span>
                        <p>23</p>
                    </div>
                    <div class="time">
                        <span>Fri</span>
                        <p>23</p>
                    </div>
                </div>

                <div class="client-head">
                    <span>New Clients</span>
                </div>
                <div class="client-container">
                    <div class="chats">
                        <div class="deep">
                            <div>
                                <div><img src="{{ asset("images/profile.png") }}" alt=""></div>
                                <div class="chat-info">
                                    <span>Trisha Marie</span>
                                    <span class="want">needs a gardener</span>
                                </div>
                            </div>
                            <div>
                                <button>Message</button>
                            </div>
                        </div> 
                         
                    </div>      
                </div>
                <div>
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
                </div>
                <div class="booking-container">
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