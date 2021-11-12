<template>
<section class="agency-list">
    <main-layout>

        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Gateway</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><router-link to="/">Dashboard</router-link></li>
                                <li class="breadcrumb-item active"><router-link to="/gateway/all-application">All Lists</router-link></li>
                                <li class="breadcrumb-item active"><router-link :to="`/gateway/intake-wise-agent-list/${$route.params.id}`">{{ info.intake.name }}</router-link></li>
                                <li class="breadcrumb-item active">Intake wise Agents</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-show="is_intake_before_start_date()" class="card wait_me_list_data mb-1">
            <div class="card-body p-0">
                <div class="alert alert-warning text-center m-1 p-1" role="alert">
                    Agents will be able to submit students from <span v-html="dDate(info.intake.start_date)"></span>.
                </div>
            </div>
        </div>

        <div v-show="is_intake_after_end_date()" class="card wait_me_list_data mb-1">
            <div class="card-body p-0">
                <div class="alert alert-warning text-center m-1 p-1" role="alert">
                    The deadline for this intake was <span v-html="dDate(info.intake.end_date)"></span>. If you submit list now, University may assess this list and can decide based on their policy whether to accept or reject this list.
                </div>
            </div>
        </div>

        <div v-if="!is_intake_before_start_date()" class="card wait_me_list_data">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <p>
                            <strong>
                                <span v-html="info.intake.name" class="h3"></span>
                                <!-- (<span v-html="info.total_agents"></span>/<span v-html="info.total_students"></span>) -->
                            </strong>

                            <!-- <span v-if="cn(info, 'total_agents', null)" v-html="info.total_agents" class="badge badge-pill badge-light-primary"></span> -->
                        </p>
                        <small @click="searchData()" v-if="cn(info, 'total_agents', null)" class="cursor-pointer badge badge-pill badge-light-primary mr-1" v-html="'Total - ' + info.total_agents"></small>
                        <small @click="getIoStatusListData()" class="cursor-pointer badge badge-pill badge-light-primary mr-1" v-html="'IO - ' + total_io_status"></small>
                        <small @click="getFoStatusListData()" class="cursor-pointer badge badge-pill badge-light-info mr-1" v-html="'FO - ' + total_fo_status"></small>
                        <small @click="getClStatusListData()" class="cursor-pointer badge badge-pill badge-light-success mr-1" v-html="'CL - ' + total_cl_status"></small>
                        <!-- <small @click="getInStatusListData()" class="cursor-pointer badge badge-pill badge-light-dark mr-1" v-html="'IN - ' + total_in_status"></small>
                        <small @click="getIrStatusListData()" class="cursor-pointer badge badge-pill badge-light text-primary mr-1" v-html="'IR - ' + total_ir_status"></small> -->
                    </div>
                    <div class="col-md-6  text-right">
                        <button class="btn btn-primary waves-effect waves-float waves-light mr-1" v-on:click="gotoImportAgentMultipleStudentPage()">
                            <i data-feather="plus-square"></i>
                            Import Agent student
                        </button>
                        <b-dropdown class="mr-2" text="Download" variant="outline-primary">
                            <b-dropdown-item  download :href="info.download_url">
                                Excel                                            
                            </b-dropdown-item>
                        </b-dropdown>
                        <button type="button" @click="toggle_filter()" class="btn btn-primary waves-effect waves-float waves-light"><i data-feather='filter'></i></button>
                    </div>
                </div>
            </div>

            

                <div class="form-row mt-1 mb-2  pl-2 pr-2"  v-show="flag.show_filter">
                    <div class="col-md-2">
                        <input type="text" v-model="search.agent_code" class="form-control" id="agent_code" placeholder="Banner code">
                    </div>
                    <div class="col-md-2">
                        <input type="text" v-model="search.agent_name" class="form-control" id="agent_name" placeholder="Agency name">
                    </div>
                    <div class="col-md-2">
                        <treeselect v-model="search.country_id" :options="countryList" placeholder="Select Country" id="country_id" autocomplete="off"/>
                    </div>
                    <div class="col-md-2">
                        <input type="text" v-model="search.uni_ref_no" class="form-control" id="uni_ref_no" placeholder="uni ref no">
                    </div>
                    <div class="col-md-2">
                        <input type="text" v-model="search.list_id" class="form-control" id="list_id" placeholder="list id">
                    </div>
                    <div class="col-md-2">
                        <treeselect v-model="search.account_manager_id" :options="accountManagerList" placeholder="Select Account Manager" id="country_id" autocomplete="off"/>
                    </div>
                </div>

                <div class="form-row px-2 mb-2"  v-show="flag.show_filter">
                    <div class="col text-right">
                        <button class="btn btn-outline-danger mr-50" @click="ClearSearchData()"><i data-feather='x'></i> Clear</button>
                        <button class="btn btn-primary" @click="searchData()"><i data-feather='search'></i>Search</button>
                    </div>
                </div>
            
                <div class="row">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <sidebar-form 
                            :show_sidebar="flag.show_list_comment_form"
                            v-on:toggle-sidebar="toggle_modal_show_list_comment_form()"
                            >
                            <div class="card overflow-auto">
                                <div class="card-header">
                                    <h4 class="card-title">Active Log</h4>
                                </div>
                                <div class="card-body">
                                    <ul class="timeline">
                                        <li class="timeline-item">
                                            <span class="timeline-point timeline-point-indicator"></span>
                                            <div class="timeline-event">
                                                <div class="d-flex justify-content-between flex-sm-row flex-column mb-sm-0 mb-1">
                                                    <h6>Submission &amp; Accepted Date</h6>
                                                    <!-- <span class="timeline-event-time">12 min ago</span> -->
                                                </div>
                                                <p>
                                                    <span>5 Oct 2021</span> / <span v-if="activityItem.accepted_date" v-html="dDate(activityItem.accepted_date)"></span>
                                                </p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </sidebar-form>
                    </div>
                </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="px-1">
                                    <span v-tooltip="'Account Manager'">AM</span>
                                </th>
                                <th class="px-1">SL</th>
                                <th>List Ref</th>
                                <th>Business Name &#38; Banner ID</th>
                                <!-- <th>Total Students</th> -->
                                <th class="px-1">Students</th>
                                <!-- <th class="text-center">Auto Verified</th> -->
                                <!-- <th>Dispute</th> -->
                                <th>Projected Comm</th>
                                <!-- <th>Submission &amp; Accepted Date</th> -->
                                <th>Actions</th>
                                <!-- <th>Accepted</th>
                                <th>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="check-all-invitation" v-model="form.send_invitation.checked_all" v-on:change="check_all_invitaion(true)">
                                        <label class="custom-control-label" for="check-all-invitation"></label>
                                    </div>
                                </th>
                                <th width="15%">Action</th> -->
                            </tr>
                        </thead>
                        <tbody v-if="listData.length > 0">
                            <tr v-for="(item, index) in listData" :key="index">
                                <td class="account-manager px-1">
                                    <div v-if="item.agent_company">
                                        <div v-if="item.agent_company.account_manager">
                                            <span></span>
                                        </div>
                                    </div>
                                    <div class="d-flex" v-if="item.agent_company">
                                        <div class="avatar-wrapper align-center"  v-if="item.agent_company.account_manager">
                                            <!-- <img :src="url('static/vuexy/app-assets/images/avatars/default.jpg')" alt="Avatar" height="32" width="32" :title="item.supervisor.user.name"> -->
                                            <!-- <b-avatar variant="warning-outline" :text="avatarText(item.supervisor.user.name)"></b-avatar> -->
                                            <div class="avatar bg-light-primary mr-1">
                                                <small class="avatar-content" v-html="avatarText(item.agent_company.account_manager.given_name + ' ' + item.agent_company.account_manager.family_name)" v-tooltip="item.agent_company.account_manager.given_name + ' ' + item.agent_company.account_manager.family_name"></small>
                                            </div>
                                        </div>
                                        <router-link to="/settings/agent-account-managers" class="d-flex" v-else>
                                            <div class="avatar-wrapper align-center">
                                                <div class="avatar bg-light-warning mr-1">
                                                    <small class="avatar-content">
                                                        <user-plus-icon size="1.5x" class="custom-class"></user-plus-icon>
                                                    </small>
                                                </div>
                                            </div>
                                        </router-link>
                                    </div>
                                </td>
                                <td class="px-1" v-html="index + pagination.slOffset"></td>
                                <td class="list-ref">
                                    <div class="d-flex">
                                        <span class="d-block text-uclan"  v-html="item.list_code" v-on:click="gotoAgentWiseStudentListPage(item)"></span>
                                        <!-- <span class="">12, 8, 1</span> -->
                                        <i v-if="item.total_dispute" @click="gotoDisputeListPage()" class="fa fa-exclamation-triangle mt-25 ml-50 text-warning" v-tooltip="'Dispute Case Exists'"></i>
                                    </div>
                                </td>
                                <td class="business-name-and-banner-id">

                                    <span class="d-block" v-html="item.agent_name"></span>
                                    <span v-html="item.agent_code"></span>

                                    <!-- <div class="d-flex justify-content-left align-items-center"  @click="gotoAgentWiseStudentListPage(item)">
                                        <div class="avatar-wrapper">
                                            <b-avatar variant="primary" :text="avatarText(item.agent_name)"></b-avatar>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <a class="user_name text-truncate">
                                                <span class="font-weight-bold" v-html="item.agent_name"></span>
                                            </a>
                                            <small class="emp_post text-muted">
                                                <span class="badge badge-pill badge-light-warning mr-1" style="font-size: 13px" v-html="item.agent_code"></span>
                                                <span class="badge badge-light-secondary mr-1" style="font-size: 13px" v-html="item.list_code"></span>
                                                <span style="font-size: 13px" title="Submitted date" v-if="item.submission_date"  v-html="dDate(item.submission_date)"></span>
                                            </small>
                                        </div>
                                    </div> -->
                                    
                                </td>

                                <td class="total-students">
                                    <span v-html="item.student_total" class="badge badge-light-secondary"></span>

                                    <div class="d-inline" v-if="item.total_io_approved">
                                        <strong class="ml-50 text-uclan" v-html="'IO - ' + item.total_io_approved"></strong>
                                        <!-- <small class="text-success">IO Approved</small> -->
                                    </div>
                                    <div class="d-inline" v-if="item.total_fo_approved">
                                        <strong class="ml-50 text-info" v-html="'FO - ' + item.total_fo_approved"></strong>
                                    </div>
                                    <div class="d-inline" v-if="item.total_cl_approved">
                                        <strong class="ml-50 text-success" v-html="'CL - ' + item.total_cl_approved"></strong>
                                    </div>
                                    <!-- <div class="d-inline mr-1" v-if="item.total_dispute">
                                        <strong class="mr-25 text-danger" v-html="item.total_dispute"></strong>
                                        <small class="text-danger">Dispute</small>
                                    </div> -->
                                </td>

                                <!-- <td class="text-center auto-verified">
                                    <span v-html="item.verified_students"></span>/<span v-html="item.unverified_students"></span>
                                </td> -->

                                <!-- <td>
                                    <small class="badge badge-light-secondary" v-html="item.student_total"></small><br>
                                    <small class="text-success" v-html="item.student_total_confirmed + ' Confirmed'"></small>, 
                                    <small class="text-info" v-html="item.student_total_partially_paid + ' Partially Paid'"></small>, 
                                    <small class="text-danger" v-html="item.student_total_dispute + ' Dispute'"></small>
                                </td> -->
                                <!-- <td class="text-center dispute">-</td> -->
                                <td class="projected-comm">
                                    &#163; <span v-html="float2(random_number(15000))"></span>
                                </td>
                                <td class="text-center">
                                    <!-- <span>5 Oct 2021</span> / <span v-if="item.accepted_date" v-html="dDate(item.accepted_date)"></span> -->
                                    <!-- <eye-icon v-on:click="showActiviyLog(item)" size="2x" class="custom-class ml-1 text-info"></eye-icon> -->
                                    <i class="fa fa-comments-o mr-50" v-on:click="open_list_request_form(item)"></i>

                                    <list-icon v-on:click="showActiviyLog()"></list-icon>
                                    <div v-on:click="gotoAgentWiseStudentListPageIoTab(item)" class="b-avatar badge badge-light-primary rounded ml-1" style="width: 42px; height: 42px;" v-if="item.io_status == null && item.fo_status == null && item.cl_status == null">
                                        <b class="avatar-content" v-html="'IO'"></b>
                                    </div>
                                    <div v-on:click="gotoAgentWiseStudentListPageFoTab(item)" class="b-avatar badge badge-light-info rounded ml-1" style="width: 42px; height: 42px;" v-if="item.io_status != null && item.fo_status == null && item.cl_status == null">
                                        <b class="avatar-content" v-html="'FO'"></b>
                                    </div>
                                    <div v-on:click="gotoAgentWiseStudentListPageClTab(item)" class="b-avatar badge badge-light-success rounded ml-1" style="width: 42px; height: 42px;" v-if="item.io_status != null && item.fo_status != null && item.cl_status == null">
                                        <b class="avatar-content" v-html="'CL'"></b>
                                    </div>
                                    <div class="b-avatar badge badge-light-dark rounded ml-1" style="width: 42px; height: 42px;" v-if="item.io_status != null && item.fo_status != null && item.cl_status != null">
                                        <b class="avatar-content" v-html="'IN'"></b>
                                    </div>
                                    <div class="b-avatar badge badge-light text-primary rounded ml-1" style="width: 42px; height: 42px;" v-if="item.cl_status != null && item.in_status != null">
                                        <b class="avatar-content" v-html="'IR'"></b>
                                    </div>
                                    <!-- <div class="b-avatar badge badge-light-primary rounded ml-1" style="width: 42px; height: 42px;" v-if="item.io_status != null && item.fo_status != null && item.cl_status != null">
                                        <b class="avatar-content" v-html="'IR'"></b>
                                    </div> -->
                                </td>
                                <!-- <td>
                                    <span class="text-truncate align-middle" v-html="'£ ' + item.student_fees"></span><br>
                                    <small class="emp_post text-muted text-truncate align-middle" v-html="'£ ' + item.student_commission"></small><br>
                                </td>
                                <td>
                                    <span class="text-truncate align-middle" v-if="item.accepted_date">
                                        <img :src="item.accepted_user_image" alt="Avatar" height="25" width="25" style="border-radius:50%; margin-right: 5px">
                                        <span v-if="isValidDate(item.accepted_date)">Invalid Date</span>
                                        <span v-else v-html="dDate(item.accepted_date)"></span>
                                    </span>
                                </td>
                                <td>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" :id="'invitation-checkbox-' + item.id" :value="item.id" v-model="form.send_invitation.agent_ids" v-on:change="check_all_invitaion()">
                                        <label class="custom-control-label" :for="'invitation-checkbox-' + item.id"></label>
                                    </div>
                                </td> -->
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <th colspan="10" class="text-center">
                                    <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                    Found no agent data.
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

        <!-- Compose Email Modal -->

        <student-list-request ref="student_list_request"/>
                    
        <sidebar-form 
            :show_sidebar="flag.show_modal_activity_log"
            v-on:toggle-sidebar="toggle_modal_activity_log()"
            title="Edit Student"
            >
            <div class="mb-1">
                <h5 class="">
                    <span class="align-middle">Activity Log</span>
                </h5>
            </div>
            <div class="flex-grow-1 wait_me_edit_form" >
                <div class="row">
                    <div class="col-md-12">
                        <ul class="timeline agent_agreement_history mt-2">
                            <li class="timeline-item" v-for="(activitylog, actlogIndex) in activityLogs" :key="actlogIndex">
                                <span class="timeline-point timeline-point-indicator"></span>
                                <div class="timeline-event">
                                    <div class="d-flex justify-content-between flex-sm-row flex-column mb-sm-0 mb-1">
                                        <h6 v-html="activitylog.action"></h6>
                                        <span class="timeline-event-time" v-html="dNow(activitylog.created_at)"></span>
                                    </div>
                                    <p>{{ activitylog.subject }} by <b v-if="activitylog.user" v-html="activitylog.user.name"></b></p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </sidebar-form>

    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
