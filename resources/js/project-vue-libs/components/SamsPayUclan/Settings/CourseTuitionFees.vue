<template>
<section class="courses_and_tuition_fess">

        <div class="card bg-light-gray mb-1" v-show="flag.show_filter">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <h5>Search Filter</h5>
                    </div>
                </div>
                <div class="form-row mt-1">
                    <div class="col-md-3">
                        <treeselect v-model="search.faculty_id" :options="facultyList" id="faculty_id" placeholder="Select faculty" autocomplete="off"/>
                    </div>
                    <!-- <div class="col-md-3">
                        <treeselect v-model="search.course_id" :options="courseList" id="course_id" placeholder="Select course" autocomplete="off"/>
                    </div> -->
                    <div class="col-md-3">
                        <input type="text" v-model="search.name" class="form-control" id="name" placeholder="Course name">
                    </div>
                    <div class="col-md-3">
                        <input type="text" v-model="search.short_name" class="form-control" id="short_name" placeholder="Course code">
                    </div>
                    <div class="col-md-3">
                        
                        <treeselect v-model="search.course_type_id" :options="list.course_types" placeholder="Select course type" id="course_type_id" autocomplete="off"/>
                    </div>
                    <!-- <div class="col-md-3">
                        <input type="text" v-model="search.tuition_fees" class="form-control" id="tuition_fees" placeholder="Tuition fees">
                    </div> -->
                    <div class="col text-right mt-1">
                        <button class="btn btn-primary mr-50" @click="searchData()"><i data-feather='search'></i> Search</button>
                        <button class="btn btn-outline-danger" @click="ClearSearchData()"><i data-feather='x'></i> Clear</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>Course Tuition Fees List</h3>
                        <small @click="getListData()" class="cursor-pointer badge badge-pill badge-light-primary mr-1" v-html="'Total - ' + totalRowCount"></small>
                    </div>
                    <div class="col-6 text-right">
                        <button type="button" class="btn btn-primary waves-effect waves-float waves-light" v-on:click="toggle_right_sidebar_form()">
                            <i data-feather="plus-square"></i>
                            Add New Course Tuition Fees
                        </button>
                        <button type="button" @click="toggle_filter()" class="btn btn-secondary waves-effect waves-float waves-light ml-1"><i data-feather='filter'></i></button>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive user-role-table">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="2%">SL</th>
                                <th width="13%">School</th>
                                <th width="30%">Course Name</th>
                                <th width="10%">Course Code</th>
                                <th width="10%">Course Type</th>
                                <!-- <th class="text-center">Academic Year</th> -->
                                <th class="text-right"  width="18%">Tuition Fees</th>
                                <th class="text-center" width="15%">Action</th>
                            </tr>
                        </thead>
                        <tbody v-if="listData && listData.length > 0">
                            <tr v-for="(item, index) in listData" :key="index">
                                <td v-html="index + pagination.slOffset"></td>
                                <td>
                                    <span v-html="item.faculty.name"></span>
                                </td>
                                <td>
                                    <span v-html="item.name"></span>
                                </td>
                                <td>
                                    <span v-html="item.short_name"></span>
                                </td>
                                <td>
                                    <span v-html="item.course_type.name"></span>
                                </td>
                                <!-- <td class="text-center">
                                    <div v-if="item.course_tuition_fees.length">
                                        <span v-html="getSessionStartDate(item.course_tuition_fees)"></span> / 
                                        <span v-html="getSessionEndDate(item.course_tuition_fees)"></span>
                                    </div>
                                </td> -->
                                <td class="text-right">
                                    <span class="d-block" v-if="item.course_tuition_fees.length" v-html="'£ ' + getFirstItemTutionFees(item.course_tuition_fees)"></span>
                                    <div v-if="item.course_tuition_fees.length">
                                        <span v-html="getSessionStartDate(item.course_tuition_fees)"></span> / 
                                        <span v-html="getSessionEndDate(item.course_tuition_fees)"></span>
                                    </div>
                                </td>
                                <td class="text-center">

                                    <button @click="editData(item)" class="btn btn-outline-info btn-sm"  style="margin-right: 5px;">
                                        <edit-icon size="1.5x" class="custom-class"></edit-icon>
                                    </button>                                                

                                    <button @click="deleteData(item, index)" class="btn btn-outline-danger btn-sm"  style="margin-right: 5px;">
                                        <trash-2-icon size="1.5x" class="custom-class" style="color:red"></trash-2-icon>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <th colspan="7" class="text-center">
                                    <span v-if="listData === null" >Processing...</span>
                                    <span v-else >
                                        <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                        Found no data.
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

        <sidebar-form
            :show_sidebar="flag.show_right_sidebar_form"
            v-on:toggle-sidebar="toggle_right_sidebar_form()"
            title="Add New User Role"
        >
            
            <div class="card-body add-edit-form">
                <h5 class="card-title text-primary" v-if="!form.course.id">Add Course Tuition Fees</h5>
                <h5 class="card-title text-primary" v-if="form.course.id">Edit Course Tuition Fees</h5>
                <div class="add_user_form">
                    <div class="form-group">
                        <label for="faculty_id"><b>School Name</b> <span class="text-danger">*</span></label>
                        <treeselect v-model="form.course.faculty_id" :options="facultyList" placeholder="Select school name" id="faculty_id" autocomplete="off"/>
                    </div>
                    <div class="form-group">
                        <label for="name"><b>Course Name</b> <span class="text-danger">*</span></label>
                        <input type="text" v-model="form.course.name" class="form-control" id="name" placeholder="Enter course name">
                    </div>
                    <div class="form-group">
                        <label for="email"><b>Course Code</b> <span class="text-danger">*</span></label>
                        <input type="email" v-model="form.course.short_name" class="form-control" id="email" placeholder="Enter course code">
                    </div>
                    <div class="form-group">
                        <label for="course_type_id"><b>Course Type</b> <span class="text-danger">*</span></label>
                        <treeselect v-model="form.course.course_type_id" :defaultOptions="defulatCourseType" :options="list.course_types" placeholder="Select course type" id="course_type_id" autocomplete="off"/>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-success pull-right" v-if="!form.course.id" @click.prevent="insertFormData()">Save</button>
                        <button type="submit" class="btn btn-success pull-right" v-if="form.course.id" @click.prevent="updateFormData()">Update</button>
                    </div>
                    <!-- <hr class="mt-2"> -->
                    <!-- <h5 class="mt-2"><strong>Tuition Fees</strong></h5> -->
                    <h5 v-if="form.course.id" class="card-title text-primary mt-5">Tuition Fees</h5>
                    <div v-if="!flag.show_tuition_fees_form && form.course.id">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="text-center">Academic Year</th>
                                    <th class="text-right">Tuition Fees</th>
                                    <th class="text-center" width="205">Action</th>
                                </tr>
                            </thead>
                            <tbody v-if="form.course.course_tuition_fees && form.course.course_tuition_fees.length > 0 && form.course.id">
                                <tr v-for="(item, index) in form.course.course_tuition_fees" :key="index">
                                    <td class="text-center">
                                        <span v-html="dYear(item.session_start_date)"></span> / 
                                        <span v-html="dYear(item.session_end_date)"></span>
                                    </td>
                                    <td class="text-right">
                                        <span v-html="'£ ' + float2(item.tuition_fees)"></span>
                                    </td>
                                    <td class="text-center">

                                        <button @click="editTuitionFee(item)" class="btn btn-outline-info btn-sm"  style="margin-right: 5px;">
                                            <edit-icon size="1.5x" class="custom-class"></edit-icon>
                                        </button>                                                

                                        <button @click="deleteTuitionFeeData(item, index)" class="btn btn-outline-danger btn-sm"  style="margin-right: 5px;">
                                            <trash-2-icon size="1.5x" class="custom-class" style="color:red"></trash-2-icon>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                            <tbody v-else>
                                <tr>
                                    <th colspan="7" class="text-center">
                                        <span v-if="listData === null" >Processing...</span>
                                        <span v-else >
                                            <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                            Found no tuition fees.
                                        </span>
                                    </th>
                                </tr>
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-lg-12">
                                <button class="btn btn-primary btn-sm pull-right mb-1" v-on:click="open_tuition_fees_form()">
                                    <i class="fa fa-plus-square-o mr-25" aria-hidden="true"></i>
                                    <span v-if="form.course.course_tuition_fees.length">Add More Tuition Fees</span>
                                    <span v-else>Add New Tuition Fees</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div v-if="flag.show_tuition_fees_form && form.course.id">
                        <div class="row">
                            <div class="col-lg-12">
                                <button class="btn btn-danger btn-sm pull-right mb-1" v-on:click="toggle_tuition_fees_form()">
                                    Cancel
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="tuition_fees"><b>Tution Fees</b> <span class="text-danger">*</span></label>
                                    <div class="d-flex align-items-center">
                                        <span class="mr-25">£</span>
                                        <input type="text" v-model="form.course_tuition_fee.tuition_fees" class="form-control" id="tuition_fees" placeholder="Enter tuition fees">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 pl-0">
                                <div class="form-group">
                                    <label for="session_start_date"><b>Session Start Date</b> <span class="text-danger">*</span></label>
                                    <flat-pickr
                                        id="session_start_date"
                                        v-model="form.course_tuition_fee.session_start_date"
                                        :config="configs.flatpickr_start"
                                        class="form-control"
                                        placeholder="Select start date"/>
                                </div>
                            </div>
                            <div class="col-md-4 pl-0">
                                <div class="form-group">
                                    <label for="session_end_date"><b>Session End Date</b> <span class="text-danger">*</span></label>
                                    <flat-pickr
                                        id="session_end_date"
                                        v-model="form.course_tuition_fee.session_end_date"
                                        :config="sessionEndDateConfig"
                                        class="form-control"
                                        placeholder="Select end date"/>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <button class="btn btn-success btn-sm pull-right" v-if="!form.course_tuition_fee.id" @click.prevent="insertTuitionFeeData()">Save Tuition Fees</button>
                                <button class="btn btn-success btn-sm pull-right" v-if="form.course_tuition_fee.id" @click.prevent="updateTuitionFeeData()">Update Tuition Fees</button>
                            </div>
                        </div>
                    </div>

                    <!-- <button type="button" @click="formClose()" class="btn btn-outline-secondary"><x-icon size="1.5x" class="custom-class"></x-icon> Close</button> -->
                    
                </div>
            </div>
        </sidebar-form>
