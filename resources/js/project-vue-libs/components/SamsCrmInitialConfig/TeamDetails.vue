<template>
<div>

   <div class="row mt-2" v-show="flags.show_employee_list">
      <div class="col">
         <div class="p-0">
            <div class="table-responsive bg-white shadow rounded mb-2" v-for="(row, index) in list.offices" :key="index">

               <table class="table table-sm mb-0 table-center">

                  <thead>
                     <tr class="bg-light">
                        <th class="border-bottom text-center" width="30">
                           <img :src="row.country_flag_url" class="rounded-circle" height="24" />
                        </th>
                        <th colspan="2" class="border-bottom">
                           <span v-html="row.name" style="margin-right: 5px;"></span>
                           <span class="badge rounded-pill bg-soft-info hand" v-on:click="row.expand_sublist=!row.expand_sublist">
                              <strong v-html="row.employees.length"></strong>
                              Agent
                              <i v-show="row.expand_sublist" class="fa fa-minus-circle" aria-hidden="true"></i>
                              <i v-show="!row.expand_sublist" class="fa fa-plus-circle" aria-hidden="true"></i>

                           </span>

                        </th>
                        <th class="text-end border-bottom">
                           <button class="btn btn-sm btn-warning" v-on:click="add_employee(row.id)">
                              Add Agent
                           </button>
                        </th>
                     </tr>
                  </thead>

                  <tbody v-show="row.expand_sublist">
                     <tr v-for="(employee, inner_index) in row.employees" :key="inner_index">
                        <td class="border-bottom" colspan="2" v-html="employee.name"></td>
                        <td class="border-bottom" v-html="employee.email"></td>
                        <td class="border-bottom text-end">
                           <button class="btn btn-icon btn-outline-info btn-sm" style="margin-right: 5px;" v-on:click="edit_employee(employee)">
                              <i class="fa fa-edit fa-lg"></i>
                           </button>
                           <button class="btn btn-icon btn-outline-danger btn-sm">
                              <i class="fa fa-trash fa-lg"></i>
                           </button>
                        </td>
                     </tr>
                  </tbody>

                  <tbody v-show="!row.employees.length">
                     <tr>
                        <td colspan="4" class="text-center border-bottom">
                           <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                           Found no team members
                        </td>
                     </tr>
                  </tbody>

               </table>

            </div>
         </div>
      </div>
   </div>

   <div class="add-edit-emplyee-form" v-show="flags.show_employee_form">

      <div class="row">
         <div class="col">
            <label class="form-label">
               Given Name<span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control form-control-sm" placeholder="Given Name" v-model="form.employee.given_name"/>
         </div>
         <div class="col">
            <label class="form-label">
               Family Name<span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control form-control-sm" placeholder="Family Name" v-model="form.employee.family_name"/>
         </div>
      </div>

      <div class="row mt-2">
         <div class="col">
            <label class="form-label">
               Email<span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control form-control-sm" placeholder="Email Address" v-model="form.employee.email"/>
         </div>
         <div class="col">
            <label class="form-label">
               Designation<span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control form-control-sm" placeholder="Designation" v-model="form.employee.designation"/>
         </div>
      </div>

      <div class="row mt-2">
         <div class="col-6">
            <label class="form-label">
               User Type<span class="text-danger">*</span>
            </label>
            <select class="form-control form-control-sm" v-model="form.employee.role">
               <option value="" disabled="">Select User Type</option>
               <option v-for="(role, index) in list.roles" :key="index" :value="role.id" v-html="role.name"></option>
            </select>
         </div>
         <div class="col" v-if="form.employee.role==2 || form.employee.role==1">
            <label class="form-label">
               Select Offices<span class="text-danger">*</span>
            </label>
            <treeselect v-model="form.employee.offices" :multiple="true" :options="treeselect_offices"/>
         </div>
      </div>

      <div class="row mb-4 mt-3">
         <div class="col text-end">
            <button type="button" class="btn btn-light btn-pills" style="margin-right: 5px;" v-on:click="close_employee_form()">
               Cancel
            </button>
            <button type="button" class="btn btn-success btn-pills" v-on:click="store_employee_info()">
               Save
            </button>
         </div>
      </div>

   </div>

</div>
</template>

<script>

import Treeselect from '@riophae/vue-treeselect';

export default{
   components:{
      Treeselect
   },
   props: [
      'base_url',
      'api_token'
   ],
   data: function(){

      return {
         list:{
            offices:[],
            roles:[]
         },
         flags:{
            show_employee_form: false,
            show_employee_list: true
         },
         form:{
            employee:{
               id:'',
               office_id:'',
               given_name:'',
               family_name:'',
               designation:'',
               role:'',
               offices:[]
            }
         }
      }

   },
   methods:{
      reset_forms: function(){

         var form=this.form;
         var employee=form.employee;

         employee.id='';
         employee.office_id='';
         employee.given_name='';
         employee.family_name='';
         employee.designation='';
         employee.role='';

      },
      add_employee: function(office_id){

         var ref=this;
         ref.flags.show_employee_form=true;
         ref.flags.show_employee_list=false;

         ref.form.employee.office_id=office_id;
         ref.$emit('toggle-next-prev');


      },
      edit_employee: function(row){

         var ref=this;
         ref.flags.show_employee_form=true;
         ref.flags.show_employee_list=false;

         ref.form.employee=ref.clone(row);
         ref.$emit('toggle-next-prev');

      },
      fetch_employee_data: function(){

         var ref=this;
         var jq=ref.jq();
         var url=ref.url('api/v1/agent/ajax/initial_setup_employees');

         jq.get(url, function(res){

            ref.list.offices=res.data.offices;
            ref.list.roles=res.data.roles;

         }).fail(function(err){

            ref.alert(ref.err_msg(err), 'error');

         });

      },
      close_employee_form: function(){

         var ref=this;
         ref.flags.show_employee_form=false;
         ref.flags.show_employee_list=true;

         ref.reset_forms();
         ref.$emit('toggle-next-prev');      

      },
      store_employee_info: function(){

         var ref=this;
         var jq=ref.jq();
         var url=ref.url('api/v1/agent/ajax/initial_setup_add_edit_employee');
         var form_data=ref.form.employee;

         ref.wait_me('.form-section');

         jq.post(url, form_data, function(res){

            ref.fetch_employee_data();
            ref.flags.show_employee_form=false;
            ref.flags.show_employee_list=true;
            ref.reset_forms();
            ref.$emit('toggle-next-prev');

            ref.alert(res.msg);

         }).fail(function(err){

            ref.alert(ref.err_msg(err), 'error');

         }).always(function(){

            ref.wait_me('.form-section', 'hide');

         });

      }
   },
   computed:{

      treeselect_offices: function(){

         var offices=[];

         this.list.offices.forEach(function(row){
            offices.push({
               id: row.id,
               label: row.name
            });
         });

         return offices;

      }

   },
   created: function(){

      this.fetch_employee_data();

   }

}
</script>