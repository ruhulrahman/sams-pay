<!DOCTYPE html>
<html lang="en">
<head>
    <title>SAMS Pay</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="{{ asset('js/waitMe/waitMe.min.css') }}">
    <link rel="shortcut icon" href="{{ asset('static/webfront/favicon.png') }}" type="image/x-icon">

    @css('noty/lib/noty.css')
    @css('noty/lib/themes/sunset.css')

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
    @js('noty/lib/noty.min.js')
    @js('jquery-form/dist/jquery.form.min.js')
    <script src="{{ asset('js/waitMe/waitMe.min.js')}}"></script>



    <style>
        /* small test font-family: Montserrat,Helvetica,Arial,serif;*/
        .btn-pay{
            background-color: #047eaf !important;
            border: unset;
            border-radius: 2rem;
        }
        
        .w-56 {
            width: 14rem;
        }
        .navbar-expand-sm .navbar-nav .nav-link {
            padding-right: 0.5rem;
            padding-left: 2.5rem;
            font-weight: 500;
        }
        .navbar-light .navbar-nav .nav-link {
            color: white;
        }
        .shadow-2xl, .shadow-xl {
            box-shadow: var(--tw-ring-offset-shadow,0 0 transparent),var(--tw-ring-shadow,0 0 transparent),var(--tw-shadow);
        }

        .shadow-xl {
            --tw-shadow: 0 20px 25px -5px rgba(0,0,0,0.1),0 10px 10px -5px rgba(0,0,0,0.04);
        }
        .bor-rad{
            border-radius: 30px;
            height: 180px;
        }
        .box-shadow-1 {
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1),0 10px 10px -5px rgba(0,0,0,0.04);
            padding: 30px 0px;
        }

        .btn-success:hover {
            background-color: #0B0146;
            border-color: #0B0146;
        }

        ul {
        padding:0;
        margin:0
        }
        li {
        list-style:none
        }
        a:focus,a:hover {
        text-decoration:none;
        -webkit-transition:.3s ease;
        -o-transition:.3s ease;
        transition:.3s ease
        }
        a:focus {
        outline:0
        }
        img {
        max-width:100%
        }
        p {
        font-size:16px;
        line-height:30px;
        color:#898b96;
        font-weight:300
        }
        h4 {
        /* font-family:Rubik,sans-serif; */
        margin:0;
        font-weight:400;
        padding:0;
        color:#363940
        }
        a {
        color:#5867dd
        }
        .no-padding {
        padding:0!important
        }
        .footer-big {
        padding:50px 0 0px 0
        }
        .footer-big .footer-widget {
        margin-bottom:40px
        }
        .footer--light {
        background:#DEDBF1;
        }
        .footer-big .footer-menu ul li a,.footer-big p,.footer-big ul li {
        color:#898b96
        }
        .footer-menu {
        padding-left:48px
        }
        .footer-menu ul li a {
        font-size:15px;
        line-height:32px;
        -webkit-transition:.3s;
        -o-transition:.3s;
        transition:.3s
        }
        .footer-menu ul li a:hover {
        color:#5867dd
        }
        .footer-menu--1 {
        width:100%
        }
        .footer-widget-title {
            font-weight: 800;
            color: #2e1153;
        }
        .text-foot {
            color: #2e1153 !important;
        }
        .mini-footer {
        background:#DEDBF1;
        /* text-align:center; */
        padding:32px 0
        }
        .mini-footer p {
        margin:0;
        line-height:26px;
        font-size:15px;
        color:#999
        }
        .mini-footer p a {
        color:#5867dd
        }
        .mini-footer p a:hover {
        color:#34bfa3
        }
        .widget-about img {
        display:block;
        margin-bottom:30px
        }
        .widget-about p {
        font-weight:400
        }
        .widget-about .contact-details {
        margin:30px 0 0 0
        }
        .widget-about .contact-details li {
        margin-bottom:10px
        }
        .widget-about .contact-details li:last-child {
        margin-bottom:0
        }
        .widget-about .contact-details li span {
        padding-right:12px
        }
        .widget-about .contact-details li a {
        color:#5867dd
        }
        @media (max-width:991px) {
        .footer-menu {
        padding-left:0
        }
        }

        body{
            background: linear-gradient(to right bottom,  #e0e0eb 5%,#616192 50%, white 20%);height: 1000px;background-repeat: no-repeat;
        }
        .text-color{
            color: white;
        }
        .p-top{
            padding-top: 75px;
        }
        .bookkeeping{
            margin-top: 30px; height: 590px; overflow: hidden;
        }
        /* @font-face {
            font-family: "Montserrat","Helvetica","Arial",serif;
            src: src: 'montserrat/Montserrat-VariableFont_wght.ttf';
        } */
        .ff{
            font-family: system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif,Apple Color Emoji,Segoe UI Emoji;
        }
        .fw5{
            font-weight: 500;
        }
        .book-navbar-nav {
            margin-left: auto;
        }
        .button-book{
            margin-right: -170px;
        }
        .book-navbar-nav li {
            padding-left: 30px;
        }
        @media only screen and (max-width: 600px) {
            body {
                background: unset;height: unset;background-repeat: unset;
            }
            .text-color{
                color: black;
            }
            .p-top{
                padding-top:0px;
            }
            .mobile-space {
                margin-top:50px;
            }
            .bookkeeping{
                margin-top: 50px;height: 200px;
            }
            .navbar-light .navbar-nav .nav-link {
                color: black;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-sm navbar-light">
    <div class="container" style="padding: 0px;">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img class="w-56" src="{{ asset('static/webfront/sams_pay_logo.png') }}" width="150">
        </a>
        <button class="navbar-toggler" type="button" 
                data-toggle="collapse"
                data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false" 
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse"  id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <!-- <li class="nav-item">
                    <a class="nav-link" 
                        href="#">
                        Apps
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" 
                        href="#">
                        Features
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link"
                        href="#">
                        Support
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link"
                        href="#">
                        Blog
                    </a>
                </li> -->
            </ul>
        </div>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav book-navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" 
                        href="#contact-us">
                        Contact us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-success btn-pay button-book"  style="padding-left: 1.5rem;padding-right: 1.5rem; background-color: #66954C; color: white;"
                    href="https://calendly.com/samspay/30min" target="_blank">
                        BOOK A DEMO
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>


<section  style="margin-top: 100px;">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="row">
                    <!-- <div class="col-md-1"></div> -->
                    <div class="col-md-12 text-color p-top">
                        <h5><span class="badge badge-secondary">WHAT'S NEW</span> Auto detection of dispute cases</h5>
                        <h1 style="font-size: 3rem;font-weight: 800;line-height: 1;">Smart solution for agents’ commission payments</h1>
                        <h6 class="ff" style="margin-top: 20px; line-height: 2rem;font-size: 1.25rem; font-weight: 400;">Bringing the whole commission management process <br> in one place. Student list verification to <br> commission disbursement.</h6>
                        <a class="btn btn-success btn-pay btn-lg"  style="margin-top: 15px;padding-left: 2.5rem;padding-right: 2.5rem; background-color: #66954C; color: white;" href="https://calendly.com/samspay/30min" target="_blank">
                            BOOK A DEMO
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6" style="">
                <!-- <img class="mobile-space" src="a.png"> -->
                <div id="demo" class="carousel slide" data-ride="carousel">

                    <!-- Indicators -->
                    <!-- <ul class="carousel-indicators">
                    <li data-target="#demo" data-slide-to="0" class="active"></li>
                    <li data-target="#demo" data-slide-to="1"></li>
                    <li data-target="#demo" data-slide-to="2"></li>
                    </ul> -->
                    
                    <!-- The slideshow -->
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="{{ asset('static/webfront/1.jpg') }}" alt="Los Angeles" width="1100" height="500">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('static/webfront/2.jpg') }}" alt="Chicago" width="1100" height="500">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('static/webfront/3.jpg') }}" alt="New York" width="1100" height="500">
                        </div>
                    </div>
                    
                    <!-- Left and right controls -->
                    <!-- <a class="carousel-control-prev" href="#demo" data-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    </a>
                    <a class="carousel-control-next" href="#demo" data-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    </a> -->
                </div>
                
            </div>
        </div>
    </div>
</section>


<section  style="margin-top: 100px;margin-bottom: 100px;">
    <div class="container">
        <div class="row" style="text-align: center;">
            <div class="col-md-12">
                <h1 style="font-size: 2.25rem;line-height: 2.5rem;font-weight: 800;">Complete Agent Commission Management <br> Software for Universities</h1>
                <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">SAMS Pay has all the tools you need to automate and streamline your agent commission management.</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 bookkeeping">
                <img src="{{ asset('static/webfront/agent_onboard.png') }}">
            </div>
        </div>

        <div class="row" style="margin-top: 100px;">
            <div class="col-md-4">
                <div class="col-md-12 rounded-2xl shadow-xl bor-rad">
                    <div class="col-md-12">
                        <!-- <button type="button" class="btn btn-warning" style="background-color: #55588B; color: white;padding: 1.25rem; border: unset;"><i class="fa fa-heart-o" aria-hidden="true"></i></button> -->
                        <i class="fa fa-users fa-2x" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-12">
                        <h3 style="margin: 15px 0px; " class="fw5 ff">Smart Agent Management</h3>
                    </div>
                    <!-- <div class="col-md-12" style="height: 150px; color: #6B7280;">
                        <span class="ff">That's right, completely free. There is no limited or trial version, only full. No hidden charges or setup fees. No counter. Free means free.</span>
                    </div> -->
                </div>
            </div>
            <div class="col-md-4">
                <div class="col-md-12 rounded-2xl shadow-xl bor-rad mobile-space">
                    <div class="col-md-12">
                        <!-- <button type="button" class="btn btn-warning" style="background-color: #55588B; color: white;padding: 1.25rem; border: unset;"><i class="fa fa-desktop" aria-hidden="true"></i></button> -->
                        <i class="fa fa-clock-o fa-2x" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-12">
                        <h3 style="margin: 15px 0px; " class="fw5 ff">Intake and Deadline Management</h3>
                    </div>
                    <!-- <div class="col-md-12" style="height: 150px; color: #6B7280;">
                        <span class="ff">See your financials online anytime, anywhere on your computer, tablet or phone. Run your business from anywhere and know your cash position.</span>
                    </div> -->
                </div>
            </div>
            <div class="col-md-4">
                <div class="col-md-12 rounded-2xl shadow-xl bor-rad mobile-space">
                    <div class="col-md-12">
                        <!-- <button type="button" class="btn btn-warning" style="background-color: #55588B; color: white;padding: 1.25rem; border: unset;"><i class="fa fa-eye" aria-hidden="true"></i></button> -->
                        <i class="fa fa-check fa-2x" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-12">
                        <h3 style="margin: 15px 0px; " class="fw5 ff">Enrolled Students Verification</h3>
                    </div>
                    <!-- <div class="col-md-12" style="height: 150px; color: #6B7280;">
                        <span class="ff">As we talk about your financials, you must be sure that data is in safe and software doesn't abuse them. Open Source software provides you full privacy.</span>
                    </div> -->
                </div>
            </div>
        </div>
        <div class="row" style="margin-top: 100px;">
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="col-md-12 rounded-2xl shadow-xl bor-rad mobile-space">
                    <div class="col-md-12">
                        <!-- <button type="button" class="btn btn-warning" style="background-color: #55588B; color: white;padding: 1.25rem; border: unset;"><i class="fa fa-eye" aria-hidden="true"></i></button> -->
                        <i class="fa fa-calculator fa-2x" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-12">
                        <h3 style="margin: 15px 0px; " class="fw5 ff">Commission Calculations</h3>
                    </div>
                    <!-- <div class="col-md-12" style="height: 150px; color: #6B7280;">
                        <span class="ff">As we talk about your financials, you must be sure that data is in safe and software doesn't abuse them. Open Source software provides you full privacy.</span>
                    </div> -->
                </div>
            </div>
            <div class="col-md-4">
                <div class="col-md-12 rounded-2xl shadow-xl bor-rad mobile-space">
                    <div class="col-md-12">
                        <!-- <button type="button" class="btn btn-warning" style="background-color: #55588B; color: white;padding: 1.25rem; border: unset;"><i class="fa fa-eye" aria-hidden="true"></i></button> -->
                        <i class="fa fa-money fa-2x" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-12">
                        <h3 style="margin: 15px 0px; " class="fw5 ff">Invoicing and Payments</h3>
                    </div>
                    <!-- <div class="col-md-12" style="height: 150px; color: #6B7280;">
                        <span class="ff">As we talk about your financials, you must be sure that data is in safe and software doesn't abuse them. Open Source software provides you full privacy.</span>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</section>



<section  style="padding-top: 100px;padding-bottom: 100px; background-color: #F3F4F6;">
    <div class="container">
        <div class="row" style="text-align: center;">
            <div class="col-md-12">
                <h1 style="font-size: 2.25rem;line-height: 2.5rem;font-weight: 800;">Feature Rich</h1>
                <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">Everything you need to manage your agent commission. Keep track of all of your joined students,
communications, commissions, etc. in one place.</h6>
            </div>
        </div>
        <div class="row"   style="margin-top: 40px;">
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">Agent Management</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">Intake & Deadline Management</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">Student Management</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">Commission Structure Management</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">Smart Commission Calculation</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">Invoicing System</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">Submission Deadline Set</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">User Access Level</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">Auto verification of Agent and Enrollment data</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">International & Finance Office Collaboration</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">Dispute Flag & Management</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">In System Communication</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-6"  style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-1">
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <div class="col-md-11">
                        <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">Effective Dashboard & Notifications</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section  style="background-color: #047EAF;">
    <div class="container" id="contact-us">
        <div class="row" style="text-align: center; padding: 100px 0px 50px 0px;">
            <div class="col-md-12">
                <h1 style="font-size: 2.25rem;line-height: 2.5rem;font-weight: 800;color: white;">Our Team is Ready to Help You</h1>
                <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;color: white; margin-top: 50px;">The SAMS Global Solutions team has decades of experience in the study abroad industry, working with agents and universities, and adopting technology to improve the end-to-end student recruitment journey.</h6>
            </div>
        </div>
        <!-- <div class="row" style="margin-top: 50px;">
            <div class="col-md-4">
                <div class="col-md-12">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-warning" style="background-color: #55588B; color: white;padding: 1.25rem; border: unset; padding: 1.25rem 1.5rem;border-radius: 50%;background-color: white;color: blue;"><i class="fa fa-heart-o" aria-hidden="true"></i></button>
                    </div>
                    <div class="col-md-12">
                        <h3 style="margin: 15px 0px; color: white;" class="fw5">Free</h3>
                    </div>
                    <div class="col-md-12" style="height: 150px; color: white;">
                        <span class="ff">That's right, completely free. There is no limited or trial version, only full. No hidden charges or setup fees. No counter. Free means free.</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="col-md-12">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-warning" style="background-color: #55588B; color: white;padding: 1.25rem; border: unset; padding: 1.25rem 1.5rem;border-radius: 50%;background-color: white;color: blue;"><i class="fa fa-desktop" aria-hidden="true"></i></button>
                    </div>
                    <div class="col-md-12">
                        <h3 style="margin: 15px 0px; color: white;" class="fw5">Online</h3>
                    </div>
                    <div class="col-md-12" style="height: 150px; color: white;">
                        <span class="ff">See your financials online anytime, anywhere on your computer, tablet or phone. Run your business from anywhere and know your cash position.</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="col-md-12">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-warning" style="background-color: #55588B; color: white;padding: 1.25rem; border: unset; padding: 1.25rem 1.5rem;border-radius: 50%;background-color: white;color: blue;"><i class="fa fa-eye" aria-hidden="true"></i></button>
                    </div>
                    <div class="col-md-12">
                        <h3 style="margin: 15px 0px; color: white;" class="fw5">Open Sorce</h3>
                    </div>
                    <div class="col-md-12" style="height: 150px; color: white;">
                        <span class="ff">As we talk about your financials, you must be sure that data is in safe and software doesn't abuse them. Open Source software provides you full privacy.</span>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
</section>
<section>
    <div class="container-fluid">
        <div class="row" style="background-color: #047EAF; height: 300px;">

        </div>
        <div id="book-a-demo" class="row" style="margin-top: -300px;">
            <div class="offset-md-3 col-md-6" style="background: #e1e7f3!important;padding: 0px;border-radius: 10px;">
                <div class="col-md-12 p-0">
                    <form  method="POST" action="{{url('contact-us')}}" class="contact_our_sales_team_email_send_form" style="padding: 30px;">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                        <h4 class="ff">Contact our sales team</h4>
                        <!-- <samp class="ff">Tell us your challenges and goals and we will do our best to help. We have plenty of experience with agency and commission management and we can help to automate your agent commission journey.</samp> -->
                        <div class="row" style="margin-top: 20px;">
                          <div class="col">
                            <label for="email">First name <span style="color: red;">*</span></label>
                            <input type="text" class="form-control" name="first_name" placeholder="First name">
                          </div>
                          <div class="col">
                            <label for="email">Last name <span style="color: red;">*</span></label>
                            <input type="text" class="form-control" name="last_name" placeholder="Last name">
                          </div>
                        </div>
                        <div class="row" style="margin-top: 20px;">
                          <div class="col">
                            <label for="email">Your email <span style="color: red;">*</span></label>
                            <input type="text" class="form-control" name="email" placeholder="Your email">
                          </div>
                          <div class="col">
                            <label for="email">Your phone <span style="color: red;">*</span></label>
                            <input type="text" class="form-control" name="phone" placeholder="Your phone">
                          </div>
                        </div>
                        <!-- <div class="row" style="margin-top: 20px;">
                          <div class="col">
                            <label for="email">Your university name</label>
                            <input type="text" class="form-control" placeholder="Your agency name">
                          </div>
                          <div class="col">
                            <label for="email">our university website</label>
                            <input type="text" class="form-control" placeholder="our agency website">
                          </div>
                        </div> -->
                        <div class="row" style="margin-top: 20px;">
                          <div class="col">
                            <label for="email">How can we help you? <span style="color: red;">*</span></label>
                            <textarea type="text" class="form-control" name="message" placeholder="How can we help you?"></textarea>
                          </div>
                        </div>

                        <div class="row" style="margin-top: 20px;">
                            <div class="col-6 text-right">
                                <input type="hidden" name="key" value="{{ $captcha['key'] }}"/>
                                <img id="captcha-img" src="{{ $captcha['img'] }}"/>
                            </div>
                            <div class="col-6">                               

                                <div class="input-group mb-3">
                                    <input type="text" name="captcha" class="form-control" placeholder="Fill up valid captcha value"/>
                                    <div class="input-group-append">
                                      <button class="btn btn-outline-secondary tooltips" type="button" id="refresh-captcha" title="Refresh Captcha">
                                        <i id="refresh-captcha-icon" class="fa fa-refresh"></i>
                                      </button>
                                    </div>
                                  </div>

                            </div>
                        </div>

                        <div class="row" style="margin-top: 20px;">
                          <div class="col">
                            <span class="ff">SAMS Global Solutions needs the contact information you provide to us to contact you about our products and services. You may unsubscribe from these communications at any time. For information on how to unsubscribe, as well as our privacy practices and commitment to protecting your privacy, please review our <a href="https://samsglobal.co.uk/privacy-policy">Privacy Policy</a>.</span>
                          </div>
                        </div>
                        <div class="row" style="margin-top: 20px;">
                            <div class="col">
                                <button type="submit" class="btn btn-success btn-block" style="background-color: #0B0146; border: unset;">GET IN TOUCH</button>
                            </div>
                        </div>
                        <!-- <div class="row" style="margin-top: 20px; text-align: center;">
                            <div class="col">
                                OR
                            </div>
                        </div>
                        <div class="row" style="margin-top: 20px;">
                            <div class="col">
                                <button class="btn btn-secondary btn-block">BOOK A DEMO</button>
                            </div>
                        </div> -->
                      </form>

                      <h2 class="text-center success-msg d-none p-5 my-5">
                          Thanks for contacting us! Our team will get in touch with you soon.
                      </h2>
                </div>
            </div>
        </div>
    </div>
</section>




<!-- 
<section  style="margin-top: 150px;margin-bottom: 100px;">
    <div class="container">
        <div class="row" style="text-align: center;">
            <div class="col-md-12">
                <h1 style="font-size: 2.25rem;line-height: 2.5rem;font-weight: 800;">Trusted by SMEs from all over the world</h1>
                <h6 class="ff" style="font-size: 1.25rem;line-height: 1.75rem;">Some of the stats showing how people trust Akaunting for their business.</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12"  style="margin-top: 40px;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="col-md-12 box-shadow-1" style="text-align:center;">
                                    <span style="color: #55588b;font-weight: 800;font-size: 3rem;line-height: 1;">270K</span><br>
                                    <span style="line-height: 1.5rem;font-weight: 500;color:#6B7280;">Download Users</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="col-md-12 box-shadow-1" style="text-align:center;">
                                    <span style="color: #55588b;font-weight: 800;font-size: 3rem;line-height: 1;">150K</span><br>
                                    <span style="line-height: 1.5rem;font-weight: 500;color:#6B7280;">Cloud Users</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="col-md-12 box-shadow-1" style="text-align:center;">
                                    <span style="color: #55588b;font-weight: 800;font-size: 3rem;line-height: 1;">100K</span><br>
                                    <span style="line-height: 1.5rem;font-weight: 500;color:#6B7280;">Community Contributors</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->


<section>
    <footer class="footer-area footer--light" style="margin-top: 100px;">
        <div class="footer-big">
          <div class="container">
            <div class="row">
              <div class="col-md-4 col-sm-12">
                <div class="footer-widget">
                  <div class="widget-about">
                    <img src="{{ asset('static/webfront/sams_pay_logo.png') }}" width="200" alt="" class="img-fluid">
                    <p class="ff" style="color: #2e1153;font-weight: 400;">SAMS Pay is the trading name of SAMS Global Commission Payment Service.</p>
                    <!-- <ul class="contact-details">
                      <li>
                        <span class="icon-earphones"></span> Call Us:
                        <a href="tel:+44 7312 100702">+44 7312 100702</a>
                      </li>
                      <li>
                        <span class="icon-envelope-open"></span>
                        <a href="mailto:sales@samspay.co.uk">sales@samspay.co.uk</a>
                      </li>
                    </ul> -->
                  </div>
                </div>
                <!-- Ends: .footer-widget -->
              </div>
              <!-- end /.col-md-4 -->
              <div class="col-md-4 col-sm-4">
                <div class="footer-widget">
                  <div class="footer-menu footer-menu--1">
                    <h4 class="footer-widget-title">Company</h4>
                    <ul  style="font-weight: 500 !important;margin-top: 40px;">
                      <li>
                        <a href="https://samsglobal.co.uk/about-us" class="text-foot ff"> <i class="fa fa-angle-right" aria-hidden="true"></i> &nbsp; About </a>
                      </li>
                      <li>
                        <a href="https://samsglobal.co.uk/privacy-policy" class="text-foot ff"> <i class="fa fa-angle-right" aria-hidden="true"></i> &nbsp; Policy</a>
                      </li>
                      <li>
                        <a href="https://samsglobal.co.uk/contact-us"class="text-foot ff"> <i class="fa fa-angle-right" aria-hidden="true"></i> &nbsp; Contact</a>
                      </li>
                    </ul>
                  </div>
                </div>

              </div>
              <!-- end /.col-md-3 -->
      
              <div class="col-md-4 col-sm-12">
                <div class="footer-widget">
                  <div class="widget-about">
                    <h4 class="footer-widget-title">SAMS Pay</h4>
                    <!-- <img src="sams_pay_logo.png" width="200" alt="" class="img-fluid"> -->
                    <p class="ff" style="margin-top: 40px;color: #2e1153;font-weight: 400">SAMS Global Solutions Ltd.<br>
                        269, Glossop Road, Sheffield S10 2HB UK<br>
                        0114 272 5444 <br>
                        <a href="mailto:sales@samspay.co.uk">sales@samspay.co.uk</a>
                    </p>
                    <!-- <ul class="contact-details">
                      <li>
                        <span class="icon-earphones"></span> Call Us:
                        <a href="tel:+44 7312 100702">+44 7312 100702</a>
                      </li>
                      <li>
                        <span class="icon-envelope-open"></span>
                        <a href="mailto:sales@samspay.co.uk">sales@samspay.co.uk</a>
                      </li>
                    </ul> -->
                  </div>
                </div>
                <!-- Ends: .footer-widget -->
              </div>
              <!-- end /.col-lg-3 -->
      
            </div>
            <!-- end /.row -->
          </div>
          <!-- end /.container -->
        </div>
        <!-- end /.footer-big -->
      
        <div class="mini-footer">
          <div class="container">
            <div class="row">
              <div class="col-md-9">
                <div class="copyright-text">
                  <p  style="color: #262261; font-weight: 500;">© 2022 SAMS Global.</p>
                </div>
              </div>
              <div class="col-md-3">
                <!-- <div class="copyright-text">
                    <i class="fa fa-github" style="font-size: 25px;" aria-hidden="true"></i>
                    &nbsp;
                    <i class="fa fa-youtube-play" style="font-size: 25px;" aria-hidden="true"></i>
                    &nbsp;
                    <i class="fa fa-twitter" style="font-size: 25px;" aria-hidden="true"></i>
                    &nbsp;
                    <i class="fa fa-instagram" style="font-size: 25px;" aria-hidden="true"></i>
                </div> -->
              </div>
            </div>
          </div>
        </div>
      </footer>
</section>

 

<script type="text/javascript">

    function wait_me(selector, config=null){

      if(config){

        selector.waitMe(config);

      }else{

        selector.waitMe({
          effect: 'facebook',
          //color: '#000',
          text: 'Please! Wait ...'
        });

      }

    }


    function pop_up_msg(msg='No message specified', type='success', callback=null){

      new Noty({
        theme:'sunset',
        text: msg,
        type: type,
        timeout:1500,
        callbacks:{
          afterClose: callback
        }
      }).show();

    }


    function ajax_form(form, cllback=null, config={spinner: true}){

      $('.btn-submit').prop('disabled', true);
      var redirect=$(form).data('redirect');

      if(typeof config=='object'){

        if(config.spinner) wait_me($(form));

      }
        
      $(form).ajaxSubmit({
        success:function(res){

          wait_me($(form), 'hide');

          if(res.msg){

            pop_up_msg(res.msg, 'success', function(){

              $('.btn-submit').prop('disabled', false);

              if(redirect) window.location.replace(redirect);
              else if(typeof cllback=='function'){
                cllback(form, res);
              }

            });

          }

            //$.notify(res.msg, 'success');
        },
        error:function(res){

          wait_me($(form), 'hide');

          var msg="Request failed to process, try again later.";

          if(res.responseJSON && res.responseJSON.msg){
            msg=res.responseJSON.msg;
          }

          pop_up_msg(msg, 'error');
          $('.btn-submit').prop('disabled', false);

        }

      });

    } //End of ajax form definition


    $(function(){

        $('.tooltips').tooltip();

        $('#refresh-captcha').on('click', function(){

            $('#refresh-captcha-icon').addClass('fa-spin');

            $.get("{{ url('captcha/api/math') }}", function(res){
                $('#captcha-img').attr('src', res.img);
                $("input[name='key']").val(res.key);
                $("input[name='captcha']").val('');
            }).always(function(){
                $('#refresh-captcha-icon').removeClass('fa-spin');
            });

        });

        $('.carousel').carousel({
           interval: 3000
        });

        $('.contact_our_sales_team_email_send_form').on('submit', function(event){

        
            event.preventDefault();

            var self = $(this);
            // ajax_form(self);
            ajax_form(self, function(){
               
                $('.contact_our_sales_team_email_send_form').hide(); 

                $('.success-msg').removeClass('d-none');
               
           });

        }); 
    });



</script>
</body>
</html>
