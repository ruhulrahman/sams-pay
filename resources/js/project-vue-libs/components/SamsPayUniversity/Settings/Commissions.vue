<template>
<section class="root">
  <main-layout>

		<div class="content-header row">
			<div class="content-header-left col-md-9 col-12 mb-2">
				<div class="row breadcrumbs-top">
						<div class="col-12">
							<h2 class="content-header-title float-left mb-0">Commission Setup</h2>
								<div class="breadcrumb-wrapper">
									<ol class="breadcrumb">
										<li class="breadcrumb-item">Settings</li>
										<li class="breadcrumb-item active">Commission Setup</li>
									</ol>
								</div>
						</div>
				</div>
			</div>
		</div>

		<div class="content-body">
			<div class="row">
				<div class="col-md-4">
					<div class="card comm-types">
						<div class="card-header d-flex p-1">
							<h3>Commission Types</h3>
							<button class="btn btn-primary btn-sm" v-on:click="open_add_edit_comm()">Add New</button>				
						</div>
						<div class="card-body table-responsive p-0 mb-0">
							<table class="table table-bordered">
								<thead>
									<tr>
										<th>Commission Type</th>
										<th>Active</th>
										<th>Actions</th>
									</tr>
								</thead>
								<tbody v-if="list.selected_comm_types && list.selected_comm_types.length">
									<tr>
										<td></td>
										<td></td>
										<td></td>
									</tr>
								</tbody>
								<tbody v-else>
									<tr>
										<th colspan="3" class="text-center">
											<span v-if="list.selected_comm_types===null">
												Processing...
											</span>
											<span v-else>
												<i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
												Found no commission type.
											</span>											
										</th>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<div class="col-md-8">
					<div class="card">
						<div class="card-header p-1 border-bottom">
							<h3>Commission Details</h3>
						</div>
						<div class="card-body">
							<h4 class="text-center my-5">
								<i class="fa fa-info text-info" aria-hidden="true"></i>
								Please select a commission type first.
							</h4>
						</div>
					</div>
				</div>
			</div><!--end of content body main row-->
		</div>

		<add-edit-commission ref="add_edit_commission" :args="list"></add-edit-commission>

  </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
import AddEditCommission from './Commissions/AddEditCommission.vue';

export default{
  name: 'CommissionSetup',
	components:{
		MainLayout,
		AddEditCommission
	},
  data:()=>{
    return {
			list:{
				comm_types: [],
				selected_comm_types:null,
				intakes: [],
				course_levels:[],
				regions: [],
				countries:[],
				agents:[]
			},
			info:{},
      flag:{},
			form:{}
      };
    },
  methods:{
		init_data: async function(){

			var ref=this;
			var jq=ref.jq();
			var url=ref.url('api/v1/university/ajax/commission_type_init_data');

			try{
				ref.wait_me('.comm-types');
				ref.list.selected_comm_types=null;
				var res=await jq.get(url);
				ref.list.comm_types=res.data.comm_types;
				ref.list.selected_comm_types=res.data.selected_comm_types;
				ref.list.intakes=res.data.intakes;
				ref.list.course_levels=res.data.course_levels;
				ref.list.regions=res.data.regions;
				ref.list.countries=res.data.countries;
				ref.list.agents=res.data.agents;
			}catch(err){
				console.log(ref.err_msg(err));
				ref.list.selected_comm_types=[];
			}finally{
				ref.wait_me('.comm-types', 'hide');
			}

		},
		open_add_edit_comm: function(uni_comm_id=null){
			this.$refs.add_edit_commission.toggle_comm_form(uni_comm_id);
		}
  },
  computed: {},
	created(){			
		this.setup_urls();			
	},
	mounted: function(){
		//this.commissionTypeId = this.cn(this.store_uni, 'commission_type_id', 0);
		feather.replace();				
		this.init_data();
	},
	beforeUpdate(){
		//this.commissionTypeId = this.store_uni.commission_type_id;
	}
}
</script>

<style scoped>
.comm-type-info-card{
	box-shadow: 0 4px 24px 0 rgb(34 41 47 / 10%);
	padding: 8px;
	min-height: 60px;
	margin-bottom: 10px;
	border-radius: 5px;
	text-align: center;
	cursor: pointer;
}

.comm-active{
	border: 3px solid rgb(4, 126, 175);
	color: rgb(4, 126, 175);
	font-weight: 500;
}
</style>