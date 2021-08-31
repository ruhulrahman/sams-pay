<template>
	<div>

		<div class="row gx-2">
			<div class="col-10">
				<treeselect v-model="form.add_unis.unis" :multiple="true" :options="list.unis" placeholder="Select destination and add institutes..."/>
			</div>
			<div class="col">
				<button type="button" class="btn btn-success btn-sm w-100" style="height: 35px;" v-on:click="add_agent_unis()">
					Add
				</button>
			</div>
		</div>

		<div class="row mt-2 gx-2">
			<div class="col-4">
				<div class="table-responsive bg-white shadow rounded">
					<table class="table mb-0 table-center">
						<thead>
							<tr class="bg-soft-info">
								<th scope="col" class="border-bottom text-center">
									<strong>Destinations</strong>
								</th>
							</tr>
						</thead>
						<tbody>
							<tr class="hand" v-for="(row, index) in destinations" :key='index'  v-on:click="select_destination(row)">
								<th scope="row" :class="row.id==form.add_unis.country_id?'selected-country':''">
									<img :src="row.flag_url" class="rounded-circle" height="24" style="margin-right: 5px;" />
									<small v-html="limit_str(row.name, 18)"></small>
								</th>
							</tr>
						</tbody>
					</table>
				</div>
			</div>

			<div class="col">

				<!-- <div class="row gx-2" v-show="form.add_unis.country_id">
					<div class="col-10">
						<treeselect v-model="form.add_unis.unis" :multiple="true" :options="list.unis" placeholder="Add Institutes..."/>
					</div>
					<div class="col">
						<button type="button" class="btn btn-success btn-sm w-100" style="height: 35px;">
							Add
						</button>
					</div>
				</div>

				<div class="row gx-3 mt-2 c-scroll" style="max-height: 400px; overflow-y: scroll;">
					<div class="col-md-5 mt-3" v-for="(uni, index) in agent_unis" :key="index">
						<div class="card">
							<div class="card-body p-0 text-center">
								<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-light border hand" v-on:click="alert('Working...')">
									<i class="fa fa-times text-danger"></i>
								</span>
								<img :src="uni.logo" width="40">
								<p class="p-0 mt-2 mb-0" style="line-height: 16px;" ><small v-html="uni.name"></small></p>
								<span class="badge badge-pills bg-soft-primary mb-2" v-html="uni.type"></span>
							</div>
						</div>
					</div>
				</div> -->

				<div class="row">
					<div class="col">

						<div class="card bg-soft-info shadow border mb-2" v-show="agent_unis.length">
							<div class="card-body p-2 text-center">
								<strong style="margin-right: 5px;">Selected Institute List</strong>
								<span class="badge rounded-pill bg-info" v-html="agent_unis.length"></span>
							</div>
						</div>

						<div class="table-responsive bg-white shadow rounded c-scroll" style="max-height: 450px;">
							<table class="table mb-0 table-center">
								<tbody>
									<tr v-for="(uni, index) in agent_unis" :key="index">
										<td class="text-center" width="20%">
											<img :src="uni.logo" width="32"/>
										</td>
										<td>											
											<small v-html="uni.name"></small><br>
											<span class="badge rounded-pill bg-soft-primary mb-2" v-html="uni.type"></span>
										</td>
										<td class="text-center">
											<!-- <i class="fa fa-times text-danger hand"></i> -->
											<span class="float-end badge rounded-pill bg-soft-danger hand" v-on:click="remove_agent_uni(uni)">
												<i class="fa fa-times"></i>
											</span>
										</td>
									</tr>
									<tr v-show="!agent_unis.length">
										<th class="text-center">
											<i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
											Found no selected institute. Please add institute form dropdown.
										</th>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>

			</div>

		</div>
	</div>
</template>

<script>

	import Treeselect from '@riophae/vue-treeselect';
	import swal from 'bootstrap-sweetalert';
	
	export default {
		name: 'AddInstitutes',
		props: ['base_url', 'api_token', 'countries'],
		components:{
			Treeselect
		},
		data: function(){
			return {
				list:{
					destinations:[],
					unis:[],
					agent_unis:[
						1158
					]
				},
				form:{
					add_unis:{
						country_id:'',
						unis:[]
					}
				}
			}
		},
		methods:{
			fetch_unis: function(country){

				var ref=this;
				var jq=ref.jq();
				ref.list.unis=[];
				ref.form.add_unis.unis=[];

				var qstr={
					country_id: country.id
				};

				var url=ref.url('api/v1/agent/ajax/initial_setup_unis');

				ref.wait_me('.form-section');

				jq.get(url, qstr, function(res){

					ref.list.unis=res.data.unis;

				}).fail(function(err){
					ref.alert(ref.err_msg(err), 'error');
				}).always(function(){
					ref.wait_me('.form-section', 'hide');
				});

			},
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
			select_destination: function(row){

				var ref=this;
				ref.form.add_unis.country_id=row.id;
				ref.form.add_unis.country_name=row.name;
				ref.fetch_unis(row);

			},
			fetch_agent_unis: function(){

				var ref=this;
				var jq=ref.jq();
				ref.list.unis=[];

				var url=ref.url('api/v1/agent/ajax/initial_setup_agent_unis');

				ref.wait_me('.form-section');

				jq.get(url, function(res){

					ref.list.agent_unis=res.data.agent_unis;

				}).fail(function(err){
					ref.alert(ref.err_msg(err), 'error');
				}).always(function(){
					ref.wait_me('.form-section', 'hide');
				});

			},
			add_agent_unis: function(){

         var ref=this;
         var jq=ref.jq();

         var url=ref.url('api/v1/agent/ajax/initial_setup_add_agent_unis');

         ref.wait_me('.form-section');
         
         jq.post(url, ref.form.add_unis, function(res){

            ref.list.agent_unis=res.data.agent_unis;
            ref.form.add_unis.unis=[];
            ref.alert(res.msg);

         }).fail(function(err){
            ref.alert(ref.err_msg(err), 'error');
         }).always(function(){
            ref.wait_me('.form-section', 'hide');
         });

			},
      remove_agent_uni: function(uni){

         var ref=this;
         var jq=ref.jq();

         var url=ref.url('api/v1/agent/ajax/initial_setup_remove_agent_uni');

         var form_data={
            uni_id: uni.id
         }

         swal({
           title: "Are you sure?",
           text: "To remove "+uni.name+" press YES to confirm or NO to cancel.",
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

								ref.list.agent_unis=res.data.agent_unis;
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
			destinations: function(){

				var ref=this;
				var result=[];
				var destinations=ref.list.destinations;

				result=ref.countries.filter(function(row){
					return destinations.includes(row.id);
				});

				return result;

			},
			agent_unis: function(){

				var ref=this;
				var result=[];
				var agent_unis=ref.list.agent_unis;

				result=ref.list.unis.filter(function(row){
					return agent_unis.includes(row.id);
				});

				return result;

			}
		},
		created: function(){

			this.fetch_destinations();
			this.fetch_agent_unis();

		}
	}

</script>

<style>
.selected-country{
	border-left:  5px solid #2f55d4 !important;
	background-color: rgba(47, 85, 212, 0.1) !important;
	color: #2f55d4 !important;
}

.c-scroll::-webkit-scrollbar {
    width: 6px;
}
 
.c-scroll::-webkit-scrollbar-track {
    background-color: #e4e4e4;
    border-radius: 100px;
}
 
.c-scroll::-webkit-scrollbar-thumb {
    background-color: #2f55d4;
    border-radius: 100px;
}
</style>