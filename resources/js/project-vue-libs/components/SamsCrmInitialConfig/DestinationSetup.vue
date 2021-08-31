<template>
<div>

   <div class="row mb-3 gx-2">
      <div class="col-10">
         <treeselect v-model="form.temp.destinations" :multiple="true" :options="treeselect_countries" placeholder="Select Destinations..."/>
      </div>
      <div class="col">
         <button type="button" class="btn btn-success btn-sm w-100" style="height: 35px;" v-on:click="add_destinations()">
            Add
         </button>
      </div>
   </div>

   <div class="row">
      <div class="col-md-4 col-sm-12">
         <h6>List of Destination</h6>
      </div>
   </div>

   <div class="row gx-2">
      <div class="col-md-4 mt-2" v-for="(row, index) in destinations" :key="index">
         <div class="card">
            <div class="card-body p-2">

               <img :src="row.flag_url" class="rounded-circle" height="24" style="margin-right: 5px;" />
               <strong v-html="limit_str(row.name, 12)"></strong>

               <span class="float-end badge rounded-pill bg-soft-danger hand" v-on:click="remove_destination(row)">
                  <i class="fa fa-times"></i>
               </span>

            </div>
         </div>
      </div>
      <div v-show="!destinations.length" class="col mt-2 text-center">
         <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
         Destination list is empty. Add destinations from countries dropdown.
      </div>
   </div>

</div>
</template>

<script>

import Treeselect from '@riophae/vue-treeselect';
import swal from 'bootstrap-sweetalert';

export default {

   name: 'DestinationSetup',
   props:[
      'base_url',
      'api_token',
      'countries'
   ],
   components:{
      Treeselect
   },
   data: function(){
      return {
         list:{
            destinations:[]
         },
         form:{
            temp:{
               destinations:[]
            }
         }
      }
   },
   methods:{
      fetch_destinations: function(){

         var ref=this;
         var jq=ref.jq();

         var url=ref.url('api/v1/agent/ajax/initial_setup_market_countries');

         ref.wait_me('.form-section');
         
         jq.get(url, function(res){

            ref.list.destinations=res.data.destinations;

         }).fail(function(err){
            ref.alert(ref.err_msg(err), 'error');
         }).always(function(){
            ref.wait_me('.form-section', 'hide');
         });

      },
      add_destinations: function(){

         var ref=this;
         var jq=ref.jq();

         var url=ref.url('api/v1/agent/ajax/initial_setup_market_countries');

         ref.wait_me('.form-section');
         
         jq.post(url, ref.form.temp, function(res){

            ref.alert(res.msg, 'success', function(){

               ref.list.destinations=res.data.destinations;
               ref.form.temp.destinations=[];

            });

         }).fail(function(err){
            ref.alert(ref.err_msg(err), 'error');
         }).always(function(){
            ref.wait_me('.form-section', 'hide');
         });

      },
      remove_destination: function(country){

         var ref=this;
         var jq=ref.jq();

         var url=ref.url('api/v1/agent/ajax/initial_setup_remove_destination');

         var form_data={
            country_id: country.id
         }

         swal({
           title: "Are you sure?",
           text: "To remove "+country.name+" destination press YES to confirm or NO to cancel.",
           type: "warning",
           showCancelButton: true,
           confirmButtonClass: "btn-danger",
           cancelButtonClass: "btn-light",
           confirmButtonText: "YES",
           cancelButtonText: "NO"
         },
         function(isConfirm) {
            if(isConfirm){

               ref.wait_me('.form-section');

               jq.post(url, form_data, function(res){

                  ref.list.destinations=res.data.destinations;
                  ref.alert(res.msg);

               }).fail(function(err){
                  ref.alert(ref.err_msg(err), 'error');
               }).always(function(){
                  ref.wait_me('.form-section', 'hide');
               });
             
            }
         });

      }
   },
   computed:{
      treeselect_countries: function(){

         var result=[];

         this.countries.forEach(function(row){
            result.push({
               id: row.id,
               label: row.name
            });
         });

         return result;

      },
      destinations: function(){

         var ref=this;
         var result=[];
         var destinations=ref.list.destinations;

         result=ref.countries.filter(function(row){
            return destinations.includes(row.id);
         });

         return result;

      }

   },
   created: function(){

      this.fetch_destinations();

   }

}
   
</script>