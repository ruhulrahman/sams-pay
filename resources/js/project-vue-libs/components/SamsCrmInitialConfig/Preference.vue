<template>
<div>

   <div class="row mb-2 hand" v-on:click="form.pref.decision='samsglobal_agreement'">
      <div class="card">
         <div class="row p-3" :class="form.pref.decision=='samsglobal_agreement'?'border-primary':''">
            <div class="col-10">
               I want SAMS Global to help with university agreements
            </div>
            <div class="col">
               <div class="form-check form-switch text-end">
                  <input class="form-check-input" name="preference" type="radio" id="flexSwitchCheckDefault" v-model="form.pref.decision" value="samsglobal_agreement">
                  <!-- <label class="form-check-label" for="flexSwitchCheckDefault">Default switch checkbox input</label> -->
               </div>
            </div>
         </div>
      </div>
   </div>

   <div class="row mb-2 hand" v-on:click="form.pref.decision='own_uni_agreement'">
      <div class="card">
         <div class="row p-3" :class="form.pref.decision=='own_uni_agreement'?'border-primary':''">
            <div class="col-10">
               I have my own university agreement
            </div>
            <div class="col">
               <div class="form-check form-switch text-end">
                  <input class="form-check-input" name="preference" type="radio" id="flexSwitchCheckDefault" v-model="form.pref.decision" value="own_uni_agreement">
                  <!-- <label class="form-check-label" for="flexSwitchCheckDefault">Default switch checkbox input</label> -->
               </div>
            </div>
         </div>
      </div>
   </div>

</div>
</template>

<script>

export default{
   name: 'Preference',
   props:[
      'base_url', 'api_token'
   ],
   data: function(){
      return {
         form:{
            pref:{
               decision: ''
            }
         },
         flag:{
            pref_loaded: 0
         }
      }
   },
   methods:{
      fetch_preference_setup: function(){

         var ref=this;
         var jq=ref.jq();
         var url=ref.url('api/v1/agent/ajax/initial_setup_preference');

         jq.get(url, function(res){

            var decision=res.data.decision;
            ref.form.pref.decision=decision;

            if(decision){

               ref.$emit('step-completed', {
                  index: 3
               });

               if(decision=='samsglobal_agreement'){

                  ref.$emit('skip-step', {
                     index: 4,
                     skip: true 
                  });

                  ref.$emit('skip-step', {
                     index: 5,
                     skip: true
                  });

               }else if(decision=='own_uni_agreement'){

                  ref.$emit('skip-step', {
                     index: 4,
                     skip: false
                  });

                  ref.$emit('skip-step', {
                     index: 5,
                     skip: false
                  });

               }

            }

         }).fail(function(err){
            ref.alert(ref.err_msg(err), 'error');
         }).always(function(){
            ref.flag.pref_loaded++;
            ref.wait_me('.form-section', 'hide');
         });

      }
   },
   watch:{
      form:{
         deep: true,
         handler: function(val){

            //console.log(val.pref.decision);
            var ref=this;

            if(ref.flag.pref_loaded < 2){
               ref.flag.pref_loaded++;
               return false;
            }

            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/initial_setup_set_preference');
            var form_data=val.pref;

            jq.post(url, form_data, function(res){

               ref.alert(res.msg)
               ref.$emit('step-completed');

            }).fail(function(err){
               ref.alert(ref.err_msg(err), 'error');
            }).always(function(){
               ref.wait_me('.form-section', 'hide');
            });

            if(val.pref.decision=='samsglobal_agreement'){

               this.$emit('skip-step', {
                  index: 4,
                  skip: true 
               });

               this.$emit('skip-step', {
                  index: 5,
                  skip: true
               });

            }else if(val.pref.decision=='own_uni_agreement'){

               this.$emit('skip-step', {
                  index: 4,
                  skip: false
               });

               this.$emit('skip-step', {
                  index: 5,
                  skip: false
               });

            }
            
         }
      }
   },
   created: function(){

      var ref=this;
      ref.fetch_preference_setup();

   }
}

</script>

<style>
   .border-primary{
      border: 2px solid #2f55d4;
   }
</style>