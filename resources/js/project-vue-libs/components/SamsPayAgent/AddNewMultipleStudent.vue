<template>
<section class="region-list">
    <main-layout>
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row">
                        <div class="col-12">
                            <h2 class="content-header-title">Add Multiple Student</h2>
                        </div>
                    </div>
                </div>
                 <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
                    <div class="form-group breadcrumb-right">
                        <router-link to="/add-student" class="dt-button btn btn-primary btn-add-record mr-1">Add Student Manually</router-link>
                    </div>
                </div>
            </div>
            <div class="content-body">
                 <!-- Dropzone section start -->
                <section id="dropzone-examples"> 

                    <div class="row">
                        <div class="col-12">
                            <div class="card" v-show="!excelFileImported">
                                <div class="card-header">
                                    <h4 class="card-title">EXCEL File Upload For Multiple Student Add</h4>
                                    <a :href="url('static/agent_student_upload_file_sample.xlsx')" download>
                                        Download a sample EXCEL format
                                    </a>
                                </div>
                                <div class="card-body">
                                    <button @click="clearDropzone()" id="clear-dropzone" class="btn btn-outline-primary mb-1">
                                        <i data-feather="trash" class="mr-25"></i>
                                        <span class="align-middle">Clear Dropzone</span>
                                    </button>
                                    <vue-dropzone 
                                        ref="agent_list_upload_dropzone"
                                        class="dropzone dropzone-area"
                                        id="dpz-remove-all-thumb"
                                        @vdropzone-success="vsuccess"
                                        @vdropzone-error="verror"
                                        :uploadMultiple=false
                                        :duplicateCheck=false
                                        :useCustomSlot=true
                                        :options="dropzone_configs"
                                        >
                                        <div class="dropzone-custom-content">
                                            <h1 class="dropzone-custom-title text-primary">Drop files here or click to upload.</h1>
                                        </div>
                                    </vue-dropzone>
                                </div>
                            </div>
                            <div class="card wait_me_to_process" v-show="excelFileImported">
                                <!-- <div class="card-header">
                                    <h4 class="card-title">Email already exist</h4>
                                </div> -->
                                <div class="card-body">
                                    <!-- <div v-for="(item, index) in importedList" :key="index">
                                        <p><span class="badge badge-dark" v-if="item.duplicate_item == 1">{{ item.email }}</span></p>
                                    </div> -->
                                    <button @click="excelFileImported = false" class="btn btn-primary mb-2 pull-right">Back To New Upload</button>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Uni Ref No</th>
                                                    <th>First Name</th>
                                                    <th>Last Name</th>
                                                    <th>Email</th>
                                                    <th>Mobile</th>
                                                    <th>DOB</th>
                                                    <th>Gender</th>
                                                    <th>Nationality</th>
                                                    <th>Passport No</th>
                                                    <th>Intake</th>
                                                    <th>Course Level</th>
                                                    <th>Subject Name</th>
                                                    <th>Tuition fee</th>
                                                    <th>Progression</th>
                                                    <th>Commission Type</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(item, index) in importedList" :key="index">
                                                    <td v-html="index + 1"></td>
                                                    <td v-html="item.uni_ref_no"></td>
                                                    <td v-html="item.first_name"></td>
                                                    <td v-html="item.last_name"></td>
                                                    <td>
                                                        <span v-html="item.email"></span>
                                                        <i v-if="item.duplicate_item == 1" title="This email already exist!" class="fa fa-clone text-danger ml-1" aria-hidden="true"></i>
                                                    </td>
                                                    <td v-html="item.mobile"></td>
                                                    <td v-html="item.dob"></td>
                                                    <td v-html="item.gender"></td>
                                                    <td v-html="item.nationality_id"></td>
                                                    <td v-html="item.passport_no"></td>
                                                    <td v-html="item.intake_id"></td>
                                                    <td v-html="item.course_level_id"></td>
                                                    <td v-html="item.subject_name"></td>
                                                    <td v-html="item.tuition_fee"></td>
                                                    <td v-html="item.progression"></td>
                                                    <td v-html="item.commission_type"></td>
                                                    <td>
                                                        <button @click="deleteItem(index)" class="btn btn-outline-danger btn-sm">
                                                            <i title="Delete" class="fa fa-trash" aria-hidden="true"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <button @click="processToUploadData(importedList)" class="btn btn-success mb-2 pull-right">Process To Upload Data</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 

                </section> 
            </div>    
    </main-layout>
</section>
</template>

<script>

import vue2Dropzone from 'vue2-dropzone'
import 'vue2-dropzone/dist/vue2Dropzone.min.css'
import MainLayout from './MainLayout.vue';
import feather from 'feather-icons';
// import Treeselect from '@riophae/vue-treeselect';
import swal from 'bootstrap-sweetalert';

export default{
    name: 'AddNewMultipleStudent',
    components:{
        MainLayout,
        vueDropzone: vue2Dropzone
        // Treeselect,
    },
    data:()=>{
        return {
            saveData: true,
            excelFileImported: false,
            success: false,
            importedList: [],
            dropzone_configs: {}
        };
    },
    created () {
        this.setup_urls();
        this.dropzoneOptions()
    },
    methods:{
        dropzoneOptions: function () {
            var ref = this;
            ref.dropzone_configs = {
                url: ref.url('api/v1/agent/ajax/mulitiple_agent_file_upload'),
                thumbnailWidth: 200,
                addRemoveLinks: true,
                multipleUpload: false,
                maxFiles: 1,
                acceptedFiles: '.xls,.xlsx',
                headers: {
                    'Authorization': 'Bearer '+ localStorage.getItem('api_token'),
                    'Access-Control-Allow-Origin': '*'
                }
            }
        },
        deleteItem: function (index) {
            swal({
                title: "Are you sure?",
                text: "Press Yes to confirm or Cancel",
                type: "warning",
                showCancelButton: true,
                cancelButtonClass: "btn-light",
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
            }, (isConfirm)=>{

                if(!isConfirm) return;
                this.importedList.splice(index, 1);
                

            });
        },
        vsuccess: function (file, response) {
            // swal(response.msg, "", "success")
            this.importedList = response.data.imported_list;
            this.excelFileImported = true;
            this.$refs.agent_list_upload_dropzone.removeAllFiles();
        },
        verror: function (file, response) {
            swal(response.msg, "", "danger")
        },
        clearDropzone: function () {
            this.$refs.agent_list_upload_dropzone.removeAllFiles();
        },
        processToUploadData: async function (data) {

            var ref=this;
            var jq=ref.jq();
            try{
                var formData = {
                    agents: data
                }
                ref.wait_me('.wait_me_to_process');
                var res = await jq.post(ref.url('api/v1/agent/ajax/add_student'), formData);
                ref.alert(res.msg);
                this.excelFileImported = false

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_to_process', 'hide');
            }
        },
    },
    mounted: function(){
        feather.replace();
    }
}
</script>

<style>
    @import '../../static/vuexy/app-assets/vendors/css/file-uploaders/dropzone.min.css';
    @import '../../static/vuexy/app-assets/css/plugins/forms/form-file-uploader.css';
</style>