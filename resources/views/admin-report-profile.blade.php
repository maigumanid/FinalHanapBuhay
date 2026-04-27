<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    @vite("resources/css/admin_report_profile.css")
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
                            <h1>Report</h1>
                        </div>
                        <div class="sides">
                            <div>
                                <div class="dropdown">
                                    <select class="status-dropdown">
                                        <option disabled selected>Status</option>
                                        <option value="review">In Review</option>
                                        <option value="resolved">Resolved</option>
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
                                    <th>Complainant</th>
                                    <th>Respondent</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Karl Jun</td>
                                    <td>Bugos</td>
                                    <td><span class="status pending">Pending</span></td>
                                    <td>05/04/2026</td>
                                    <td>
                                        <button class="btn bg-primary text-white rounded-5" data-bs-toggle="modal" data-bs-target="#view-modal">view</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Karl Jun</td>
                                    <td>Bugos</td>
                                    <td><span class="status pending">Pending</span></td>
                                    <td>05/04/2026</td>
                                    <td>
                                        <button class="btn bg-primary text-white rounded-5" data-bs-toggle="modal" data-bs-target="#view-modal">view</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Karl Jun</td>
                                    <td>Bugos</td>
                                    <td><span class="status pending">Pending</span></td>
                                    <td>05/04/2026</td>
                                    <td>
                                        <button class="btn bg-primary text-white rounded-5" data-bs-toggle="modal" data-bs-target="#view-modal">view</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Karl Jun</td>
                                    <td>Bugos</td>
                                    <td><span class="status pending">Pending</span></td>
                                    <td>05/04/2026</td>
                                    <td>
                                        <button class="btn bg-primary text-white rounded-5" data-bs-toggle="modal" data-bs-target="#view-modal">view</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Trisha</td>
                                    <td>Karl Jun</td>
                                    <td>Bugos</td>
                                    <td><span class="status pending">Pending</span></td>
                                    <td>05/04/2026</td>
                                    <td>
                                        <button class="btn bg-primary text-white rounded-5" data-bs-toggle="modal" data-bs-target="#view-modal">view</button>
                                    </td>
                                </tr>                                     
                            </tbody>
                        </table>
            </div>
            <div class="modal fade" id="view-modal">
           <div class="modal-dialog " id="custom-modal" >
                <div class="modal-content">
                    <div class="rows-1">
                        <span class="heads">Report Details</span>
                        <span class="sub-head">Review and take action on this report</span>
                    </div>
                    <div class="rows-2">
                        <div class="first-card">
                             <div class="first-head">
                                <span>Reporter</span>
                             </div>
                             <div class="sub2-card">
                                <img src="/Asset/user.png" alt="">
                                <div class="sub2-data">
                                    <span class="first-span">Karl Jun Calizar</span>
                                    <span class="sec-span">Client</span>
                                </div>
                             </div>   
                        </div>
                        <div class="second-card">
                             <div class="first-head">
                                <span>Reporter</span>
                             </div>
                             <div class="sub2-card">
                                <img src="/Asset/user.png" alt="">
                                <div class="sub2-data">
                                    <span class="first-span">Karl Jun Calizar</span>
                                    <span class="sec-span">Client</span>
                                    <a href="">view profile</a>
                                </div>
                             </div> 
                        </div>
                    </div>
                    <div class="rows-3">
                        <div>
                            <span class="row3-head">Report details</span>
                        </div>
                        <div class="row3-sub">
                            <div>
                                <span class="head-type">TYPE</span>
                                <span>Inappropriate content</span>
                            </div>
                            <div>
                                <span class="head-type">DESCRIPTION</span>
                                <span class="warning">Inappropriate content content</span>
                            </div>
                        </div>
                    </div>
                    <div class="rows-4">
                        <div><span>Evidence</span></div>
                        <div class="img-container">
                            <div class="row3-img-container"></div>
                            <div class="row3-img-container"></div>
                            <div class="row3-img-container"></div>
                        </div>
                    </div>
                    <div class="rows-5">
                        <div><span class="row5-head">Admin action</span></div>
                        <div class="action-container">
                            <span>ACTION</span>
                            <select name="" id="">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="action-container">
                            <span>NOTES</span>
                            <textarea name="" id=""></textarea>
                        </div>
                    </div>
                    <div class="my-2 mx-5 d-flex gap-3 justify-content-end">
                        <button class="btn btn-warning text-white" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary text-white">Submit Action</button>
                    </div>
                </div>
           </div> 
    </div>

            <div class="stat-cards">
                    <div class="cards">
                        <span>Pending</span>
                        <span class="number">100</span>
                    </div>
                    <div class="cards">
                        <span>Resolved</span>
                        <span class="number">100</span>
                    </div>
                    <div class="cards">
                        <span>Review</span>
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