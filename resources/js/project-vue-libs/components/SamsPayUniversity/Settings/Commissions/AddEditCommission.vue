<template>
<sidebar-form 
  :show_sidebar="flag.comm_form"
  v-on:toggle-sidebar="toggle_comm_form()"
  title="Add Commission Type"
>

  <div class="mb-1">
    <h5 class="">
      <span class="align-middle">Add/Edit Commission configuration</span>
    </h5>
  </div>

  <!-- <p>
    <strong>Select Commission Type</strong>				
  </p> -->

  <div class="form-row">
    <div class="col form-group">
      <label class="form-label" for="">Select Intake</label>
      <treeselect v-model="form.comm.intake_id" :options="treeselect_intakes" placeholder="Select intake" autocomplete="off"/>
    </div>
    <div class="col form-group">
      <label class="form-label" for="">Select Commission Type</label>
      <treeselect v-model="form.comm.comm_type_id" :options="treeselect_comm_types" placeholder="Select commission type" autocomplete="off"/>
    </div>
  </div>

  <section class="sub-commission-structure">

    <div class="form-row">
      <div class="col form-group">
        <label class="form-label" for="">Commission Sub Type (Optional)</label>
        <treeselect v-model="form.comm.sub_comm_type_id" :options="treeselect_sub_comm_types" placeholder="Commission sub type" autocomplete="off" v-on:select="reset_sub_comm_selects()"/>
      </div>
    </div>

    <div class="form-row" v-if="form.comm.comm_type_id">
      <div class="col">
        <p v-if="form.comm.comm_type_id==1" class="text-muted my-25">Set Flat Commission Details</p>
        <p v-else-if="form.comm.comm_type_id==4" class="text-muted my-25">Set Incremental Commission Details</p>
        <p v-else-if="form.comm.comm_type_id==5" class="text-muted my-25">Set Cumulative Commission Details</p>
      </div>
    </div>

    <div class="form-row" v-if="form.comm.sub_comm_type_id==6">
      <div class="col form-group">
        <label for="">Select Region</label>
        <treeselect v-model="form.comm.region_ids" :options="treeselect_regions" placeholder="Select regions" multiple autocomplete="off"/>
      </div>
    </div>

    <div class="form-row" v-else-if="form.comm.sub_comm_type_id==7">
      <div class="col form-group">
        <label for="">Select Country</label>
        <treeselect v-model="form.comm.country_ids" :options="treeselect_countries" placeholder="Select countries" multiple autocomplete="off"/>
      </div>
    </div>

    <div class="form-row" v-else-if="form.comm.sub_comm_type_id==8">
      <div class="col form-group">
        <label for="">Select Agent</label>
        <treeselect v-model="form.comm.agent_ids" :options="args.agents" placeholder="Select agent" multiple autocomplete="off"/>
      </div>
    </div>

    <div class="form-row flat-comm-form-section" v-if="form.comm.comm_type_id==1">
      <div class="col form-group">
        <label for="">Percentage</label>
        <input type="text" class="form-control" v-model="form.comm.flat_percentage" placeholder="Enter percentage"/>
      </div>
      <div class="col form-group">
        <label for="">Progression Percentage</label>
        <input type="text" class="form-control" v-model="form.comm.flat_progression_percentage" placeholder="Enter percentage"/>
      </div>
    </div>

    <section v-else-if="[4, 5].includes(form.comm.comm_type_id)" class="incremental-and-cumulative-commission-form-section">

      <div class="form-row mb-1">
        <div class="col-8">
          <strong>Set level-wise commission:</strong>
          <div class="custom-control custom-control-success custom-radio d-inline ml-1">
              <input type="radio" name="is_level_wise_comm" class="custom-control-input" id="level-wise-comm-yes" :value="1" v-model="form.comm.level_wise_comm">
              <label class="custom-control-label" for="level-wise-comm-yes">Yes</label>
          </div>
          <div class="custom-control custom-control-danger custom-radio d-inline ml-1">
              <input type="radio" name="is_level_wise_comm" class="custom-control-input" id="level-wise-comm-no" :value="0" v-model="form.comm.level_wise_comm">
              <label class="custom-control-label" for="level-wise-comm-no">No</label>
          </div>
        </div>
        <div class="col text-right">
          <button class="btn btn-sm btn-outline-info" v-show="is_level_wise_comm.state" v-on:click="add_lw_details()">
            Add Levels
          </button>
        </div>
      </div>

      <!-- <div class="form-row mb-1" v-if="is_level_wise_comm.state">
        <div class="col">
          <treeselect v-model="form.comm.level_ids" :options="treeselect_course_levels" placeholder="Course Levels" autocomplete="off" multiple :disabled="form.comm.all_levels"/>
        </div>
        <div class="col-2">
          <div class="form-check mt-25">
            <input class="form-check-input" type="checkbox" id="all-levels" v-model="form.comm.all_levels"/>
            <label class="form-check-label" for="all-levels">
              All Levels
            </label>
          </div>
        </div>

      </div> -->

      <div class="level-wise-percentage-distribution mb-1" v-if="is_level_wise_comm.state">
        <p v-show="!form.comm.level_wise_details.length" class="text-warning text-center">
          <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
          Please add levels for level wise percentage distribution.
        </p>
        <div class="level-wise-details-row mt-50" v-for="(lw_detail, lw_index) in form.comm.level_wise_details" :key="lw_index">
          <div class="form-row">
            <div class="col">
              <div class="form-check mt-75">
                <input class="form-check-input" type="checkbox" :id="'all-levels-'+lw_index" v-model="lw_detail.all_levels"/>
                <label class="form-check-label" :for="'all-levels-'+lw_index">
                  <strong>Apply for all level</strong>
                </label>
              </div>
            </div>
            <div class="col-2">
              <button class="btn btn-outline-danger btn-block" v-on:click="remove_lw_details(lw_index)">
                <i class="fa fa-times" aria-hidden="true"></i>
              </button>
            </div>
          </div>
          <div class="form-row mt-50" v-if="!lw_detail.all_levels">
            <div class="col">
              <treeselect v-model="lw_detail.level_ids" :options="treeselect_course_levels" placeholder="Course Levels" autocomplete="off" multiple :disabled="form.comm.all_levels"/>
            </div>
          </div>
          <div class="form-row mt-50">
            <div class="col">
              <table class="table table-bordered table-sm mb-0">
                <thead>
                  <tr class="bg-light-info">
                    <!-- <td width="25%" class="align-middle">Intake</td> -->
                    <td width="50%" class="align-middle">Student Range</td>
                    <!-- <td width="40%" class="align-middle">Level</td> -->
                    <td class="align-middle">Percentage</td>
                    <td class="text-center align-middle">
                      <button
                        class="btn btn-sm btn-outline-info" v-on:click="add_lw_details_pd(lw_detail.percentage_distributions)"
                      >
                        <i class="fa fa-plus" aria-hidden="true"></i>
                      </button>
                    </td>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(pd, pd_index) in lw_detail.percentage_distributions" :key="pd_index">
                    <td>
                      <div class="form-row">
                        <div class="col">
                          <input type="text" class="form-control form-control-sm text-right" v-model="pd.stu_range_from" placeholder="From"/>
                        </div>
                        <div class="col">
                          <input type="text" class="form-control form-control-sm text-right" v-model="pd.stu_range_to" placeholder="To"/>
                        </div>
                      </div>
                    </td>
                    <td>
                      <input type="text" class="form-control form-control-sm text-right" v-model="pd.percentage" placeholder="Percentage"/>
                    </td>
                    <td>
                      <button v-if="pd_index>0" class="btn btn-sm btn-outline-danger" v-on:click="remove_lw_details_pd(lw_detail.percentage_distributions, pd_index)">
                        <i class="fa fa-times" aria-hidden="true"></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="none-lw-details" v-else>
        <table class="table table-bordered table-sm">
          <thead>
            <tr class="bg-light-info">
              <!-- <td width="25%" class="align-middle">Intake</td> -->
              <td width="50%" class="align-middle">Student Range</td>
              <!-- <td width="40%" class="align-middle">Level</td> -->
              <td class="align-middle">Percentage</td>
              <td class="text-center align-middle">
                <button
                  class="btn btn-sm btn-outline-info" v-on:click="add_comm_details()"
                >
                  <i class="fa fa-plus" aria-hidden="true"></i>
                </button>
              </td>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(row, index) in form.comm.details" :key="index">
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

  </section>

  <div class="row" v-if="form.comm.comm_type_id">
		<div class="col text-right">
			<button class="btn btn-light btn-sm mr-25" v-on:click="reset_comm_form()">Reset</button>
			<button class="btn btn-primary btn-sm" v-on:click="save_comm()">Save</button>
		</div>
	</div>