</section>
</template>

<script>

import feather from 'feather-icons';
import Treeselect from '@riophae/vue-treeselect';
import SidebarForm from '../../SidebarForm.vue';
// import { EditIcon, Trash2Icon, XIcon } from 'vue-feather-icons'
import { EditIcon, Trash2Icon } from 'vue-feather-icons'
import moment from 'moment';
import { BPagination } from 'bootstrap-vue';

// import swal from 'bootstrap-sweetalert';
import Swal from 'sweetalert2'

export default{
    name: 'CourseTuitionFees',
    metaInfo: {
        titleTemplate: 'UCLan | Courses tuition fees'
    },
    components:{
        Treeselect,
        SidebarForm,
        EditIcon,
        Trash2Icon,
        // XIcon,
        BPagination
    },
    data:()=>{
        return {
            saveData: true,
            totalRowCount: 0,
            flag:{
                show_right_sidebar_form:false,
                show_tuition_fees_form:false,
                show_filter:false
            },
            form: {
                course: {
                    id: '',
                    name: '',
                    short_name: '',
                    course_type_id: '103',
                    faculty_id: null,
                    course_tuition_fees: []
                },
                course_tuition_fee: {
                    id: '',
                    session_start_date: '',
                    session_end_date: '',
                    tuition_fees: '',
                }
            },
            configs: {
                flatpickr_start: {
                    dateFormat: 'd M Y',
                    minDate: 'today'
                },
                flatpickr_end: {
                    dateFormat: 'd M Y',
                    minDate: ''
                }
            },
            search: {
                faculty_id: null,
                course_type_id: null,
                name: '',
                short_name: '',
                tuition_fees: '',
            },
            listData: null,
            facultyList:[],
            courseAllDataList:[],
            courseList:[],
            list:{
                course_types:[]
            },
            tuitionFeesTableShow: true
        };
    },
    computed: {
        sessionEndDateConfig: function () {
            if (this.form.course_tuition_fee.session_start_date) {
                return {
                    dateFormat: 'd M Y',
                    minDate: this.form.course_tuition_fee.session_start_date
                }
            } else {
                return {
                    dateFormat: 'd M Y',
                    minDate: 'today'
                }
            }
        },
        defulatCourseType: function () {
            const defaultCourse = this.list.course_types.find(item => item.label == 'Regular')
            console.log('defaultCourse', defaultCourse)
            if (defaultCourse) {
                return {
                    id: defaultCourse.id,
                    label: defaultCourse.label
                }
            } else {
                return []
            }
        }
    },
    created: async function(){
        this.setup_urls();
    },
    watch: {
        'form.course_tuition_fees.faculty_id': function(faculty_id) {
            this.findCourseListByFacultyId(faculty_id)
        },
        'search.faculty_id': function(faculty_id) {
            this.findCourseListByFacultyId(faculty_id)
        }
    },
    methods:{
        sessionEndDateConfiguration: function (index) {
            if (this.form.course.course_tuition_fees[index].session_start_date) {
                const minStartDate = moment(this.form.course.course_tuition_fees[index].session_start_date).add(1, 'days').format("DD MMM YYYY")
                return {
                    dateFormat: 'd M Y',
                    minDate: minStartDate
                }
            } else {
                return {
                    dateFormat: 'd M Y',
                    minDate: 'today'
                }
            }
        },
        getSessionStartDate: function (course_tuition_fees){
            if (course_tuition_fees.length) {
                const lastItem = course_tuition_fees[course_tuition_fees.length-1]
                return this.dYear(lastItem.session_start_date)
            } else {
                return ''
            }
        },
        getSessionEndDate: function (course_tuition_fees){
            if (course_tuition_fees.length) {
                const lastItem = course_tuition_fees[course_tuition_fees.length-1]
                return this.dYear(lastItem.session_end_date)
            } else {
                return ''
            }
        },
        getFirstItemTutionFees: function (course_tuition_fees){
            if (course_tuition_fees.length) {
                const lastItem = course_tuition_fees[0]
                return this.float2(lastItem.tuition_fees)
            } else {
                return ''
            }
        },
        getLastItemTutionFees: function (course_tuition_fees){
            if (course_tuition_fees.length) {
                const lastItem = course_tuition_fees[course_tuition_fees.length-1]
                return this.float2(lastItem.tuition_fees)
            } else {
                return ''
            }
        },
        initData: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/uclan/ajax/uni_courses_init_data');

            try{

                var res = await jq.get(url);

                // this.facultyList = res.data.faculties;
                this.list.course_types = res.data.course_types;

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }

        },
        toggle_filter : function(){
            this.flag.show_filter=!this.flag.show_filter;
        },
        searchData: function() {
            this.getListData()
        },
        ClearSearchData () {
            this.search = {
                faculty_id: null,
                course_type_id: null,
                name: '',
                short_name: '',
                tuition_fees: '',
            }
            this.getListData()
        },
        getListTotalLength: function (listData) {
            if (listData && listData.length) {
                return listData.length
            } else {
                return '0'
            }
        },
        clearForm: function () {
            this.form.course = {
                    id: '',
                    name: '',
                    short_name: '',
                    course_type_id: '103',
                    faculty_id: null,
                    course_tuition_fees: []
                }
        },
        clearTuitionFeeForm: function () {
            this.form.course_tuition_fee = {
                id: '',
                session_start_date: '',
                session_end_date: '',
                tuition_fees: '',
            }
        },
        toggle_right_sidebar_form: function(){
            this.flag.show_right_sidebar_form = !this.flag.show_right_sidebar_form;
            this.clearForm()
            this.flag.show_tuition_fees_form = false
            this.clearTuitionFeeForm()
        },
        open_tuition_fees_form: function(){
            if (this.form.course.id) {
                this.flag.show_tuition_fees_form = !this.flag.show_tuition_fees_form;
            } else {
                this.alert('Please add course first before adding tuition fees', 'error')
            }
        },
        toggle_tuition_fees_form: function(){
            this.flag.show_tuition_fees_form = !this.flag.show_tuition_fees_form;
            this.clearTuitionFeeForm()
        },
        update_reset: function () {
            this.clearForm()
            this.flag.show_right_sidebar_form = !this.flag.show_right_sidebar_form;
        },
        formClose: function() {
            this.toggle_right_sidebar_form()
        },
        getListData: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.user-role-table');
                const params = Object.assign({ page: this.pagination.currentPage, per_page: this.pagination.perPage }, this.search)
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_course_tuition_fees_list_v2'), params);
                this.listData = res.data.list.data
                this.totalRowCount = res.data.total_row_count
                this.paginationData(res.data.list)
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.user-role-table', 'hide');
            }
        },
        insertFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.add-edit-form');
                // var res = await jq.post(ref.url('api/v1/uclan/ajax/store_course_tuition_fee_data_v2'), ref.form.course);
                var res = await jq.post(ref.url('api/v1/uclan/ajax/store_course_data'), ref.form.course);
                this.getListData()
                ref.alert(res.msg);
                // this.update_reset()
                this.form.course = res.data.course

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add-edit-form', 'hide');
            }
        },
        updateFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.add-edit-form');
                // var res = await jq.post(ref.url('api/v1/uclan/ajax/update_course_tuition_fee_data_v2'), ref.form.course);
                var res = await jq.post(ref.url('api/v1/uclan/ajax/update_course_data'), ref.form.course);
                this.getListData()
                ref.alert(res.msg);
                // this.update_reset()
                this.form.course = res.data.course

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add-edit-form', 'hide');
            }
        },
        insertTuitionFeeData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.add-edit-form');
                // var res = await jq.post(ref.url('api/v1/uclan/ajax/store_course_tuition_fee_data_v2'), ref.form.course);
                const params = Object.assign({course_id: ref.form.course.id }, ref.form.course_tuition_fee)
                var res = await jq.post(ref.url('api/v1/uclan/ajax/store_course_tuition_fee_data_v3'), params);
                this.getListData()
                ref.alert(res.msg);
                this.toggle_tuition_fees_form()
                this.form.course = res.data.course

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add-edit-form', 'hide');
            }
        },
        updateTuitionFeeData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.add-edit-form');
                // var res = await jq.post(ref.url('api/v1/uclan/ajax/update_course_tuition_fee_data_v2'), ref.form.course);
                const params = Object.assign({course_id: ref.form.course.id }, ref.form.course_tuition_fee)
                var res = await jq.post(ref.url('api/v1/uclan/ajax/update_course_tuition_fee_data_v3'), params);
                this.getListData()
                ref.alert(res.msg);
                this.toggle_tuition_fees_form()
                this.form.course = res.data.course

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add-edit-form', 'hide');
            }
        },
        editTuitionFee: function (item) {
            this.toggle_tuition_fees_form()

            const editItem = {
                id: item.id,
                course_id: item.course_id,
                session_start_date: moment(item.session_start_date).format("DD MMM YYYY"),
                session_end_date: moment(item.session_end_date).format("DD MMM YYYY"),
                tuition_fees: item.tuition_fees,
            }

            this.form.course_tuition_fee = JSON.parse(JSON.stringify(editItem))
        },
        editData: function (item) {
            this.toggle_right_sidebar_form()
            this.saveData = false
            
            const editItem = {
                id: item.id,
                name: item.name,
                short_name: item.short_name,
                course_type_id: item.course_type_id,
                faculty_id: item.faculty_id,
                course_tuition_fees: []
            }

            if (item.course_tuition_fees.length) {
                item.course_tuition_fees.forEach(data => {

                   editItem.course_tuition_fees.push({
                        id: data.id,
                        session_start_date: moment(data.session_start_date).format("DD MMM YYYY"),
                        session_end_date: moment(data.session_end_date).format("DD MMM YYYY"),
                        tuition_fees: data.tuition_fees,
                    })
                })
            }
            console.log('editItem', editItem)

            this.form.course = JSON.parse(JSON.stringify(editItem))
        },
        deleteData: async function (item, index) {

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Delete!',
                html: "Are you sure to delete?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    this.deleteDataConfirm(item, index)
                }
            })
        },
        deleteDataConfirm: async function(item, index){

            var ref=this;
            var jq=ref.jq();

            var form_data={
                id: item.id
            }

            try{

                var res = await jq.post(
                    ref.url('api/v1/uclan/ajax/delete_course_tuition_fee_data'), form_data
                );

                this.listData.splice(index, 1);
                ref.alert(res.msg);

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }

        },
        deleteTuitionFeeData: async function (item, index) {

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Delete!',
                html: "Are you sure to delete?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    this.deleteTuitionFeeDataConfirm(item, index)
                }
            })
        },
        deleteTuitionFeeDataConfirm: async function(item, index){

            var ref=this;
            var jq=ref.jq();

            var form_data={
                id: item.id
            }

            try{

                var res = await jq.post(
                    ref.url('api/v1/uclan/ajax/delete_tuition_fee_data'), form_data
                );

                this.form.course.course_tuition_fees.splice(index, 1);
                this.getListData()
                ref.alert(res.msg);

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }

        },
        getCourseList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.user-role-table');
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_dropdown_course_list'));
                this.courseAllDataList = res.data.list
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.user-role-table', 'hide');
            }
        },
        getFacultyList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_uni_active_faculty_list'));
                this.facultyList = res.data.list.map(item => {
                    return {
                        id: item.id,
                        label: item.name,
                        faculty_id: item.faculty_id,
                    }
                });

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        findCourseListByFacultyId: function(facultyId) {
            const courseObjList = this.courseAllDataList.filter(item => item.faculty_id == facultyId)
            if (courseObjList) {
                this.courseList = courseObjList.map(item => {
                    return {
                        id: item.id,
                        label: item.name,
                    }
                })
            }
        },
        set_intake_end_date: function (ev) {
            this.configs.flatpickr_end.minDate = ev
        },
        add_new_course_tuition_fees: function () {
            const course_tuition_fees = {
                            id: '',
                            faculty_id: null,
                            course_id: null,
                            session_start_date: '',
                            session_end_date: '',
                            tuition_fees: '',
                        }
            this.form.course.course_tuition_fees.push(course_tuition_fees)
        },
        remove_course_tuition_fees: function () {
            if (this.form.course.course_tuition_fees.length > 1) {
                this.form.course.course_tuition_fees.splice(-1)
            }
        },
    },
    mounted: function(){
        feather.replace();
        this.initData();
        this.getCourseList();
        this.getFacultyList();
        this.getListData();
    }
}
</script>

<style>
    .v-enter-active,
    .v-leave-active {
    transition: opacity 0.5s ease;
    }

    .v-enter-from,
    .v-leave-to {
    opacity: 0;
    }
</style>
