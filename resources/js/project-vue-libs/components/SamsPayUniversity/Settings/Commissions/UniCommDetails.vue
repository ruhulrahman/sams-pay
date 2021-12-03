<template>
<div class="card">
  <div class="card-header p-1 border-bottom">
    <h3>Commission Details</h3>
    <div>
      <span class="badge badge-light-secondary badge-pill mr-25" v-if="active_comm" v-html="active_comm.intake.name"></span>
      <span class="badge badge-light-primary badge-pill" v-if="active_comm" v-html="active_comm.comm_type.name"></span>
    </div>
  </div>
  <div class="card-body">
    <h4 class="text-center my-5" v-if="!active_comm">
      <i class="fa fa-info text-info" aria-hidden="true"></i>
      Please select a commission configuration first.
    </h4>
    <section class="uni-comm-details-section" v-else>
      <div class="form-row">
        <div class="col-md-4 mt-50">
          <small>Intake:</small><br>
          <strong v-html="active_comm.intake.name"></strong>
        </div>
        <div class="col-md-4 mt-50">
          <small>Commission Type:</small><br>
          <strong v-html="active_comm.comm_type.name"></strong>
        </div>
      </div><!--End of info row-->

      <section class="comm-config-types" v-for="(ct, ct_index) in config_types" :key="ct_index">

        <div class="form-row border-bottom pb-50">
          <div class="col">
            <span class="badge" :class="ct.code=='default'?'badge-light-primary':'badge-light-warning'">
              <span v-if="ct.code=='default'" v-html="'Default '+active_comm.comm_type.name+' Details'"></span>
              <span v-if="ct.code=='special'" v-html="ct_index+'. Special '+active_comm.comm_type.name+' Details'"></span>
            </span>
          </div>
        </div>

        <div class="form-row">
          <div class="col-md-4 mt-50">
              <small>Commission Sub Type:</small><br>
              <strong v-if="ct.sub_comm_type_id" v-html="get_comm_type(ct.sub_comm_type_id).name"></strong>
              <strong v-else>_</strong>
          </div>
          <div class="col-md-4 mt-50" v-if="active_comm.comm_type_id==1">
              <small>Flat Commission Percentage:</small><br>
              <strong v-html="cn(ct, 'flat_percentage', '0')+'%'"></strong>
          </div>
          <div class="col-md-4 mt-50" v-if="active_comm.comm_type_id==1">
              <small>Flat Progression Percentage:</small><br>
              <strong v-html="cn(ct, 'flat_progression_percentage', '0')+'%'"></strong>
          </div>
          <!-- <div class="col-md-4 mt-50" v-if="[4, 5].includes(active_comm.comm_type_id)">
              <small>Level Wise Commission:</small>
              <span v-if="ct.level_wise_comm" class="badge badge-light-success badge-pill">Yes</span>
              <span v-else class="badge badge-light-danger badge-pill">No</span>
              <div v-if="!ct.all_levels">
                <span v-for="level in computed_selected_levels" :key="level.id" class="badge badge-light-info badge-pill mr-25 mt-25" v-html="level.course_level.name"></span>
              </div>
              <div v-else>
                <span class="badge badge-light-primary badge-pill mr-25 mt-25">
                  Applied for all level
                </span>
              </div>
          </div> -->
          <div class="col-md-4 mt-50" v-if="ct.sub_comm_type_id==6">
              <small>Selected Regions:</small><br>
              <span v-for="region in get_regions(ct.region_ids)" :key="region.id" class="badge badge-light-info badge-pill mr-25 mt-25" v-html="region.title"></span>
          </div>
          <div class="col-md-4 mt-50" v-if="ct.sub_comm_type_id==7">
              <small>Selected Countries:</small><br>
              <span v-for="country in get_countries(ct.country_ids)" :key="country.id" class="badge badge-light-info badge-pill mr-25 mt-25" v-html="country.name"></span>
          </div>
          <div class="col-md-4 mt-50" v-if="ct.sub_comm_type_id==8">
              <small>Selected Agents:</small><br>
              <span v-for="agent in get_agents(ct.agent_ids)" :key="agent.id" class="badge badge-light-info badge-pill mr-25 mt-25" v-html="agent.label"></span>
          </div>
        </div>

        <div class="lw-comm-details" v-if="[4, 5].includes(active_comm.comm_type_id) && ct.level_wise_comm">

            <div class="form-row mt-1" v-for="(lw_detail, lw_index) in ct.level_wise_details" :key="lw_index">
              <div class="col">

                <table class="table table-sm table-bordered">
                  <thead>
                    <tr>
                      <th class="bg-light-primary" colspan="3">
                        <span v-html="lw_index+1"></span>.
                        Levels wise percentage distribution
                      </th>
                    </tr>
                    <tr>
                      <td colspan="3" v-show="lw_detail.all_levels">
                        <strong>Applied for all level:</strong>                      
                        <span class="badge badge-pill badge-light-success ml-25">Yes</span>
                      </td>
                      <td colspan="3" v-show="!lw_detail.all_levels">
                        <strong>Applied Levels:</strong>
                        <span class="badge badge-pill badge-light-info ml-25" v-for="level_id in lw_detail.level_ids" :key="level_id" v-html="get_level(level_id).course_level.name"></span>
                      </td>
                    </tr>
                    <tr>
                      <th width="5%" class="text-center">#</th>
                      <th width="50%" class="text-center">From - To</th>
                      <th class="text-center">Percentage</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(lw_pd, lw_pd_index) in lw_detail.percentage_distributions" :key="lw_pd_index">
                      <td class="text-center" v-html="lw_pd_index+1"></td>
                      <td class="text-center">
                        <span v-html="lw_pd.stu_range_from"></span> - <span v-html="lw_pd.stu_range_to"></span> Student
                      </td>
                      <td class="text-center">
                        <span v-html="lw_pd.percentage"></span>%
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

        </div> <!--End of lw-comm-details-->

        <div class="form-row mt-2" v-if="[4, 5].includes(active_comm.comm_type_id) && ! ct.level_wise_comm">
          <div class="col">
            <table class="table table-sm table-bordered">
              <thead>
                <tr>
                  <th class="bg-light-primary" colspan="3">
                    Student wise percentage distribution
                  </th>
                </tr>
                <tr>
                  <th width="5%" class="text-center">#</th>
                  <th width="50%" class="text-center">From - To</th>
                  <!-- <th width="25%" class="text-center">To</th> -->
                  <th class="text-center">Percentage</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(row, index) in ct.details" :key="index">
                  <td class="text-center" v-html="index+1"></td>
                  <td class="text-center">
                    <span v-html="row.stu_range_from"></span> - <span v-html="row.stu_range_to"></span> Student
                  </td>
                  <td class="text-center">
                    <span v-html="row.percentage"></span>%
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </section>

      <div class="row mt-2">
        <div class="col text-right">
          Added By <strong v-html="active_comm.creator.name"></strong>
          On <strong v-html="dDate(active_comm.created_at)"></strong>
        </div>
      </div>

    </section>
  </div>
