<template>
  <section class="agency-list">
    <main-layout>

      <div class="content-header row">
        <div class="content-header-left col-md-9 col-12 mb-2">
          <div class="row breadcrumbs-top">
            <div class="col-12">
              <h2 class="content-header-title float-left mb-0">Gateway</h2>
              <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                    <router-link to="/">Dashboard</router-link>
                  </li>
                  <li class="breadcrumb-item">
                    <router-link to="/gateway/all-application">All Lists</router-link>                    
                  </li>
                  <li class="breadcrumb-item" v-html="cn(intake, 'name', 'Loading...')"></li>
                  <li class="breadcrumb-item active">
                    Bulk Verification List
                  </li>
                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card wait_me_list_data">
        <div class="card-header d-block p-1">
          <div class="row">
            <div class="col-6 col-md-6">
              <h3>
                Bulk Verfication for
                <router-link
                  to="/gateway/all-application"
                  class="text-primary hand"
                  v-html="cn(intake, 'name', 'Loading...')"
                >
                </router-link>
                Intake Data
              </h3>
            </div>

            <!-- <div class="col text-right">
              <button class="btn btn-light" v-on:click="toggle_actions()">
                Actions
                <i v-if="flag.show_actions" class="fa fa-chevron-up" aria-hidden="true"></i>
                <i v-else class="fa fa-chevron-down" aria-hidden="true"></i>
              </button>
            </div> -->

            <div v-if="show_actions()" class="col text-right">
              <button class="btn btn-sm btn-danger mr-50" v-on:click="remove_imported_data(true)">Remove All Data</button>
              <!-- <button class="btn btn-sm btn-warning mr-50" v-on:click="remove_imported_data(true)">Remove and Re-Upload</button> -->
              <button class="btn btn-sm btn-success">Verify All Data</button>
            </div>

          </div>
        </div>
        <div class="card-body p-0">

          <div v-if="flag.show_actions" class="form-row m-1">
            <div class="col"></div>

            <div v-if="show_actions()" class="col text-right">
              <button class="btn btn-sm btn-danger mr-50" v-on:click="remove_imported_data()">Remove All</button>
              <button class="btn btn-sm btn-warning mr-50" v-on:click="remove_imported_data(true)">Remove and Re-Upload</button>
              <button class="btn btn-sm btn-success">Verify All</button>
            </div>

          </div>

          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th width="75px">#</th>
                  <th>Banner Code</th>
                  <th>Uni Ref.</th>
                  <th>Student</th>
                  <th>Intake</th>
                  <!-- <th>University</th> -->
                  <!-- <th>Start Date</th>
                  <th>Added By</th> -->
                  <th>Course Level</th>
                  <th>Course Name</th>
                  <th>Verification status</th>
                </tr>
              </thead>
              <tbody v-if="listData && listData.length > 0">
                <tr v-for="(item, index) in listData" :key="index">
                  <td v-html="index + pagination.slOffset"></td>
                  <td>
                    <span v-html="item.agent_ref_no"></span>
                    <i v-if="!item.agent_company_id" class="fa fa-exclamation-triangle text-warning ml-50" v-tooltip="'Invalid Banner Code'"></i>
                  </td>
                  <td v-html="item.uni_ref_no"></td>
                  <td v-html="item.first_name + ' ' + item.last_name"></td>
                  <td>

                    <span v-if="item.intake" v-html="item.intake.name"></span>
                    <i v-else class="fa fa-exclamation-triangle text-warning" v-tooltip="'Invalid Intake'"></i>

                    <i v-if="item.intake_id && item.intake_id!=intake.id" class="fa fa-exclamation-triangle text-warning ml-50" v-tooltip="'Mismatched Intake'"></i>

                  </td>
                  <!-- <td v-html="item.university.name"></td> -->
                  
                  <!-- <td v-html="dDate(item.start_date)"></td> -->
                  <!-- <td v-html="item.added_by.name"></td> -->
                  <td class="course_level">

                    <div v-if="cn(item.course_level, 'name', null)" class="text-left" v-html="item.course_level.name">
                    </div>
                    <div v-else class="text-center">
                      <i class="fa fa-exclamation-triangle text-warning" v-tooltip="'Invalid Course Level'"></i>
                    </div>                   
                    
                  </td>
                  <td class="course_name" v-html="item.subject"></td>
                  <td class="text-center verification-status">
                    <!-- <button
                      v-if="item.verified_at == null"
                      class="btn btn-success"
                      @click="bulkAgentStudentVerify(item)"
                    >
                      Verify
                    </button>
                    <small
                      v-else
                      class="badge badge-success"
                      v-html="'Vefified at : ' + dDate(item.verified_at)"
                    ></small> -->
                    <span class="badge badge-pill" :class="sv_class(item)" v-html="cn(item, 'bulk_verification_status.name', 'Unverified')"></span>

                  </td>
                </tr>
              </tbody>
              <tbody v-else>
                <tr>
                  <th colspan="9" class="text-center">
                    <span v-if="listData === null" >Processing...</span>
                    <span v-else>
                      <i
                        class="fa fa-exclamation-triangle text-danger"
                        aria-hidden="true"
                      ></i>
                      Found no student data.
                    </span>                    
                  </th>
                </tr>
              </tbody>
            </table>
            <b-pagination
              class="mt-1 mr-1"
              align="right"
              v-model="pagination.currentPage"
              pills
              :per-page="pagination.perPage"
              :total-rows="pagination.totalRows"
              @input="searchData"
            >
            </b-pagination>
          </div>
        </div>
      </div>
    </main-layout>
  </section>
</template>

