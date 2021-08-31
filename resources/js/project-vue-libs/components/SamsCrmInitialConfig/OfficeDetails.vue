<template>
<div>

   <div v-show="show_office_list()" class="row">
      <div class="col text-end">
         <button class="btn btn-sm btn-primary btn-pills" v-on:click="add_new_office()">
            <i class="fa fa-plus mr-1"></i>
            Add New
         </button>
      </div>
   </div>

   <div v-show="show_office_list()" class="row mt-2">
      <div class="col-md-12">
         <div class="table-responsive bg-white shadow rounded">
            <table class="table mb-0 table-center table-sm">
               <thead>
                  <tr>
                     <th class="border-bottom">#</th>
                     <th class="border-bottom">Name</th>
                     <th class="border-bottom">Country</th>
                     <!-- <th class="border-bottom">Address</th> -->
                     <th class="border-bottom text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
                  <tr v-for="(row, index) in list.offices" :key="index">
                     <td v-html="index+1"></td>
                     <td>
                        <span class="d-block" v-html="row.name"></span>
                        <span :class="row.officetype=='Head Office'?'bg-soft-primary':'bg-soft-success'" class="badge rounded-pill" v-html="row.officetype"></span>
                     </td>
                     <td v-html="row.country_name"></td>
                     <!-- <td v-html="row.address"></td> -->
                     <td class="text-center">
                        <button class="btn btn-icon btn-outline-info btn-sm" style="margin-right: 5px;" v-on:click="edit_office_info(row)">
                           <i class="fa fa-edit fa-lg"></i>
                        </button>
                        <button class="btn btn-icon btn-outline-danger btn-sm" v-on:click="delete_office_info(row)">
                           <i class="fa fa-trash fa-lg"></i>
                        </button>
                     </td>
                  </tr>
                  <tr v-show="!list.offices.length">
                     <td colspan="4" class="text-center">
                        <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                        Found no office. Please add at least one head office.
                     </td>
                  </tr>
               </tbody>
            </table>
         </div>
      </div>
   </div>

   <div v-show="flags.show_office_form" class="office-form">

      <div class="row">
         <div class="col">
            <label class="form-label">
               Office Name<span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control form-control-sm" placeholder="Office Name" v-model="form.office.name"/>
         </div>
         <div class="col">
            <label class="form-label">
               Short Name (If any)
            </label>
            <input type="text" class="form-control form-control-sm" placeholder="Short Name" v-model="form.office.short_name"/>
         </div>
      </div>

      <div class="row mt-2">
         <div class="col">
            <label class="form-label">
               Telephone<span class="text-danger">*</span>
            </label>
            <div class="input-group mb-3">
              <select class="form-control form-control-sm" v-model="form.office.telephone_code">
                 <option value="" disabled="" selected="">
                    Select Code
                 </option>
                 <option v-for="(row, index) in countries" :key="index" :value="row.phone_code_value" v-html="row.phone_code" :title="row.name"></option>
              </select>

              <input type="text" class="form-control form-control-sm" placeholder="Telephone" aria-label="Telephone"  v-model="form.office.telephone"/>
            </div>
         </div>
         <div class="col">
            <label class="form-label">
               Mobile<span class="text-danger">*</span>
            </label>
            <div class="input-group mb-3">
              <select class="form-control form-control-sm" v-model="form.office.mobile_code">
                 <option value="" disabled="" selected="">
                    Select Code
                 </option>
                 <option v-for="(row, index) in countries" :key="index" :value="row.phone_code_value" v-html="row.phone_code" :title="row.name"></option>
              </select>

              <input type="text" class="form-control form-control-sm" placeholder="Mobile" aria-label="Mobile" v-model="form.office.mobile"/>
            </div>
         </div>
      </div>

      <div class="row">
         <div class="col">
            <label class="form-label">
               Office Address <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control form-control-sm" placeholder="Address" v-model="form.office.address"/>
         </div>
      </div>

      <div class="row mt-2">
         <div class="col">
            <label class="form-label">
               City<span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control form-control-sm" placeholder="City"  v-model="form.office.city"/>
         </div>
         <div class="col">
            <label class="form-label">
               Postcode<span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control form-control-sm" placeholder="Postcode"  v-model="form.office.postcode"/>
         </div>
         <div class="col">
            <label class="form-label">
               Office Country<span class="text-danger" >*</span>
            </label>
            <select class="form-control form-control-sm" v-model="form.office.country">
               <option value="" disabled="" selected="">
                  Select Country
               </option>
               <option v-for="(row, index) in countries" :key="index" :value="row.id" v-html="row.name"></option>
            </select>
         </div>
      </div>

      <div class="row mt-2">

         <div class="col">
            <label class="form-label">
               Business Email <span class="text-danger">*</span>
            </label>
            <input type="email" class="form-control form-control-sm" placeholder="Email Address" v-model="form.office.email"/>
         </div>

         <div class="col">
            <label class="form-label">
               Set Timezone<span class="text-danger">*</span>
            </label>
            <select class="form-control form-control-sm" v-model="form.office.timezone">
               <option value="" disabled="" selected="">
                  Select Timezone
               </option>
               <option v-for="(row, index) in list.timezones" :key="index" :value="row.offset" v-html="row.text"></option>
            </select>
         </div>

         <div class="col">
            <label class="form-label semibold" for="facebook">
               Working Hour
               <span class="text-danger">*</span>
            </label>
            <div class="input-group">
               <flat-pickr
                  :config="config.flatpickr_time"
                  class="form-control form-control-sm"
                  placeholder="Start"
                  v-model="form.office.working_start"
               ></flat-pickr>
               <flat-pickr
                  :config="config.flatpickr_time"
                  class="form-control form-control-sm"
                  placeholder="End"
                  v-model="form.office.working_end"
               ></flat-pickr>
            </div>
         </div>

      </div>

      <div class="row mt-2">
         <div class="col">
            <label class="form-label">
               Working Days<span class="text-danger">*</span>
            </label>

            <div class="d-block">
               <div v-for="value in list.working_days" class="form-check form-check-inline" style="padding-left: 0px;" :key="value">
                   <div class="mb-0">
                     <div class="form-check">
                        <input class="form-check-input" type="checkbox" v-model="form.office.working_days" :value="value" :id="value">
                        <label class="form-check-label" :for="value" v-html="value"></label>
                     </div>
                   </div>
               </div>
            </div>

         </div>
      </div>

      <div class="row mb-4 mt-2">
         <div class="col" v-show="!flags.head_office_exists">
            <div class="form-check form-check-inline mt-2" style="padding-left: 0px;">
               <div class="mb-0">
                  <div class="form-check">
                     <input class="form-check-input" type="checkbox" id="as_head_office" v-model="form.office.head_office">
                     <label class="form-check-label" for="as_head_office">
                        Add this office as head office
                     </label>
                  </div>
               </div>
            </div>
         </div>
         <div class="col text-end">
            <button type="button" class="btn btn-light btn-pills" style="margin-right: 5px;" v-on:click="close_office_form()">
               Cancel
            </button>
            <button type="button" class="btn btn-success btn-pills" v-on:click="store_office()">
               Save
            </button>
         </div>
      </div>

   </div> <!-- End of office form -->

   <div v-show="flags.show_delete_confirmation" class="delete-confirmation mt-2 mb-4">
      <div class="row mb-4" v-show="form.delete_office.is_head_office">
         <div class="col-md-10 offset-1">
            <label for="form-label">Assign New Head Office</label>
            <select class="form-control form-control-sm" v-model="form.delete_office.new_head_office_id">
               <option value="" disabled="" selected="">
                  Select new head office
               </option>
               <option v-show="row.id!=form.delete_office.office_id" v-for="(row, index) in list.offices" :key="index" :value="row.id" v-html="row.name"></option>
            </select>
         </div>
      </div>

      <div class="row">
         <div class="col text-center">
            <h6>To delete <strong class="text-danger" v-html="form.delete_office.office_name"></strong> office related information <br> please press YES to confirm NO to cancel</h6>
         </div>
      </div>
      <div class="row">
         <div class="col text-center">
            <button type="button" class="btn btn-danger btn-pills" style="margin-right: 5px;" v-on:click="confirmed_office_delete()">
               YES
            </button>
            <button type="button" class="btn btn-light btn-pills" v-on:click="cancel_office_delete()">
               NO
            </button>
         </div>
      </div>
   </div>

