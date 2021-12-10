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
    <div class="col">
      <label class="form-label" for="">Select Intake</label>
      <treeselect v-model="form.comm.intake_id" :options="treeselect_intakes" placeholder="Select intake" autocomplete="off"/>
    </div>
    <div class="col">
      <label class="form-label" for="">Select Commission Type</label>
      <treeselect v-model="form.comm.comm_type_id" :options="treeselect_comm_types" placeholder="Select commission type" autocomplete="off"/>
    </div>
  </div>

  <template v-if="form.comm.comm_type_id">

    <section class="sub-commission-structure-row" v-for="(cfg_type, cfg_type_index) in form.comm.config_types" :key="cfg_type_index">

      <div class="form-row mt-1 border-top pt-1">
        <div class="col">
          <span class="badge badge-pill" :class="cfg_type.code=='default'?'badge-light-primary':'badge-light-warning'">
            <span v-if="cfg_type.code=='special'" v-html="cfg_type_index+'. '"></span>
            <span v-if="form.comm.comm_type_id==1" v-html="'Set '+cfg_type.code+' flat commission'"></span>
            <span v-if="form.comm.comm_type_id==4" v-html="'Set '+cfg_type.code+' incremental commission'"></span>
            <span v-if="form.comm.comm_type_id==5" v-html="'Set '+cfg_type.code+' cumulative commission'"></span>
            <span class="text-danger" v-if="cfg_type.code=='default'">*</span>
          </span>
        </div>
        <div class="col text-right" v-if="cfg_type.code=='default'">
          <button class="btn btn-sm btn-outline-primary" v-on:click="add_special_comm()">
            <i class="fa fa-sliders" aria-hidden="true"></i>
            Add Special Commission
          </button>
        </div>
        <div class="col text-right" v-else>
          <span class="badge badge-light-danger hand" v-on:click="remove_special_comm(cfg_type_index)" v-tooltip="'Remove Special Commission'">
            <i class="fa fa-times" aria-hidden="true"></i>
            Remove
          </span>
        </div>
      </div>

      <div class="form-row mt-25">
        <div class="col form-group">
          <label class="form-label" for="">Commission Sub Type (Optional)</label>
          <treeselect v-model="cfg_type.sub_comm_type_id" :options="treeselect_sub_comm_types" placeholder="Commission sub type" autocomplete="off" v-on:select="reset_sub_comm_selects()"/>
        </div>
      </div>

      <div class="form-row" v-if="cfg_type.sub_comm_type_id==6">
        <div class="col form-group">
          <label for="">Select Region</label>
          <treeselect v-model="cfg_type.region_ids" :options="treeselect_regions" placeholder="Select regions" multiple autocomplete="off"/>
        </div>
      </div>

      <div class="form-row" v-else-if="cfg_type.sub_comm_type_id==7">
        <div class="col form-group">
          <label for="">Select Country</label>
          <treeselect v-model="cfg_type.country_ids" :options="treeselect_countries" placeholder="Select countries" multiple autocomplete="off"/>
        </div>
      </div>

      <div class="form-row" v-else-if="cfg_type.sub_comm_type_id==8">
        <div class="col form-group">
          <label for="">Select Agent</label>
          <treeselect v-model="cfg_type.agent_ids" :options="args.agents" placeholder="Select agent" multiple autocomplete="off"/>
        </div>
      </div>

      <div class="form-row flat-comm-form-section" v-if="form.comm.comm_type_id==1">
        <div class="col form-group">
          <label for="">Percentage</label>
          <input type="text" class="form-control" v-model="cfg_type.flat_percentage" placeholder="Enter percentage"/>
        </div>
        <div class="col form-group">
          <label for="">Progression Percentage</label>
          <input type="text" class="form-control" v-model="cfg_type.flat_progression_percentage" placeholder="Enter percentage"/>
        </div>
      </div>

      <section v-else-if="[4, 5].includes(form.comm.comm_type_id)" class="incremental-and-cumulative-commission-form-section">

        <div class="form-row mb-1">
          <div class="col-8">
            <strong>Set level-wise commission:</strong>
            <div class="custom-control custom-control-success custom-radio d-inline ml-1">
                <input type="radio" :name="'is_level_wise_comm_'+cfg_type_index" class="custom-control-input" :id="'level-wise-comm-yes-'+cfg_type_index" :value="true" v-model="cfg_type.level_wise_comm">
                <label class="custom-control-label" :for="'level-wise-comm-yes-'+cfg_type_index">Yes</label>
            </div>
            <div class="custom-control custom-control-danger custom-radio d-inline ml-1">
                <input type="radio" :name="'is_level_wise_comm_'+cfg_type_index" class="custom-control-input" :id="'level-wise-comm-no-'+cfg_type_index" :value="false" v-model="cfg_type.level_wise_comm">
                <label class="custom-control-label" :for="'level-wise-comm-no-'+cfg_type_index">No</label>
            </div>
          </div>
          <div class="col text-right">
            <span class="badge badge-primary hand" v-show="cfg_type.level_wise_comm" v-on:click="add_lw_details(cfg_type)">
              Add Levels
            </span>
          </div>
        </div>

        <div class="level-wise-percentage-distribution mb-1" v-if="cfg_type.level_wise_comm">
          <p v-show="!cfg_type.level_wise_details.length" class="text-warning text-center">
            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
            Please add levels for level wise percentage distribution.
          </p>
          <div class="level-wise-details-row mt-50" v-for="(lw_detail, lw_index) in cfg_type.level_wise_details" :key="lw_index">
            <div class="form-row">
              <div class="col">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" :id="'all-levels-'+cfg_type_index+'-'+lw_index" v-model="lw_detail.all_levels"/>
                  <label class="form-check-label" :for="'all-levels-'+cfg_type_index+'-'+lw_index">
                    <strong>Apply for all level</strong>
                  </label>
                </div>
              </div>
              <div class="col-1">
                <span class="badge badge-light-danger d-block hand" v-on:click="remove_lw_details(cfg_type, lw_index)">
                  <i class="fa fa-times" aria-hidden="true"></i>
                </span>
              </div>
            </div>
            <div class="form-row mt-50" v-if="!lw_detail.all_levels">
              <div class="col">
                <treeselect v-model="lw_detail.level_ids" :options="treeselect_course_levels" placeholder="Course Levels" autocomplete="off" multiple :disabled="cfg_type.all_levels"/>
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
                        <span
                          class="badge badge-primary hand d-block" v-on:click="add_lw_details_pd(lw_detail.percentage_distributions)"
                        >
                          <i class="fa fa-plus" aria-hidden="true"></i>
                        </span>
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
                        <span v-if="pd_index>0" class="badge badge-light-danger d-block hand" v-on:click="remove_lw_details_pd(lw_detail.percentage_distributions, pd_index)">
                          <i class="fa fa-times" aria-hidden="true"></i>
                        </span>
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
                  <span
                    class="badge badge-primary hand" v-on:click="add_comm_details(cfg_type)"
                  >
                    <i class="fa fa-plus" aria-hidden="true"></i>
                  </span>
                </td>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(row, index) in cfg_type.details" :key="index">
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
                  <span v-if="index>0" class="badge badge-light-danger d-block hand" v-on:click="remove_comm_details(cfg_type, index)">
                    <i class="fa fa-times" aria-hidden="true"></i>
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

    </section>

    <div class="row mt-2" v-if="form.comm.comm_type_id">
      <div class="col text-right">
        <button class="btn btn-light btn-sm mr-25" v-on:click="reset_comm_form()">Reset</button>
        <button class="btn btn-primary btn-sm" v-on:click="save_comm()" :disabled="flag.disable_submit">Save</button>
      </div>
    </div>

  </template>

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
      info:{},
      flag:{
        comm_form: false,
        disable_submit: false
      },
      form: {
				comm: null
			}
    };
  },
  methods:{
		toggle_comm_form: function(edit_comm_id=null){
      
      //console.log('COMM ID:', edit_comm_id);

			var ref=this;

			ref.flag.comm_form=!ref.flag.comm_form;
      ref.flag.disable_submit=false;

			if(!ref.flag.comm_form){
				ref.reset_comm_form();
			}else if(edit_comm_id){
        ref.get_comm_data_to_edit(edit_comm_id);
      }

		},
		add_comm_details: function(row){
			row.details.push({
        stu_range_from:'',
        stu_range_to:'',
        percentage:''
      });
		},
		remove_comm_details: function(cfg_type, index){
			this.remove_row(
				cfg_type.details,
				index
			);
		},
    reset_comm_form: function(){

      this.form.comm={
        id:'',
        intake_id: null,
        comm_type_id: null,
        config_types:[{
          code: 'default',
          sub_comm_type_id: null,
          flat_percentage:'',
          flat_progression_percentage:'',
          region_ids: null,
          country_ids: null,
          agent_ids: null,
          level_wise_comm: 0,
          details:[{
            stu_range_from:'',
            stu_range_to:'',
            percentage:''
          }],
          level_wise_details:[]
        }]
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
      var url=ref.url('api/v1/university/ajax/save_uni_commission_v2');

      try {
        ref.flag.disable_submit=true;
        ref.wait_me('.sidebar-form');
        var res=await jq.post(url, ref.form.comm);
        ref.alert(res.msg);
        ref.toggle_comm_form();
        ref.$emit('comm_config_saved');
        
      }catch(err){
        ref.alert(ref.err_msg(err), 'error');
      }finally{
        ref.wait_me('.sidebar-form', 'hide');
        ref.flag.disable_submit=false;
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
    add_lw_details: function(row){
      row.level_wise_details.push({
        level_ids:null,
        all_levels: false,
        percentage_distributions:[{
					stu_range_from:'',
					stu_range_to:'',
					percentage:''
				}]
      });
    },
    remove_lw_details: function(prent_row, index){
			this.remove_row(
				prent_row.level_wise_details,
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
    },
    add_special_comm: function(){

      this.form.comm.config_types.push({
        code: 'special',
        sub_comm_type_id: null,
        flat_percentage:'',
        flat_progression_percentage:'',
        region_ids: null,
        country_ids: null,
        agent_ids: null,
        level_wise_comm: false,
        details:[{
          stu_range_from:'',
          stu_range_to:'',
          percentage:''
        }],
        level_wise_details:[]
      });

    },
    remove_special_comm: function(index){
      this.remove_row(this.form.comm.config_types, index);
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
