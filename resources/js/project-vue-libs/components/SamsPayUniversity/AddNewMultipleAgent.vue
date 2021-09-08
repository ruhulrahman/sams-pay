<template>
<section class="region-list">
    <main-layout>
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row">
                        <div class="col-12">
                            <h2 class="content-header-title">All Agency</h2>
                        </div>
                    </div>
                </div>
                 <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
                    <div class="form-group breadcrumb-right">
                        <router-link to="/add-new-agent" class="dt-button btn btn-primary btn-add-record mr-1">Add Agent Manually</router-link>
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
                                    <h4 class="card-title">EXCEL File Upload For Multiple  Agent Add</h4>
                                    <a :href="url('static/agent_company_upload_file_sample.xlsx')" download>
                                        Download a sample EXCEL format
                                    </a>
                                </div>
                                <div class="card-body">
                                    <button @click="clearDropzone()" id="clear-dropzone" class="btn btn-outline-primary mb-1">
                                        <i data-feather="trash" class="mr-25"></i>
                                        <span class="align-middle">Clear Dropzone</span>
                                    </button>
                                    <vue-dropzone 
                                        class="dropzone dropzone-area"
                                        id="dpz-remove-all-thumb"
                                        @vdropzone-success="vsuccess"
                                        @vdropzone-error="verror"
                                        :uploadMultiple=false
                                        :duplicateCheck=false
                                        :useCustomSlot=true
                                        :options="dropzoneOptions"
                                        >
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
import MainLayout from './MainLayout.vue';
import feather from 'feather-icons';
// import Treeselect from '@riophae/vue-treeselect';
import swal from 'bootstrap-sweetalert';

export default{
    name: 'RegionList',
    components:{
        MainLayout,
        vueDropzone: vue2Dropzone
        // Treeselect,
    },
    data:()=>{
        return {
            saveData: true,
            flag:{
                show_add_region_form:false
            },
            success: false,
        };
    },
    computed: {
        dropzoneOptions: function () {
            var ref = this;
            const dropzoneOptions = {
                url: ref.url('api/v1/university/ajax/mulitiple_agent_file_upload'),
                // url: ref.url('api/v1/university/ajax/agent_file_upload_data'),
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
            return dropzoneOptions
        },
        store_countries: function(){
            
            return this.$store.state.site.countries

        },
        treeselect_countries: function(){
            return this.store_countries.map(each=>{
                    return {
                        id: each.id,
                        label: each.name
                    }
                });
        }
    },
    created () {
        this.setup_urls();
        this.getRegionList();
    },
    methods:{
        vsuccess: function (file, response) {
            // this.alert(response.msg);
            // swal({
            //     position: 'top-end',
            //     icon: 'success',
            //     title: response.msg,
            //     showConfirmButton: false,
            //     timer: 1500
            // })
            swal(response.msg, "", "success")
        },
        verror: function (file, response) {
            swal(response.msg, "", "danger")
        },
        clearDropzone: function () {
            this.dropzoneOptions.removeAllFiles()
        },
        toggle_add_region_form: function(){
            this.flag.show_add_region_form = !this.flag.show_add_region_form ;
        },
        formClose: function() {
            this.toggle_add_region_form()
        },
        regionCountry (region) {
            const countryList = region.region_countries.map(item => {
                return {
                    id: item.country.id,
                    name: item.country.name
                }
            })
            return countryList
        },
        getRegionList: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.region-list');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_region_list'));
                // ref.alert(res.msg);
                this.regionList = res.data.regionList

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.region-list', 'hide');
            }
        },
        addRegion: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.add_region_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/add_region'), ref.form.region);
                ref.alert(res.msg);
                this.getRegionList()
                this.form.region.title = '';
                this.form.region.country_ids = [];

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add_region_form', 'hide');
            }
        },
        updateRegion: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.add_region_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/update_region'), ref.form.region);
                this.getRegionList()
                ref.alert(res.msg);
                this.toggle_add_region_form()
                this.form.region.title = '';
                this.form.region.country_ids = [];
                this.saveData = true

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add_region_form', 'hide');
            }
        },
        editData: function (region) {
            this.toggle_add_region_form()
            this.saveData = false

            this.form.region.id = region.id
            this.form.region.title = region.title
            this.form.region.country_ids = region.region_countries.map(item => {
                return item.country.id
            })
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