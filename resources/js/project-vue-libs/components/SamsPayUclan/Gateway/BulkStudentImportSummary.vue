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
                  <li class="breadcrumb-item">Gateway</li>
                  <li class="breadcrumb-item active">Bulk Student Import</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="content-body">
        <div class="card">
          <div class="card-header pb-50 border-bottom">
            <h3>Bulk student import summary</h3>
            <button class="btn btn-sm btn-light">Go Back To Gateway List</button>
          </div>
          <div class="card-body p-1 pb-3">
            <div class="row">
              <div class="col">
                <table class="table table-bordered table-sm">
                  <tr>
                    <td>
                      <h4>Total uploaded student</h4>                      
                    </td>
                    <th class="text-right">100</th>
                  </tr>
                  <tr>
                    <td>
                      <h4>Successfully imported student</h4>
                    </td>
                    <th class="text-right">97</th>
                  </tr>
                  <tr>
                    <td>
                      <h4>Failed to import</h4>
                    </td>
                    <th class="text-right">3</th>
                  </tr>
                  <tr>
                    <td>
                      <h4>Total related agent</h4>
                    </td>
                    <th class="text-right">5</th>
                  </tr>
                </table>
              </div>
              <div class="col">
                <h4>
                  <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                  Please take appropriate action based on this bulk student import summary.
                </h4>
                <div class="form-row mt-1">
                  <div class="col-6">
                    <button class="btn btn-light btn-block text-primary">
                      <i class="fa fa-th-list" aria-hidden="true"></i>
                      Show Imported Student List
                    </button>
                  </div>
                  <div class="col-6">
                    <button class="btn btn-success btn-block">
                      <i class="fa fa-check-square-o" aria-hidden="true"></i>
                      Verify All Imported Student
                    </button>
                  </div>
                </div>
                <div class="form-row mt-1">
                  <div class="col-6">
                    <button class="btn btn-warning btn-block">
                      <i class="fa fa-repeat" aria-hidden="true"></i>
                      Remove And Re-Upload
                    </button>
                  </div>
                  <div class="col-6">
                    <button class="btn btn-danger btn-block">
                      <i class="fa fa-trash-o" aria-hidden="true"></i>
                      Remove This Imported Data
                    </button>
                  </div>
                </div>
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

export default {
  name: "BulkStudentImportSummary",
  components: {
    MainLayout,
  },
  data: () => {
    return {};
  },
  methods: {},
  mounted: function () {
    feather.replace();
  },
};
</script>

