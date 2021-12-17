<template>
<section class="region-list">
    <main-layout>
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row">
                        <div class="col-12">
                            <h2 class="content-header-title">Bulk Verfication File Upload</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                 <!-- Dropzone section start -->
                <section id="dropzone-examples"> 

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">EXCEL file upload For bulk agent student</h4>
                                    <a :href="url('static/bulk_agent_student_upload_file_sample.xlsx')" download>
                                        Download a sample EXCEL format
                                    </a>
                                </div>
                                <div class="card-body dz-section">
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
                                        v-on:vdropzone-sending="dropzoneSendingEvent"
                                        >
                                    <!-- <vue-dropzone 
                                        ref="agent_list_upload_dropzone"
                                        class="dropzone dropzone-area"
                                        id="dpz-remove-all-thumb"
                                        @vdropzone-success="vsuccess"
                                        @vdropzone-error="verror"
                                        :uploadMultiple=false
                                        :duplicateCheck=false
                                        :useCustomSlot=true
                                        :options="dropzone_configs"
                                        > -->
                                        <div class="dropzone-custom-content">
                                            <h1 class="dropzone-custom-title text-primary">Drop files here or click to upload.</h1>
                                        </div>
                                    </vue-dropzone>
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
import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';

export default{
    name: 'BulkVerficationUpload',
    components:{
        MainLayout,
        vueDropzone: vue2Dropzone
    },
    data:()=>{
        return {
            importedList: [],
            dropzone_configs: {}
        };
    },
    computed: {
    },
    created () {
        this.setup_urls();
        this.dropzoneOptions()
    },
    methods:{
        dropzoneSendingEvent: function (file, xhr, formData) {

            this.wait_me('.dz-section');

            var intake_id = null;
            if (!this.$route.params.id) {
               this.$router.push({ name: 'AgentWiseStudentList' })
            } else {
                intake_id = this.hash_id(this.$route.params.id, false)[0]
                if (!intake_id) {
                    this.$router.push({ name: 'AgentWiseStudentList' })
                    this.alert('list argument missing', 'error')
                }
            }

            formData.append('intake_id', intake_id);
        },
        dropzoneOptions: function () {
            var ref = this;
            ref.dropzone_configs = {
                //url: ref.url('api/v1/university/ajax/bulk_agent_student_file_upload'),
                url: ref.url('api/v1/university/ajax/uni_student_bulk_import'),
                thumbnailWidth: 200,
                addRemoveLinks: true,
                multipleUpload: false,
                maxFiles: 1,
                acceptedFiles: '.xls,.xlsx',
                headers: {
                    'Authorization': 'Bearer '+ localStorage.getItem('uni_api_token'),
                    'Access-Control-Allow-Origin': '*'
                }
            }
        },
        vsuccess: function (file, response) {
            this.alert(response.msg);
            this.$refs.agent_list_upload_dropzone.removeAllFiles();
            this.$router.push({ name: 'BulkVerficationList' })
            this.wait_me('.dz-section', 'hide');
        },
        verror: function (file, response) {
            this.alert(response.msg, 'error');
            this.wait_me('.dz-section', 'hide');
        },
        clearDropzone: function () {
            this.$refs.agent_list_upload_dropzone.removeAllFiles();
        }
    },
    mounted: function(){
        feather.replace();
    }
}
</script>

<style>
    @import '../../../static/vuexy/app-assets/vendors/css/file-uploaders/dropzone.min.css';
    @import '../../../static/vuexy/app-assets/css/plugins/forms/form-file-uploader.css';
</style>