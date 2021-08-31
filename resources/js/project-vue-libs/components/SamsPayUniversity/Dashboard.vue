<template>
<section class="dashboard">
    <main-header></main-header>

    <!-- BEGIN: Main Menu-->
    <div class="horizontal-menu-wrapper">
        <div class="header-navbar navbar-expand-sm navbar navbar-horizontal floating-nav navbar-light navbar-shadow menu-border container-xxl" role="navigation">
            <div class="navbar-header">
                <ul class="nav navbar-nav flex-row">
                    <li class="nav-item mr-auto">
                        <a class="navbar-brand" href="#">
                            <img src="images/logo.png" width="70">
                        </a>
                    </li>
                    <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse"><i class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i></a></li>
                </ul>
            </div>
            <div class="shadow-bottom"></div>
            <!-- Horizontal menu content-->
            <div class="navbar-container main-menu-content" data-menu="menu-container">
                <!-- include includes/mixins-->
                <ul class="nav navbar-nav" id="main-menu-navigation" data-menu="menu-navigation">

                    <li class="dropdown nav-item active" data-menu="dropdown">
                        <router-link  class="nav-link d-flex align-items-center" to="/dashboard">
                            <i data-feather="home"></i>
                            <span data-i18n="Misc">Dashboard</span>
                        </router-link>
                    </li>

                    <li class="dropdown nav-item" data-menu="dropdown"><a class="dropdown-toggle nav-link d-flex align-items-center" href="#" data-toggle="dropdown"><i data-feather="users"></i><span data-i18n="Apps">Agency</span></a>
                        <ul class="dropdown-menu">
                            <li data-menu=""><a class="dropdown-item d-flex align-items-center" href="agent-list.html" data-toggle="dropdown" data-i18n="Email"><i data-feather="users"></i><span data-i18n="Email">Agency List</span></a>
                            </li>
                            <li data-menu=""><a class="dropdown-item d-flex align-items-center" href="app-chat.html" data-toggle="dropdown" data-i18n="Chat"><i data-feather="mail"></i><span data-i18n="Chat">Bulk Email</span></a>
                            </li>
                        </ul>
                    </li>

                    <li class="dropdown nav-item" data-menu="dropdown"><a class="dropdown-toggle nav-link d-flex align-items-center" href="#" data-toggle="dropdown"><i data-feather="users"></i><span data-i18n="Apps">Gateway</span></a>
                        <ul class="dropdown-menu">

                             <li data-menu=""><a class="dropdown-item d-flex align-items-center" href="gateway.html" data-toggle="dropdown" data-i18n="Chat"><i data-feather="file-text"></i><span data-i18n="Chat">All applications</span></a>
                             </li>                             
                             <li data-menu=""><a class="dropdown-item d-flex align-items-center" href="agent-list-with-student.html" data-toggle="dropdown" data-i18n="Chat"><i data-feather="file-text"></i><span data-i18n="Chat">Missed deadline</span></a>
                             </li>                             
                             <li data-menu=""><a class="dropdown-item d-flex align-items-center" href="agent-list-with-student.html" data-toggle="dropdown" data-i18n="Chat"><i data-feather="file-text"></i><span data-i18n="Chat">International office</span></a>
                             </li>                             
                             <li data-menu=""><a class="dropdown-item d-flex align-items-center" href="app-user-list.html" data-toggle="dropdown" data-i18n="Chat"><i data-feather="file-text"></i><span data-i18n="Chat">Finance office</span></a>
                             </li>                             

                             <li data-menu=""><a class="dropdown-item d-flex align-items-center" href="app-user-list.html" data-toggle="dropdown" data-i18n="Chat"><i data-feather="file-text"></i><span data-i18n="Chat">Dispute list</span></a>
                             </li>
                        </ul>
                    </li>

                    <li class="dropdown nav-item" data-menu="dropdown"><a class="nav-link d-flex align-items-center" href="invoice-list.html"><i data-feather="file-text"></i><span data-i18n="Misc">Invoices</span></a>
                    </li>
                    
                    <li class="dropdown nav-item" data-menu="dropdown"><a class="nav-link d-flex align-items-center" href="#"><i data-feather="mail"></i><span data-i18n="Misc">Communication</span></a>
                    </li>

                    <li class="dropdown nav-item" data-menu="dropdown"><a class="dropdown-toggle nav-link d-flex align-items-center" href="#" data-toggle="dropdown"><i data-feather="settings"></i><span data-i18n="Apps">Settings</span></a>
                        <ul class="dropdown-menu">
                            <li data-menu=""><a class="dropdown-item d-flex align-items-center" href="app-email.html" data-toggle="dropdown" data-i18n="Email"><i data-feather="user"></i><span data-i18n="Email">Profile</span></a>
                            </li>                            

                            <li data-menu=""><a class="dropdown-item d-flex align-items-center" href="app-email.html" data-toggle="dropdown" data-i18n="Email"><i data-feather="mail"></i><span data-i18n="Email">Email Settings</span></a>
                            </li>                              

                            <li data-menu=""><a class="dropdown-item d-flex align-items-center" href="intake.html" data-toggle="dropdown" data-i18n="Email"><i data-feather="linkedin"></i><span data-i18n="Email">Intake</span></a>
                            </li>                             

                            <li data-menu=""><a class="dropdown-item d-flex align-items-center" href="currency.html" data-toggle="dropdown" data-i18n="Email"><i data-feather="dollar-sign"></i><span data-i18n="Email">Currency</span></a>
                            </li>  

                            <li data-menu=""><a class="dropdown-item d-flex align-items-center" href="commission.html" data-toggle="dropdown" data-i18n="Email"><i data-feather="percent"></i><span data-i18n="Email">Commission</span></a>
                            </li> 
                        </ul>
                    </li>
                    
                </ul>
            </div>
        </div>
    </div>
    <!-- END: Main Menu-->

    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
            </div>
            <div class="content-body">

            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <!-- BEGIN: Footer-->
    <footer class="footer footer-static footer-light">
        <p class="clearfix mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2021<a class="ml-25" href="#" target="_blank">Dhaka University</a><span class="d-none d-sm-inline-block">, All rights Reserved</span></span></p>
    </footer>
    <button class="btn btn-primary btn-icon scroll-top" type="button"><i data-feather="arrow-up"></i></button>
    <!-- END: Footer-->
</section>
</template>

<script>

import MainHeader from './MainHeader.vue';

export default{
    name: 'Dashbaord',
    components:{
        MainHeader
    },
    data:()=>{
        return {

        };
    },
    mounted: function(){

    }
}
</script>
