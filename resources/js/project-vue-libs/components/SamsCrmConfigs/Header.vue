<template>
<section>
<!-- Navbar STart -->
<header id="topnav" class="defaultscroll sticky bg-white">
    <div class="container">
        <!-- Logo container-->
        <a class="logo" href="index.html">
            <img :src="company.logo_url" height="24" class="logo-light-mode" alt="">
            <img :src="company.logo_url" height="24" class="logo-dark-mode" alt="">
        </a>
        <!-- <div class="buy-button">
            <a href="https://1.envato.market/4n73n" target="_blank" class="btn btn-primary">Buy Now</a>
        </div> -->
        <!--end login button-->
        <!-- End Logo container-->
        <div class="menu-extras">
            <div class="menu-item">
                <!-- Mobile menu toggle-->
                <a class="navbar-toggle" id="isToggle" v-on:click="toggleMenu()">
                    <div class="lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </a>
                <!-- End mobile menu toggle-->
            </div>
        </div>

        <div id="navigation">
            <!-- Navigation Menu-->   
            <ul class="navigation-menu float-start">
                <li :class="$route.name=='Company'?'bg-soft-primary':''">
                    <router-link class="sub-menu-item" to="/company">
                        <i class="fa fa-university" aria-hidden="true"></i>
                        Company
                    </router-link>
                </li>
                <li class="has-submenu parent-parent-menu-item">
                    <a class="sub-menu-item" href="javascript:void(0)">
                        <i class="fa fa-cogs" aria-hidden="true"></i>
                        Configurations
                    </a>
                    <span class="menu-arrow"></span>
                    <ul class="submenu">
                        <li :class="menu.active?'bg-soft-primary':''" v-for="(menu, menu_index) in header_menu" :key="menu_index">
                            <router-link class="sub-menu-item" :to="menu.url" v-html="menu.title"></router-link>
                        </li>
                    </ul>
                </li>
            </ul><!--end navigation menu-->
            <ul class="navigation-menu float-end">
                <li class="has-submenu parent-parent-menu-item">
                    <a class="sub-menu-item" href="javascript:void(0)">
                        <i class="fa fa-user-o fa-lg"></i>
                        Account
                    </a>
                    <span class="menu-arrow"></span>
                    <ul class="submenu">
                        <li>
                            <a href="javascript:void(0)" class="sub-menu-item">
                                Name: <span v-html="auth_user.name"></span>
                            </a>
                        </li>
                        <li class="text-center">
                            <a href="javascript:void(0)" class="sub-menu-item" v-on:click="logout()">
                                <i class="uil uil-sign-out-alt text-danger"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div><!--end navigation-->
    </div><!--end container-->
</header><!--end header-->
<!-- Navbar End -->
</section>
</template>

<script>

import "../../static/landrick/js/app.import.js";

// Toggle menu
function toggleMenu() {
    document.getElementById('isToggle').classList.toggle('open');
    var isOpen = document.getElementById('navigation')
    if (isOpen.style.display === "block") {
        isOpen.style.display = "none";
    } else {
        isOpen.style.display = "block";
    }
}

//toggleMenu();
/*var test=false;
if(test){
    toggleMenu();
}*/
	
export default{
	name: 'Header',
	data: ()=>{
		return {
			header_menu:[
				/* {
					title: 'Company',
					url: '/company',
					active: false,
                    name: 'Company'
				}, */{
					title: 'Office',
					url: '/offices',
                    active: false,
                    name: 'Offices'
				},{
					title: 'User',
					url: '/users',
                    active: false,
                    name: 'Users'
				},{
					title: 'Destinations',
					url: '/manage-destinations',
                    active: false,
                    name: 'ManageDestinations'
				},{
					title: 'Institute',
					url: '/institutes',
                    active: false,
                    name: 'Institutes'
				},{
					title: 'Miscellaneous',
					url: '/miscellaneous',
                    active: false,
                    name: 'Misc'
				},{
					title: 'Notification',
					url: '/notifications',
                    active: false,
                    name: 'Notifications'
				},{
					title: 'Email Settings',
					url: '/email-settings',
                    active: false,
                    name: 'EmailSettings'
				},{
					title: 'Role',
					url: '/roles',
                    active: false,
                    name: 'Roles'
				}
			]
		}
	},
	methods:{
		toggleMenu: function(){
			toggleMenu();
		},
		logout: function(){

			let ref=this;
			localStorage.clear();
			ref.$router.push('/');

		}
	},
    computed:{
        company: function(){
            return this.$store.state.site.company;
        },
        auth_user: function(){
            return this.$store.state.site.auth_user;
        }
    },
	created: function(){

		var ref=this;
		ref.setup_urls();
		ref.ajax_setup();
		//var jq=ref.jq();

        /*jq.get(ref.apiUrl('api/v1/agent/configs-site-info'), function(res){

            ref.auth_user=res.data.auth_user;
            ref.company=res.data.company;

        }).fail(()=>{
            localStorage.clear();
            ref.$router.push('/');
        });*/

	},
    mounted: function(){

        var ref=this;
        var active_menu=ref.header_menu.find((row)=>{
            return row.name==ref.$route.name;
        });

        if(active_menu) active_menu.active=true;

    }
}

</script>