<script>
import MainLayout from "../MainLayout.vue";
import feather from "feather-icons";
import { BPagination } from "bootstrap-vue";
import Swal from 'sweetalert2';

export default {
  name: "BulkVerficationList",
  components: {
    MainLayout,
    BPagination,
  },
  data: () => {
    return {
      intake: null,
      pagination: {
        currentPage: 1,
        totalRows: 0,
        perPage: 2,
        slOffset: 1,
      },
      agencyList: [],
      listData: null,
      flag: {
        show_actions: false,
      },
      form: {
        uni_course_level: {
          checked_all: false,
          agent_ids: [],
        },
      },
    };
  },
  methods: {
    async searchData() {
      this.getListData();
    },
    gotoIntakeWiseAgentListPage: function (item) {
      this.$router.push({
        name: "IntakeWiseAgentList",
        params: { id: this.hash_id(item.id) },
      });
    },
    bulkAgentStudentVerify: async function (item) {
      var ref = this;
      var jq = ref.jq();
      try {
        var res = await jq.post(
          ref.url("api/v1/uclan/ajax/bulk_agent_student_verify"),
          item
        );
        ref.alert(res.msg);
        this.getListData();
      } catch (err) {
        ref.alert(ref.err_msg(err), "error");
        item.mapped_with_uni = !item.mapped_with_uni;
      }
    },
    getListData: async function () {
      var ref = this;
      var jq = ref.jq();
      try {
        const params = Object.assign(
          {},
          {
            page: this.pagination.currentPage,
            per_page: this.pagination.perPage,
            intake_id: this.intake.id,
          }
        );

        ref.wait_me(".wait_me_list_data");
        var res = await jq.get(
          ref.url("api/v1/uclan/ajax/get_bulk_agent_student_list"),
          params
        );
        this.listData = res.data;
        this.paginationData(res);
      } catch (err) {
        ref.alert(ref.err_msg(err), "error");
      } finally {
        ref.wait_me(".wait_me_list_data", "hide");
      }
    },
    uni_course_level_email: async function () {
      this.$refs.invitation_confirmation.hide();

      var ref = this;
      var jq = this.jq();
      var url = ref.url("api/v1/university/ajax/uni_course_level_emails");

      try {
        ref.wait_me(".wait_me_list_data");
        var res = await jq.post(url, ref.form.uni_course_level);

        ref.form.uni_course_level.checked_all = false;
        ref.form.uni_course_level.agent_ids = [];
        ref.alert(res.msg);
      } catch (err) {
        ref.alert(ref.err_msg(err), "error");
      } finally {
        ref.wait_me(".wait_me_list_data", "hide");
      }
    },
    get_intake_info: async function () {
      var ref = this;
      var intake_id = null;

      if (!ref.$route.params.intake_hash_ids) {
        ref.$router.push({ name: "AgentWiseStudentList" });
      } else {
        intake_id = ref.hash_id(ref.$route.params.intake_hash_ids, false)[0];
        if (!intake_id) {
          ref.$router.push({ name: "AgentWiseStudentList" });
          ref.alert("list argument missing", "error");
        }
      }

      var jq = ref.jq();
      var url = ref.url(
        "api/v1/uclan/ajax/bulk_student_upload_intake_info"
      );
      var qstr = {
        intake_id: intake_id,
      };

      try {
        var res = await jq.get(url, qstr);
        ref.intake = res.data.intake;
        await this.getListData();
      } catch (err) {
        ref.alert(ref.err_msg(err), "error");
      }
    },
    toggle_actions: function(){
      this.flag.show_actions=!this.flag.show_actions;
    },
    remove_imported_data: async function(re_upload=false){

			var swal_confirm = Swal.mixin({
				customClass: {
					confirmButton: 'btn btn-danger mr-1',
					cancelButton: 'btn btn-light'
				},
				buttonsStyling: false
			});

			var {isConfirmed} = await swal_confirm.fire({
				title: 'Confirmation!',
				text: 'Do you want to remove this imported data.',
				icon: 'question',
				showCancelButton: true,
				confirmButtonText: 'Remove'
			});

			if(isConfirmed){

				var ref=this;
				var jq=ref.jq();
				var url=ref.url('api/v1/uclan/ajax/remove_imported_bulk_student_data');

				var form_data={
          intake_id: this.intake.id
				};

				try{
					ref.wait_me('.uni-comm-configs');
					var res=await jq.post(url, form_data);
					ref.alert(res.msg);

          if(re_upload) ref.goto_bulk_import();
          else{
            ref.$router.push({
              name: 'AllApplication'
            });
          }

				}catch(err){
					ref.alert(ref.err_msg(err), 'error');
				}finally{
					ref.wait_me('.uni-comm-configs', 'hide');
				}

			}

		},
    goto_bulk_import:function(){

      this.$router.push({
        name: "BulkVerficationUpload",
        params: { id: this.hash_id(this.intake.id) },
      });

    },
    show_actions: function(){

      var ivs=this.cn(this, 'intake.verification_status.code', null);
      console.log('ivs', ivs);
      if(ivs=='bulk_student_verified') return false;
      else return true;
      
    },
    sv_class: function(row){

      var color=this.cn(row, 'bulk_verification_status.parsed_data.color', 'warning');
      return `badge-light-${color}`;

    }
  },
  computed: {
    store_countries: function () {
      return this.$store.state.site.countries;
    },
    treeselect_countries: function () {
      return this.store_countries.map((each) => {
        return {
          id: each.id,
          label: each.name,
        };
      });
    }
  },
  created: async function () {
    this.setup_urls();
  },
  mounted: async function () {
    feather.replace();
    await this.get_intake_info();
  },
};
</script>
