<template>
<section class="component-data-list">
    <main-layout>
        
        <!-- BEGIN: Content-->
                <div class="content-header row">
                    <div class="content-header-left col-md-9 col-12 mb-2">
                        <div class="row">
                            <div class="col-12">
                                <h2 class="content-header-title mb-0">Commission Setup</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="content-body" v-if="commissionTypeId == 0">
                    <div class="row">
                        <!-- Basic -->
                        <div class="col-md-4 col-sm-6 col-12" v-for="(commission, index) in commissionListData" :key="index">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title" v-html="commission.name"></h4>
                                </div>
                                <div class="card-body">
                                    <p style="height: 50px;">Note : {{ commission.description }}</p>
                                    <div class="demo-inline-spacing float-right">
                                        <button class="btn btn-outline-success btn-sm btn-initialize waves-effect float-right" @click="commissionSet(commission)">Set</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--/ Basic -->
                    </div>

                </div>

                
                <div class="content-body" v-if="commissionTypeId == 1">
                    <!-- Input Sizing start -->
                    <section id="input-sizing">
                        <div class="row match-height">
                            <div class="col-md-4 col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">
                                            List of Flat Commission 
                                        </h4>
                                    </div>
                                    <div class="card-body wait_me_list_data">
                                        <div class="row">
                                            <div class="col-12">
                                                <div v-for="(item, index) in flatCommissionListData" :key="index" class="alert alert-primary alert-dismissible fade show" role="alert" style="width: 100%;">
                                                    <div class="alert-body">
                                                        <span v-html="item.intake_name"></span>
                                                        <small class="badge badge-success ml-1" v-html="'Percentage: ' + item.percentage + '%'"></small>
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
                                        <h4 class="card-title">Create Flat Commision</h4>
                                    </div>
                                    <div class="card-body wait_me_insert_form">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="intake">Intake name</label>
                                                    <treeselect v-model="form.flat_commission.intake_id" :options="intakeList" placeholder="Select intake name" id="intake" autocomplete="off"/>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="course_level">Course level</label>
                                                    <treeselect v-model="form.flat_commission.course_level_id" :options="courseLevelList" placeholder="Select course level" id="course_level" autocomplete="off"/>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="percentage">Percentage</label>
                                                    <input type="text" v-model="form.flat_commission.percentage" class="form-control" id="percentage" placeholder="Enter percentage">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="progression_percentage">Progression percentage</label>
                                                    <input type="text" v-model="form.flat_commission.progression_percentage" class="form-control" id="progression_percentage" placeholder="Enter progression percentage">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="button" class="btn btn-success mr-1" @click.prevent="insertFlatCommissionData()">Save</button>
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

                
                <div class="content-body" v-if="commissionTypeId == 2">
                    <!-- Input Sizing start -->
                    <section id="input-sizing">
                        <div class="row match-height">
                            <div class="col-md-4 col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">
                                            List of Conditional Commission 
                                        </h4>
                                    </div>
                                    <div class="card-body wait_me_list_data">
                                        <div class="row">
                                            <div class="col-12">
                                                <div v-for="(item, index) in flatCommissionListData" :key="index" class="alert alert-primary alert-dismissible fade show" role="alert" style="width: 100%;">
                                                    <div class="alert-body">
                                                        <span v-html="item.intake_name"></span>
                                                        <small class="badge badge-success ml-1" v-html="'Percentage: ' + item.percentage + '%'"></small>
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
                                        <h4 class="card-title">Create Conditional Commision</h4>
                                    </div>
                                    <div class="card-body wait_me_insert_form">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="intake">Intake name</label>
                                                    <treeselect v-model="form.conditional_commission.intake_id" :options="intakeList" placeholder="Select intake name" id="intake" autocomplete="off"/>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="course_level">Course level</label>
                                                    <treeselect v-model="form.conditional_commission.course_level_id" :options="courseLevelList" placeholder="Select course level" id="course_level" autocomplete="off"/>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="student_min">Student Minimum</label>
                                                    <input type="text" v-model="form.conditional_commission.student_min" class="form-control" id="student_min" placeholder="Enter student minimum">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="student_max">Student Maximum</label>
                                                    <input type="text" v-model="form.conditional_commission.student_max" class="form-control" id="student_max" placeholder="Enter student maximum">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="percentage">Percentage</label>
                                                    <input type="text" v-model="form.conditional_commission.percentage" class="form-control" id="percentage" placeholder="Enter percentage">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="progression_percentage">Progression percentage</label>
                                                    <input type="text" v-model="form.conditional_commission.progression_percentage" class="form-control" id="progression_percentage" placeholder="Enter progression percentage">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="button" class="btn btn-success mr-1" @click.prevent="insertConditionalCommissionData()">Save</button>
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

                
                <div class="content-body" v-if="commissionTypeId == 3">
                    <!-- Input Sizing start -->
                    <section id="input-sizing">
                        <div class="row match-height">
                            <div class="col-md-4 col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">
                                            List of Multi-Conditional Commission 
                                        </h4>
                                    </div>
                                    <div class="card-body wait_me_list_data">
                                        <div class="row">
                                            <div class="col-12">
                                                <div v-for="(item, index) in flatCommissionListData" :key="index" class="alert alert-primary alert-dismissible fade show" role="alert" style="width: 100%;">
                                                    <div class="alert-body">
                                                        <span v-html="item.intake_name"></span>
                                                        <small class="badge badge-success ml-1" v-html="'Percentage: ' + item.percentage + '%'"></small>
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
                                        <h4 class="card-title">Create Multi-Conditional Commision</h4>
                                    </div>
                                    <div class="card-body wait_me_insert_form">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="intake">Intake name</label>
                                                    <treeselect v-model="form.multi_conditional_commission.intake_id" :options="intakeList" placeholder="Select intake name" id="intake" autocomplete="off"/>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="course_level">Course level</label>
                                                    <treeselect v-model="form.multi_conditional_commission.course_level_id" :options="courseLevelList" placeholder="Select course level" id="course_level" autocomplete="off"/>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="student_min">Student Minimum</label>
                                                    <input type="text" v-model="form.multi_conditional_commission.student_min" class="form-control" id="student_min" placeholder="Enter student minimum">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="student_max">Student Maximum</label>
                                                    <input type="text" v-model="form.multi_conditional_commission.student_max" class="form-control" id="student_max" placeholder="Enter student maximum">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="percentage">Percentage</label>
                                                    <input type="text" v-model="form.multi_conditional_commission.percentage" class="form-control" id="percentage" placeholder="Enter percentage">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="progression_percentage">Progression percentage</label>
                                                    <input type="text" v-model="form.multi_conditional_commission.progression_percentage" class="form-control" id="progression_percentage" placeholder="Enter progression percentage">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="flat_percentage">Flat percentage</label>
                                                    <b-form-checkbox
                                                        v-model="form.multi_conditional_commission.flat_percentage"
                                                        id="flat_percentage"
                                                        class="custom-control-success"
                                                        name="flat_percentage"
                                                        switch
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="button" class="btn btn-success mr-1" @click.prevent="insertMultiConditionalCommissionData()">Save</button>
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
                    <span class="align-middle">Edit Commission</span>
                </h5>
            </div>
            <div class="flex-grow-1 wait_me_edit_form">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="intake">Intake name</label>
                            <treeselect v-model="editItem.intake_id" :options="intakeList" placeholder="Select intake name" id="intake" autocomplete="off"/>
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <div class="form-group">
                            <label for="course_level">Course level</label>
                            <treeselect v-model="editItem.course_level_id" :options="courseLevelList" placeholder="Select course level" id="course_level" autocomplete="off"/>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="percentage">Percentage</label>
                            <input type="text" v-model="editItem.percentage" class="form-control" id="percentage" placeholder="Enter percentage">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="progression_percentage">Progression percentage</label>
                            <input type="text" v-model="editItem.progression_percentage" class="form-control" id="progression_percentage" placeholder="Enter progression percentage">
                        </div>
                    </div>
                    <div class="col-12" v-if="commissionTypeId == 2 || commissionTypeId == 3">
                        <div class="form-group">
                            <label for="student_min">Student Minimum</label>
                            <input type="text" v-model="editItem.student_min" class="form-control" id="student_min" placeholder="Enter student minimum">
                        </div>
                    </div>
                    <div class="col-12" v-if="commissionTypeId == 2 || commissionTypeId == 3">
                        <div class="form-group">
                            <label for="student_max">Student Maximum</label>
                            <input type="text" v-model="editItem.student_max" class="form-control" id="student_max" placeholder="Enter student maximum">
                        </div>
                    </div>
                    <div class="col-12" v-if="commissionTypeId == 3">
                        <div class="form-group">
                            <label for="edit_flat_percentage">Flat percentage</label>
                            <b-form-checkbox
                                v-model="editItem.flat_percentage"
                                id="edit_flat_percentage"
                                class="custom-control-success"
                                name="edit_flat_percentage"
                                switch
                            />
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <button type="button" v-if="commissionTypeId == 1" class="btn btn-success mr-1" @click.prevent="updateFlatCommissionData()">Update</button>
                        <button type="button" v-else-if="commissionTypeId == 2" class="btn btn-success mr-1" @click.prevent="updateConditionalCommissionData()">Update</button>
                        <button type="button" v-else class="btn btn-success mr-1" @click.prevent="updateMultiConditionalCommissionData()">Update</button>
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
import Treeselect from '@riophae/vue-treeselect';
import SidebarForm from '../../SidebarForm.vue';
import swal from 'bootstrap-sweetalert';
import { EditIcon, Trash2Icon, XIcon } from 'vue-feather-icons'
import moment from 'moment'
import { BFormCheckbox } from 'bootstrap-vue'

