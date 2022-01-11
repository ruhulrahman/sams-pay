<template>
  <section class="BulkStudentImportSummary">
    <main-layout>
      <!-- BEGIN: Content-->
      <div class="content-header row">
        <div class="content-header-left col-md-9 col-12 mb-2">
          <div class="row breadcrumbs-top">
            <div class="col-12">
              <h2 class="content-header-title float-left mb-0">
                Bulk Student Import
              </h2>
              <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                    <router-link to="/">Dashboard</router-link>
                  </li>
                  <li class="breadcrumb-item">
                    <router-link to="/gateway/all-application">
                    All Lists
                    </router-link>
                  </li>
                  <li class="breadcrumb-item" v-html="cn(intake, 'name', 'Loading...')"></li>
                  <li class="breadcrumb-item active">Bulk Verification</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="content-body">
        <div class="card">
          <div class="card-header pb-50 border-bottom">
            <h3>
              Bulk Verification for
              <span v-html="cn(intake, 'name', 'Loading...')"></span>
              Intake Data
            </h3>

            <router-link class="btn btn-sm btn-light" to="/gateway/all-application">
              Go Back To Gateway List
            </router-link>
          </div>
          <div class="card-body p-1 pb-3">
            <div class="row">
              <div class="col">
                <table class="table table-bordered">
                  <tr>
                    <th colspan="2" class="text-center bg-light-primary">
                      Bulk Student Import Summary for
                      <span v-html="cn(intake, 'name', 'Loading...')"></span>
                      Intake
                    </th>
                  </tr>
                  <!-- <tr>
                    <td>
                      <h4>Total uploaded student</h4>                      
                    </td>
                    <th class="text-right" v-html="total_imported"></th>
                  </tr> -->
                  <tr>
                    <td>
                      <h4>Successfully imported students</h4>
                    </td>
                    <th class="text-right" v-html="total_imported"></th>
                  </tr>
                  <!-- <tr>
                    <td>
                      <h4>Failed to import</h4>
                    </td>
                    <th class="text-right">3</th>
                  </tr> -->
                  <tr>
                    <td>
                      <h4>Total related agent</h4>
                    </td>
                    <th class="text-right" v-html="related_agents"></th>
                  </tr>
                </table>
              </div>
              <div class="col">
                <!-- <h4>
                  <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                  Please take appropriate action based on this bulk student import summary.
                </h4> -->
                <div class="form-row mt-1">
                  <div class="col-3" v-if="intake">
                    <router-link
                      :to="'/gateway/bulk-verfication-list/'+hash_id(intake.id)"
                      class="btn btn-primary btn-block"
                    >
                      <i class="fa fa-th-list" aria-hidden="true"></i>
                      Show Data
                    </router-link>
                  </div>
                  <div class="col-4">
                    <button class="btn btn-success btn-block">
                      <i class="fa fa-check-square-o" aria-hidden="true"></i>
                      Verify All Data
                    </button>
                  </div>
                  <div class="col-5">
                    <button class="btn btn-warning btn-block" v-on:click="remove_imported_data(true)">
                      <i class="fa fa-repeat" aria-hidden="true"></i>
                      Remove And Re Upload Data
                    </button>
                  </div>
                </div>
                <!-- <div class="form-row mt-1">
                  <div class="col-6">
                    <button class="btn btn-warning btn-block" v-on:click="remove_imported_data(true)">
                      <i class="fa fa-repeat" aria-hidden="true"></i>
                      Remove And Re Upload Data
                    </button>
                  </div>
                  <div class="col-6">
                    <button class="btn btn-danger btn-block" v-on:click="remove_imported_data()">
                      <i class="fa fa-trash-o" aria-hidden="true"></i>
                      Remove This Imported Data
                    </button>
                  </div>
                </div> -->
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- END: Content-->

      <div class="sidenav-overlay"></div>
      <div class="drag-target"></div>
    </main-layout>
  </section>
</template>

<script>
import MainLayout from "./../MainLayout.vue";
import feather from "feather-icons";
import Swal from 'sweetalert2';

export default {
  name: "BulkStudentImportSummary",
  components: {
    MainLayout,
  },
  data: () => {
    return {
      intake: null,
      ba_log: null,
      total_imported: 0,
      related_agents: 0,
    };
  },
  methods: {
    init: async function(){

      var ref=this;
      var jq=ref.jq();
      var url=ref.url('api/v1/uclan/ajax/get_bulk_student_import_summary');

      var hash_ids=this.hash_id(this.$route.params.import_log_id, false);

      if(!hash_ids && hash_ids.length < 2){
        ref.alert('Unable to import this data please try again.', 'error');
        return;
      }

      var qstr={
        import_log_id: hash_ids[0],
        intake_id: hash_ids[1]
      }

      try{

        var res=await jq.get(url, qstr);
        ref.intake=res.data.intake;
        ref.bi_log=res.data.bi_log;
        ref.total_imported=res.data.total_imported;
        ref.related_agents=res.data.related_agents;
        
      }catch(err){

        ref.alert(ref.err_msg(err), 'error');
        
      }

    },
    goto_bulk_import:function(){

      this.$router.push({
        name: "BulkVerficationUpload",
        params: { id: this.hash_id(this.intake.id) },
      });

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
					bi_log_id: this.bi_log.id,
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

		}
  },
  created: function(){
    this.setup_urls();
    this.init();
  },
  mounted: function () {
    feather.replace();
  },
};
</script>

