import Vue from 'vue';
import vueCustomElement from 'vue-custom-element';
import VueFlatPickr from 'vue-flatpickr-component';
import helperMixin from './helper_mixin.js';
import VTooltip from 'v-tooltip';
//import App from './App.vue';


//import SamsCrmDirectLeads from '../components/SamsCrmDirectLeads.vue';
//import SamsCrmConvertedLeads from '../components/SamsCrmConvertedLeads.vue';
//import SamsCrmNotperspectiveLeads from '../components/SamsCrmNotperspectiveLeads.vue';
//import SamsCrmSubLeads from '../components/SamsCrmSubLeads.vue';
//import SamsCrmInitialConfig from '../components/SamsCrmInitialConfig.vue';
import SamsPayUniversity from '../components/SamsPayUniversity.vue';


// Configure Vue to ignore the element name when defined outside of Vue.

/*Vue.config.ignoredElements=[
  'sams-crm-direct-leads',
  'sams-crm-converted-leads',
  'sams-crm-notperspective-leads',
];*/

// Enable the plugin
Vue.use(vueCustomElement);
Vue.use(VueFlatPickr);
Vue.use(VTooltip);
Vue.mixin(helperMixin);

//Some text

// Register your component

//Vue.customElement('sams-crm-direct-leads', SamsCrmDirectLeads, {});
//Vue.customElement('sams-crm-converted-leads', SamsCrmConvertedLeads, {});
//Vue.customElement('sams-crm-notperspective-leads', SamsCrmNotperspectiveLeads, {});
//Vue.customElement('sams-crm-sub-leads', SamsCrmSubLeads, {});
//Vue.customElement('sams-crm-initial-config', SamsCrmInitialConfig, {});
Vue.customElement('sams-pay-university', SamsPayUniversity, {});

/*new Vue({
  el: "#app",
  render: function(h){
    return h(App);
  }
});*/