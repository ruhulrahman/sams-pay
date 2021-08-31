<template>
<router-view></router-view>
</template>

<script>
import Vue from 'vue';
import VueRouter from 'vue-router';
import Vuex from 'vuex';

import Login from './SamsCrmConfigs/Login.vue';
import Company from './SamsCrmConfigs/Company.vue';
import Offices from './SamsCrmConfigs/Offices.vue';
import Users from './SamsCrmConfigs/Users.vue';
import ManageDestinations from './SamsCrmConfigs/ManageDestinations.vue';
import Institutes from './SamsCrmConfigs/Institutes.vue';
import Misc from './SamsCrmConfigs/Misc.vue';
import Notifications from './SamsCrmConfigs/Notifications.vue';
import EmailSettings from './SamsCrmConfigs/EmailSettings.vue';
import Roles from './SamsCrmConfigs/Roles.vue';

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
      countries:[],
      agents:[]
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
  routes: [
    {
      path: '/',
      component: Login,
      name: 'Login'
    },
    {
      path: '/login',
      redirect: '/'
    },
    {
      path: '/company',
      component: Company,
      name: 'Company'
    },
    {
      path: '/offices',
      component: Offices,
      name: 'Offices'
    },
    {
      path: '/users',
      component: Users,
      name: 'Users'
    },{
      path: '/manage-destinations',
      component: ManageDestinations,
      name: 'ManageDestinations'
    },{
      path: '/institutes',
      component: Institutes,
      name: 'Institutes',
      /* children:[
        {
          path: '',
          component: ()=>import('./SamsCrmConfigs/Institutes/NoSelectedInst.vue')
        },{
          path: 'details/:uni_id',
          component: ()=>import('./SamsCrmConfigs/Institutes/Details.vue')
        }
      ] */
    },{
      path:'/miscellaneous',
      component: Misc,
      name: 'Misc'
    },{
      path:'/notifications',
      component: Notifications,
      name: 'Notifications'
    },{
      path:'/email-settings',
      component: EmailSettings,
      name: 'EmailSettings'
    },{
      path:'/roles',
      component: Roles,
      name: 'Roles'
    }
  ]
});

router.beforeEach((to, from, next)=>{

  //var jwt_token=localStorage.getItem('jwt_token');
  var api_token=localStorage.getItem('api_token');

  if(to.name!=='Login' && !api_token) next({ name: 'Login' });
  else if(to.name=='Login' && api_token) next('/company');
  else next();
  
});

export default {
  store,
	router,
	name: 'SamsCrmConfigs',
	props: ['api_url', 'base_url', 'api_token'/*, 'api_key'*/],
	created: async function(){

    var ref=this;
    var jq=ref.jq();

		ref.$store.commit('setBaseUrl', ref.base_url);
		ref.$store.commit('setApiUrl', ref.api_url);
		//ref.$store.commit('setApiToken', ref.api_token);
    //ref.$store.commit('setApiKey', ref.api_key);

    //var jwt_token=localStorage.getItem('jwt_token');
    var api_token=localStorage.getItem('api_token');    

    if(api_token){

      ref.$store.commit('setApiToken', api_token);
      ref.ajax_setup();

      jq.get(ref.url('api/v1/agent/ajax/configs_site_info'), res=>{        

        ref.$store.commit('siteInfo', {
          key: 'auth_user',
          val: res.data.auth_user
        });

        ref.$store.commit('siteInfo', {
          key: 'company',
          val: res.data.company
        });

        ref.$store.commit('siteInfo', {
          key: 'agents',
          val: res.data.agents
        });

      });

      try{

        var res=await jq.get(ref.url('api/v1/agent/ajax/initial_setup_countries'));

        ref.$store.commit('siteInfo', {
          key: 'countries',
          val: res.data.countries
        });
        
      }catch(err){
        ref.alert(ref.err_msg(err), 'error');
      }

    }

	}
}

</script>

<style>
@import '../static/landrick/css/bootstrap.min.css';
@import '../static/landrick/css/materialdesignicons.min.css';
@import 'https://unicons.iconscout.com/release/v3.0.6/css/line.css';
@import "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css";
@import "../static/landrick/css/style.css";
@import "../static/landrick/css/tiny-slider.css";
@import "../static/landrick/css/colors/default.css";
@import "../static/waitMe/waitMe.min.css";
@import "~flatpickr/dist/flatpickr.min.css";
@import "~noty/lib/noty.css";
@import "~noty/lib/themes/sunset.css";
@import "~bootstrap-sweetalert/dist/sweetalert.css";
@import "~@riophae/vue-treeselect/dist/vue-treeselect.css";
@import "https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css";
/* @import "../static/v-tooltip/style.css"; */

