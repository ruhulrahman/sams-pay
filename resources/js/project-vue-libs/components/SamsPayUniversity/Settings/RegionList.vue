<template>
<section class="component-data-list">
    <main-layout>
        <!-- BEGIN: Content-->
                <div class="content-header row">
                    <div class="content-header-left col-md-9 col-12 mb-2">
                        <div class="row">
                            <div class="col-12">
                                <h2 class="content-header-title mb-0">Region</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-body">
                    <!-- Input Sizing start -->
                    <section id="input-sizing">
                        <div class="row match-height">
                            <div class="col-md-4 col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">
                                            List of Region 
                                        </h4>
                                    </div>
                                    <div class="card-body wait_me_list_data">
                                        <div class="row">
                                            <div class="col-12">
                                                <div v-for="(item, index) in listData" :key="index" class="alert alert-primary alert-dismissible fade show" role="alert" style="width: 100%;">
                                                    <div class="alert-body" v-html="item.title"></div>
                                                    <button type="button" @click="editData(item)" class="close" style="margin-right: 25px;">
                                                        <edit-icon size="1.5x" class="custom-class"></edit-icon>
                                                    </button>                                                

                                                    <button type="button" @click="deleteData(item, index)"  class="close">
                                                        <trash-2-icon size="1.5x" class="custom-class" style="color:red"></trash-2-icon>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8 col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Create Region</h4>
                                    </div>
                                    <div class="card-body wait_me_insert_form">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="region_title">Region Title <span class="text-danger">*</span></label>
                                                    <input type="text" v-model="form.region.title" class="form-control" id="region_title" placeholder="Enter region title">
                                                </div>
                                            </div>
                                            
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="country_ids">Assign Countries <span class="text-danger">*</span></label>
                                                    <treeselect v-model="form.region.country_ids" :options="regionExcludedCountry" multiple placeholder="Select Coutries" id="country_ids" autocomplete="off"/>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="button" class="btn btn-success mr-1" @click.prevent="insertFormData()">Save</button>
                                                <button type="button" @click="insert_reset()" class="btn btn-outline-secondary">Reset</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Input Sizing end -->
                </div>
        <!-- END: Content-->

        <sidebar-form 
            :show_sidebar="flag.show_modal_form"
            v-on:toggle-sidebar="toggle_modal_form()"
            title="Add Regional Supervisor"
            >
            <div class="mb-1">
                <h5 class="">
                    <span class="align-middle">Edit Region</span>
                </h5>
            </div>
            <div class="flex-grow-1 wait_me_edit_form">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_region_title">Region Title <span class="text-danger">*</span></label>
                            <input type="text" v-model="editItem.title" class="form-control" id="edit_region_title" placeholder="Enter region title">
                        </div>
                    </div>
                        
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_country_ids">Assign Countries <span class="text-danger">*</span></label>
                            <treeselect v-model="editItem.country_ids" :options="regionExcludedCountry" multiple placeholder="Select Coutries" id="edit_country_ids" autocomplete="off"/>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="button" class="btn btn-success mr-1" @click.prevent="updateFormData()">Update</button>
                        <button type="button" @click="update_reset()" class="btn btn-outline-secondary">Reset</button>
                    </div>
                </div>
            </div>
        </sidebar-form>

        <div class="sidenav-overlay"></div>
        <div class="drag-target"></div>
    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
// import { BFormDatepicker } from 'bootstrap-vue'
// import flatPickr from 'vue-flatpickr-component';
import Treeselect from '@riophae/vue-treeselect';
import SidebarForm from '../../SidebarForm.vue';
import swal from 'bootstrap-sweetalert';
import { EditIcon, Trash2Icon } from 'vue-feather-icons'
// import moment from 'moment'

export default{
    name: 'RegionalSupervisor',
    components:{
        MainLayout,
        // BFormDatepicker,
        // flatPickr,
        Treeselect,
        SidebarForm,
        EditIcon,
        Trash2Icon
    },
    data:()=>{
        return {
            saveData: true,
            showModal: false,
            icon: 'edit',
            flag:{
                show_modal_form:false
            },
            form: {
                region: {
                    id: '',
                    title: '',
                    country_ids: []
                }
            },
            configs: {
                flatpickr: {
                    dateFormat: 'd M Y',
                }        
            },
            editItem: {},
            listData: [],
            regionList: [],
            statusList: [],
        };
    },
    computed: {
        regionExcludedCountry: function () {
            var ref = this;
            if (ref.cn(ref.form.region, 'id', null)) {
                var country_ids = []
                ref.listData.forEach(item => {
                    if (item.id == ref.form.region.id) {
                        return ;
                    }

                    item.region_countries.forEach(country => {
                        country_ids.push(country.country_id);
                    })
                })
                return this.treeselect_countries.filter(item => {
                    return !country_ids.includes(item.id);
                })
            } else {
                return this.treeselect_countries
            }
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
    },
    methods:{
        insert_reset: function () {
            this.form.region.id = ''
            this.form.region.title = ''
            this.form.region.country_ids = []
        },
        update_reset: function () {
            this.editItem = {}
        },
        toggle_modal_form: function(){
            this.flag.show_modal_form = !this.flag.show_modal_form;
        },
        formClose: function() {
            this.flag.show_modal_form = !this.flag.show_modal_form;
        },
        editData: function(item) {
            this.editItem = this.clone(item);
            this.editItem.country_ids = item.region_countries.map(element => {
                return element.country.id
            })

            this.flag.show_modal_form = !this.flag.show_modal_form;
        },
        deleteData: async function (item, index) {
            swal({
                title: "Are you sure to delete?",
                text: "Press Yes to confirm or Cancel",
                type: "warning",
                showCancelButton: true,
                cancelButtonClass: "btn-light",
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
            }, (isConfirm)=>{
                if(!isConfirm) return;
                this.deleteDataConfirm(item, index)
            });
        },
        deleteDataConfirm: async function (item, index) {
            var ref=this;
                var jq=ref.jq();
                try {
                    var res = await jq.get(ref.url('api/v1/university/ajax/delete_region_data'), item);
                    this.listData.splice(index, 1)
                    ref.alert(res.msg)
                } catch (err) {
                    ref.alert(ref.err_msg(err), 'error');
                }
        },
        getDataList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_region_list'));
                // ref.alert(res.msg);
                this.listData = res.data.regionList
                this.regionList = res.data.regionList
                console.log('this.listData', this.listData)
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        insertFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_insert_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/add_region'), ref.form.region);
                this.getDataList()
                ref.alert(res.msg);
                this.insert_reset()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_insert_form', 'hide');
            }
        },
        updateFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.wait_me_edit_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/update_region'), ref.editItem);
                this.getDataList()
                this.formClose()
                ref.alert(res.msg);
                this.update_reset()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_edit_form', 'hide');
            }
        },
    },
    mounted: function(){
        feather.replace();
        this.getDataList();
    }
}
</script>

<style scoped>
    /* .regional-form-section {
        min-height: 100% !important;
    } */

</style>