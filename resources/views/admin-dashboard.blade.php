<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hanap Buhay</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    @vite("resources/css/admin-dashboard.css")
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <x-admin-sidebar>
    <div class="container-fluid">

        <div class="custom-row">
            <div class="row-2">
                <div class="column-1">
                    <div class="intro-text">
                        <div class="content">
                            <div class="text-inside">
                                <p>Dashboard</p>
                                <h1>Hello Admin!</h1>
                                <p>Measure how fast you’re growing monthly recurring <br> performance management.</p>
                            </div>
                            <div class="image-container">
                                <img src="assets/girllalouu.png" width="300px" alt="">
                            </div>
                        </div>
                    </div>

                    <div class="overview-container">
                        <div class="sub-head">
                            <h3>Overview</h3>
                        </div>
                            <div class="overview-cards-container">
                                <div class="donut-stats"></div>
                                <div class="overview-cards">
                                    <div class="cards">
                                        <p class="text">Total Number of Users</p>
                                        <p class="number">100</p>
                                    </div>
                                    <div class="cards">
                                        <p class="text">Total Number of Workers</p>
                                        <p class="number">100</p>
                                    </div>
                                    <div class="cards">
                                        <p class="text">Total Number of Clients</p>
                                        <p class="number">100</p>
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="popular-jobs-container">
                        <div class="sub-head">
                            <h3>Most Popular Services</h3>
                        </div>
                            <div class="table-popular-container">
                                <div class="table-card">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Services</th>
                                                <th>Category</th>
                                                <th>Location</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Plumbing</td>
                                                <td>Construction</td>
                                                <td>Tagum City</td>
                                            </tr>
                                            <tr>
                                                <td>Plumbing</td>
                                                <td>Construction</td>
                                                <td>Tagum City</td>
                                            </tr>
                                            <tr>
                                                <td>Plumbing</td>
                                                <td>Construction</td>
                                                <td>Tagum City</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                                
                    </div>
                </div>

                
                <div class="column-2"> 
                    <div class="sub-head">
                        <h3>Top Workers</h3>
                    </div>
                        <div class="client-container">
                            <div class="chats">
                                <div class="deep">
                                    <div>
                                        <div><img src="assets/profile.png" alt=""></div>
                                        <div class="chat-info">
                                            <span>Trisha Marie</span>
                                            <span class="want">worker</span>
                                        </div>
                                    </div>
                                    <div>
                                        <button>View</button>
                                    </div>
                                </div> 
                            </div>      
                        </div>

                    <div class="sub-head">
                        <h3>Top Clients</h3>
                    </div>
                        <div class="client-container">
                            <div class="chats">
                                <div class="deep">
                                    <div>
                                        <div><img src="assets/profile.png" alt=""></div>
                                        <div class="chat-info">
                                            <span>Trisha Marie</span>
                                            <span class="want">client</span>
                                        </div>
                                    </div>
                                    <div>
                                        <button>View</button>
                                    </div>
                                </div> 
                            </div>      
                        </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-sidebar>
</body>
</html>