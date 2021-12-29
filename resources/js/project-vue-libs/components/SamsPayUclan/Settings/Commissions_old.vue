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
							<button class="btn btn-primary btn-sm" v-on:click="toggle_new_comm_form()">Add New</button>				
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

		<sidebar-form 
			:show_sidebar="flag.new_comm_form"
			v-on:toggle-sidebar="toggle_new_comm_form()"
			title="Add Commission Type"
		>

			<div class="mb-1">
				<h5 class="">
					<span class="align-middle">Add Commission Type</span>
				</h5>
			</div>

			<!-- <p>
				<strong>Select Commission Type</strong>				
			</p> -->

			<div class="form-row">
				<div class="col form-group">
					<label class="form-label" for="">Select Intake</label>
					<treeselect v-model="form.new_comm.intake_id" :options="treeselect_intakes" placeholder="Select intake" autocomplete="off"/>
				</div>
			</div>

			<div class="form-row">
				<div class="col form-group">
					<label class="form-label" for="">Select Commission Type</label>
					<treeselect v-model="form.new_comm.comm_type_id" :options="treeselect_comm_types" placeholder="Select commission type" autocomplete="off"/>
				</div>
				<div class="col form-group">
					<label class="form-label" for="">Commission Sub Type (Optional)</label>
					<treeselect v-model="form.new_comm.sub_comm_type_id" :options="treeselect_sub_comm_types" placeholder="Commission sub type" autocomplete="off"/>
				</div>
			</div>

			<!-- <div class="form-row" v-if="form.new_comm.intake_id">
				<div class="col-4" v-for="(row, index) in list.comm_types" :key="index" v-on:click="add_comm_form_select_comm(row)">
					<div class="comm-type-info-card" :class="form.new_comm.id==row.id?'comm-active':''" v-html="row.name"></div>
				</div>
			</div> -->

			<div class="form-row" v-if="form.new_comm.comm_type_id">
				<div class="col">
					<p v-if="form.new_comm.comm_type_id==1" class="text-muted my-25">Set Flat Commission Details</p>
					<p v-else-if="form.new_comm.comm_type_id==4" class="text-muted my-25">Set Incremental Commission Details</p>
					<p v-else-if="form.new_comm.comm_type_id==5" class="text-muted my-25">Set Cumulative Commission Details</p>
				</div>
			</div>

			<div class="form-row flat-comm-form-section" v-if="form.new_comm.comm_type_id==1">
				<div class="col form-group">
					<label for="">Percentage</label>
					<input type="text" class="form-control" v-model="form.new_comm.flat_percentage" placeholder="Enter percentage"/>
				</div>
				<div class="col form-group">
					<label for="">Progression Percentage</label>
					<input type="text" class="form-control" v-model="form.new_comm.flat_progression_percentage" placeholder="Enter percentage"/>
				</div>
			</div>

			<section v-else-if="[4, 5].includes(form.new_comm.comm_type_id)" class="incremental-and-cumulative-commission-form-section">

				<div class="form-row mb-1">
					<div class="col">
						<strong>Do you want to set commission level-wise:</strong>
						<div class="custom-control custom-control-success custom-radio d-inline ml-1">
								<input type="radio" name="is_level_wise_comm" class="custom-control-input" id="level-wise-comm-yes" :value="1" v-model="form.new_comm.level_wise_comm">
								<label class="custom-control-label" for="level-wise-comm-yes">Yes</label>
						</div>
						<div class="custom-control custom-control-danger custom-radio d-inline ml-1">
								<input type="radio" name="is_level_wise_comm" class="custom-control-input" id="level-wise-comm-no" :value="0" v-model="form.new_comm.level_wise_comm">
								<label class="custom-control-label" for="level-wise-comm-no">No</label>
						</div>
					</div>
				</div>

				<div class="form-row mb-1" v-if="is_level_wise_comm.state">
					<div class="col">
						<treeselect v-model="form.new_comm.level_ids" :options="treeselect_course_levels" placeholder="Course Levels" autocomplete="off" multiple :disabled="form.new_comm.all_levels"/>
					</div>
					<div class="col-2">
						<div class="form-check mt-25">
							<input class="form-check-input" type="checkbox" id="all-levels" v-model="form.new_comm.all_levels"/>
							<label class="form-check-label" for="all-levels">
								All Levels
							</label>
						</div>
					</div>
				</div>

				<div>
					<table class="table table-bordered table-sm">
						<thead>
							<tr class="bg-light-info">
								<!-- <td width="25%" class="align-middle">Intake</td> -->
								<td width="50%" class="align-middle">Student Range</td>
								<!-- <td width="40%" class="align-middle">Level</td> -->
								<td class="align-middle">Percentage</td>
								<td class="text-center align-middle">
									<button
										class="btn btn-sm btn-outline-info" v-on:click="add_incremental_comm_details()"
									>
										<i class="fa fa-plus" aria-hidden="true"></i>
									</button>
								</td>
							</tr>
						</thead>
						<tbody>
							<tr v-for="(row, index) in form.new_comm.details" :key="index">
								<!-- <td>
									<treeselect v-model="row.intake_id" :options="treeselect_intakes" placeholder="Select intake" autocomplete="off"/>
								</td> -->
								<td>
									<div class="form-row">
										<div class="col">
											<input type="text" class="form-control form-control-sm text-right" v-model="row.stu_range_from" placeholder="From"/>
										</div>
										<div class="col">
											<input type="text" class="form-control form-control-sm text-right" v-model="row.stu_range_to" placeholder="To"/>
										</div>
									</div>
								</td>
								<!-- <td>
									<div class="d-flex align-items-center" v-if="is_level_wise_comm.state">
										<treeselect v-model="row.levels" :options="treeselect_course_levels" placeholder="Course Levels" autocomplete="off" multiple :disabled="!is_level_wise_comm.state"/>
									</div>
								</td> -->
								<td>
									<input type="text" class="form-control form-control-sm text-right" v-model="row.percentage" placeholder="Percentage"/>
								</td>
								<td>
									<button v-if="index>0" class="btn btn-sm btn-outline-danger" v-on:click="remove_comm_details(index)">
										<i class="fa fa-times" aria-hidden="true"></i>
									</button>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			</section>

			<div v-if="form.new_comm.intake_id">
				<!-- <template	v-if="form.new_comm.id==1">
					<flat-commission-form :args="info.args"></flat-commission-form>
				</template> -->

				<template	v-if="form.new_comm.id==4">
					<incremental-comm-form :args="info.args"></incremental-comm-form>
				</template>

				<template	v-if="form.new_comm.id==5">
					<incremental-comm-form :args="info.args"></incremental-comm-form>
				</template>

				<template	v-if="form.new_comm.id==6">
					<region-wise-comm-form :args="info.args"></region-wise-comm-form>
				</template>
				
				<template	v-if="form.new_comm.id==7">
					<country-wise-comm-form :args="info.args"></country-wise-comm-form>
				</template>

				<template	v-if="form.new_comm.id==8">
					<agent-wise-comm-form :args="info.args"></agent-wise-comm-form>
				</template>
			</div>

		</sidebar-form>

  </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
