<template>
<section>
	<p  class="mt-2 mb-25">
		<strong class="text-muted">Fill-up commission details</strong>
	</p>

  <div class="form-row">
    <div class="col form-group">
      <label for="">
        <strong>Select Commission Type</strong>
      </label>
      <treeselect v-model="form.country_wise_comm.sub_comm_type" :options="treeselect_comm_types" placeholder="Select commission type" autocomplete="off"/>
    </div>
    <div class="col form-group">
      <label for="">
        <strong>Select Country</strong>
      </label>
      <treeselect v-model="form.country_wise_comm.country_id" :options="treeselect_countries" placeholder="Select country" autocomplete="off"/>
    </div>
  </div>

	<div class="form-row sub_flat_comm_form" v-if="form.country_wise_comm.sub_comm_type==1">
		<div class="col-5 form-group">
			<label class="form-label" for="">Select Intake</label>
			<treeselect v-model="form.country_wise_comm.intake_id" :options="treeselect_intakes" placeholder="Select intake" id="course_level" autocomplete="off"/>
		</div>
		<div class="col form-group">
			<label for="">Percentage</label>
			<input type="text" class="form-control" v-model="form.country_wise_comm.percentage" placeholder="Enter percentage"/>
		</div>
		<div class="col form-group">
			<label for="">Progression Percentage</label>
			<input type="text" class="form-control" v-model="form.country_wise_comm.progression_percentage" placeholder="Enter percentage"/>
		</div>
	</div>

  <div class="sub_incremental_or_cumulative_comm_form" v-if="form.country_wise_comm.sub_comm_type && form.country_wise_comm.sub_comm_type!=1">
    <div class="form-row mt-1">
      <div class="col">
        <label for="">
          <strong>Do you want to set commission level-wise:</strong>
        </label>
        
        <div class="custom-control custom-control-success custom-radio d-inline ml-1">
            <input type="radio" name="is_level_wise_comm" class="custom-control-input" id="level-wise-comm-yes" value="1">
            <label class="custom-control-label" for="level-wise-comm-yes">Yes</label>
        </div>
        <div class="custom-control custom-control-danger custom-radio d-inline ml-1">
            <input type="radio" name="is_level_wise_comm" class="custom-control-input" id="level-wise-comm-no" value="2">
            <label class="custom-control-label" for="level-wise-comm-no">No</label>
        </div>
      </div>
    </div>

    <div class=" mt-1">
      <table class="table table-bordered table-sm">
        <thead>
          <tr class="bg-light-info">
            <td width="25%" class="align-middle">Intake</td>
            <td width="25%" class="align-middle">Student Range</td>
            <td class="align-middle">Level</td>
            <td class="align-middle">Percentage</td>
            <td class="text-center align-middle">
              <button
                class="btn btn-sm btn-outline-info" v-on:click="add_country_wise_comm_details()"
              >
                <i class="fa fa-plus" aria-hidden="true"></i>
              </button>
            </td>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(row, index) in form.country_wise_comm.details" :key="index">
            <td>
              <treeselect v-model="row.intake_id" :options="treeselect_intakes" placeholder="Select intake" autocomplete="off"/>
            </td>
            <td>
              <div class="form-row">
                <div class="col">
                  <input type="text" class="form-control" v-model="row.stu_range_from" placeholder="From"/>
                </div>
                <div class="col">
                  <input type="text" class="form-control" v-model="row.stu_range_to" placeholder="To"/>
                </div>
              </div>
            </td>
            <td>
              <treeselect v-model="row.levels" :options="treeselect_course_levels" placeholder="Course Levels" autocomplete="off" multiple/>
            </td>
            <td>
              <input type="text" class="form-control" v-model="row.percentage" placeholder="Percentage"/>
            </td>
            <td>
              <button v-if="index>0" class="btn btn-sm btn-outline-danger" v-on:click="remove_country_wise_comm_details(index)">
                <i class="fa fa-times" aria-hidden="true"></i>
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

	<div class="row">
		<div class="col text-right">
			<button class="btn btn-light btn-sm mr-25" v-on:click="reset_country_wise_comm_form()">Reset</button>
			<button class="btn btn-primary btn-sm" v-on:click="save_flat_comm_form()">Save</button>
		</div>
	</div>

</section>
</template>

<script>
import Treeselect from '@riophae/vue-treeselect';

export default {
	name: 'RegionWiseCommForm',
	props:['args'],
	components:{
		Treeselect
	},
	data:()=>{
		return {
			form:{
				country_wise_comm:{
					comm_type_id:'',
          sub_comm_type:null,
          country_id:null,
					level_wise_comm: '',
          intake_id: null,
          percentage:'',
          progression_percentage:'',
					details:[{
						intake_id:null,
						stu_range_from:'',
						stu_range_to:'',
						levels:null,
						percentage:''
					}]
				}
			},
			info:{
				country_wise_comm_form_placeholder:{
					intake_id:null,
					stu_range_from:'',
					stu_range_to:'',
					levels:null,
					percentage:''
				}
			}
		}
	},
	methods:{
		reset_country_wise_comm_form: function(){
			var form=this.form.country_wise_comm;
			form.comm_type_id='';
			form.level_wise_comm='';
      form.sub_comm_type=null;
      form.country_id=null;
      form.intake_id=null;
      form.percentage='';
      form.progression_percentage='';
			form.details=[{
				intake_id:null,
				stu_range_from:'',
				stu_range_to:'',
				levels:null,
				percentage:''
			}];
		},
		add_country_wise_comm_details: function(){
			this.form.country_wise_comm.details.push(
				this.clone(this.info.country_wise_comm_form_placeholder)
			);
		},
		remove_country_wise_comm_details: function(index){
			this.remove_row(
				this.form.country_wise_comm.details,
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
			treeselect_comm_types: function(){
					return this.args.comm_types.filter(row=>{
            var ids=[1, 4, 5];
            return ids.includes(row.id);
          }).map(row=>{
							return {
									id: row.id,
									label: row.name
							}
					});
			},
      treeselect_countries: function(){
					return this.args.countries.map(row=>{
							return {
									id: row.id,
									label: row.name
							}
					});
			}
	}
}
</script>