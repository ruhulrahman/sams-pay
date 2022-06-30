<template>
  <section class="advance-search-student-list">
    <main-layout>
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-6 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <!-- <h5 class="content-header-title float-left mb-0">Manage Agent</h5> -->
                        <h5 class="content-header-title float-left mt-50">Manage Agent</h5>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><router-link to="/">Dashboard</router-link></li>
                                <li class="breadcrumb-item active">Agent List</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-6 text-right">
                <button type="button" @click="toggle_filter()" class="btn btn-secondary waves-effect waves-float waves-light mr-1"><i data-feather='filter'></i></button>
            </div>
        </div>

        <div>
            <div class="card bg-light-gray mb-1" v-show="flag.show_filter">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <h5>Search Filter</h5>
                        </div>
                    </div>
                    <div class="form-row mt-1">
                        <div class="col-md-2">
                            <input type="text" v-model="search.uni_ref_no" class="form-control" id="uni_ref_no" placeholder="Student ID">
                        </div>
                        <div class="col-md-2">
                            <input type="text" v-model="search.first_name" class="form-control" id="first_name" placeholder="First Name">
                        </div>
                        <div class="col-md-2">
                            <input type="text" v-model="search.last_name" class="form-control" id="last_name" placeholder="Last Name">
                        </div>
                        <div class="col-md-2">
                            <treeselect v-model="search.course_level_id" :options="courseLevelList" id="course_level_id" placeholder="Select Course Level" autocomplete="off"/>
                        </div>
                        <div class="col-md-2">
                            <treeselect v-model="search.country_id" :options="countryList" id="country_id" placeholder="Select Country" autocomplete="off"/>
                        </div>
                        <div class="col-md-2">
                            <treeselect v-model="search.verification_status" :options="verificationStatusList" id="verify" placeholder="Verification Status" autocomplete="off"/>
                        </div>
                        <!-- <div class="col-md-2">
                            <treeselect v-model="search.funding_source" :options="fundingSourceList" id="funding_source" placeholder="Funding Source" autocomplete="off"/>
                        </div> -->
                    </div>
                    <div class="form-row mt-1">
                        <div class="col-md-3">
                            <treeselect v-model="search.agent_tagged_status" :options="agent_tagged_statuses_treeselect" id="agent_tagged_status" placeholder="Agent Status" autocomplete="off"/>
                        </div>
                        <div class="col-md-3">
                            <treeselect v-model="search.student_enrollment_status" :options="student_enrollment_statuses_treeselect" id="student_enrollment_status" placeholder="Student Status" autocomplete="off"/>
                        </div>
                        <div class="col-md-3">
                            <treeselect v-model="search.io_status" :options="io_statuses_treeselect" id="io_status" placeholder="IO Status" autocomplete="off"/>
                        </div>
                        <div class="col-md-3">
                            <div class="form-row">
                                <div class="col-md-6">
                                    <button class="btn btn-primary btn-block" @click="searchData()">Search</button>
                                </div>
                                <div class="col-md-6">
                                    <button class="btn btn-outline-danger btn-block" @click="ClearSearchData()">Clear</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- <div class="card">
                <div class="col-md-12 d-flex content-header pt-2 pb-1">
                    <div class="col-md-6 d-flex">

                    </div>
                    <div class="col-md-6 text-right">
                        <button type="button" @click="toggle_filter()" class="btn btn-secondary waves-effect waves-float waves-light"><i data-feather='filter'></i></button>
                    </div>
                </div>
            </div> -->


            <div class="card">
                <div class="card-datatable table-responsive p-0">
                    <table class="table"> 
                        <thead class="thead-light">
                            <tr>
                                <th class="px-1">#</th>
                                <!-- <th class="text-center px-1" v-if="disabled != true">
                                    <b-form-checkbox
                                        v-if="agentStudentListData && agentStudentListData.length && agentStudentListData.find(item => item.agent_tagged_status != null && item.student_enrollment_status != null)"
                                        id="io_status_all"
                                        class="ml-25"
                                        v-model="batch_all"
                                        @change="studentItemPushForIOStatusAll()"
                                        >
                                        All
                                    </b-form-checkbox>
                                </th> -->
                                <th class="px-1" width="25%">
                                    Student Details
                                    <i v-if="studentNameAsc == 'student_unsort'" @click="getStatusWiseListData('student_unsort')" class="fa fa-sort cursor-pointer"></i>
                                    <i v-if="studentNameAsc == 'student_name'" @click="getStatusWiseListData('student_name')" class="fa fa-sort-asc cursor-pointer"></i>
                                    <i v-if="studentNameAsc == 'student_name_desc'" @click="getStatusWiseListData('student_name_desc')" class="fa fa-sort-desc cursor-pointer"></i>
                                </th>
                                <th class="px-1" width="25%">
                                    COURSE Details
                                    <!-- <i v-if="courseNameAsc == 'course_unsort'" @click="getStatusWiseListData('course_unsort')" class="fa fa-sort cursor-pointer"></i>
                                    <i v-if="courseNameAsc == 'course_name'" @click="getStatusWiseListData('course_name')" class="fa fa-sort-asc cursor-pointer"></i>
                                    <i v-if="courseNameAsc == 'course_name_desc'" @click="getStatusWiseListData('course_name_desc')" class="fa fa-sort-desc cursor-pointer"></i> -->
                                </th>
                                <!-- <th width="5%" class="text-right px-1" v-tooltip="'Fees/Commissionable Amount'">Fees/Comm AMT</th>   -->
                                <th width="5%" class="text-right px-1">Fees</th>  
                                <th width="5%" class="text-center px-1">Intake</th>
                                <th class="px-1" width="7%">Agent</th>
                                <th class="px-1" width="7%">Student</th> 
                                <!-- <th>V.Status</th>  -->
                                <th class="px-1" width="7%">IO.Status</th>
                                <!-- <th>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="check-all-bulk-student" v-model="form.student_approval_status.checked_all" v-on:change="check_all_student_approval_status(true)">
                                        <label class="custom-control-label" for="check-all-bulk-student"></label>
                                    </div>
                                    <input type="checkbox" v-model="selectAll">
                                </th> -->
                                <th class="px-1 text-right" width="8%">Actions</th>
                                <!-- <th class="px-1" width="1%"></th> -->
                            </tr>
                        </thead>
                        <tbody v-if="agentStudentListData && agentStudentListData.length > 0">
                            <tr v-for="(item, index) in agentStudentListData" :key="index">
                                <td class="px-1">
                                    <div class="d-flex align-items-center">
                                        <span class="d-inline" v-html="index + pagination.slOffset"></span>
                                        <i v-if="item.verified_at" class="fa fa-check text-success ml-25 d-inline" v-tooltip="'Auto Verified'"></i>
                                    </div>
                                </td>
                                <!-- <td class="px-1" v-if="disabled != true">
                                    <div class="d-flex align-items-center">
                                        <b-form-checkbox
                                            v-if="item.agent_tagged_status != null && item.student_enrollment_status != null"
                                            :id="'io_status'+index"
                                            class="ml-25"
                                            v-model="item.batch_checked"
                                            @change="studentItemPushForIOStatus(item)"
                                            >
                                        </b-form-checkbox>
                                    </div>
                                </td> -->
                                <td class="px-1">
                                    <div class="d-flex justify-content-left align-items-center cursor-pointer">
                                        <!-- <div class="avatar-wrapper">
                                            <div class="avatar mr-1">
                                                <b-avatar variant="primary" :text="avatarText(item.student_name)"></b-avatar>
                                            </div>
                                        </div> -->
                                        <div @click="editData(item)" class="avatar-wrapper">
                                            <div class="avatar mr-1 position-relative" v-tooltip="cn(item, 'country.name', '')">
                                            <!-- <i v-if="item.recruitment_market_type" v-tooltip="'Not in Recruitment Territory'" class="fa fa-exclamation-triangle text-warning position-absolute top-0 start-100 translate-middle domicile_icon"></i> -->
                                                <img v-if="item.country" :src="item.flag_url" height="32" width="32">
                                            </div>
                                        </div>
                                        <!-- <span v-if="showDomicile(item)" v-tooltip="'Not in Recruitment Territory'" class="text-danger font-weight-bold p-50 mr-1" v-html="'!'"></span> -->
                                        <div class="d-flex flex-column">
                                            <div @click="editData(item)" class="text-dark">
                                                <span class="font-weight-bold" style="font-size: 12px" v-html="item.student_name">
                                                </span>
                                            </div>
                                            <small @click="editData(item)" class="emp_post text-muted" >

                                            <template v-if="item.student_dob">
                                                <span v-html="dDate(item.student_dob)"></span> ★
                                            </template>
                                                
                                            <span v-html="item.funding_source"></span>
                                            </small>
                                            <small class="text-truncate align-middle cursor-pointer">
                                                <span style="font-size: 100%" class="badge badge-pill badge-light-primary">
                                                    <strong v-html="item.uni_ref_no"></strong>
                                                </span>
                                                <i v-if="item.duplicate_exists && item.dispute_status > 0 && item.dispute_status < 11" @click="gotoDisputeListPage(item)" class="fa fa-exclamation-triangle ml-50 text-warning" aria-hidden="true" v-tooltip="'Dispute Case Exists'"></i>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-1">
                                    <span v-if="item.programme_name" class="align-middle cursor-pointer d-block" style="font-size: 13px">
                                        <span v-tooltip="item.programme_name" v-html="limit_str(item.programme_name, 30)"></span>
                                    </span>

                                    <small class="emp_post text-muted" v-html="cn(item, 'course_level.name', '-')"></small>
                                </td>
                                <td class="px-1"> 
                                    <small class="text-truncate align-middle float-right" v-html="'£ ' + float2(item.tuition_fee)"></small><br>
                                    <!-- <small class="emp_post text-muted text-truncate align-middle float-right" v-html="'£ ' + float2(item.scholarship)"></small><br>
                                    <small class="text-truncate align-middle float-right" v-html="'£ ' + getComTuition(item)"></small> -->
                                </td>
                                <td class="px-1">
                                    <small class="text-truncate align-middle float-right" v-if="item.intake" v-html="item.intake.name"></small>
                                </td>
                                <td class="px-1">
                                    <div class="d-flex">
                                        <b-dropdown size="sm" style="min-width: 90px" :variant="'outline-' + agent_status_color(item)" :disabled="disabled">
                                            <template #button-content>
                                                <small style="font-size: 10px; font-weight: 700" v-html="agent_status_name(item)"></small>
                                            </template>
                                            <b-dropdown-item href="javascript:void(0)" v-for="dropdown in agentTaggedStatuses" v-on:click="agentStatusUpdate(item, dropdown)" :key="dropdown.id">
                                                    <small :class="'text-' + dropdown.color" v-html="dropdown.name"></small>                                            
                                            </b-dropdown-item>
                                        </b-dropdown>
                                        <div v-if="item.agent_remarks">
                                            <i :class="'fa fa-info-circle ml-50 text-' + agent_status_color(item)" v-if="item.agent_remarks.remarks" v-tooltip="item.agent_remarks.remarks"></i>
                                            <i :class="'fa fa-info-circle ml-50 text-' + agent_status_color(item)" v-if="item.agent_remarks.remarks_date" v-tooltip="item.agent_remarks.remarks_date"></i>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-1">
                                    <div class="d-flex">
                                        <b-dropdown size="sm" style="min-width: 90px" :variant="'outline-' + enroll_status_color(item)" :disabled="disabled">
                                            <template #button-content>
                                                <small style="font-size: 10px; font-weight: 700" v-html="enroll_name(item)"></small>
                                            </template>
                                            <b-dropdown-item href="javascript:void(0)" v-for="dropdown in studentEnrollStatuses" v-on:click="enrollStatusUpdate(item, dropdown)" :key="dropdown.id">
                                                    <small :class="'text-' + dropdown.color" v-html="dropdown.name"></small>
                                                </b-dropdown-item>
                                        </b-dropdown>
                                        <div v-if="item.student_remarks">
                                            <i :class="'fa fa-info-circle ml-50 text-' + enroll_status_color(item)" v-if="item.student_remarks.remarks" v-tooltip="item.student_remarks.remarks"></i>
                                            <i :class="'fa fa-info-circle ml-50 text-' + enroll_status_color(item)" v-if="item.student_remarks.remarks_date" v-tooltip="item.student_remarks.remarks_date"></i>
                                        </div>
                                    </div>
                                </td>
                                <!-- <td>
                                    <span class="badge badge-pill badge-light-success" v-if="item.verified_at !== null" v-html="'Verified'"></span>
                                    <span class="badge badge-pill badge-light-warning" v-else v-html="'Unverified'"></span>
                                </td> -->
                                <td class="px-1">
                                    <span v-if="item.related_io_status" v-html="item.related_io_status.name" :class="'badge badge-light-' + item.related_io_status.parsed_data.color"></span>
                                </td>
                                <td class="text-right px-1">
                                    <b-dropdown size="sm" variant="link" class="text-dark" toggle-class="text-decoration-none" no-caret>
                                        <template #button-content>
                                            <span><i class="fa fa-ellipsis-v text-dark" aria-hidden="true"></i></span>
                                        </template>
                                        <b-dropdown-item href="javascript:void(0)" v-on:click="open_agent_student_activity_log(item)">
                                            <i class="fa fa-clock-o mr-50" v-tooltip="'Activity List for the Student'"></i> Activity Log
                                        </b-dropdown-item>
                                    </b-dropdown>
                                </td>
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <th colspan="9" class="text-center">
                                    <span v-if="agentStudentListData === null" >Processing...</span>
                                    <span v-else >
                                        <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                        Found no agent data.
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

            <!-- <student-list-request ref="student_list_request"/> -->

            <activity-log :log_data="agentStudentActivitylog" ref="agent_student_activity_log_modal"></activity-log>
        </div>
    </main-layout>
  </section>
