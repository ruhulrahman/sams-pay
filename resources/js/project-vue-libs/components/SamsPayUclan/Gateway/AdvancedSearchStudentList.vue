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
                            <li class="breadcrumb-item active">Advanced Search</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-6 text-right">
                <!-- <button type="button" @click="toggle_filter()" class="btn btn-secondary waves-effect waves-float waves-light mr-1"><i data-feather='filter'></i></button> -->
            </div>
        </div>

        <div class="card bg-light-gray mb-3" v-show="flag.show_filter">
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
                    <!-- <div class="col-md-2">
                        <input type="text" v-model="search.agency_name" class="form-control" id="agency_name" placeholder="Agency Name or Code">
                    </div> -->
                    <div class="col-md-2">
                        <treeselect v-model="search.country_id" :options="countryList" id="country_id" placeholder="Select Country" autocomplete="off"/>
                    </div>
                    <div class="col-md-2">
                        <treeselect v-model="search.course_level_id" :options="courseLevelList" id="course_level_id" placeholder="Select Course Level" autocomplete="off"/>
                    </div>
                    <div class="col-md-2">
                        <treeselect v-model="search.agent_company_id" :options="agencyTreeSelectList" id="agent_company_id" placeholder="Select Agent Company" autocomplete="off"/>
                    </div>
                </div>
                <div class="form-row mt-1">
                    <div class="col-md-2">
                        <treeselect v-model="search.intake_id" :options="intakeList" id="course_level_id" placeholder="Select Intake" autocomplete="off"/>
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
            
        <div class="card mt-1" v-if="searchOption">
            <div class="col-md-12 d-flex content-header pt-2 pb-1">
                <div class="col-md-6 d-flex">

                </div>
                <div class="col-md-6 text-right">
                    <b-dropdown v-if="agentStudentListData && agentStudentListData.find(data => data.batch_checked == true)" size="sm" id="dropdown_button" variant="outline-primary" class="mb-1">
                        <template #button-content>
                            <small style="font-size: 14px; font-weight: 700" v-html="'Select IO.STATUS For Selected Students'"></small>
                        </template>
                        <b-dropdown-item href="javascript:void(0)" v-for="dropdown in studentIoStatuses" v-on:click="selectedStudentsIoStatusUpdate(dropdown)" :key="dropdown.id">
                            <small :class="'text-' + dropdown.color" v-html="dropdown.name"></small>                                            
                        </b-dropdown-item>
                    </b-dropdown>
                    <a download :href="download_url" class="btn btn-primary waves-effect mr-1"><i data-feather='download'></i> Download</a>
                </div>
            </div>
        </div>


        <div class="card" v-if="searchOption">
            <div class="card-datatable table-responsive p-0">
                <table class="table"> 
                    <thead class="thead-light">
                        <tr>
                            <th class="px-1"></th>
                            <th class="px-50 text-center">#</th>
                            <th class="text-center px-1" v-if="total_io_submitted != true">
                                <b-form-checkbox
                                    v-if="agentStudentListData && agentStudentListData.length && agentStudentListData.find(item => item.agent_tagged_status != null && item.student_enrollment_status != null)"
                                    id="io_status_all"
                                    v-model="batch_all"
                                    @change="studentItemPushForIOStatusAll()"
                                    >
                                    All
                                </b-form-checkbox>
                            </th>
                            <th class="px-1" width="24%">Agent Company</th>
                            <th class="px-1" width="25%">
                                Student Details
                                <!-- <i v-if="studentNameAsc == 'student_unsort'" @click="getStatusWiseListData('student_unsort')" class="fa fa-sort cursor-pointer"></i>
                                <i v-if="studentNameAsc == 'student_name'" @click="getStatusWiseListData('student_name')" class="fa fa-sort-asc cursor-pointer"></i>
                                <i v-if="studentNameAsc == 'student_name_desc'" @click="getStatusWiseListData('student_name_desc')" class="fa fa-sort-desc cursor-pointer"></i> -->
                            </th>
                            <th class="px-1" width="25%">
                                COURSE Details
                                <!-- <i v-if="courseNameAsc == 'course_unsort'" @click="getStatusWiseListData('course_unsort')" class="fa fa-sort cursor-pointer"></i>
                                <i v-if="courseNameAsc == 'course_name'" @click="getStatusWiseListData('course_name')" class="fa fa-sort-asc cursor-pointer"></i>
                                <i v-if="courseNameAsc == 'course_name_desc'" @click="getStatusWiseListData('course_name_desc')" class="fa fa-sort-desc cursor-pointer"></i> -->
                            </th>
                            <!-- <th width="5%" class="text-right px-1" v-tooltip="'Fees/Commissionable Amount'">Fees/Comm AMT</th>   -->
                            <th width="5%" class="text-right px-1">Fees</th>
                            <th class="px-1" width="7%">Agent Status</th>
                            <th class="px-1" width="7%">Student Status</th> 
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
                            <td class="px-1 text-center">
                                <i v-if="item.verified_at" class="fa fa-check-square-o text-success" v-tooltip="'Auto Verified'"></i>
                            </td>
                            <td class="px-50 text-center">
                                <span  v-html="index + pagination.slOffset"></span>
                            </td>
                            <td class="px-1" v-if="!total_io_submitted">
                                <div class="d-flex align-items-center" v-if="!item.io_submitted">
                                    <b-form-checkbox
                                        v-if="item.agent_tagged_status != null && item.student_enrollment_status != null"
                                        :id="'io_status'+index"
                                        v-model="item.batch_checked"
                                        @change="studentItemPushForIOStatus(item)"
                                        >
                                    </b-form-checkbox>
                                </div>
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
                                        <div class="d-flex">
                                            <small @click="gotoAgentProfilePage(item)" class="text-truncate align-middle cursor-pointer">
                                                <small class="badge badge-pill badge-light-primary font-size-10" v-html="item.agent_company.agent_code" v-tooltip="'Banner Code'"></small>
                                            </small>
                                            <small v-on:click="gotoAgentWiseStudentListPage(item)" v-if="item.list_info" class="badge badge-pill badge-light-success hand ml-25 font-size-10" v-tooltip="'List ID'" v-html="item.list_info.list_code"></small>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-1">
                                <div class="d-flex justify-content-left align-items-center cursor-pointer">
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

                                        <!-- <template v-if="item.dob">
                                            <span v-html="dDate(item.dob)"></span> ★
                                        </template>
                                        <span v-html="item.funding_source"></span> -->

                                        </small>
                                        <small class="text-truncate align-middle cursor-pointer">
                                            <span v-tooltip="'Student ID'" style="font-size: 100%" class="badge badge-pill badge-light-primary font-size-10">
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
                                <!-- <small class="emp_post text-muted" v-html="cn(item, 'course_level_data.name', '-')"></small> -->
                                <small class="badge badge-pill badge-light-blue hand font-size-10" v-html="cn(item, 'course_level_data.name', '')" v-tooltip="'Course Level'"></small>
                                <small class="badge badge-pill badge-light-primary hand ml-25 font-size-10" @click="gotoIntakeWiseAgentListPage(item)" v-if="item.intake" v-html="item.intake.name" v-tooltip="'Intake Name'"></small>
                            </td>
                            <td class="px-1 text-right"> 
                                <small class="text-truncate align-middle float-right" v-html="'£ ' + float2(item.tuition_fee)"></small><br>
                            </td>
                            <td class="px-1">
                                <div class="d-flex">
                                    <!-- <span v-if="item.related_agent_tagged_status" v-html="item.related_agent_tagged_status.name" :class="'font-size-10 badge badge-light-' + item.related_agent_tagged_status.parsed_data.color"></span> -->
                                    <b-dropdown size="sm" style="min-width: 90px" :variant="'outline-' + agent_status_color(item)" :disabled="item.io_submitted">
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
                                    <!-- <span v-if="item.related_student_enrollment_status" v-html="item.related_student_enrollment_status.name" :class="'font-size-10 badge badge-light-' + item.related_student_enrollment_status.parsed_data.color"></span> -->
                                    <b-dropdown size="sm" style="min-width: 90px" :variant="'outline-' + enroll_status_color(item)" :disabled="item.io_submitted">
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
                            <td class="px-1">
                                <div class="d-flex">
                                    <!-- <span v-if="item.related_io_status" v-html="item.related_io_status.name" :class="'font-size-10 badge badge-light-' + item.related_io_status.parsed_data.color"></span> -->
                                    <b-dropdown size="sm" id="dropdown_button" style="min-width: 90px;" :variant="'outline-' + io_status_color(item)" :disabled="item.io_submitted">
                                        <template #button-content>
                                            <small style="font-size: 10px; font-weight: 700" v-html="io_status_name(item)"></small>
                                        </template>
                                        <b-dropdown-item href="javascript:void(0)" v-for="dropdown in studentIoStatuses" v-on:click="ioStatusUpdate(item, dropdown)" :key="dropdown.id">
                                            <small :class="'text-' + dropdown.color" v-html="dropdown.name"></small>                                            
                                        </b-dropdown-item>
                                    </b-dropdown>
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
    </main-layout>
  </section>
