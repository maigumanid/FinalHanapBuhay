<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/profile-main.css')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="profile-main-container">

        <div class="profile-heading">
            <div>
                <h1>Profile</h1>
                <p>View all your profile details here.</p>
            </div>
            <a href="">edit<img src="{{ asset("images/edit.png") }}" alt=""></a>
        </div>
        <hr style="color:#9B9B9B;">
        <div class="middle">
            <div class="first-container">
                <span class="span1">Karl Jun</span>
                <span class="span2">Worker</span>
                <img src="{{ asset("images/profile.png") }}" alt="">
            </div>
            <div class="personal-information">
                <span class="profile-headers">Personal Information</span>
                <div class="email-number">
                    <div>
                        <span class="span-top">Email Address</span>
                        <span class="span-below">k.calizar.umindanao.edu.ph</span>
                    </div>
                    <div>
                        <span class="span-top">Phone Number</span>
                        <span class="span-below">1234567890</span>
                    </div>
                </div>
                <div class="country-city">
                    <div>
                        <span class="span-top">Country</span>
                        <span class="span-below">Philippines</span>
                    </div>
                    <div>
                        <span class="span-top">City/State</span>
                        <span class="span-below">tagum city</span>
                    </div>
                </div>
                <div class="barangay-postal">
                    <div>
                        <span class="span-top">Barangay</span>
                        <span class="span-below">Canocotan</span>
                    </div>
                    <div>
                        <span class="span-top">Postal Code</span>
                        <span class="span-below">8110</span>
                    </div>
                </div>
                <div class="experience-rating">
                    <div>
                        <span class="span-top">Experience Level</span>
                        <span class="span-below">Intermediate</span>
                    </div>
                    <div>
                        <span class="span-top">Ratings</span>
                        <span class="span-below">100 stars</span>
                    </div>
                </div>
            </div>
            <div class="social-container">
                <span>Socials</span>
                <div>
                    <div class="social-logo"></div>
                    <div class="social-logo"></div>
                    <div class="social-logo"></div>
                </div>
            </div>
           
        </div>
        <div class="lower">
            <div class="lower-head">
                <span>Services</span>
                <a href=""><img src="{{ asset("images/plus.png") }}" alt="">add</a>
            </div>
            <div class="service-container">
                
            <div class="service-info">
                <h2>Plumbing</h2>
                <p>I install, repair, and maintain plumbing systems,<br> 
                including pipes, fixtures, and water supply lines in <br>
                residential and commercial settings.</p>
                <h6>Category</h6>
                <div class="identity-container">
                    <div class="identity">
                        <p>repair</p>
                    </div>
                    <div class="identity">
                        <p>water</p>
                    </div>
                </div>
              </div>
            </div>
        </div>
    </div>
    
    
</body>
</html>