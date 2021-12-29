<template>
<section>
	<p  class="mt-2 mb-25">
		<strong class="text-muted">Fill-up commission details</strong>
	</p>

	<div class="form-row mt-1">
		<div class="col">
			<strong>Do you want to set commission level-wise:</strong>
			<div class="custom-control custom-control-success custom-radio d-inline ml-1">
					<input type="radio" name="is_level_wise_comm" class="custom-control-input" id="level-wise-comm-yes" :value="1" v-model="form.incremental_comm.level_wise_comm">
					<label class="custom-control-label" for="level-wise-comm-yes">Yes</label>
			</div>
			<div class="custom-control custom-control-danger custom-radio d-inline ml-1">
					<input type="radio" name="is_level_wise_comm" class="custom-control-input" id="level-wise-comm-no" :value="0" v-model="form.incremental_comm.level_wise_comm">
					<label class="custom-control-label" for="level-wise-comm-no">No</label>
			</div>
		</div>
	</div>

	<div class=" mt-1">
		<table class="table table-bordered table-sm">
			<thead>
				<tr class="bg-light-info">
					<!-- <td width="25%" class="align-middle">Intake</td> -->
					<td width="32%" class="align-middle">Student Range</td>
					<td class="align-middle" :class="is_level_wise_comm.class">Level</td>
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
				<tr v-for="(row, index) in form.incremental_comm.details" :key="index">
					<!-- <td>
						<treeselect v-model="row.intake_id" :options="treeselect_intakes" placeholder="Select intake" autocomplete="off"/>
					</td> -->
					<td>
						<div class="form-row">
							<div class="col">
								<input type="text" class="form-control text-right" v-model="row.stu_range_from" placeholder="From"/>
							</div>
							<div class="col">
								<input type="text" class="form-control text-right" v-model="row.stu_range_to" placeholder="To"/>
							</div>
						</div>
					</td>
					<td :class="is_level_wise_comm.class">
						<treeselect v-model="row.levels" :options="treeselect_course_levels" placeholder="Course Levels" autocomplete="off" multiple :disabled="!is_level_wise_comm.state"/>
					</td>
					<td>
						<input type="text" class="form-control text-right" v-model="row.percentage" placeholder="%"/>
					</td>
					<td>
						<button v-if="index>0" class="btn btn-sm btn-outline-danger" v-on:click="remove_incremental_comm_details(index)">
							<i class="fa fa-times" aria-hidden="true"></i>
						</button>
					</td>
				</tr>
			</tbody>
		</table>
	</div>

	<div class="row">
		<div class="col text-right">
			<button class="btn btn-light btn-sm mr-25" v-on:click="reset_incremental_comm_form()">Reset</button>
			<button class="btn btn-primary btn-sm" v-on:click="save_flat_comm_form()">Save</button>
		</div>
	</div>

</section>
</template>

<script>
import Treeselect from '@riophae/vue-treeselect';

export default {
	name: 'IncrementalCommForm',
	props:['args'],
	components:{
		Treeselect
	},
	data:()=>{
		return {
			form:{
				incremental_comm:{
					comm_type_id:'',
					level_wise_comm: 0,
					details:[{
						//intake_id:null,
						stu_range_from:'',
						stu_range_to:'',
						levels:null,
						percentage:''
					}]
				}
			},
			info:{
				incremental_comm_form_placeholder:{
					//intake_id:null,
					stu_range_from:'',
					stu_range_to:'',
					levels:null,
					percentage:''
				}
			}
		}
	},
	methods:{
		reset_incremental_comm_form: function(){
			var form=this.form.incremental_comm;
			form.comm_type_id='';
			form.level_wise_comm='';
			form.details=[{
				intake_id:null,
				stu_range_from:'',
				stu_range_to:'',
				levels:null,
				percentage:''
			}];
		},
		add_incremental_comm_details: function(){
			this.form.incremental_comm.details.push(
				this.clone(this.info.incremental_comm_form_placeholder)
			);
		},
		remove_incremental_comm_details: function(index){
			this.remove_row(
				this.form.incremental_comm.details,
				index
			);
		}
	},
	computed:{
			treeselect_intakes: function(){
					return this.args.intakes.map(row=>{
							return {
									id: row.id,
									label: row.name
							}
					});
			},
			treeselect_course_levels: function(){
					return this.args.course_levels.map(row=>{
							return {
									id: row.course_level.id,
									label: row.course_level.name
							}
					});
			},
			is_level_wise_comm: function(){
				if(this.form.incremental_comm.level_wise_comm){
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
	}
}
</script>