</div>
</template>

<script>

//import swal from 'bootstrap-sweetalert';
import timezones from '../../src/custom/timezones.json';

   
export default {
   name: 'office-details',
   props: [
      'countries',
      'api_token',
      'base_url'
   ],
   data: function(){
      return {
         list:{
            offices:[],
            working_days:[],
            timezones: timezones
         },
         flags:{
            show_office_form: false,
            head_office_exists: false,
            show_delete_confirmation: false
         },
         config:{
            flatpickr_time:{
               //wrap: true,
               enableTime: true,
               noCalendar: true,
               dateFormat: "h:i K"
            }
         },
         form:{
            office:{
               id:'',
               name:'',
               short_name:'',
               country:'',
               telephone_code:'',
               telephone:'',
               mobile_code:'',
               mobile:'',
               email:'',
               address:'',
               city:'',
               postcode:'',
               timezone:'',
               working_start:'',
               working_end:'',
               working_days:[],
               head_office: false
            },
            delete_office:{
               office_name:'',
               office_id: null,
               is_head_office:false,
               new_head_office_id: ''
            }
         }
      };
   },
   methods:{
      show_office_list: function(){
         var ref=this;

         if(ref.flags.show_office_form){
            return false;
         }

         if(ref.flags.show_delete_confirmation){
            return false
         }

         return true;

      },
      reset_forms: function(){

         var form=this.form;
         var office=form.office;
         var delete_office=form.delete_office;
         
         office.id='';
         office.name='';
         office.short_name='';
         office.country='';
         office.telephone_code='';
         office.telephone='';
         office.mobile_code='';
         office.mobile='';
         office.email='';
         office.address='';
         office.city='';
         office.postcode='';
         office.timezone='';
         office.working_start='';
         office.working_end='';
         office.working_days=[];

         delete_office.office_name='';
         delete_office.office_id=null;
         delete_office.is_head_office=false;
         delete_office.new_head_office_id='';

      },
      fetch_office_data: function(){

         var ref=this;
         var jq=ref.jq();
         var url=ref.url('api/v1/agent/ajax/initial_setup_offices');

         jq.get(url, function(res){

            ref.list.offices=res.data.offices;
            ref.list.working_days=res.data.working_days;
            ref.flags.head_office_exists=res.data.head_office_exists;

            if(ref.flags.head_office_exists){

               ref.$emit('step-completed', {
                  index: 1
               });

            }

         }).fail(function(err){

            ref.alert(ref.err_msg(err), 'error');

         });

      },
      add_new_office: function(){

         var ref=this;
         ref.flags.show_office_form=true;
         ref.$emit('toggle-next-prev');

      },
      edit_office_info: function(row){

         this.form.office=this.clone(row);
         this.flags.show_office_form=true;
         this.$emit('toggle-next-prev');

      },
      close_office_form: function(){

         var ref=this;
         ref.flags.show_office_form=false;
         ref.reset_forms();
         ref.$emit('toggle-next-prev');

      },
      store_office: function(){

         var ref=this;
         var jq=ref.jq();
         var url=ref.url('api/v1/agent/ajax/initial_setup_add_edit_office');
         var form_data=ref.form.office;

         ref.wait_me('.form-section');

         jq.post(url, form_data, function(res){

            ref.fetch_office_data();
            ref.flags.show_office_form=false;
            ref.reset_forms();
            ref.$emit('toggle-next-prev');

            ref.alert(res.msg);

         }).fail(function(err){

            ref.alert(ref.err_msg(err), 'error');

         }).always(function(){

            ref.wait_me('.form-section', 'hide');

         });

      },
      delete_office_info: function(office){

         var ref=this;

         ref.flags.show_delete_confirmation=true;
         ref.form.delete_office.office_id=office.id;
         ref.form.delete_office.office_name=office.name;

         if(office.officetype=='Head Office'){
            ref.form.delete_office.is_head_office=true;
         }

         ref.$emit('toggle-next-prev');

      },
      confirmed_office_delete: function(){

         var ref=this;
         var url=ref.url('api/v1/agent/ajax/initial_setup_delete_office');
         var jq=ref.jq();
         var form_data=ref.form.delete_office;

         ref.wait_me('.form-section');

         jq.post(url, form_data, function(res){

            ref.fetch_office_data();
            ref.alert(res.msg);

            ref.reset_forms();
            ref.flags.show_delete_confirmation=false;
            ref.$emit('toggle-next-prev');

         }).fail(function(err){

            ref.alert(ref.err_msg(err), 'error');

         }).always(function(){

            ref.wait_me('.form-section', 'hide');

         });

      },
      cancel_office_delete: function(){

         var ref=this;
         ref.reset_forms();
         ref.flags.show_delete_confirmation=false;
         ref.$emit('toggle-next-prev');

      }
   },

   created: function(){

      this.fetch_office_data();

   }

}
</script>