<template>
<div class="bg-container">
   <div class="container-fluid">

      <div class="row">

         <div class="col-md-3 bg-blue p-3">
            Some Text
         </div>

         <div class="col-md-6 bg-white form-section">

            <div class="row mt-3">
               <div class="col px-4">
                 <h6>
                  <span v-html="active_step.row.step"></span>. <span v-html="active_step.row.name"></span>
                 </h6>
               </div>
               <div class="col px-4 text-end">
                  <h6 class="text-blue">
                     STEP: <span v-html="active_step.row.step"></span>/7
                  </h6>
               </div>
            </div>

           <div class="row">
              <div class="col px-4">

                 <company-details :base_url="base_url" :api_token="api_token" v-show="active_step.index==0" :countries="countries" ref="cd"></company-details>

                 <office-details :base_url="base_url" :api_token="api_token" v-show="active_step.index==1" v-on:toggle-next-prev="toggle_next_prev()" v-on:step-completed="set_step_completed($event)" :countries="countries"></office-details>

                 <team-details ref="team_details" :base_url="base_url" :api_token="api_token" v-show="active_step.index==2" v-on:toggle-next-prev="toggle_next_prev()"></team-details>

                 <preference ref="preference" :base_url="base_url" :api_token="api_token" v-show="active_step.index==3" v-on:skip-step="set_skip_step($event)" v-on:step-completed="set_step_completed($event)"></preference>

                 <destination-setup v-show="active_step.index==4" :base_url="base_url" :api_token="api_token" :countries="countries"></destination-setup>

                 <add-institutes ref="add_universities" v-show="active_step.index==5" :base_url="base_url" :api_token="api_token" :countries="countries"></add-institutes>

                 <final-confirmation :base_url="base_url" :api_token="api_token" v-show="active_step.index==6"></final-confirmation>

              </div>
           </div>

            <div v-show="flags.show_next_prev" class="row">
               <div class="col mt-4 mb-4 px-4">
                  <button v-show="active_step.index!=0" type="button" class="btn btn-primary btn-pills" v-on:click="goto_previous_step()">
                     <i style="font-size:15px" class="fa">&#xf177;</i>
                     Previous
                  </button>                       
               </div>
               <div class="col text-end mt-4 mb-4 px-4">
                  <button v-show="active_step.index!=6" type="button" class="btn btn-primary btn-pills" v-on:click="goto_next_step()">
                     Next
                     <i style="font-size:15px" class="fa">&#xf178;</i>
                  </button> 
               </div>
            </div>

         </div>

         <div class="col-md-3 d-none d-sm-block">
            <div class="bg-blue p-3" style="margin-left: 20px; height: 100%;">
               Some Text
            </div>
         </div>

      </div>
   </div>

</div>
</template>

<script>

import CompanyDetails from './SamsCrmInitialConfig/CompanyDetails.vue';
import OfficeDetails from './SamsCrmInitialConfig/OfficeDetails.vue';
import TeamDetails from './SamsCrmInitialConfig/TeamDetails.vue';
import Preference from './SamsCrmInitialConfig/Preference.vue';
import DestinationSetup from './SamsCrmInitialConfig/DestinationSetup.vue';
import AddInstitutes from './SamsCrmInitialConfig/AddInstitutes.vue';
import FinalConfirmation from './SamsCrmInitialConfig/FinalConfirmation.vue';

//import Paginate from 'vuejs-paginate'

export default {
	name: 'sams-crm-initial-config',
	props: ['base_url', 'api_token'],
	components: {
		//'paginate': Paginate,
		CompanyDetails,
      OfficeDetails,
      TeamDetails,
      Preference,
      DestinationSetup,
      AddInstitutes,
      FinalConfirmation
	},
	data: function(){
		return {
         countries:[],
         steps:[
            {
               step: 1,
               name: 'Set Your Company Details',
               completed: false,
               skip: false
            },{
               step: 2,
               name: 'Set Your Office Details',
               completed: false,
               skip: false
            },{
               step: 3,
               name: 'Set Team Details',
               completed: true,
               skip: false
            },{
               step: 4,
               name: 'Set Your Preference',
               completed: false,
               skip: false
            },{
               step: 5,
               name: 'Set Destinations',
               completed: true,
               skip: false
            },{
               step: 6,
               name: 'Add Institutes',
               completed: true,
               skip: false
            },{
               step: 7,
               name: 'Confirmation',
               completed: false,
               skip: false
            }
         ],
         active_step: {
            index: 0,
            row: null
         },
         flags: {
            show_next_prev: true
         }
		}
	},
	methods:{
      next_step: function(){

         var ref=this;
         var a_step=ref.active_step;

         if(!a_step.row.completed){

            ref.alert('Sorry! this step is not completed yet.', 'error');
            return false;

         }

         if(a_step.index < ref.steps.length){
            a_step.index++;
            var next_step=ref.steps[a_step.index];

            if(next_step.skip==true){
               ref.next_step();
            }else{
               a_step.row=ref.steps[a_step.index];
            }


         }

      },
      goto_next_step: function(){

         var ref=this;
         var a_step=ref.active_step;

         /*if(!ref.active_step.row.completed){
            ref.alert('Please! complete current step first', 'warning');
            return false;
         }*/

         if(a_step.index==0){

            ref.$refs.cd.submit_company_details(function(){

               a_step.row.completed=true;
               ref.next_step();

            });

         }else if(a_step.index==1){

            ref.$refs.team_details.fetch_employee_data();
            ref.next_step();

         }else if(a_step.index==4){

            ref.$refs.add_universities.fetch_destinations();
            ref.next_step();

         }else{

            ref.next_step();

         }

         //alert(ref.a_step.index);

      },
      goto_previous_step: function(){

         var ref=this;

         if(ref.active_step.index > 0){
            ref.active_step.index--;
            var prev_step=ref.steps[ref.active_step.index];

            if(prev_step.skip==true){
               ref.goto_previous_step();
            }else{
               ref.active_step.row=ref.steps[ref.active_step.index];
            }
         }

         //alert(ref.active_step.index);

      },
      toggle_next_prev: function(){
         this.flags.show_next_prev=!this.flags.show_next_prev;
      },
      set_step_completed: function(val){

         this.steps[val.index].completed=true;

      },
      set_skip_step: function(val){
         
         this.steps[val.index].skip=val.skip;

      }
   }, //End of methods
	computed:{},
	created:function(){

      var ref=this;

      ref.active_step.index=0;
      ref.active_step.row=ref.steps[0];

      ref.ajax_setup();

      var jq=ref.jq();
      var url=ref.url('api/v1/agent/ajax/initial_setup_countries');

      jq.get(url, function(res){

         ref.countries=res.data.countries;

      }).fail(function(err){

         ref.alert(ref.err_msg(err), 'error');

      });

   }
}
</script>

<style>
@import '../static/landrick/css/bootstrap.min.css';
@import '../static/landrick/css/materialdesignicons.min.css';
@import 'https://unicons.iconscout.com/release/v3.0.6/css/line.css';
@import "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css";
@import "../static/landrick/css/style.css";
@import "../static/landrick/css/style.css";
@import "../static/waitMe/waitMe.min.css";
@import "~flatpickr/dist/flatpickr.min.css";
@import "~noty/lib/noty.css";
@import "~noty/lib/themes/sunset.css";
@import "~bootstrap-sweetalert/dist/sweetalert.css";
@import "~@riophae/vue-treeselect/dist/vue-treeselect.css";


.bg-container{
   padding: 50px;
   height: 100%;
}

.hand{
   cursor: pointer;
}

body{
   background-color: #bcc7cf;
}

</style>