</sidebar-form>
</template>

<script>
import Treeselect from '@riophae/vue-treeselect';
import SidebarForm from '../../../SidebarForm.vue';

export default {
  name: 'AddEditCommission',
  props: ['args'],
  components:{
    SidebarForm,
    Treeselect
  },
  data:()=>{
    return {
      list:{},
      info:{
        comm_details_placeholder:{
					stu_range_from:'',
					stu_range_to:'',
					percentage:''
				}
      },
      flag:{
        comm_form: false
      },
      form: {
				comm: null,
        comm_v2: null
			}
    };
  },
  methods:{
		toggle_comm_form: function(edit_comm_id=null){
      
      //console.log('COMM ID:', edit_comm_id);

			var ref=this;

			ref.flag.comm_form=!ref.flag.comm_form;

			if(!ref.flag.comm_form){
				ref.reset_comm_form();
			}else if(edit_comm_id){
        ref.get_comm_data_to_edit(edit_comm_id);
      }

		},
		add_comm_details: function(){
			this.form.comm.details.push(
				this.clone(this.info.comm_details_placeholder)
			);
		},
		remove_comm_details: function(index){
			this.remove_row(
				this.form.comm.details,
				index
			);
		},
    reset_comm_form: function(){

      this.form.comm={
        id:'',
        intake_id: null,
        comm_type_id: null,
        sub_comm_type_id: null,
        flat_percentage:'',
        flat_progression_percentage:'',
        region_ids: null,
        country_ids: null,
        agent_ids: null,
        level_wise_comm: 0,
        //level_ids:null,
        //all_levels: false,
        details:[{
          stu_range_from:'',
          stu_range_to:'',
          percentage:''
        }],
        level_wise_details:[]
      }

    },
    reset_sub_comm_selects: function(){
      this.form.comm.region_ids=null;
      this.form.comm.country_ids=null;
      this.form.comm.agent_ids=null;
    },
    save_comm: async function(){

      var ref=this;
      var jq=ref.jq();
      var url=ref.url('api/v1/university/ajax/save_uni_commission');

      try {

        ref.wait_me('.sidebar-form');
        var res=await jq.post(url, ref.form.comm);
        ref.alert(res.msg);
        ref.toggle_comm_form();
        ref.$emit('comm_config_saved');
        
      }catch(err){
        ref.alert(ref.err_msg(err), 'error');
      }finally{
        ref.wait_me('.sidebar-form', 'hide');
      }

    },
    get_comm_data_to_edit: async function(edit_comm_id){

      var ref=this;
      var jq=ref.jq();
      var url=ref.url('api/v1/university/ajax/get_uni_comm_data_to_edit');
      var qstr={
        id: edit_comm_id
      }

      try {

        ref.wait_me('.sidebar-form');
        var res=await jq.get(url, qstr);
        ref.form.comm=res.data.uni_comm;
        
      }catch(err){
        ref.alert(ref.err_msg(err), 'error');
      }finally{
        ref.wait_me('.sidebar-form', 'hide');
      }

    },
    add_lw_details: function(){
      this.form.comm.level_wise_details.push({
        level_ids:null,
        all_levels: false,
        percentage_distributions:[{
					stu_range_from:'',
					stu_range_to:'',
					percentage:''
				}]
      });
    },
    remove_lw_details: function(index){
			this.remove_row(
				this.form.comm.level_wise_details,
				index
			);
    },
    add_lw_details_pd: function(pds){
      pds.push(
        this.clone(this.info.comm_details_placeholder)
      );
    },
    remove_lw_details_pd: function(pds, index){
			this.remove_row(
				pds,
				index
			);
    }
  },
  computed: {
		store_countries: function(){
				
				return this.$store.state.site.countries

		},
		treeselect_countries: function(){
      return this.args.countries.map(each=>{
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
			return this.args.intakes.map(row=>{
				return {
					id: row.id,
					label: row.name
				}
			});
		},
		treeselect_comm_types: function(){

			var main_comm_type_ids=[1, 4, 5];

			return this.args.comm_types.filter(row=>{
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

			return this.args.comm_types.filter(row=>{
				return main_comm_type_ids.includes(row.id);
			}).map(row=>{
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
			if(this.form.comm.level_wise_comm){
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
		},
    treeselect_regions: function(){
        return this.args.regions.map(row=>{
            return {
                id: row.id,
                label: row.title
            }
        });
    }
	},
  created(){
    this.setup_urls();
    this.reset_comm_form();
  }
}
</script>

<style>
.level-wise-details-row{
  border: 1px solid #ddd;
  padding: 10px;
  border-radius: 5px;
}
</style>
