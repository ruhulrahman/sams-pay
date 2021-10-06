import Vue from 'vue';
//import vueCustomElement from 'vue-custom-element';
import VueFlatPickr from 'vue-flatpickr-component';
import helperMixin from './helper_mixin.js';
import VTooltip from 'v-tooltip';
import App from './App.vue';
//import VueRouter from 'vue-router';
//import Vuex from 'vuex'

import VueSweetalert2 from 'vue-sweetalert2';

// If you don't need the styles, do not connect
import 'sweetalert2/dist/sweetalert2.min.css';

Vue.use(VueSweetalert2);

// V-select 
import vSelect from 'vue-select'
import 'vue-select/dist/vue-select.css';
Vue.component('v-select', vSelect)

Vue.use(VueFlatPickr);
Vue.use(VTooltip);
Vue.mixin(helperMixin);
//Vue.use(VueRouter);
//Vue.use(Vuex);

/*const store=new Vuex.Store({
  state:{
    base_url:'',
    api_url:'',
    api_token:'',
    api_key:'',
    site:{}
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
    setApiKey: function(state, value){
      state.api_key=value;
    },
    setSiteInfo: function(state, value){
      state.site=value;
    }
  }
});*/

//Vue.prototype.$base_url='Some text';

// Register your component

//Vue.customElement('sams-crm-direct-leads', SamsCrmDirectLeads, {});
//Vue.customElement('sams-crm-converted-leads', SamsCrmConvertedLeads, {});
//Vue.customElement('sams-crm-notperspective-leads', SamsCrmNotperspectiveLeads, {});
//Vue.customElement('sams-crm-sub-leads', SamsCrmSubLeads, {});
//Vue.customElement('sams-crm-initial-config', SamsCrmInitialConfig, {});

new Vue({
  //store,
  el: "#app",
  render: function(h){
    return h(App);
  }
});