import { BPagination, BDropdown, BDropdownItem } from 'bootstrap-vue';
import moment from 'moment'
import SidebarForm from '../../SidebarForm';
import { ListIcon, UserPlusIcon } from 'vue-feather-icons'
import Hashids from 'hashids';
import Treeselect from '@riophae/vue-treeselect';
//import { MessageSquareIcon, SendIcon, CheckSquareIcon } from 'vue-feather-icons'

import StudentListRequest from '../Partials/StudentListRequest.vue';

export default{
    name: 'IntakeWiseAgentList',
    components:{
        MainLayout,
        BPagination, BDropdown, BDropdownItem,
        SidebarForm,
        ListIcon, UserPlusIcon,
        Treeselect,
        //BAvatar,
        //MessageSquareIcon, SendIcon, CheckSquareIcon,
        StudentListRequest,
        
    },
    data:()=>{
        return {
            pagination: {
                currentPage: 1,
                totalRows: 0,
                perPage: 2,
                slOffset: 1
            },
            total_list_data: 0,
            total_io_status: 0,
            total_fo_status: 0,
            total_cl_status: 0,
            activityItem: {},
            activityLogs: [],
            counterList: [],
            countryList: [],
            accountManagerList: [],
            search: {
                agent_code: '',
                agent_name: '',
                country_id: null,
                account_manager_id: null,
                uni_ref_no: '',
                list_id: '',
                io_status: '',
                fo_status: '',
                cl_status: '',
            },
            listData: [],
            flag:{
                show_agent_form: false,
                show_filter: false,
                show_modal_activity_log: false,
                show_list_comment_form: false
            },
            form:{
                send_invitation:{
                    checked_all: false,
                    agent_ids:[]
                },
                list_comment:{
                    visible_type:'user_type_university',
                    message:'',
                    list_id:'',
                    tab_index:0
                }
            },
            info:{
                intake:{
                    name: 'Loading...'
                },
                total_agents:0,
                total_students:0,
                download_url:'#',
            }
        };
    },
    methods:{
        gotoDisputeListPage: function () {
            this.$router.push('/gateway/dispute-list')
        },
        filterIoStatus: function () {
            const data = this.listData.filter(item => item.io_status == null && item.fo_status == null && item.cl_status == null)
            if (data.length) {
                this.listData = data
            }
        },
        filterFoStatus: function () {
            const data = this.listData.filter(item => item.io_status != null && item.fo_status == null && item.cl_status == null)
            if (data.length) {
                this.listData = data
            }
        },
        filterClStatus: function () {
            const data = this.listData.filter(item => item.io_status != null && item.fo_status != null && item.cl_status == null)
            if (data.length) {
                this.listData = data
            }
        },
        ClearSearchData(){

            this.search.agent_code= '';
            this.search.agent_name= '';
            this.search.country_id= null;
            this.search.account_manager_id= null;
            this.search.uni_ref_no= '';
            this.search.list_id= '';
            this.search.io_status= '';
            this.search.fo_status= '';
            this.search.cl_status= '';
            this.getListData();

        },
        toggle_filter : function(){
            this.flag.show_filter=!this.flag.show_filter;
        },
        toggle_modal_show_list_comment_form: function(){
            this.flag.show_list_comment_form = !this.flag.show_list_comment_form;
        },
        toggle_modal_activity_log: function(){
            this.flag.show_modal_activity_log = !this.flag.show_modal_activity_log;
        },
        showActiviyLog: async function () {
            
            this.toggle_modal_activity_log()
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_student_list_activity_log'));
                this.activityLogs = res.data.data

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }

        },
        isValidDate: function (value) {
            if (value) {
               moment(value).isValid();
            } else {
                return null
            }
        },
        gotoAgentWiseStudentListPage: function (item) {
            this.$router.push({ name: 'AgentWiseStudentList', params: { 
                id: this.hash_id(item.list_id),
                intake_id: this.$route.params.id ,
                // active_tab: 'one',
            }})
        },
        gotoAgentWiseStudentListPageIoTab: function (item) {
            this.$router.push({ name: 'AgentWiseStudentList', params: { 
                id: this.hash_id(item.list_id),
                intake_id: this.$route.params.id ,
                active_tab: 'one',
            }})
        },
        gotoAgentWiseStudentListPageFoTab: function (item) {
            this.$router.push({ name: 'AgentWiseStudentList', params: { 
                id: this.hash_id(item.list_id),
                intake_id: this.$route.params.id ,
                active_tab: 'two',
            }})
        },
        gotoAgentWiseStudentListPageClTab: function (item) {
            this.$router.push({ name: 'AgentWiseStudentList', params: { 
                id: this.hash_id(item.list_id),
                intake_id: this.$route.params.id ,
                active_tab: 'three',
            }})
        },
        gotoImportAgentMultipleStudentPage: function () {
            this.$router.push({ name: 'AddAgentMultipleStudent', params: { intake_id: this.$route.params.id } })
        },
        async searchData () {
            this.getListData();
        },
        check_all_invitaion: function(check_all=false){
            this.$swal.fire({
                title: 'Are you sure?',
                text: "Do you want to accept this list from International Education Counseling Center?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // reverseButtons: true,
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
                        var invitation_from=ref.form.send_invitation;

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
        getListData: async function(){

            var ref=this;
            var jq=ref.jq();

            var intake_id = null;

            if (!ref.$route.params.id) {
               this.$router.push({ name: 'AllApplication' })
            } else {
                intake_id = this.hash_id(this.$route.params.id, false)[0]
                if (!intake_id) {
                    this.$router.push({ name: 'AllApplication' })
                }else{

                    try{

                        var server_res=await jq.get(ref.url('api/v1/university/ajax/get_uni_intake_info'), {
                            intake_id: intake_id
                        });

                        ref.info.intake=server_res.data.intake;
                        ref.info.total_agents=server_res.data.total_agents;
                        ref.info.total_students=server_res.data.total_students;
                        this.gen_download_url();
                    }catch(err){
                        ref.alert(ref.err_msg(err), 'error');
                    }

                    try{

                        var counter_res = await jq.get(ref.url('api/v1/university/ajax/intake_wise_agent_student_list_count'), {
                            intake_id: intake_id
                        });
                        console.log('counter_res', counter_res)

                        ref.total_list_data = counter_res.data.total_list_data
                        ref.total_io_status = counter_res.data.total_io_status
                        ref.total_fo_status = counter_res.data.total_fo_status
                        ref.total_cl_status = counter_res.data.total_cl_status

                        this.gen_download_url();
                    }catch(err){
                        ref.alert(ref.err_msg(err), 'error');
                    }

                }
            }

            try {
                const params = Object.assign({}, this.search, { page: this.pagination.currentPage, per_page: this.pagination.perPage, intake_id: intake_id })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/gateway_intake_wise_agent_list'), params);
                this.listData = res.data
                this.paginationData(res)
                // console.log('listData', this.listData)
                this.gen_download_url();
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        getIoStatusListData: async function(){

            var ref=this;
            var jq=ref.jq();
            var intake_id = this.hash_id(this.$route.params.id, false)[0]

            try {
                const params = Object.assign({}, this.search, 
                { 
                    page: this.pagination.currentPage, 
                    per_page: this.pagination.perPage, 
                    intake_id: intake_id,
                    io_status: 'data',
                })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/gateway_intake_wise_agent_list'), params);
                this.listData = res.data
                this.paginationData(res)
                this.gen_download_url();
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        getFoStatusListData: async function(){

            var ref=this;
            var jq=ref.jq();
            var intake_id = this.hash_id(this.$route.params.id, false)[0]

            try {
                const params = Object.assign({}, this.search, 
                { 
                    page: this.pagination.currentPage, 
                    per_page: this.pagination.perPage, 
                    intake_id: intake_id,
                    fo_status: 'data',
                })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/gateway_intake_wise_agent_list'), params);
                this.listData = res.data
                this.paginationData(res)
                this.gen_download_url();
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        getClStatusListData: async function(){

            var ref=this;
            var jq=ref.jq();
            var intake_id = this.hash_id(this.$route.params.id, false)[0]

            try {
                const params = Object.assign({}, this.search, 
                { 
                    page: this.pagination.currentPage, 
                    per_page: this.pagination.perPage, 
                    intake_id: intake_id,
                    cl_status: 'data',
                })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/gateway_intake_wise_agent_list'), params);
                this.listData = res.data
                this.paginationData(res)
                this.gen_download_url();
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        getInStatusListData: async function(){

            var ref=this;
            var jq=ref.jq();
            var intake_id = this.hash_id(this.$route.params.id, false)[0]

            try {
                const params = Object.assign({}, this.search, 
                { 
                    page: this.pagination.currentPage, 
                    per_page: this.pagination.perPage, 
                    intake_id: intake_id,
                    in_status: 'data',
                })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/gateway_intake_wise_agent_list'), params);
                this.listData = res.data
                this.paginationData(res)
                this.gen_download_url();
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        uni_course_level_email: async function(){

            this.$refs.invitation_confirmation.hide();

            var ref=this;
            var jq=this.jq();
            var url=ref.url('api/v1/university/ajax/uni_course_level_emails');

            try{

                ref.wait_me('.wait_me_list_data');
                var res=await jq.post(url, ref.form.uni_course_level);

                ref.form.uni_course_level.checked_all=false;
                ref.form.uni_course_level.agent_ids=[];
                ref.alert(res.msg);

            }catch(err){
                ref.alert(ref.err_msg(err), 'error')
            }finally{
                ref.wait_me('.wait_me_list_data', 'hide');
            }

        },
        gen_download_url: function () {
            var ref=this;
            var hash_ids  = new Hashids('sams_pay_export_hash_salt', 30);
            var institute_id = ref.store_auth_user.institute_id;
            ref.info.download_url = ref.url('download/intake_wise_agent_list/'+hash_ids.encode(ref.info.intake.id, institute_id));

        },
        is_intake_within_deadline: function(){

            var intake=this.info.intake;
            var today=moment();

            if(intake.start_date && intake.end_date){

                var start_date=moment(intake.start_date);
                var end_date=moment(intake.end_date);

                if(today.isBefore(end_date) && today.isAfter(start_date)){
                    return true;
                }else return false;

            }else return true;

        },
        is_intake_before_start_date: function(){

            var intake=this.info.intake;
            var today=moment();

            if(intake.start_date){

                var start_date=moment(intake.start_date);

                if(today.isBefore(start_date)){
                    return true;
                }else return false;

            }else return false;

        },
        is_intake_after_end_date: function(){

            var intake=this.info.intake;
            var today=moment();

            if(intake.end_date){

                var end_date=moment(intake.end_date);

                if(today.isAfter(end_date)){
                    return true;
                }else return false;

            }else return false;

        },
        open_list_request_form: function(agent_student_list){

            this.$refs.student_list_request.open_list_request_form(agent_student_list);

        },
        getAccountManagerList: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_agent_account_managers'));
                this.accountManagerList = res.data.managers.map(item => {
                    return {
                        id: item.id,
                        label: item.family_name + item.given_name
                    }
                })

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
        store_auth_user:function(){
            return this.cn(this.$store.state, 'site.auth_user', null);
        },
        getIOTotal: function () {
            const data = this.listData.filter(item => item.io_status == null && item.fo_status == null && item.cl_status == null)
            return data.length
        },
        getFOTotal: function () {
            const data = this.listData.filter(item => item.io_status != null && item.fo_status == null && item.cl_status == null)
            return data.length
        },
        getCLTotal: function () {
            const data = this.listData.filter(item => item.io_status != null && item.fo_status != null && item.cl_status == null)
            return data.length
        }
    },
    created: async function(){
        this.setup_urls();
        this.gen_download_url();
        const countries = await this.countries()
        this.countryList = countries.map(item => {
            return {
                id: item.id,
                label: item.name
            }
        })
        this.getAccountManagerList()
    },
    mounted: function(){
        feather.replace();
        this.getListData();
    }
}
</script>

<style scoped>
.form-label{
    font-size: 14px;
    font-weight: 500;
}
</style>