.hand{
   cursor: pointer;
}

.sams-h3{
  font-size: 13px;
  font-weight: bold;
  margin-bottom: 4px;
  color: rgb(98, 95, 139);
}

.info-text dt{
    word-wrap: break-word;
    margin-bottom: 4px;
    font-weight: 700;
    font-size: 12px;
}

.sams-header{
    color: rgba(11, 1, 70, 1);
    font-size: medium;
    font-weight: 700;
}

.sams-badge-text{
  color: rgba(11, 1, 70, 1);
  font-weight: 400;
  font-size: 14px;
}

.tooltip {
  display: block !important;
  z-index: 10000;
}

.tooltip .tooltip-inner {
  background: black;
  color: white;
  border-radius: 16px;
  padding: 5px 10px 4px;
}

.tooltip .tooltip-arrow {
  width: 0;
  height: 0;
  border-style: solid;
  position: absolute;
  margin: 5px;
  border-color: black;
  z-index: 1;
}

.tooltip[x-placement^="top"] {
  margin-bottom: 5px;
}

.tooltip[x-placement^="top"] .tooltip-arrow {
  border-width: 5px 5px 0 5px;
  border-left-color: transparent !important;
  border-right-color: transparent !important;
  border-bottom-color: transparent !important;
  bottom: -5px;
  left: calc(50% - 5px);
  margin-top: 0;
  margin-bottom: 0;
}

.tooltip[x-placement^="bottom"] {
  margin-top: 5px;
}

.tooltip[x-placement^="bottom"] .tooltip-arrow {
  border-width: 0 5px 5px 5px;
  border-left-color: transparent !important;
  border-right-color: transparent !important;
  border-top-color: transparent !important;
  top: -5px;
  left: calc(50% - 5px);
  margin-top: 0;
  margin-bottom: 0;
}

.tooltip[x-placement^="right"] {
  margin-left: 5px;
}

.tooltip[x-placement^="right"] .tooltip-arrow {
  border-width: 5px 5px 5px 0;
  border-left-color: transparent !important;
  border-top-color: transparent !important;
  border-bottom-color: transparent !important;
  left: -5px;
  top: calc(50% - 5px);
  margin-left: 0;
  margin-right: 0;
}

.tooltip[x-placement^="left"] {
  margin-right: 5px;
}

.tooltip[x-placement^="left"] .tooltip-arrow {
  border-width: 5px 0 5px 5px;
  border-top-color: transparent !important;
  border-right-color: transparent !important;
  border-bottom-color: transparent !important;
  right: -5px;
  top: calc(50% - 5px);
  margin-left: 0;
  margin-right: 0;
}

.tooltip.popover .popover-inner {
  background: #f9f9f9;
  color: black;
  padding: 24px;
  border-radius: 5px;
  box-shadow: 0 5px 30px rgba(black, .1);
}

.tooltip.popover .popover-arrow {
  border-color: #f9f9f9;
}

.tooltip[aria-hidden='true'] {
  visibility: hidden;
  opacity: 0;
  transition: opacity .15s, visibility .15s;
}

.tooltip[aria-hidden='false'] {
  visibility: visible;
  opacity: 1;
  transition: opacity .15s;
}

.sams-info-header{
    font-size: 12px;
    color: rgb(173, 183, 190);
}

.sams-info-content{
    font-size: 13px !important;
    font-weight: bold;
    color: rgb(98, 95, 139);
}

.page-holder{
  min-height: 100vh;
  padding-top: 90px !important;
  padding-bottom: 15px !important;
}

.sams-scroll{
  background-color: rgba(0, 0, 0, 0);
  /* margin: 8px; */
  padding: 4px;
  border-radius: 5px;
  /* overflow: scroll; */
  /* max-height: 500px; */
  max-height: 75vh;
  overflow-x: hidden; /* Hide horizontal scrollbar */
  overflow-y: auto;
}

.sams-scroll::-webkit-scrollbar {
    width: 6px;
}
 
.sams-scroll::-webkit-scrollbar-track {
    background-color: #e4e4e4;
    border-radius: 100px;
}
 
.sams-scroll::-webkit-scrollbar-thumb {
    background-color: #2f55d4;
    border-radius: 100px;
}
</style>