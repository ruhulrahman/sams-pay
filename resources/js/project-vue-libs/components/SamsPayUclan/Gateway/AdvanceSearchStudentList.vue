<template>
  <section class="advance-search-student-list">
    <main-layout>
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-6 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <!-- <h2 class="content-header-title float-left mb-0">Gateway</h2> -->
                        <h5 class="content-header-title float-left mt-50">Gateway</h5>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <router-link to="/">Dashboard</router-link>
                            </li>
                            <li class="breadcrumb-item active">Advance Search</li>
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
                        <div class="col-md-1">
                            <input type="text" v-model="search.list_code" class="form-control" id="list_code" placeholder="List ID">
                        </div>
                        <div class="col-md-1">
                            <input type="text" v-model="search.uni_ref_no" class="form-control" id="uni_ref_no" placeholder="Student ID">
                        </div>
                        <div class="col-md-2">
                            <input type="text" v-model="search.first_name" class="form-control" id="first_name" placeholder="First Name">
                        </div>
                        <div class="col-md-2">
                            <input type="text" v-model="search.last_name" class="form-control" id="last_name" placeholder="Last Name">
                        </div>
                        <div class="col-md-2">
                            <input type="text" v-model="search.agency_name" class="form-control" id="agency_name" placeholder="Agency Name or Code">
                        </div>
                        <div class="col-md-2">
                            <treeselect v-model="search.intake_id" :options="intakeList" id="course_level_id" placeholder="Select Intake" autocomplete="off"/>
                        </div>
                        <div class="col-md-2">
                            <treeselect v-model="search.course_level_id" :options="courseLevelList" id="course_level_id" placeholder="Select Course Level" autocomplete="off"/>
                        </div>
                    </div>
                    <div class="form-row mt-1">
                        <div class="col-md-2">
                            <treeselect v-model="search.country_id" :options="countryList" id="country_id" placeholder="Select Country" autocomplete="off"/>
                        </div>
                        <div class="col-md-2">
                            <treeselect v-model="search.verification_status" :options="verificationStatusList" id="verify" placeholder="Verification Status" autocomplete="off"/>
                        </div>
                        <div class="col-md-2">
                            <treeselect v-model="search.agent_tagged_status" :options="agent_tagged_statuses_treeselect" id="agent_tagged_status" placeholder="Agent Status" autocomplete="off"/>
                        </div>
                        <div class="col-md-2">
                            <treeselect v-model="search.student_enrollment_status" :options="student_enrollment_statuses_treeselect" id="student_enrollment_status" placeholder="Student Status" autocomplete="off"/>
                        </div>
                        <div class="col-md-2">
                            <treeselect v-model="search.io_status" :options="io_statuses_treeselect" id="io_status" placeholder="IO Status" autocomplete="off"/>
                        </div>
                        <div class="col-md-2">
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
                                <th width="8%" class="text-center px-1">List ID</th>
                                <th class="px-1" width="7%">Agent Company</th>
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

                                            <template v-if="item.dob">
                                                <span v-html="dDate(item.dob)"></span> ★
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
                                    <span v-if="item.programme" class="align-middle cursor-pointer d-block" style="font-size: 13px">
                                        <span v-tooltip="item.programme.name" v-html="limit_str(item.programme.name, 30)"></span>
                                    </span>

                                    <small class="emp_post text-muted" v-html="cn(item, 'course_level_data.name', '-')"></small>
                                </td>
                                <td class="px-1"> 
                                    <small class="text-truncate align-middle float-right" v-html="'£ ' + float2(item.tuition_fee)"></small><br>
                                </td>
                                <td class="px-1">
                                    <small class="badge badge-pill badge-light-primary hand" @click="gotoIntakeWiseAgentListPage(item)" v-if="item.intake" v-html="item.intake.name"></small>
                                </td>
                                <td class="px-1">
                                    <!-- <small class="text-truncate align-middle float-right" v-if="item.list_info" v-html="item.list_info.list_code"></small> -->
                                    <small v-on:click="gotoAgentWiseStudentListPage(item)" v-if="item.list_info" class="badge badge-pill badge-light-success hand" v-html="item.list_info.list_code"></small>
                                </td>
                                <td class="px-1">
                                    <div v-if="item.agent_company" class="d-flex justify-content-left align-items-center cursor-pointer">
                                        <div v-if="item.agent_company.country" class="avatar-wrapper">
                                            <div class="avatar  mr-1" v-tooltip="item.agent_company.country.name">
                                                <img :src="item.agent_company.country.flag_url" alt="Avatar" height="32" width="32">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <div class="text-dark">
                                            <span class="font-weight-bold" style="font-size: 12px" v-tooltip="item.agent_company.name" v-html="limit_str(item.agent_company.name, 30)"></span>
                                            </div>
                                            <small @click="gotoAgentProfilePage(item)" class="text-truncate align-middle cursor-pointer">
                                                <small class="badge badge-pill badge-light-primary" v-html="item.agent_company.agent_code"></small>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-1">
                                    <div class="d-flex">
                                        <span v-if="item.related_agent_tagged_status" v-html="item.related_agent_tagged_status.name" :class="'badge badge-light-' + item.related_agent_tagged_status.parsed_data.color"></span>
                                        <div v-if="item.agent_remarks">
                                            <i :class="'fa fa-info-circle ml-50 text-' + agent_status_color(item)" v-if="item.agent_remarks.remarks" v-tooltip="item.agent_remarks.remarks"></i>
                                            <i :class="'fa fa-info-circle ml-50 text-' + agent_status_color(item)" v-if="item.agent_remarks.remarks_date" v-tooltip="item.agent_remarks.remarks_date"></i>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-1">
                                    <div class="d-flex">
                                        <span v-if="item.related_student_enrollment_status" v-html="item.related_student_enrollment_status.name" :class="'badge badge-light-' + item.related_student_enrollment_status.parsed_data.color"></span>
                                        <div v-if="item.student_remarks">
                                            <i :class="'fa fa-info-circle ml-50 text-' + enroll_status_color(item)" v-if="item.student_remarks.remarks" v-tooltip="item.student_remarks.remarks"></i>
                                            <i :class="'fa fa-info-circle ml-50 text-' + enroll_status_color(item)" v-if="item.student_remarks.remarks_date" v-tooltip="item.student_remarks.remarks_date"></i>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-1">
                                    <div class="d-flex">
                                        <span v-if="item.related_io_status" v-html="item.related_io_status.name" :class="'badge badge-light-' + item.related_io_status.parsed_data.color"></span>
                                        <div v-if="item.io_status_remarks">
                                            <i :class="'fa fa-info-circle ml-50 text-' + enroll_status_color(item)" v-if="item.io_status_remarks.remarks" v-tooltip="item.io_status_remarks.remarks"></i>
                                            <i :class="'fa fa-info-circle ml-50 text-' + enroll_status_color(item)" v-if="item.io_status_remarks.remarks_date" v-tooltip="item.io_status_remarks.remarks_date"></i>
                                        </div>
                                    </div>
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
// import moment from 'moment';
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
    props: ['userTreeselect', 'asVisitorListInfo', 'programmeList'],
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
            agentListStudentCount: {
                total_students: 0,
                total_student_tagged: 0,
                total_student_not_tagged: 0,
                total_student_untagged: 0,
                total_student_verified: 0,
                total_student_unverified: 0,
            },
            statusGroupList: [],
            courseLevelList: [],
            intakeList: [],
            countryList: [],
            flag: {
                show_edit_modal_form: false,
                show_modal_agent_student_activity_log: false,
                show_filter: false,
            },
            selected: [],
            editItem: {},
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
                verification_status: null,
                agent_tagged_status: null,
                student_enrollment_status: null,
                io_status: null,
                status: '',
                agency_name: '',
                list_code: '',
            },
            io_select_student: [],
            batch_checked: false,
            batch_all: false,
        };
    },
    methods:{
        gotoIntakeWiseAgentListPage: function (item) {
            if (this.permission_check("intake_wise_agents")) {
                let routeData = this.$router.resolve({ name: 'IntakeWiseAgentList', params: { 
                    id: this.hash_id(item.intake_id)
                }})

                window.open(routeData.href, '_blank');
            }
        },
        gotoAgentWiseStudentListPage: function (item) {
            if(this.permission_check('agent_wise_students')) {
                if (item.list_info) {
                    
                    let routeData = this.$router.resolve({ name: 'AgentWiseStudentList', params: { 
                        id: this.hash_id(item.list_info.id),
                        intake_id: this.hash_id(item.list_info.intake_id),
                        // active_tab: 'one',
                    }})

                    window.open(routeData.href, '_blank');
                }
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
            this.search = {
                course_level_id: null,
                country_id: null,
                uni_ref_no: '',
                first_name: '',
                last_name: '',
                start_date: '',
                submission_status_id: null,
                funding_source: null,
                intake_id: null,
                verification_status: null,
                agent_tagged_status: null,
                student_enrollment_status: null,
                io_status: null,
                status: '',
                agency_name: '',
                list_code: '',
            }
            this.searchData()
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
                const params = Object.assign({id: item.id})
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
        async searchData () {
            this.getAdvanceSearchListData()
        },
        getAdvanceSearchListData: async function(){

            var ref=this;
            var jq=ref.jq();

            try {
                const params = Object.assign({}, this.search, { page: this.pagination.currentPage, per_page: this.pagination.perPage, list_id: this.list_id })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_advance_search_agent_student_list'), params);
                if (res.data.list.data) {
                    this.agentStudentListData = res.data.list.data.map(item => {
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
                }

                this.paginationData(res.data.list);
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
                this.getAdvanceSearchListData();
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
                this.getAdvanceSearchListData();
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
                this.getAdvanceSearchListData();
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
                this.getAdvanceSearchListData();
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
                this.getAdvanceSearchListData()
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
        getCourseLevelList: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_university_course_level_list'));
                this.courseLevelList = res.data.list.map(item => {
                    return {
                        id: item.course_level.id,
                        label: item.course_level.name
                    }
                });

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getIntakeList: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_intake_list'));
                this.intakeList = res.data.list.map(item => {
                    return {
                        id: item.id,
                        label: item.name
                    }
                });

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
        this.getCourseLevelList()
        this.getIntakeList()
        // this.gen_download_url();
    },
    mounted: async function() {
        feather.replace();
        this.getAdvanceSearchListData()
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