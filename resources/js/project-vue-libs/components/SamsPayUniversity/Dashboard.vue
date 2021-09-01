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
                            <i row:data-feather="home"></i>
                            <span data-i18n="Misc">Dashboard</span>
                        </router-link>
                    </li>

                    <li :class="row.expand?'show':''" class="dropdown nav-item" data-menu="dropdown" v-for="row in list.nav_menu" :key="row.id" v-on:mouseover="active_nav_submenu(row)" v-on:mouseleave="close_nav_submenu(row)">
                        <router-link v-if="row.url" :class="row.children?'dropdown-toggle':''" class="nav-link d-flex align-items-center" :to="row.url">
                            <i :data-feather="row.icon"></i>
                            <span v-html="row.label"></span>
                        </router-link>
                        <a v-else :class="row.children?'dropdown-toggle':''" class="nav-link d-flex align-items-center" href="javascript:void(0)">
                            <i :data-feather="row.icon"></i>
                            <span v-html="row.label"></span>
                        </a>
                        <ul class="dropdown-menu" v-if="row.children">
                            <li v-for="inner_row in row.children" :key="inner_row.id">
                                <router-link v-if="inner_row.url" class="dropdown-item d-flex align-items-center" :to="inner_row.url">
                                    <i :data-feather="inner_row.icon"></i>
                                    <span v-html="inner_row.label"></span>
                                </router-link>
                                <a class="dropdown-item d-flex align-items-center" href="javascript:void(0)">
                                    <i :data-feather="inner_row.icon"></i>
                                    <span v-html="inner_row.label"></span>
                                </a>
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
import feather from 'feather-icons';

export default{
    name: 'Dashbaord',
    components:{
        MainHeader
    },
    data:()=>{
        return {
            list:{
                nav_menu:[
                    {
                        id:'agency',
                        label:'Agency',
                        icon:'users',
                        url:null,
                        expand:false,
                        children:[
                            {
                                id:'agency_list',
                                label:'Agency List',
                                url:'',
                                icon:'users'
                            },{
                                id:'bulk_email',
                                label:'Bulk Email',
                                url:'',
                                icon:'mail'
                            }
                        ]
                    },{
                        id:'gateway',
                        label:'Gateway',
                        icon:'users',
                        url:null,
                        expand:false,
                        children:[
                            {
                                id:'all_applications',
                                label:'All Applications',
                                url:'',
                                icon:'file-text'
                            },{
                                id:'missed_deadline',
                                label:'Missed Deadline',
                                url:'',
                                icon:'file-text'
                            },{
                                id:'international_office',
                                label:'International Office',
                                url:'',
                                icon:'file-text'
                            },{
                                id:'finance_office',
                                label:'Finance Office',
                                url:'',
                                icon:'file-text'
                            },{
                                id:'dispute_list',
                                label:'Dispute List',
                                url:'',
                                icon:'file-text'
                            }
                        ]
                    },{
                        id:'invoices',
                        label:'Invoices',
                        icon:'file-text',
                        url:null,
                        expand:false,
                        children: null
                    },{
                        id:'communication',
                        label:'Communication',
                        icon:'mail',
                        url:null,
                        expand:false,
                        children: null
                    },{
                        id:'settings',
                        label:'Settings',
                        icon:'settings',
                        url:null,
                        expand:false,
                        children:[
                            {
                                id:'profile',
                                label:'Profile',
                                url:'',
                                icon:'user'
                            },{
                                id:'email_settings',
                                label:'Email Settings',
                                icon:'mail',
                                url:''
                            },{
                                id:'intake',
                                label:'Intake',
                                icon:'linkedin',
                                url:''
                            },{
                                id:'currency',
                                label:'Currency',
                                icon:'dollar-sign',
                                url:''
                            },{
                                id:'commission',
                                label:'Commission',
                                icon:'percent',
                                url:''
                            }
                        ]
                    }

                ]
            }
        };
    },
    methods:{
        active_nav_submenu: function(row){
            var ref=this;
            ref.list.nav_menu.forEach(each=>{
                each.expand=false;
            });
            row.expand=true;
        },
        close_nav_submenu: function(row){
            row.expand=false;
        }
    },
    mounted: function(){
        //var jq=this.jq();
        //jq('body').removeClass('blank-page');
        feather.replace();
    }
}
</script>