</div>
</template>

<script>

export default {
  name:'UniCommDetails',
  props:['active_comm', 'args'],
  data:()=>{
    return {}
  },
  methods:{
    get_level: function(level_id){
      return this.args.course_levels.find(row=>row.course_level.id==level_id);
    },
    get_comm_type: function(id){
      return this.args.comm_types.find(row=>row.id==id);
    },
    get_regions: function(region_ids){

      if(region_ids && region_ids.length){
        return this.args.regions.filter(row=>{
          return region_ids.includes(row.id);
        });
      }else{
        return [];
      }

    },
    get_countries: function(country_ids){

      if(country_ids && country_ids.length){
        return this.args.countries.filter(row=>{
          return country_ids.includes(row.id);
        });
      }else{
        return [];
      }

    },
    get_agents: function(agent_ids){

      if(agent_ids && agent_ids.length){
        return this.args.agents.filter(row=>{
          return agent_ids.includes(row.id);
        });
      }else{
        return [];
      }

    }
  },
  computed:{
    computed_selected_levels: function(){
      
      var ref=this;
      var level_ids=ref.cn(ref.active_comm.parsed_comm_configs, 'level_ids', []);

      if(level_ids.length){
        return ref.args.course_levels.filter(row=>{
          return level_ids.includes(row.course_level.id);
        });
      }else{
        return [];
      }

    },
    computed_selected_regions: function(){

      var ref=this;
      var region_ids=ref.cn(ref.active_comm.parsed_comm_configs, 'region_ids', []);

      if(region_ids.length){
        return ref.args.regions.filter(row=>{
          return region_ids.includes(row.id);
        });
      }else{
        return [];
      }

    },
    computed_selected_countries: function(){

      var ref=this;
      var country_ids=ref.cn(ref.active_comm.parsed_comm_configs, 'country_ids', []);

      if(country_ids.length){
        return ref.args.countries.filter(row=>{
          return country_ids.includes(row.id);
        });
      }else{
        return [];
      }

    },
    computed_selected_agents: function(){

      var ref=this;
      var agent_ids=ref.cn(ref.active_comm.parsed_comm_configs, 'agent_ids', []);

      if(agent_ids.length){
        return ref.args.agents.filter(row=>{
          return agent_ids.includes(row.id);
        });
      }else{
        return [];
      }

    },
    config_types: function(){
      return this.active_comm.parsed_comm_configs.config_types;
    }
  }
}
</script>

<style>
.comm-config-types{
  margin-top: 16px;
  border: 1px solid #ccc;
  padding: 6px;
  border-radius: 5px;
}
</style>
