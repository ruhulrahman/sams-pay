<template>
<section>
	<p  class="mt-2 mb-25">
		<strong class="text-muted">Fill-up commission details</strong>
	</p>

	<div class="form-row">
		<div class="col-5 form-group">
			<label class="form-label" for="">Select Intake</label>
			<treeselect v-model="form.flat_commission.intake_id" :options="treeselect_intakes" placeholder="Select intake" id="course_level" autocomplete="off"/>
		</div>
		<div class="col form-group">
			<label for="">Percentage</label>
			<input type="text" class="form-control" v-model="form.flat_commission.percentage" placeholder="Enter percentage"/>
		</div>
		<div class="col form-group">
			<label for="">Progression Percentage</label>
			<input type="text" class="form-control" v-model="form.flat_commission.progression_percentage" placeholder="Enter percentage"/>
		</div>
	</div>

	<div class="row">
		<div class="col text-right">
			<button class="btn btn-light btn-sm mr-25" v-on:click="reset_flat_comm_form()">Reset</button>
			<button class="btn btn-primary btn-sm" v-on:click="save_flat_comm_form()">Save</button>
		</div>
	</div>

</section>
</template>

<script>
import Treeselect from '@riophae/vue-treeselect';

export default {
	name: 'FlatCommissionForm',
	props:['args'],
	components:{
		Treeselect
	},
	data:()=>{
		return {
			form:{
				flat_commission:{
					intake_id: null,
					percentage: '',
					progression_percentage:''
				}
			}
		}
	},
	methods:{
		reset_flat_comm_form: function(){
			var form=this.form.flat_commission;
			form.intake_id=null;
			form.percentage='';
			form.progression_percentage='';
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
			}
	}
}
</script>