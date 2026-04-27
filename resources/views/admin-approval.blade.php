<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    @vite("resources/css/admin-approval.css")
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <x-admin-sidebar>
    <div class="container-fluid">
        
        <div class="row">
            <div class="col">
                <div class="header">
                    <div class="header-head">
                        <div>
                            <h1>Worker Approval</h1>
                        </div>
                        <div class="sides">
                            <div>
                                <div class="dropdown">
                                    <select class="status-dropdown">
                                        <option disabled selected>Status</option>
                                        <option value="approved">Approved</option>
                                        <option value="rejected">Rejected</option>
                                        <option value="pending">Pending</option>
                                    </select>
                                </div>
                            </div>
                        <div class="search-container">
                            <input type="search" class="search" name="search" id="" placeholder="Search">
                    </div>
                </div>
            </div>
        </div>
        <div class="row-3">
            <div class="table-card">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Baby Sit</td>
                                    <td>05/04/2026</td>
                                    <td>8AM - 5PM</td>
                                    <td><span class="status pending">Pending</span></td>
                                    <td>
                                        <button class="btn bg-primary text-white">view</button>
                                        <button class="btn bg-success text-white">approved</button>
                                        <button class="btn bg-danger text-white">reject</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Baby Sit</td>
                                    <td>05/04/2026</td>
                                    <td>8AM - 5PM</td>
                                    <td><span class="status pending">Pending</span></td>
                                    <td>
                                        <button class="btn bg-primary text-white">view</button>
                                        <button class="btn bg-success text-white">approved</button>
                                        <button class="btn bg-danger text-white">reject</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Baby Sit</td>
                                    <td>05/04/2026</td>
                                    <td>8AM - 5PM</td>
                                    <td><span class="status pending">Pending</span></td>
                                    <td>
                                        <button class="btn bg-primary text-white">view</button>
                                        <button class="btn bg-success text-white">approved</button>
                                        <button class="btn bg-danger text-white">reject</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Baby Sit</td>
                                    <td>05/04/2026</td>
                                    <td>8AM - 5PM</td>
                                    <td><span class="status pending">Pending</span></td>
                                    <td>
                                        <button class="btn bg-primary text-white">view</button>
                                        <button class="btn bg-success text-white">approved</button>
                                        <button class="btn bg-danger text-white">reject</button>
                                    </td>
                                </tr>                               
                            </tbody>
                        </table>
            </div>

            <div class="stat-cards">
                    <div class="cards">
                        <span>Pending</span>
                        <span class="number">100</span>
                    </div>
                    <div class="cards">
                        <span>Approved</span>
                        <span class="number">100</span>
                    </div>
                    <div class="cards">
                        <span>Rejected</span>
                        <span class="number">100</span>
                    </div>
                    <div class="cards">
                        <span>Total</span>
                        <span class="number">100</span>
                    </div>
            </div>
        </div>      
    </div>
    </div>
    </x-admin-sidebar>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>