//import Treeselect from '@riophae/vue-treeselect';
import SidebarForm from '../../SidebarForm.vue';
//import swal from 'bootstrap-sweetalert';
//import { EditIcon,  XIcon } from 'vue-feather-icons';
//import moment from 'moment';
//import { BFormCheckbox } from 'bootstrap-vue';
import Treeselect from '@riophae/vue-treeselect';

//import FlatCommissionForm from './Commissions/FlatCommissionForm.vue';
import IncrementalCommForm from './Commissions/IncrementalCommForm.vue';
import RegionWiseCommForm from './Commissions/RegionWiseCommForm.vue';
import CountryWiseCommForm from './Commissions/CountryWiseCommForm.vue';
import AgentWiseCommForm from './Commissions/AgentWiseCommForm.vue';

export default{
  name: 'CommissionSetup',
	components:{
		MainLayout,
		//Treeselect,
		SidebarForm,
		//BFormCheckbox,
		// EditIcon,
		//XIcon,
		//FlatCommissionForm,
		IncrementalCommForm,
		RegionWiseCommForm,
		CountryWiseCommForm,
		AgentWiseCommForm,
		Treeselect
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
			info:{
				args:{
					commission_type_id:'',
					comm_types:[],
					intakes:[],
					course_levels:[],
					regions:[],
					countries:[],
					agents:[]
				},
				comm_form_details_placeholder:{
					//intake_id:null,
					stu_range_from:'',
					stu_range_to:'',
					levels:null,
					percentage:''
				}
			},
      saveData: true,
      showModal: false,
      commissionTypeId: '',
      icon: 'edit',
      flag:{
        show_modal_form:false,
				new_comm_form: false
      },
			form: {
				new_comm:{
					id:'',
					intake_id: null,
					comm_type_id: null,
					sub_comm_type_id: null,
					level_wise_comm: 1,
					level_ids:null,
					all_levels: false,
					details:[{
						//intake_id:null,
						stu_range_from:'',
						stu_range_to:'',
						levels:null,
						percentage:''
					}]
				}
			}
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
				ref.info.args.comm_types=res.data.comm_types;
				ref.list.intakes=res.data.intakes;
				ref.info.args.intakes=res.data.intakes;
				ref.list.course_levels=res.data.course_levels;
				ref.info.args.course_levels=res.data.course_levels;
				ref.list.regions=res.data.regions;
				ref.info.args.regions=res.data.regions;
				ref.list.countries=res.data.countries;
				ref.info.args.countries=res.data.countries;
				ref.list.agents=res.data.agents;
				ref.info.args.agents=res.data.agents;
			}catch(err){
				console.log(ref.err_msg(err));
				ref.list.selected_comm_types=[];
			}finally{
				ref.wait_me('.comm-types', 'hide');
			}

		},
		toggle_new_comm_form: function(){

			var ref=this;
			var form=ref.form.new_comm;

			ref.flag.new_comm_form=!ref.flag.new_comm_form;

			if(!ref.flag.new_comm_form){
				form.id='';
				form.intake_id=null;
				ref.info.args.commission_type_id='';
			}

		},
		add_comm_form_select_comm: function(row){

			var ref=this;
			ref.form.new_comm.id=row.id;
			ref.info.args.commission_type_id=row.id;

		},
		add_incremental_comm_details: function(){
			this.form.new_comm.details.push(
				this.clone(this.info.comm_form_details_placeholder)
			);
		},
		remove_incremental_comm_details: function(index){
			this.remove_row(
				this.form.new_comm.details,
				index
			);
		},
		remove_comm_details: function(index){
			this.remove_row(
				this.form.new_comm.details,
				index
			);
		}
  },
  computed: {
		store_countries: function(){
				
				return this.$store.state.site.countries

		},
		treeselect_countries: function(){
				return this.store_countries.map(each=>{
								return {
										id: each.id,
										label: each.name
								}
						});
		},
		store_uni: function(){
				return this.$store.state.site.university;
		},
		treeselect_intakes: function(){
			return this.list.intakes.map(row=>{
				return {
					id: row.id,
					label: row.name
				}
			});
		},
		treeselect_comm_types: function(){

			var main_comm_type_ids=[1, 4, 5];

			return this.list.comm_types.filter(row=>{
				return main_comm_type_ids.includes(row.id);
			}).map(row=>{
				return {
					id: row.id,
					label: row.name
				}
			});
		},
		treeselect_sub_comm_types: function(){

			var main_comm_type_ids=[6, 7, 8];

			return this.list.comm_types.filter(row=>{
				return main_comm_type_ids.includes(row.id);
			}).map(row=>{
				return {
					id: row.id,
					label: row.name
				}
			});
		},
		treeselect_course_levels: function(){
				return this.list.course_levels.map(row=>{
						return {
								id: row.course_level.id,
								label: row.course_level.name
						}
				});
		},
		is_level_wise_comm: function(){
			if(this.form.new_comm.level_wise_comm){
				return {
					state: true,
					class: ''
				}
			}else{
				return {
					state: false,
					class: 'd-none'
				}
			}
		}
	},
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