</template>

<script>
import MainLayout from "../MainLayout.vue";
import feather from 'feather-icons';
// import { BPagination, BAvatar, BDropdown, BDropdownItem } from 'bootstrap-vue'
// import { BPagination, BDropdown, BDropdownItem, BFormCheckbox } from 'bootstrap-vue'
import { BPagination, BDropdown, BDropdownItem } from 'bootstrap-vue'
import swal from 'bootstrap-sweetalert';
import moment from 'moment';
import Swal from 'sweetalert2'
// import flatPickr from 'vue-flatpickr-component';
import Treeselect from '@riophae/vue-treeselect';
// import { UserPlusIcon, ListIcon} from 'vue-feather-icons';
// import { UserPlusIcon } from 'vue-feather-icons';
// import StudentListRequest from '../Partials/StudentListRequest.vue';
// import Hashids from 'hashids';
import ActivityLog from '../Partials/ActivityLog.vue';

export default{
    name: 'AdvanceSearchStudentList',
    metaInfo: {
        titleTemplate: 'UCLan | Advance Search StudentList'
    },
    props: ['userTreeselect', 'asVisitorListInfo', 'courseLevelList', 'programmeList'],
    components:{
        MainLayout,
        BPagination,
        BDropdown,
        BDropdownItem,
        // BFormCheckbox,
        // flatPickr,
        Treeselect,
        // UserPlusIcon,
        // ListIcon,
        // StudentListRequest,
        // BTabs,
        // BTab,
        // VueEditor,
        ActivityLog,
    },
    data:()=>{
        return {
            studentNameAsc: 'student_unsort',
            courseNameAsc: 'course_unsort',
            list:{
                user_types:[]
            },
            disabled: false,
            pagination: {
                currentPage: 1,
                totalRows: 0,
                perPage: 2,
                slOffset: 1
            },
            agentStudentActivitylog: [],
            agentStudentListData: null,
            totalAgentStudent: 0,
            totalCommissionAmount: 0,
            agentListStudentCount: {
                total_students: 0,
                total_student_tagged: 0,
                total_student_not_tagged: 0,
                total_student_untagged: 0,
                total_student_verified: 0,
                total_student_unverified: 0,
            },
            statusGroupList: [],
            flag: {
                show_agent_form:false,
                show_list_comment_form: false,
                show_edit_modal_form: false,
                show_modal_agent_student_activity_log: false,
                show_filter: false,
            },
            form: {
                student_approval_status: {
                    checked_all: false,
                    agent_student_ids: []
                },
                list_comment:{
                    visible_type_id:'',
                    message:'',
                    list_id:'',
                    student_id:''
                },
                student_remarks: {
                    agent_compnay_id: '',
                    as_list_id: '',
                    as_id: '',
                    remarks: '',
                    remarks_type: 'university',
                }
            },
            selected: [],
            editItem: {},
            info:{
                intake:{
                    name: ''
                },
                download_url:'#',
                review_reason:''
            },
            ioStatuses:[],
            enroll_statuses:[],
            student_io_statuses:[],
            configs: {
                flatpickr: {
                    dateFormat: 'd M Y',
                    maxDate: new Date()
                },        
                flatpickr2: {
                    dateFormat: 'd M Y',
                    mode: "range"
                }        
            },
            countryList: [],
            search: {
                course_level_id: null,
                country_id: null,
                uni_ref_no: '',
                first_name: '',
                last_name: '',
                start_date: '',
                submission_status_id: null,
                funding_source: null,
                intake_id: null,
                list_id: null,
                verification_status: null,
                agent_tagged_status: null,
                student_enrollment_status: null,
                io_status: null,
                status: '',
            },
            bodyContentCustomToolbar: [
                ["bold", "italic", "underline", "link"],
                [{ list: "ordered" }, { list: "bullet" }],
            ],
            io_select_student: [],
            batch_checked: false,
            batch_all: false,
        };
    },
    methods:{
        studentItemPushForIOStatus: async function (item) {
            console.log('item', item)
            var ref=this;
            var jq=ref.jq();
            item.batch_checked != item.batch_checked
            try {
                const params = { id: item.id }
                await jq.post(ref.url('api/v1/uclan/ajax/update_student_batch_check_value'), params);
                // this.getInternationListData()
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        studentItemPushForIOStatusAll: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                this.batch_all != this.batch_all
                const params = { list_id: this.agentListInfo.id, batch_all: this.batch_all }
                await jq.post(ref.url('api/v1/uclan/ajax/update_all_student_batch_check_value'), params);
                if (this.agentStudentListData && this.agentStudentListData.length) {
                    if (this.batch_all) {
                        this.agentStudentListData.map(itemData => {
                            itemData.batch_checked = true
                            return Object.assign({}, itemData)
                        });
                    } else {
                        this.agentStudentListData.map(itemData => {
                            itemData.batch_checked = false
                            return Object.assign({}, itemData)
                        });
                    }
                }
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        gotoAgentProfilePage: function (item) {
            if(this.permission_check('agent_profile')) {
                // this.$router.push({ name: 'AgentProfile', params: { id: this.hash_id(item.agent_company_id) } })
                let routeData = this.$router.resolve({name: 'AgentProfile', params: { id: this.hash_id(item.agent_company_id) }});
                window.open(routeData.href, '_blank');
            }
        },
        ClearSearchData () {
            this.search.course_level_id = null
            this.search.country_id = null
            this.search.uni_ref_no = ''
            this.search.first_name = ''
            this.search.last_name = ''
            this.search.start_date = ''
            this.search.submission_status_id = null
            this.search.funding_source = null
            this.search.intake_id = null
            this.search.verification_status = null
            this.search.agent_tagged_status = null
            this.search.student_enrollment_status = null
            this.search.io_status = null
            this.search.status = ''
            this.searchData()
            // this.getStatusWiseListData()
        },
        checkNotInTerritory: function(item){
            if(item.recruitment_market_type) {
                if (!item.io_status) {
                    return 'bg-light-orange'
                } else {
                    return ''
                }
            } else {
                return ''
            }
        },
        open_assign_task_modal: function(agent_student_list){
            if(!this.permission_check('task_add')) {
                return;
            }
            this.$refs.assign_task_modal.getListData(agent_student_list);
        },
        toggle_filter : function(){
            this.flag.show_filter=!this.flag.show_filter;
        },
        gotoDisputeListPage: function (item) {
            // this.$router.push(`/gateway/dispute-list/${item.uni_ref_no}`)
            // this.$router.push({ name: 'DisputedStudentList', params: { uni_ref_no: item.uni_ref_no } })
            let routeData = this.$router.resolve({ name: 'DisputedStudentListByIntake', query: { 
                uni_ref_no: item.uni_ref_no,
                list_id: this.hash_id(item.list_id),
                intake_id: this.hash_id(item.intake_id),
            }})

            window.open(routeData.href, '_blank');
        },
        open_agent_student_list_activity_log: async function () {
            var ref=this;
            var jq=ref.jq();
            this.agentStudentActivitylog = []
            this.$refs.agent_student_activity_log_modal.show_modal()

            try {
                const params = { list_id: this.list_id }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_student_list_activity_log'), params);
                if (res.data.data.length) {
                    this.agentStudentActivitylog = res.data.data
                } else {
                    this.agentStudentActivitylog = null
                }

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        open_agent_student_activity_log: async function (item) {
            var ref=this;
            var jq=ref.jq();
            this.agentStudentActivitylog = []
            this.$refs.agent_student_activity_log_modal.show_modal()

            try {
                const params = Object.assign({}, item)
                var res = await jq.get(ref.url('api/v1/university/ajax/get_student_activity_log_by_model_id'), params);
                 if (res.data.data.length) {
                    this.agentStudentActivitylog = res.data.data
                } else {
                    this.agentStudentActivitylog = null
                }

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        editData: async function (item) {
            if(!this.permission_check('student_edit')) {
                return;
            }
            // if (!this.disabled) {
                // console.log(item);
                this.editItem = JSON.parse(JSON.stringify(item))
                this.editItem.dob = moment(this.editItem.dob).format("DD MMM YYYY");
                this.flag.show_edit_modal_form = !this.flag.show_edit_modal_form;

                if(this.editItem.commission_percentage < 1){
                    await this.fetch_student_uni_commission(this.editItem);
                }
            // }
        },
        toggle_modal_form: function(){
            this.flag.show_edit_modal_form = !this.flag.show_edit_modal_form;
        },
        async searchData () {
            this.getInternationListData()
        },
        setActive: function (menuItem) {
            this.activeItem = menuItem // no need for Vue.set()
        },
        isActive: function (menuItem) {
            return this.activeItem === menuItem
        },
        check_all_student_approval_status: function(check_all=false) {

            var ref=this;
            var send_form = ref.form.student_approval_status;

            // ref.sendStudentButtonShow = !ref.sendStudentButtonShow
            // console.log('check_all', check_all)

            if (check_all) {
                if (send_form.checked_all) {
                   ref.agentStudentListData.forEach(row => {
                        if (row.verified_at != null) {
                            send_form.agent_student_ids.push(row.id);
                        }
                   });
                } else send_form.agent_student_ids = [];

                send_form.agent_student_ids.length == this.agentStudentListData

            } else {
                var data = ref.agentStudentListData.filter(item => { item.verified_at != null })

                if (send_form.agent_student_ids.length == data.length) {
                    send_form.checked_all = true;
                } else send_form.checked_all = false;
            }
            
            if (send_form.agent_student_ids.length) {
                ref.sendStudentButtonShow = true
            } else {
                ref.sendStudentButtonShow = false
                send_form.checked_all = false
            }
            // console.log('send_form.agent_student_ids', send_form.agent_student_ids)
        },
        submit_to_finance_office: function(){
            if(this.permission_check('io_submit_button')) {
                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger ml-2'
                    },
                    buttonsStyling: false
                })

                swalWithBootstrapButtons.fire({
                    title: 'Send List to Finance Office?',
                    html: "Do you want to submit this list to Finance Office?<br/><br/><p style='text-align:left'>Remember, once you submit the list to the Finance Office, International Office will not be able to do further changes on this list.</p>",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No',
                    // reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit_to_finance_office_confirm()
                    }
                })
            }
            
        },
        submit_to_finance_office_confirm: async function(){

            var ref=this;
            var jq=this.jq();

            try{
                // console.log('ref.form.student_approval_status', ref.form.student_approval_status)
                const params = { list_id: this.list_id }
                var res = await jq.post(ref.url('api/v1/uclan/ajax/agent_student_submit_to_finance_office'), params);
                // this.getAgentInfoData();
                this.getInternationListData();
                // ref.alert(res.msg);
                Swal.fire({
                    position: 'top-center',
                    icon: 'success',
                    title: res.msg,
                    showConfirmButton: false,
                    timer: 1500
                })

            }catch(err){
                ref.alert(ref.err_msg(err), 'error')
            }finally{
                ref.wait_me('.agency-list-card', 'hide');
            }

        },
        agent_status: function(row){

            var ref=this;
            return ref.dropdownList.agent_statuses.find(each=>{
                return each.id==row.status;
            });

        },
        agent_status_update_confirmation: function(agent_id, new_status){
            this.form.agent_status_update.agent_id=agent_id;
            this.form.agent_status_update.new_status=new_status;
            this.$refs.agent_status_confirmation.show();
        },
        update_agent_status: async function(){

            this.$refs.agent_status_confirmation.hide();

            var ref=this;
            var jq=this.jq();
            var url=ref.url('api/v1/university/ajax/update_agent_status');

            try{

                ref.wait_me('.agency-list-card');
                var res=await jq.post(url, ref.form.agent_status_update);

                ref.form.agent_status_update.agent_id='';
                ref.form.agent_status_update.new_status='';
                ref.alert(res.msg);
                ref.getListData();

            }catch(err){
                ref.alert(ref.err_msg(err), 'error')
            }finally{
                ref.wait_me('.agency-list-card', 'hide');
            }

        },
        check_all_invitaion: function(check_all=false){
            this.$swal.fire({
                title: 'Are you sure?',
                text: "Do you want to accept this list from International Education Counseling Center?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger'
                    },
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.$swal.fire(
                        'Approved!',
                        'You have been accepted.',
                        'success'
                        )

                        var ref=this;
                        var invitation_from=ref.form.student_approval_status;

                        if(check_all){

                            if(invitation_from.checked_all){
                            ref.listData.forEach(row=>{
                                invitation_from.agent_ids.push(row.id);
                            });
                            }else  invitation_from.agent_ids=[];

                        }else{
                            
                            if(invitation_from.agent_ids.length==ref.listData.length){
                                invitation_from.checked_all=true;
                            }else invitation_from.checked_all=false;
                        }
                    } else if (
                        /* Read more about handling dismissals below */
                        result.dismiss === this.$swal.DismissReason.cancel
                    ) {
                        this.$swal.fire(
                        'Cancelled',
                        'Your imaginary file is safe :)',
                        'error'
                        )
                    }
                })
        },
        uni_course_level_insert_or_delete: async function(item){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.post(ref.url('api/v1/university/ajax/uni_course_level_insert_or_delete'));
                ref.alert(res.msg)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
                item.mapped_with_uni = !item.mapped_with_uni
            }
        },
        gotoBulkVerficationUploadPage: function () {
            this.$router.push({ name: 'BulkVerficationUpload', params: { id: this.$route.params.intake_id } })
        },
        goto_agent_wise_bulk_students: function () {
            this.$router.push({ name: 'AgencyWiseBulkStudent', params: { hash: this.hash_id(this.list_id) } })
        },
        getInternationListData: async function(){

            var ref=this;
            var jq=ref.jq();

            try {
                const params = Object.assign({}, this.search, { page: this.pagination.currentPage, per_page: this.pagination.perPage, list_id: this.list_id })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_advance_search_agent_student_list'), params);
                this.agentStudentListData = res.data.map(item => {
                    item.domicile = item.domicile == 1 ? true : false
                    item.batch_checked = item.batch_checked == 1 ? true : false
                    item.approval_status = item.approval_status ? Object.assign({}, item.approval_status, JSON.parse(item.approval_status.data)) : ''
                    return Object.assign({}, item)
                });
                const batch_checked = this.agentStudentListData.find(item => item.batch_checked)
                if (batch_checked) {
                    this.batch_checked = true
                } else {
                    this.batch_checked = false
                }

                if (res.total) {
                    this.totalAgentStudent = res.total
                }

                this.paginationData(res);
                // console.log('listData', this.listData)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        getStatusWiseListData: async function(status){

            var ref=this;
            var jq=ref.jq();

            this.search.status = status

            if (status == 'student_unsort') {
                this.studentNameAsc = 'student_name'
            }

            if (status == 'student_name') {
                this.studentNameAsc = 'student_name_desc'
            }
            
            if (status == 'student_name_desc') {
                this.studentNameAsc = 'student_unsort'
            }

            if (status == 'course_unsort') {
                this.courseNameAsc = 'course_name'
            }

            if (status == 'course_name') {
                this.courseNameAsc = 'course_name_desc'
            }

            if (status == 'course_name_desc') {
                this.courseNameAsc = 'course_unsort'
            }

            try {
                const params = Object.assign({}, this.search, 
                { 
                    page: this.pagination.currentPage, 
                    per_page: this.pagination.perPage, 
                    list_id: this.list_id,
                    status: status,
                })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_advance_search_agent_student_list'), params);
                this.agentStudentListData = res.data.map(item => {
                    item.approval_status = item.approval_status ? Object.assign({}, item.approval_status, JSON.parse(item.approval_status.data)) : ''
                    return Object.assign({}, item)
                });
                this.paginationData(res);
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        agent_status_name: function(row){

            var ref=this;
            const status =  ref.agentTaggedStatuses.find(item=>{
                if (item.id == row.agent_tagged_status) {
                    return item
                }
            });

            if (!status) {
                return '-'
            } else {
                return status.name
            }

        },
        agent_status_color: function(row){

            var ref=this;
            const status =  ref.agentTaggedStatuses.find(item=>{
                if (item.id == row.agent_tagged_status) {
                    return item
                }
            });

            if (!status) {
                return 'secondary'
            } else {
                return status.color
            }

        },
        enroll_name: function(row){

            var ref=this;
            const status =  ref.studentEnrollStatuses.find(item=>{
                if (item.id == row.student_enrollment_status) {
                    return item
                }
            });

            if (!status) {
                return '-'
            } else {
                return status.name
            }

        },
        enroll_status_color: function(row){

            var ref=this;
            const status =  ref.studentEnrollStatuses.find(item=>{
                if (item.id == row.student_enrollment_status) {
                    return item
                }
            });

            if (!status) {
                return 'secondary'
            } else {
                return status.color
            }

        },
        io_status_name: function(row){

            var ref=this;
            const status =  ref.studentIoStatuses.find(item=>{
                if (item.id == row.io_status) {
                    return item
                }
            });

            if (!status) {
                return '-'
            } else {
                return status.name
            }

        },
        io_status_color: function(row){

            var ref=this;
            const status =  ref.studentIoStatuses.find(item=>{
                if (item.id == row.io_status) {
                    return item
                }
            });

            if (!status) {
                return 'secondary'
            } else {
                return status.color
            }

        },
        agentStatusUpdate: function(item, dropdown){
            if(!this.permission_check('io_status_update')) {
                return;
            }
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            let level = 'Put Remarks';
            let placeholder = 'This is an optional field';
            let html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="text" class="form-control" placeholder="'+placeholder+'"></div>';

            swalWithBootstrapButtons.fire({
                title: 'Agent Status Update?',
                html: html_input,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                preConfirm: () => {
                    return [
                        document.getElementById('swal_input').value
                    ]
                }
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
     
                    this.agentStatusUpdateConfirm(item, dropdown, result.value[0])

                }
            })
        },
        agentStatusUpdateConfirm: async function(item, dropdown, swal_input){
            var ref=this;
            var jq=ref.jq();

            try {
                const params = Object.assign({}, item, { swal_input: swal_input, agent_tagged_status: dropdown.id, code: dropdown.code, list_id: this.list_id})
                var res = await jq.post(ref.url('api/v1/university/ajax/io_student_agent_tagged_status_update'), params);
                this.getInternationListData();
                swal("Status Update", res.msg, "success")

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        enrollStatusUpdate: function(item, dropdown){
            if(!this.permission_check('io_status_update')) {
                return;
            }

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            var level ='';
            var placeholder ='';
            var html_input ='';
            if(dropdown.code == 'student_enroll_status_enrolled'){
                level = 'Please specify Enrollment date';
                placeholder = 'Enter your Enrollment date';
                html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="date" class="form-control" placeholder="'+placeholder+'"></div>';
            }else if(dropdown.code == 'student_enroll_status_started_online'){
                level = 'Please specify Started Online date';
                placeholder = 'Enter your Started Online date';
                html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="date" class="form-control" placeholder="'+placeholder+'"></div>';
            }else if(dropdown.code == 'student_enroll_status_withdrawn'){
                level = 'Please specify withdrawal reason';
                placeholder = 'Enter your withdrawal reason';
                html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="text" class="form-control" placeholder="'+placeholder+'"></div>';
            }else{
                level = 'Put Remarks';
                placeholder = 'This is an optional field';
                html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="text" class="form-control" placeholder="'+placeholder+'"></div>';
            }

            swalWithBootstrapButtons.fire({
                // title: 'Agent Status Update?',
                // html: "Are you sure to change status?",
                title: 'Student Status Update!',
                html: html_input,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // input: 'text',
                // inputLabel: level,
                // inputPlaceholder: placeholder
                // reverseButtons: true
                preConfirm: () => {
                    return [
                    // document.getElementById('enrollment_date').value,
                    document.getElementById('swal_input').value
                    ]
                }
            }).then((result) => {
                if (result.isConfirmed) {
 
                    this.enrollStatusUpdateConfirm(item, dropdown, result.value[0])

                }
            })
        },
        enrollStatusUpdateConfirm: async function(item, dropdown, swal_input){
            var ref=this;
            var jq=ref.jq();

            try {
                
                const params = Object.assign({}, item, {student_enrollment_status: dropdown.id, code: dropdown.code, swal_input: swal_input})
                var res = await jq.post(ref.url('api/v1/university/ajax/enroll_student_status_update'), params);
                this.getInternationListData();
                swal("Status Update", res.msg, "success")

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        ioStatusUpdate: function(item, dropdown){
            if(!this.permission_check('io_status_update')) {
                return;
            }

            if (dropdown.code == 'student_io_status_completed') {
                if (item.agent_tagged_status_code == 'agent_tagged_status_dispute') {
                    // this.alert('You can\'t approve this student', 'error')
                    this.alert('An agent\'s status cannot be approved if there is a dispute case', 'error')
                    return;
                } else if (item.agent_tagged_status_code == 'agent_tagged_status_not_tagged') {
                    this.alert('An agent\'s status cannot be approved if not tagged properly', 'error')
                    return;
                }

                if (item.student_enrollment_status_code != 'student_enroll_status_enrolled' && item.student_enrollment_status_code != 'student_enroll_status_started_online') {
                    this.alert('Student status should be enrolled or started online for approved', 'error')
                    return;
                }
            }

            if (dropdown.code == 'student_io_status_tagged_for_future') {
                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger ml-2'
                    },
                    buttonsStyling: false
                })

                swalWithBootstrapButtons.fire({
                    title: 'Tagged For Future!',
                    html: `Are you sure you want to tagged for future student <b>${item.student_name}</b>?<br/><br/><p>Remeber, If you make io status as tagged for future, this student will be out of this list.</p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No',
                    // reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
        
                        this.io_status_call_by_condition(item, dropdown)

                    }
                })
            } else {
                this.io_status_call_by_condition(item, dropdown)
            }


        },
        io_status_call_by_condition: function(item, dropdown) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            let level = 'Put Remarks';
            let placeholder = 'This is an optional field';
            let html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="text" class="form-control" placeholder="'+placeholder+'"></div>';

            swalWithBootstrapButtons.fire({
                title: 'IO Status Update!',
                html: html_input,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                preConfirm: () => {
                    return [
                    // document.getElementById('enrollment_date').value,
                    document.getElementById('swal_input').value
                    ]
                }
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
     
                    this.ioStatusUpdateConfirm(item, dropdown, result.value[0])

                }
            })
        },
        ioStatusUpdateConfirm: async function(item, dropdown, swal_input){
            var ref=this;
            var jq=ref.jq();

            try {
                const params = Object.assign({}, item, { swal_input: swal_input, io_status: dropdown.id, code: dropdown.code})
                var res = await jq.post(ref.url('api/v1/uclan/ajax/io_student_status_update'), params);
                this.getInternationListData();
                ref.$store.commit('siteInfo', {
                    key: 'io_status',
                    val: dropdown.code
                });
                swal("Status Update", res.msg, "success")

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        selectedStudentsIoStatusUpdate: async function(dropdown, list_id){
            if (dropdown.code == 'student_io_status_completed') {
                var ref=this;
                var jq=ref.jq();
                try {
                    const params = { list_id: list_id, code: dropdown.code }
                    const res = await jq.post(ref.url('api/v1/uclan/ajax/check_students_agent_tagged_and_enrolled_status_approved'), params);
                    if (res.data.data) {
                        const swalWithBootstrapButtons = Swal.mixin({
                            customClass: {
                                confirmButton: 'btn btn-danger',
                            },
                            buttonsStyling: false
                            })

                            swalWithBootstrapButtons.fire({
                            title: 'Failed',
                            text: res.msg,
                            icon: 'warning',
                            showCancelButton: false,
                            confirmButtonText: 'Close',
                            reverseButtons: true
                            })
                        return;
                    } else {
                        const swalWithBootstrapButtons = Swal.mixin({
                            customClass: {
                                confirmButton: 'btn btn-success',
                                cancelButton: 'btn btn-danger ml-2'
                            },
                            buttonsStyling: false
                        })

                        let level = 'Put Remarks';
                        let placeholder = 'This is an optional field';
                        let html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="text" class="form-control" placeholder="'+placeholder+'"></div>';

                        swalWithBootstrapButtons.fire({
                            title: 'IO Status Update!',
                            html: html_input,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Yes',
                            cancelButtonText: 'No',
                            preConfirm: () => {
                                return [
                                // document.getElementById('enrollment_date').value,
                                document.getElementById('swal_input').value
                                ]
                            }
                            // reverseButtons: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                
                                this.selectedStudentIoStatusUpdateConfirm(list_id, dropdown, result.value[0])

                            }
                        })
                    }
                    
                } catch (err) {
                    ref.alert(ref.err_msg(err), 'error');
                }
            } else {

                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger ml-2'
                    },
                    buttonsStyling: false
                })

                let level = 'Put Remarks';
                let placeholder = 'This is an optional field';
                let html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="text" class="form-control" placeholder="'+placeholder+'"></div>';

                swalWithBootstrapButtons.fire({
                    title: 'IO Status Update!',
                    html: html_input,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No',
                    preConfirm: () => {
                        return [
                        // document.getElementById('enrollment_date').value,
                        document.getElementById('swal_input').value
                        ]
                    }
                    // reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
        
                        this.selectedStudentIoStatusUpdateConfirm(list_id, dropdown, result.value[0])

                    }
                })

            }
        },
        selectedStudentIoStatusUpdateConfirm: async function(list_id, dropdown, swal_input){
            var ref=this;
            var jq=ref.jq();

            try {
                const params = Object.assign({list_id: list_id}, { swal_input: swal_input, io_status: dropdown.id, code: dropdown.code})
                var res = await jq.post(ref.url('api/v1/uclan/ajax/update_selected_student_io_status'), params);
                this.getInternationListData();
                swal("Status Update", res.msg, "success")

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        updateFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.wait_me_edit_form');
                const calculated_data = {
                    commissionable_tuition_fee: this.commissionable_tuition_fee_calculate,
                    commission: this.commission_calculate,
                }
                const params = Object.assign({}, ref.editItem, calculated_data )
                var res = await jq.post(ref.url('api/v1/university/ajax/update_agent_student_info'), params);
                this.getInternationListData()
                this.toggle_modal_form()
                // ref.alert(res.msg);
                Swal.fire({
                    position: 'top-center',
                    icon: 'success',
                    title: res.msg,
                    showConfirmButton: false,
                    timer: 1500
                })
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_edit_form', 'hide');
            }
        },
        open_list_req_with_student: function(agent_student){
            if(!this.permission_check('communications')) {
                return;
            }
            this.$refs.student_list_request.open_list_req_with_student(agent_student);
        },
        toggle_modal_agent_student_activity_log: function(){
            this.flag.show_modal_agent_student_activity_log = !this.flag.show_modal_agent_student_activity_log;
        },
        fetch_student_uni_commission: async function(edit_data){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/university/ajax/fetch_student_uclan_commission');

            var qstr={
                student_id: edit_data.id,
                intake_id: edit_data.intake_id,
                agent_company_id: edit_data.agent_company.id,
                //comm_percentage: edit_data.commission_percentage
            };

            try{

                var res=await jq.get(url, qstr);
                edit_data.commission_percentage=res.data.comm_percentage;
                
            }catch(err){
                console.log(err);
            }

        },
        getComAmount: function (item) {
            if (item.uni_comm_percentage) {
                if(item.commission) {
                    return this.float2(item.commission)
                } else {
                    const commissionPercentage = (item.tuition_fee * (item.uni_comm_percentage/100))
                    return this.float2(commissionPercentage)
                }
            } else {
                return this.float2(item.commission)
            }
        },
        getComTuition: function (item) {
            if (item.scholarship) {
                return this.float2(item.tuition_fee - item.scholarship)
            } else {
                return this.float2(item.tuition_fee)
            }
        },
        getStatusesByGroup: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_status_groups_with_statuses'));
                this.statusGroupList = res.data.status_groups
                // console.log('this.statusGroupList', this.statusGroupList)
                // this.ioStatuses = res.data
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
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
        selectAll: {
            get: function () {
                return this.agentStudentListData ? this.selected.length == this.agentStudentListData.length : false;
            },
            set: function (value) {
                var selected = [];

                if (value) {
                    this.agentStudentListData.forEach(function (item) {
                        selected.push(item.id);
                    });
                }

                this.selected = selected;
            }
        },
        commissionable_tuition_fee_calculate: function () {
            return parseFloat(this.editItem.tuition_fee) - parseFloat(this.editItem.scholarship)
        },
        commission_calculate: function(){

            var result=this.commissionable_tuition_fee_calculate * (parseFloat(this.editItem.commission_percentage) / 100);

            if(isNaN(result)){
                return 0.00;
            }else return result.toFixed(2);
            
        },
        store_auth_user:function(){
            return this.cn(this.$store.state, 'site.auth_user', null);
        },
        agentTaggedStatuses: function() {
            const agentTaggedStatusGroup = this.statusGroupList.find(item => item.code == 'agent_tagged_statuses')
            if (agentTaggedStatusGroup) {
                
                return agentTaggedStatusGroup.statuses.map(item => {
                        return Object.assign({}, item, JSON.parse(item.data))
                    })
            } else {
                return []
            }
        },
        studentEnrollStatuses: function() {
            const statusGroup = this.statusGroupList.find(item => item.code == 'student_enroll_statuses')
            if (statusGroup) {
                return statusGroup.statuses.map(item => {
                        return Object.assign({}, item, JSON.parse(item.data))
                    })
            } else {
                return []
            }
        },
        studentIoStatuses: function() {
            const statusGroup = this.statusGroupList.find(item => item.code == 'student_international_office_statuses')
            if (statusGroup) {
                return statusGroup.statuses.map(item => {
                        return Object.assign({}, item, JSON.parse(item.data))
                    })
            } else {
                return []
            }
        },
        io_statuses_treeselect: function() {
            // const filterData = this.studentIoStatuses.filter(item => item.code != 'student_io_status_on_hold')
            return this.studentIoStatuses.map(item => {
                return {
                    id: item.id,
                    label: item.name
                }
            })
        },
        agent_tagged_statuses_treeselect: function() {
            return this.agentTaggedStatuses.map(item => {
                return {
                    id: item.id,
                    label: item.name
                }
            })
        },
        student_enrollment_statuses_treeselect: function() {
            return this.studentEnrollStatuses.map(item => {
                return {
                    id: item.id,
                    label: item.name
                }
            })
        }
    },
    created: function(){
        this.setup_urls();
        this.getStatusesByGroup()
        // this.gen_download_url();
    },
    mounted: async function() {
        feather.replace();
        this.getInternationListData()
        const countries = await this.countries()
        this.countryList = countries.map(item => {
            return {
                id: item.id,
                label: item.name
            }
        });

    }
}
</script>
<style>
.bs-stepper .bs-stepper-content {
    padding: 0rem 0rem !important;
}
.card {
    margin-bottom: 0rem!important;
}
#dropdown_button{
    font-size: 10px !important;
}

.multiple-avatars{
    display: inline;
    margin-right: -4px;
    /* border: 1px solid #777; */
    border-radius: 50%;
    padding: 2px;
    padding-bottom: 4px;
    background-color: #ddd;
}

.domicile_icon {
    font-size: 16px;
    right: -5px;
    top: -4px;
}

.overlap_avatar {
    margin-left: -10px;
}
</style>