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

  <!-- <div class="form-row">
    <div class="col">
      <label class="form-label" for="">Select Intake</label>
      <treeselect v-model="form.comm.intake_id" :options="treeselect_intakes" placeholder="Select intake" autocomplete="off"/>
    </div>
    <div class="col">
      <label class="form-label" for="">Select Commission Type</label>
      <treeselect v-model="form.comm.comm_type_id" :options="treeselect_comm_types" placeholder="Select commission type" autocomplete="off"/>
    </div>
  </div> -->

  <div class="form-row mb-1">
    <div class="col">
      <label class="form-row">Configuration Title</label>
      <input type="text" class="form-control form-control-sm" placeholder="Enter configuration title" v-model="form.ucomm.title"/>
    </div>
  </div>

  <div class="form-row mb-25">
    <div class="col">
      <strong>Select Territories:</strong>
    </div>
  </div>

  <div class="form-row mb-1">
    <div class="col">
      <table class="table table-bordered table-sm mb-0">
        <thead>
          <tr class="bg-light-info">
            <td width="50%" class="align-middle">Student Range</td>
            <td colspan="2" class="align-middle">Percentage</td>
            <td class="text-center align-middle" width="50">
              <span
                class="badge badge-primary hand d-block"
                v-on:click="add_ucomm_details(form.ucomm.primary_territories)"
              >
                <i class="fa fa-plus" aria-hidden="true"></i>
              </span>
            </td>
          </tr>
        </thead>
        <tbody v-show="!form.ucomm.primary_territories.length">
          <tr>
            <td colspan="4" class="bg-light-warning text-center">
              <strong>Please! add primary territories.</strong>              
            </td>
          </tr>
        </tbody>
        <tbody v-for="(row, index) in form.ucomm.primary_territories" :key="index">
          <tr>
            <td colspan="3">
              <treeselect :options="treeselect_territories" placeholder="Select terriories" autocomplete="off" multiple/>
            </td>
            <td>
              <span class="badge badge-light-danger d-block hand" v-on:click="remove_tt(form.ucomm.primary_territories, index)">
                <i class="fa fa-times" aria-hidden="true"></i>
              </span>
            </td>
          </tr>
          <tr>
            <td colspan="3">
              <treeselect :options="args.agents" placeholder="Select Agents (Optional)" autocomplete="off" multiple/>
            </td>
          </tr>
          <tr v-for="(pd_row, pd_index) in row.percentage_distributions" :key="pd_index">
            <td>
              <div class="form-row">
                <div class="col">
                  <input type="text" class="form-control form-control-sm text-right" placeholder="From"/>
                </div>
                <div class="col">
                  <input type="text" class="form-control form-control-sm text-right" placeholder="To"/>
                </div>
              </div>
            </td>
            <td>
              <input type="text" class="form-control form-control-sm text-right" placeholder="Percentage"/>
            </td>
            <td width="50">
              <span v-if="!pd_index" class="badge badge-primary hand d-block" v-on:click="add_ucomm_pd(row)">
                <i class="fa fa-plus" aria-hidden="true"></i>
              </span>
              <span v-if="pd_index" class="badge badge-light-danger d-block hand" v-on:click="remove_ucomm_pd(row.percentage_distributions, pd_index)">
                <i class="fa fa-times" aria-hidden="true"></i>
              </span>
            </td>
            <td></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- <div class="form-row mb-25">
    <div class="col">
      <strong>Secondary Territories:</strong>
    </div>
  </div>

  <div class="form-row mb-1">
    <div class="col">
      <table class="table table-bordered table-sm mb-0">
        <thead>
          <tr class="bg-light-info">
            <td width="50%" class="align-middle">Student Range</td>
            <td colspan="2" class="align-middle">Percentage</td>
            <td class="text-center align-middle" width="50">
              <span
                class="badge badge-primary hand d-block"
                v-on:click="add_ucomm_details(form.ucomm.secondary_territories)"
              >
                <i class="fa fa-plus" aria-hidden="true"></i>
              </span>
            </td>
          </tr>
        </thead>
        <tbody v-show="!form.ucomm.secondary_territories.length">
          <tr>
            <td colspan="4" class="bg-light-info text-center">
              <strong>Add secondary territories here.</strong>              
            </td>
          </tr>
        </tbody>
        <tbody v-for="(row, index) in form.ucomm.secondary_territories" :key="index">
          <tr>
            <td colspan="3">
              <treeselect :options="null" placeholder="Select terriories" autocomplete="off"/>
            </td>
            <td>
              <span class="badge badge-light-danger d-block hand" v-on:click="remove_tt(form.ucomm.secondary_territories, index)">
                <i class="fa fa-times" aria-hidden="true"></i>
              </span>
            </td>
          </tr>
          <tr>
            <td colspan="3">
              <treeselect :options="null" placeholder="Select Agents (Optional)" autocomplete="off"/>
            </td>
          </tr>
          <tr v-for="(pd_row, pd_index) in row.percentage_distributions" :key="pd_index">
            <td>
              <div class="form-row">
                <div class="col">
                  <input type="text" class="form-control form-control-sm text-right" placeholder="From"/>
                </div>
                <div class="col">
                  <input type="text" class="form-control form-control-sm text-right" placeholder="To"/>
                </div>
              </div>
            </td>
            <td>
              <input type="text" class="form-control form-control-sm text-right" placeholder="Percentage"/>
            </td>
            <td width="50">
              <span v-if="!pd_index" class="badge badge-primary hand d-block" v-on:click="add_ucomm_pd(row)">
                <i class="fa fa-plus" aria-hidden="true"></i>
              </span>
              <span v-if="pd_index" class="badge badge-light-danger d-block hand" v-on:click="remove_ucomm_pd(row.percentage_distributions, pd_index)">
                <i class="fa fa-times" aria-hidden="true"></i>
              </span>
            </td>
            <td></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="form-row mb-25">
    <div class="col">
      <strong>Special Territories:</strong>
    </div>
  </div>

  <div class="form-row mb-1">
    <div class="col">
      <table class="table table-bordered table-sm mb-0">
        <thead>
          <tr class="bg-light-info">
            <td width="50%" class="align-middle">Student Range</td>
            <td colspan="2" class="align-middle">Percentage</td>
            <td class="text-center align-middle" width="50">
              <span
                class="badge badge-primary hand d-block"
                v-on:click="add_ucomm_details(form.ucomm.special_territories)"
              >
                <i class="fa fa-plus" aria-hidden="true"></i>
              </span>
            </td>
          </tr>
        </thead>
        <tbody v-show="!form.ucomm.special_territories.length">
          <tr>
            <td colspan="4" class="bg-light-info text-center">
              <strong>Add special territories here.</strong>              
            </td>
          </tr>
        </tbody>
        <tbody v-for="(row, index) in form.ucomm.special_territories" :key="index">
          <tr>
            <td colspan="3">
              <treeselect :options="null" placeholder="Select terriories" autocomplete="off"/>
            </td>
            <td>
              <span class="badge badge-light-danger d-block hand" v-on:click="remove_tt(form.ucomm.special_territories, index)">
                <i class="fa fa-times" aria-hidden="true"></i>
              </span>
            </td>
          </tr>
          <tr>
            <td colspan="3">
              <treeselect :options="null" placeholder="Select Agents (Optional)" autocomplete="off"/>
            </td>
          </tr>
          <tr v-for="(pd_row, pd_index) in row.percentage_distributions" :key="pd_index">
            <td>
              <div class="form-row">
                <div class="col">
                  <input type="text" class="form-control form-control-sm text-right" placeholder="From"/>
                </div>
                <div class="col">
                  <input type="text" class="form-control form-control-sm text-right" placeholder="To"/>
                </div>
              </div>
            </td>
            <td>
              <input type="text" class="form-control form-control-sm text-right" placeholder="Percentage"/>
            </td>
            <td width="50">
              <span v-if="!pd_index" class="badge badge-primary hand d-block" v-on:click="add_ucomm_pd(row)">
                <i class="fa fa-plus" aria-hidden="true"></i>
              </span>
              <span v-if="pd_index" class="badge badge-light-danger d-block hand" v-on:click="remove_ucomm_pd(row.percentage_distributions, pd_index)">
                <i class="fa fa-times" aria-hidden="true"></i>
              </span>
            </td>
            <td></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div> -->

  <div class="row mt-2">
    <div class="col text-right">
      <button class="btn btn-light btn-sm mr-25" v-on:click="reset_comm_form()">Reset</button>
      <button class="btn btn-primary btn-sm" v-on:click="save_comm()" :disabled="flag.disable_submit">Save</button>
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
      info:{},
      flag:{
        comm_form: false,
        disable_submit: false
      },
      form: {
				comm: null,
        ucomm:{
          title:'',
          primary_territories:[],
          secondary_territories:[],
          special_territories:[],
        }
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
    },
    add_ucomm_details: function(tt){

      //alert('working...');

      tt.push({
        agent_ids:null,
        territory_ids:null,
        percentage_distributions:[{
          stu_range_from:'',
          stu_range_to:'',
          percentage:''
        }]
      });

    },
    remove_tt: function(tt, index){
			this.remove_row(
				tt,
				index
			);
    },
    add_ucomm_pd: function(row){

      row.percentage_distributions.push({
        stu_range_from:'',
        stu_range_to:'',
        percentage:''
			});

    },
    remove_ucomm_pd: function(row_pd, index){
			this.remove_row(
				row_pd,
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
    },
    treeselect_territories: function(){
      return this.args.territories.map(row=>{
        return {
          id: row.id,
          label: row.name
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