export default{
    name: 'Intake',
    components:{
        MainLayout,
        Treeselect,
        SidebarForm,
        BFormCheckbox,
        EditIcon,
        Trash2Icon,
        XIcon
    },
    data:()=>{
        return {
            saveData: true,
            showModal: false,
            commissionTypeId: '',
            icon: 'edit',
            flag:{
                show_modal_form:false
            },
            form: {
                flat_commission: {
                    intake_id: null,
                    course_level_id: null,
                    percentage: '',
                    progression_percentage: '',
                },
                conditional_commission: {
                    intake_id: null,
                    course_level_id: null,
                    percentage: '',
                    progression_percentage: '',
                    student_min: '',
                    student_max: '',
                },
                multi_conditional_commission: {
                    intake_id: null,
                    course_level_id: null,
                    percentage: '',
                    progression_percentage: '',
                    student_min: '',
                    student_max: '',
                    flat_percentage: false,
                }
            },
            configs: {
                flatpickr: {
                    dateFormat: 'd M Y',
                }        
            },
            editItem: {},
            commissionListData: [],
            flatCommissionListData: [],
            conditionalCommissionListData: [],
            multiConditionalCommissionListData: [],
            intakeList: [],
            courseLevelList: [],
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
        this.commissionTypeId = this.$store.state.site.university.commission_type_id
        this.setup_urls();
    },
    methods:{
        insert_reset: function () {
            this.form.flat_commission.intake_id = null
            this.form.flat_commission.course_level_id = null
            this.form.flat_commission.percentage = ''
            this.form.flat_commission.progression_percentage = ''

            this.form.conditional_commission.intake_id = null
            this.form.conditional_commission.course_level_id = null
            this.form.conditional_commission.percentage = ''
            this.form.conditional_commission.progression_percentage = ''
            this.form.conditional_commission.student_min = ''
            this.form.conditional_commission.student_max = ''

            this.form.multi_conditional_commission.intake_id = null
            this.form.multi_conditional_commission.course_level_id = null
            this.form.multi_conditional_commission.percentage = ''
            this.form.multi_conditional_commission.progression_percentage = ''
            this.form.multi_conditional_commission.student_min = ''
            this.form.multi_conditional_commission.student_max = ''
            this.form.multi_conditional_commission.flat_percentage = ''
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
                     this.flatCommissionListData.splice(index, 1)
                    ref.alert(res.msg)
                } catch (err) {
                    ref.alert(ref.err_msg(err), 'error');
                }
        },
        getIntakeList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_university_intake_list'));
                this.intakeList = res.data.list.map(item => {
                    return {
                        id: item.id,
                        label: item.name
                    }
                })
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getCourseLevelList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_course_level_with_uni_course_list'));
                this.courseLevelList = res.data.list.map(item => {
                    return {
                        id: item.id,
                        label: item.name
                    }
                })
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getFaltCommissionList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_flat_commission'));
                this.flatCommissionListData = res.data.list
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getConditionalCommissionList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_course_level_with_uni_course_list'));
                this.conditionalCommissionListData = res.data.list
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getMultiConditionalCommissionList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_course_level_with_uni_course_list'));
                this.multiConditionalCommissionListData = res.data.list
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getUniversityCommissionType: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_university_commission_type'));
                this.commissionListData = res.data.list
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        commissionSet: async function (commission) {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_insert_form');
                const params = {
                    uni_id: this.$store.state.site.auth_user.university.id,
                    commission_type_id: commission.id
                }
                var res = await jq.post(ref.url('api/v1/university/ajax/setup_university_commission_type'), params);
                this.commissionTypeId = res.data.university.commission_type_id
                ref.$store.commit('siteInfo', {
                    key: 'university',
                    val: res.data.university
                });
                ref.alert(res.msg);

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_insert_form', 'hide');
            }
        },
        insertFlatCommissionData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_insert_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/store_flat_commission'), ref.form.flat_commission);
                this.insert_reset()
                this.getFaltCommissionList()
                ref.alert(res.msg);

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_insert_form', 'hide');
            }
        },
        updateFlatCommissionData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.wait_me_edit_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/update_flat_commission'), ref.editItem);
                this.getFaltCommissionList()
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
        insertConditionalCommissionData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_insert_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/store_conditional_commission'), ref.form.conditional_commission);
                this.insert_reset()
                this.getFaltCommissionList()
                ref.alert(res.msg);

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_insert_form', 'hide');
            }
        },
        updateConditionalCommissionData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.wait_me_edit_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/update_conditional_commission'), ref.editItem);
                this.getFaltCommissionList()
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
        insertMultiConditionalCommissionData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_insert_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/store_multiple_conditional_commission'), ref.form.multi_conditional_commission);
                this.insert_reset()
                this.getFaltCommissionList()
                ref.alert(res.msg);

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_insert_form', 'hide');
            }
        },
        updateMultiConditionalCommissionData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.wait_me_edit_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/update_multiple_conditional_commission'), ref.editItem);
                this.getFaltCommissionList()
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
        this.getUniversityCommissionType();
        this.getIntakeList();
        this.getCourseLevelList();
        this.getFaltCommissionList();
        this.getConditionalCommissionList();
        this.getMultiConditionalCommissionList();
    }
}
</script>

<style scoped>
    /* .regional-form-section {
        min-height: 100% !important;
    } */

</style>