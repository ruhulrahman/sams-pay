<template>
<section class="sams-pay-university">
    <router-view></router-view>
</section>
</template>

<script>
import Vue from 'vue';
import VueRouter from 'vue-router';
import Vuex from 'vuex';
import Routes from './SamsPayUniversity/routes.js';
import $ from 'jquery';
import pop_up_msg from 'noty';

//import AppJs from '../src/custom/vuexy/app.js';
//import AppMenuJs from '../src/custom/vuexy/app-menu.js';
import feather from 'feather-icons';

$('body').addClass('pace-done horizontal-layout horizontal-menu navbar-floating footer-static');
$('body').attr('data-open', 'hover');
$('body').attr('data-menu', 'horizontal-menu');

//AppJs(window, document, $);
//AppMenuJs(window, document, $);
// We listen to the resize event

window.addEventListener('resize', function () {
  // We execute the same script as before
  var vh = window.innerHeight * 0.01;
  document.documentElement.style.setProperty('--vh', vh + 'px');
});

Vue.use(VueRouter);
Vue.use(Vuex);

const store=new Vuex.Store({
  state:{
    base_url:'',
    api_url:'',
    api_token:'',
    //api_key:'',
    site:{
      company:{
        logo_url:'#'
      },
      auth_user:{
        name: 'Unknown'
      },
      countries:[]
    }
  },
  mutations: {
    setBaseUrl: function(state, value){
      state.base_url=value;
    },
    setApiUrl: function(state, value){
      state.api_url=value;
    },
    setApiToken: function(state, value){
      state.api_token=value;
    },
    /*setApiKey: function(state, value){
      state.api_key=value;
    },*/
    siteInfo: function(state, args){
      state.site[args.key]=args.val;
    }
  }
});

const router=new VueRouter({
  routes: Routes
});

router.beforeEach(async (to, from, next)=>{

  //var jwt_token=localStorage.getItem('jwt_token');
  var api_token=localStorage.getItem('api_token');
  var base_url=localStorage.getItem('base_url');

  if(api_token){

			try{

				await $.get(`${base_url}/api/v1/university/auth/check`);

        if(to.name=='Login') next({name: 'Dashboard'});
        else next();

			}catch(err){

        var msg="Request failed to process, try again later.";

        if(err.responseJSON && err.responseJSON.msg){
          msg=err.responseJSON.msg;
        }else if(err.message){
          msg=err.message;
        }

        new pop_up_msg({
          theme:'sunset',
          text: msg,
          type: 'error',
          timeout:1500          
        }).show();

        localStorage.clear();

				next({ name: 'Login' });

			}

  }else if(to.name!=='Login'){

    next({ name: 'Login' });

  }else next();
  
});

export default {
  store,
	router,
	name: 'SamsPayUniversity',
	props: ['api_url', 'base_url', 'api_token'/*, 'api_key'*/],
	created: async function(){

    var ref=this;
    var jq=ref.jq();

		ref.$store.commit('setBaseUrl', ref.base_url);
		ref.$store.commit('setApiUrl', ref.api_url);

    var api_token=localStorage.getItem('api_token');
    localStorage.setItem('base_url', ref.base_url);

    if(api_token){

      ref.$store.commit('setApiToken', api_token);
      ref.ajax_setup();

      try{

        await this.check_uni_auth();
        var res=await jq.get(ref.url('api/v1/university/ajax/auth_user_info'));

        ref.$store.commit('siteInfo', {
          key: 'auth_user',
          val: res.data.auth_user
        });

        ref.$store.commit('siteInfo', {
          key: 'university',
          val: res.data.auth_user.university
        });

        ref.$store.commit('siteInfo', {
          key: 'countries',
          val: res.data.countries
        });

      }catch{
        //ref.alert(ref.err_msg(err), 'error');
        localStorage.clear();
        //ref.$router.push({ name: 'Login' });
      }

    }

	},
  mounted: function(){
    
    feather.replace();

  }
}

</script>

<style>
@import "https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600";
@import '../static/vuexy/app-assets/vendors/css/vendors.min.css';
@import '../static/vuexy/app-assets/css/bootstrap.css';
@import '../static/vuexy/app-assets/css/bootstrap-extended.css';
@import "../static/vuexy/app-assets/css/colors.css";
@import "../static/vuexy/app-assets/css/components.css";
@import "../static/vuexy/app-assets/css/themes/dark-layout.css";
@import "../static/vuexy/app-assets/css/themes/bordered-layout.css";
@import "../static/vuexy/app-assets/css/themes/semi-dark-layout.css";
@import "../static/vuexy/assets/css/style.css";
@import "../static/vuexy/app-assets/css/core/menu/menu-types/horizontal-menu.css";

@import "../static/waitMe/waitMe.min.css";

@import "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css";
@import "~flatpickr/dist/flatpickr.min.css";
@import "~noty/lib/noty.css";
@import "~noty/lib/themes/sunset.css";
@import "~bootstrap-sweetalert/dist/sweetalert.css";
@import "~@riophae/vue-treeselect/dist/vue-treeselect.css";
@import "https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css";
@import "~bootstrap-vue/dist/bootstrap-vue.css";

.hand{
   cursor: pointer;
}
</style>
