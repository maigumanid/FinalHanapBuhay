<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>user management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    @vite("resources/css/admin_user_management.css")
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
                            <h1>User Management</h1>
                        </div>
                        <div class="sides">
                            <div>
                                <div class="dropdown">
                                    <select class="status-dropdown">
                                        <option disabled selected>Status</option>
                                        <option value="approved">Warning</option>
                                        <option value="rejected">Suspend</option>
                                        <option value="pending">Delete</option>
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
                                    <th>Role</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Worker</td>
                                    <td>05/04/2026</td>
                                    <td><span class="status pending">Warning</span></td>
                                    <td>
                                        <button class="btn bg-warning text-white rounded-4">Warning</button>
                                        <button class="btn bg-success text-white rounded-4">Suspend</button>
                                        <button class="btn bg-danger text-white rounded-4">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Worker</td>
                                    <td>05/04/2026</td>
                                    <td><span class="status pending">Warning</span></td>
                                    <td>
                                        <button class="btn bg-warning text-white rounded-4">Warning</button>
                                        <button class="btn bg-success text-white rounded-4">Suspend</button>
                                        <button class="btn bg-danger text-white rounded-4">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Worker</td>
                                    <td>05/04/2026</td>
                                    <td><span class="status pending">Warning</span></td>
                                    <td>
                                        <button class="btn bg-warning text-white rounded-4">Warning</button>
                                        <button class="btn bg-success text-white rounded-4">Suspend</button>
                                        <button class="btn bg-danger text-white rounded-4">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Worker</td>
                                    <td>05/04/2026</td>
                                    <td><span class="status pending">Warning</span></td>
                                    <td>
                                        <button class="btn bg-warning text-white rounded-4">Warning</button>
                                        <button class="btn bg-success text-white rounded-4">Suspend</button>
                                        <button class="btn bg-danger text-white rounded-4">Delete</button>
                                    </td>
                                </tr>                               
                            </tbody>
                        </table>
            </div>
            <div class="stat-cards">
                    <div class="cards">
                        <span>Warning</span>
                        <span class="number">100</span>
                    </div>
                    <div class="cards">
                        <span>Suspend</span>
                        <span class="number">100</span>
                    </div>
                    <div class="cards">
                        <span>Delete</span>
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