</template>

<script>
import MainLayout from "../MainLayout.vue";
import feather from 'feather-icons';
// import { BPagination, BAvatar, BDropdown, BDropdownItem } from 'bootstrap-vue'
import { BPagination, BDropdown, BDropdownItem, BFormCheckbox } from 'bootstrap-vue'
// import { BPagination, BDropdown, BDropdownItem } from 'bootstrap-vue'
import swal from 'bootstrap-sweetalert';
// import moment from 'moment';
import Swal from 'sweetalert2'
// import flatPickr from 'vue-flatpickr-component';
import Treeselect from '@riophae/vue-treeselect';
// import { UserPlusIcon, ListIcon} from 'vue-feather-icons';
// import { UserPlusIcon } from 'vue-feather-icons';
// import StudentListRequest from '../Partials/StudentListRequest.vue';
import Hashids from 'hashids';
import ActivityLog from '../Partials/ActivityLog.vue';

export default{
    name: 'AdvanceSearchStudentList',
    metaInfo: {
        titleTemplate: 'UCLan | Advanced Search'
    },
    props: ['userTreeselect', 'asVisitorListInfo', 'programmeList'],
    components:{
        MainLayout,
        BPagination,
        BDropdown,
        BDropdownItem,
        BFormCheckbox,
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
            searchOption: false,
            studentNameAsc: 'student_unsort',
            courseNameAsc: 'course_unsort',
            list:{
                user_types:[]
            },
            disabled: false,
            total_io_submitted: false,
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
            agencyTreeSelectList: [],
            intakeList: [],
            countryList: [],
            flag: {
                show_edit_modal_form: false,
                show_modal_agent_student_activity_log: false,
                show_filter: true,
            },
            selected: [],
            editItem: {},
            search: {
                course_level_id: null,
                agent_company_id: null,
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
            download_url: '#',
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
                // this.getListData()
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        studentItemPushForIOStatusAll: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                this.batch_all != this.batch_all
                const params = Object.assign({ batch_all: this.batch_all }, this.search)
                await jq.post(ref.url('api/v1/uclan/ajax/update_advance_search_all_student_batch_check_value'), params);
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
            this.searchOption = false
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
        open_agent_student_activity_log: async function (item) {
            var ref=this;
            var jq=ref.jq();
            this.agentStudentActivitylog = []
            this.$refs.agent_student_activity_log_modal.show_modal()

            try {
                const params = Object.assign({id: item.id})
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_student_activity_log_by_model_id'), params);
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
            this.getListData()
            this.searchOption = true
        },
        getListData: async function(){

            var ref=this;
            var jq=ref.jq();

            try {
                const params = Object.assign({}, this.search, { page: this.pagination.currentPage, per_page: this.pagination.perPage })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_advance_search_agent_student_list'), params);
                
                this.total_io_submitted = res.data.list.total_io_submitted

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
                this.gen_download_url()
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
                this.gen_download_url()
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
            // console.log('row', row)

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
        open_list_req_with_student: function(agent_student){
            if(!this.permission_check('communications')) {
                return;
            }
            this.$refs.student_list_request.open_list_req_with_student(agent_student);
        },
        toggle_modal_agent_student_activity_log: function(){
            this.flag.show_modal_agent_student_activity_log = !this.flag.show_modal_agent_student_activity_log;
        },
        getStatusesByGroup: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_status_groups_with_statuses'));
                this.statusGroupList = res.data.status_groups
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
        getAgencyList: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_agents_list_for_dropdown'));
                if (res.data.list) {
                    this.agencyTreeSelectList = res.data.list.map(item => {
                        return {
                            id: item.id,
                            label: item.name
                        }
                    });
                }

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        selectedStudentsIoStatusUpdate: async function(dropdown){
            if (dropdown.code == 'student_io_status_completed') {
                var ref=this;
                var jq=ref.jq();
                try {
                    const params = Object.assign({ code: dropdown.code }, this.search)
                    const res = await jq.post(ref.url('api/v1/uclan/ajax/advance_search_check_students_agent_tagged_and_enrolled_status_approved'), params);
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
                
                                this.selectedStudentIoStatusUpdateConfirm(dropdown, result.value[0])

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
        
                        this.selectedStudentIoStatusUpdateConfirm(dropdown, result.value[0])

                    }
                })

            }
        },
        selectedStudentIoStatusUpdateConfirm: async function(dropdown, swal_input){
            var ref=this;
            var jq=ref.jq();

            try {
                const params = Object.assign({ swal_input: swal_input, io_status: dropdown.id, code: dropdown.code})
                var res = await jq.post(ref.url('api/v1/uclan/ajax/update_advance_search_selected_student_io_status'), params);
                this.getListData();
                swal("Status Update", res.msg, "success")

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
        enroll_name: function(row){

            var ref=this;
            const status =  ref.studentEnrollStatuses.find(item=>{
                if (item.id == row.student_enrollment_status) {
                    return item
                }
            });
            // console.log('row', row)

            if (!status) {
                return '-'
            } else {
                return status.name
            }

        },
        io_status_name: function(row){

            var ref=this;
            const status =  ref.studentIoStatuses.find(item=>{
                if (item.id == row.io_status) {
                    return item
                }
            });
            // console.log('row', row)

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
                const params = Object.assign({}, item, { swal_input: swal_input, agent_tagged_status: dropdown.id, code: dropdown.code})
                var res = await jq.post(ref.url('api/v1/uclan/ajax/io_student_agent_tagged_status_update'), params);
                this.getListData();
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
                var res = await jq.post(ref.url('api/v1/uclan/ajax/enroll_student_status_update'), params);
                this.getListData();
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

                if (item.agent_tagged_status == null) {
                    this.alert('IO Status cannot be approved if agent status is empty', 'error')
                    return;
                } else if (item.related_agent_tagged_status && item.related_agent_tagged_status.code == 'agent_tagged_status_dispute') {
                    // this.alert('You can\'t approve this student', 'error')
                    this.alert('An agent\'s status cannot be approved if there is a dispute case', 'error')
                    return;
                } else if (item.related_agent_tagged_status && item.related_agent_tagged_status.code == 'agent_tagged_status_not_tagged') {
                    this.alert('An agent\'s status cannot be approved if not tagged properly', 'error')
                    return;
                }

                if (item.student_enrollment_status == null) {
                    this.alert('IO Status cannot be approved if student status is empty', 'error')
                    return;
                } else if (item.related_student_enrollment_status && item.related_student_enrollment_status.code != 'student_enroll_status_enrolled' && item.related_student_enrollment_status.code != 'student_enroll_status_started_online') {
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
                this.getListData();
                ref.$store.commit('siteInfo', {
                    key: 'io_status',
                    val: dropdown.code
                });
                swal("Status Update", res.msg, "success")

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        gen_download_url: function () {
            var ref=this;
            var jq=this.jq();
            var hash_ids  = new Hashids('sams_pay_export_hash_salt', 30);
            var institute_id = ref.store_auth_user.institute_id;
            ref.download_url = ref.url('download/advanced_search_student_list/'+hash_ids.encode(institute_id));
            this.search.auth_id = ref.store_auth_user.id
            var search_query = jq.param(this.search)
            ref.download_url += '?' + search_query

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
        this.getAgencyList()
        this.gen_download_url();
    },
    mounted: async function() {
        feather.replace();
        // this.getListData()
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