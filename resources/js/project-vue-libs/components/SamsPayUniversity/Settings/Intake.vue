<template>
<section class="component-data-list">
    <main-layout>
        <!-- BEGIN: Content-->
                <div class="content-header row">
                    <div class="content-header-left col-md-9 col-12 mb-2">
                        <div class="row">
                            <div class="col-12">
                                <h2 class="content-header-title mb-0">Intake</h2>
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
                                            List of Intake 
                                        </h4>
                                    </div>
                                    <div class="card-body wait_me_list_data">
                                        <div class="row">
                                            <div class="col-12">
                                                <div v-for="(item, index) in listData" :key="index" class="alert alert-primary alert-dismissible fade show" role="alert" style="width: 100%;">
                                                    <div class="alert-body">
                                                        <span v-html="item.name"></span>
                                                        <small :class="'ml-1 badge badge-pill badge-light-' + item.status_color" v-html="item.status_name"></small>
                                                    </div>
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
                                        <h4 class="card-title">Create Intake</h4>
                                    </div>
                                    <div class="card-body wait_me_insert_form">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="intake_name">Intake Name <span class="text-danger">*</span></label>
                                                    <input type="text" v-model="form.intake.name" class="form-control" id="intake_name" placeholder="Enter intake name">
                                                </div>
                                            </div>
                                            <!-- <div class="col-12">
                                                <div class="form-group">
                                                    <label for="university">University</label>
                                                    <treeselect v-model="form.intake.uni_id" :options="universityList" placeholder="Select university" id="university" autocomplete="off"/>
                                                </div>
                                            </div> -->
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="start_date">Start Date</label>
                                                    <flat-pickr
                                                        id="start_date"
                                                        v-model="form.intake.start_date"
                                                        :config="configs.flatpickr"
                                                        class="form-control"
                                                        placeholder="Select start date"/>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="end_date">End Date</label>
                                                    <flat-pickr
                                                        id="end_date"
                                                        v-model="form.intake.end_date"
                                                        :config="configs.flatpickr"
                                                        class="form-control"
                                                        placeholder="Select end date"/>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="status">Status</label>
                                                    <treeselect v-model="form.intake.status" :options="statusTreeSlectList" placeholder="Select Status" id="status" autocomplete="off"/>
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
                    <span class="align-middle">Edit Intake</span>
                </h5>
            </div>
            <div class="flex-grow-1 wait_me_edit_form">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_intake_name">Intake Name <span class="text-danger">*</span></label>
                            <input type="text" v-model="editItem.name" class="form-control" id="edit_intake_name" placeholder="Enter intake name">
                        </div>
                    </div>
                    <!-- <div class="col-12">
                        <div class="form-group">
                            <label for="edit_uni_id">University</label>
                            <treeselect v-model="editItem.uni_id" :options="universityList" placeholder="Select university" id="edit_uni_id" autocomplete="off"/>
                        </div>
                    </div> -->
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_start_date">Start Date</label>
                            <flat-pickr
                                id="edit_start_date"
                                v-model="editItem.start_date"
                                :config="configs.flatpickr"
                                class="form-control"
                                placeholder="Select start date"/>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_end_date">End Date</label>
                                <flat-pickr
                                    id="edit_end_date"
                                    v-model="editItem.end_date"
                                    :config="configs.flatpickr"
                                    class="form-control"
                                    placeholder="Select end date"/>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <treeselect v-model="editItem.status" :options="statusTreeSlectList" placeholder="Select Status" id="status" autocomplete="off"/>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="button" class="btn btn-success mr-1" @click.prevent="updateFormData()">Update</button>
                        <button type="button" @click="update_reset()" class="btn btn-outline-secondary"><x-icon size="1.5x" class="custom-class"></x-icon> Close</button>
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
import flatPickr from 'vue-flatpickr-component';
import Treeselect from '@riophae/vue-treeselect';
import SidebarForm from '../../SidebarForm.vue';
import swal from 'bootstrap-sweetalert';
import { EditIcon, Trash2Icon, XIcon } from 'vue-feather-icons'
import moment from 'moment'

export default{
    name: 'Intake',
    components:{
        MainLayout,
        // BFormDatepicker,
        flatPickr,
        Treeselect,
        SidebarForm,
        EditIcon,
        Trash2Icon,
        XIcon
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
                intake: {
                    id: '',
                    uni_id: null,
                    status: null,
                    name: '',
                    intake_month: null,
                    start_date: '',
                    end_date: ''
                }
            },
            configs: {
                flatpickr: {
                    dateFormat: 'd M Y',
                }        
            },
            editItem: {},
            listData: [],
            universityList: [],
            statusTreeSlectList: [],
            statusList: [],
        };
    },
    computed: {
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
        },
    },
    created () {
        this.setup_urls();
    },
    methods:{
        insert_reset: function () {
            this.form.intake.uni_id = null
            this.form.intake.status = null
            this.form.intake.name = ''
            this.form.intake.intake_month = ''
            this.form.intake.start_date = ''
            this.form.intake.end_date = ''
            this.form.intake.start_date = ''
        },
        update_reset: function () {
            this.editItem = {};
            this.flag.show_modal_form = false;
        },
        toggle_modal_form: function(){
            this.flag.show_modal_form = !this.flag.show_modal_form;
        },
        formClose: function() {
            this.flag.show_modal_form = !this.flag.show_modal_form;
        },
        editData: function(item) {
            this.editItem = this.clone(item);
            this.editItem.start_date = moment(this.editItem.start_date).format("DD MMM YYYY");
            this.editItem.end_date = moment(this.editItem.end_date).format("DD MMM YYYY");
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
                    var res = await jq.get(ref.url('api/v1/university/ajax/delete_intake_data'), item);
                     this.listData.splice(index, 1)
                    ref.alert(res.msg)
                } catch (err) {
                    ref.alert(ref.err_msg(err), 'error');
                }
        },
        getIntakeList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_university_intake_list'));
                this.listData = res.data.list.map(item => {
                    const data = { icon: 'edit' }
                    const statusObj= this.statusList.find(status => status.id == item.status)
                    const statusData = {
                        status_name: statusObj != undefined ? statusObj.name : '',
                        status_color: statusObj != undefined ? statusObj.color : ''
                    }
                    return Object.assign({}, item, data, statusData)
                })
                // console.log('this.listData', this.listData)
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        getUniversityList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_university_list'));
                this.universityList = res.data.list.map(item => {
                    return {
                        id: item.id,
                        label: item.name
                    }
                })
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getStatusList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                const params = { group_code: 'uni_intake_statuses' }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_statuses_by_groups'), params);
                this.statusTreeSlectList = res.data.statuses.map(item => {
                    return {
                        id: item.id,
                        label: item.name
                    }
                })
                this.statusList = res.data.statuses.map(item => {
                    return Object.assign({}, item, JSON.parse(item.data))
                })
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        insertFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_insert_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/add_university_intake'), ref.form.intake);
                this.getIntakeList()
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
                var res = await jq.post(ref.url('api/v1/university/ajax/update_university_intake'), ref.editItem);
                this.getIntakeList()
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
        this.getStatusList();
        this.getIntakeList();
        this.getUniversityList();
    }
}
</script>

<style scoped>
    /* .regional-form-section {
        min-height: 100% !important;
    } */

</style>