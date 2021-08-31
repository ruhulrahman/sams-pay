<template>
<div class="row cd-form">
  <div class="col-md-6">
     <label class="form-label">Company Name <span class="text-danger">*</span></label>
     <input v-model="form.cd.name" type="text" class="form-control form-control-sm" placeholder="Company Name">
  </div>
  <div class="col-md-6">
     <label class="form-label">Short Name (If any)</label>
     <input type="text" class="form-control form-control-sm" placeholder="Short Name" v-model="form.cd.short_name"/>
  </div>

  <div class="col-md-12 mt-2">
     <label class="form-label">Address<span class="text-danger">*</span></label>
     <input type="text" class="form-control form-control-sm" placeholder="Address" v-model="form.cd.address"/>
  </div>

  <div class="col-md-4 mt-2">
     <label class="form-label" >Country<span class="text-danger">*</span> </label>
     <select class="form-control form-control-sm" v-model="form.cd.country_id">
        <option value="">Select County</option>
        <option v-for="(row, index) in countries" :key="index" :value="row.id" v-html="row.name"></option>
     </select>
  </div>
  <div class="col-md-4 mt-2">
     <label class="form-label" >City<span class="text-danger">*</span></label>
     <input v-model="form.cd.city" type="text" class="form-control form-control-sm" placeholder="City" >
  </div>
  <div class="col-md-4 mt-2">
     <label class="form-label">Postcode</label>
     <input v-model="form.cd.zipcode" type="text" class="form-control form-control-sm" placeholder="Postcode"  >
  </div>

  <div class="col-md-6 mt-2">
     <label class="form-label" >Company size <span class="text-danger">*</span></label>
     <select class="form-control form-control-sm" v-model="form.cd.company_size">
        <option value="">Select Company Size</option>
        <option :value="row.id" v-for="(row, index) in list.company_sizes" :key="index" v-html="row.name"></option>
     </select>
  </div>

  <div class="col-md-6 mt-2">
     <label class="form-label">Website</label>
     <input type="url" class="form-control form-control-sm" v-model="form.cd.website" placeholder="Url">
  </div>

  <div class="col-md-6 mt-2">
     <label class="form-label">Company Logo</label>
     <input class="form-control-file" type="file" v-on:change="upload_company_logo($event)">
  </div>

  <div class="col-md-6" style="padding-top: 40px;">
     <img :src="form.cd.logo_url" height="100"/>
  </div>

</div>	
</template>

<script>


	
export default{
   props: ['base_url', 'api_token', 'countries'],
   components:{
      
   },
	data:function(){
		return {
         list:{
            company_sizes:[
               {id: '1-10', name: '1-10'},
               {id: '11-20', name: '11-20'},
               {id: '21-40', name: '21-40'},
               {id: '40+', name: '40+'}
            ]
         },
			form:{
				cd:{
					name: '',
               short_name: '',
               company_size: '',
               address: '',
               logo_media_id:'',
               country_id:'',
               city:'',
               zipcode:'',
               website:'',
               logo_url:''
				}
			}
		}
	},
	methods:{
      upload_company_logo: function(ev){

         var ref=this;
         var jq=ref.jq();

         var file=ev.target.files[0];
         var form_data=new FormData();
         form_data.append('company_logo', file);

         var url=ref.url('api/v1/agent/ajax/initial_setup_upload_company_logo');

         ref.wait_me('.form-section');

         jq.ajax({
            url: url,
            data: form_data,
            processData: false,
            contentType: false,
            type: 'POST',
            success: function(res){
               ref.form.cd.logo_media_id=res.data.logo_media_id;
               ref.form.cd.logo_url=res.data.logo_url;
           }
         }).fail(function(err){

            ref.alert(ref.err_msg(err), 'error', function(){
               ev.target.value=null;
            });

         }).always(function(){

            ref.wait_me('.form-section', 'hide');

         });

      },
      submit_company_details: function(callback){

         var ref=this;
         var form_data=ref.form.cd;
         var jq=ref.jq();
         var url=ref.url('api/v1/agent/ajax/initial_setup_update_company_details');

         ref.wait_me('.form-section');

         jq.post(url, form_data).done(function(res){

            ref.alert(res.msg, 'success', function(){

               if(callback instanceof Function){
                  callback();
               }

            });

         }).fail(function(err){

            ref.alert(ref.err_msg(err));

         }).always(function(){

            ref.wait_me('.form-section', 'hide');

         });

      }
	},
   created:function(){

      var ref=this;
      var jq=ref.jq();

      var url=ref.url('api/v1/agent/ajax/initial_setup_company_details');

      jq.get(url, function(res){

         ref.form.cd=res.data.cd;

      }).fail(function(err){

         ref.alert(ref.err_msg(err), 'error');

      });

   }

}

</script>