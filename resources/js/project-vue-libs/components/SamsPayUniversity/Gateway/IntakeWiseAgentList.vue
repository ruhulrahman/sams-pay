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
                                <li class="breadcrumb-item active"><router-link to="/gateway/all-application">All Applications</router-link></li>
                                <li class="breadcrumb-item active"><router-link :to="`/gateway/intake-wise-agent-list/${$route.params.id}`">{{ info.intake.name }}</router-link></li>
                                <li class="breadcrumb-item active">Intake wise Agents</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="is_intake_within_deadline()" class="card wait_me_list_data">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <p>
                            <strong>
                                <span v-html="info.intake.name" class="h3"></span>
                                <!-- (<span v-html="info.total_agents"></span>/<span v-html="info.total_students"></span>) -->
                            </strong>

                            <span v-if="cn(info, 'total_agents', null)" v-html="info.total_agents" class="badge badge-pill badge-light-primary"></span>
                        </p>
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
                    <div class="col-md-4">
                        <input type="text" v-model="search.agent_code" class="form-control" id="agent_code" placeholder="Banner code">
                    </div>
                    <div class="col-md-4">
                        <input type="text" v-model="search.agent_name" class="form-control" id="agent_name" placeholder="Agency name">
                    </div>
                    <div class="col-md-4">
                        <div class="form-row">
                            <div class="col">
                                <button class="btn btn-outline-danger btn-block" @click="ClearSearchData()"><i data-feather='x'></i> Clear</button>
                            </div>                            
                            <div class="col">
                                <button class="btn btn-primary btn-block" @click="searchData()"><i data-feather='search'></i> Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            
                <div class="row">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <sidebar-form 
                            :show_sidebar="flag.show_modal_activity_log"
                            v-on:toggle-sidebar="toggle_modal_activity_log()"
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
                                <th><span v-tooltip="'Account Manager'">AM</span></th>
                                <th>SL</th>
                                <th>List Ref</th>
                                <th>Business Name &#38; Banner ID</th>
                                <th>Total Students</th>
                                <th class="text-center">Auto Verified</th>
                                <th>Dispute</th>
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
                                <td class="account-manager">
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
                                <td v-html="index + pagination.slOffset"></td>
                                <td class="list-ref">
                                    <span class="d-block text-uclan"  v-html="item.list_code" v-on:click="gotoAgentWiseStudentListPage(item)"></span>
                                    <!-- <span class="">12, 8, 1</span> -->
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

                                <td class="text-center total-students" v-html="item.student_total"></td>

                                <td class="text-center auto-verified">
                                    <span v-html="item.verified_students"></span>/<span v-html="item.unverified_students"></span>
                                </td>

                                <!-- <td>
                                    <small class="badge badge-light-secondary" v-html="item.student_total"></small><br>
                                    <small class="text-success" v-html="item.student_total_confirmed + ' Confirmed'"></small>, 
                                    <small class="text-info" v-html="item.student_total_partially_paid + ' Partially Paid'"></small>, 
                                    <small class="text-danger" v-html="item.student_total_dispute + ' Dispute'"></small>
                                </td> -->
                                <td class="text-center dispute">-</td>
                                <td class="projected-comm">
                                    &#163;<span v-html="random_number(15000)"></span>
                                </td>
                                <td class="text-center">
                                    <!-- <span>5 Oct 2021</span> / <span v-if="item.accepted_date" v-html="dDate(item.accepted_date)"></span> -->
                                    <!-- <eye-icon v-on:click="showActiviyLog(item)" size="2x" class="custom-class ml-1 text-info"></eye-icon> -->
                                    <message-square-icon style="margin-right: 5px;"  v-on:click="open_list_comment_form(item)"></message-square-icon>

                                    <list-icon v-on:click="showActiviyLog()"></list-icon>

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

        <div v-else class="card wait_me_list_data">
            <div class="card-body p-0">
                <div class="alert alert-warning text-center m-1 p-1" role="alert">
                    Agents will be able to submit students from <span v-html="dDate(info.intake.start_date)"></span>.
                </div>
            </div>
        </div>

        <!-- Compose Email Modal -->

        <sidebar-form 
            :show_sidebar="flag.show_list_comment_form"
            v-on:toggle-sidebar="toggle_list_comment_form()"
        >
            <div class="mb-1">
                <h5>
                    <span class="align-middle">Add a Message</span>
                </h5>
            </div>

            <div class="row">
                <div class="col">
                    <b-tabs v-model="form.list_comment.tab_index" v-on:activate-tab="list_comment_active_tab">
                        <b-tab>
                            <template #title>
                                <home-icon></home-icon>
                                University
                            </template>
                                <div class="row">
                                    <div class="col form-group">
                                        <textarea class="form-control" rows="2" placeholder="Enter your message" v-model="form.list_comment.message"></textarea>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col form-group">
                                        <button class="btn btn-primary btn-sm waves-effect waves-float waves-light" v-on:click="save_list_comment()">
                                            Save
                                        </button>
                                    </div>
                                </div>

                                <div class="comment-history">
                                    <div class="row">
                                        <div class="col">
                                            <strong>Comment History</strong>
                                        </div>
                                    </div>
                                <div class="row mt-1">
                                    <div class="col">
                                        <ul class="timeline ml-25">
                                            <li class="timeline-item" v-for="row in list.student_list_comments" :key="row.id">
                                                <span class="timeline-point timeline-point-indicator"></span>
                                                <div class="timeline-event">
                                                    <div class="d-flex justify-content-between flex-sm-row flex-column mb-sm-0 mb-1">
                                                        <p v-html="row.message"></p>
                                                        <span class="timeline-event-time mr-1" v-html="row.created_at"></span>
                                                    </div>


                                                    <div class="media align-items-center">
                                                    <!-- <div class="avatar mr-50">
                                                        <img src="app-assets/images/portrait/small/avatar-s-9.jpg" width="38" height="38">
                                                    </div> -->

                                                    <div class="avatar-wrapper"><div class="avatar  bg-light-info  mr-1"><span class="avatar-content" v-html="avatarText(row.added_by.name)">MA</span></div>
                                                    </div>
                                                    
                                                    <div class="media-body">
                                                        <small class="mb-0" v-html="row.added_by.name"></small>
                                                        <!-- <p class="mb-0">CEO of Infibeam</p> -->
                                                    </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                </div>
                        </b-tab>
                        <b-tab>
                            <template #title>
                                <user-icon></user-icon>
                                Agent
                            </template>
                                <div class="row">
                                    <div class="col form-group">
                                        <textarea class="form-control" rows="2" placeholder="Enter your message" v-model="form.list_comment.message"></textarea>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col form-group">
                                        <button class="btn btn-primary btn-sm waves-effect waves-float waves-light" v-on:click="save_list_comment()">
                                            Save
                                        </button>
                                    </div>
                                </div>
                                <div class="comment-history">
                                    <div class="row">
                                        <div class="col">
                                            <strong>Comment History</strong>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col">
                                            <ul class="timeline ml-25">
                                                <li class="timeline-item" v-for="row in list.student_list_comments" :key="row.id">
                                                    <span class="timeline-point timeline-point-indicator"></span>
                                                    <div class="timeline-event">
                                                        <div class="d-flex justify-content-between flex-sm-row flex-column mb-sm-0 mb-1">
                                                            <p v-html="row.message"></p>
                                                            <span class="timeline-event-time mr-1" v-html="row.created_at"></span>
                                                        </div>


                                                        <div class="media align-items-center">
                                                        <!-- <div class="avatar mr-50">
                                                            <img src="app-assets/images/portrait/small/avatar-s-9.jpg" width="38" height="38">
                                                        </div> -->

                                                        <div class="avatar-wrapper"><div class="avatar  bg-light-info  mr-1"><span class="avatar-content" v-html="avatarText(row.added_by.name)">MA</span></div>
                                                        </div>
                                                        
                                                        <div class="media-body">
                                                            <small class="mb-0" v-html="row.added_by.name"></small>
                                                            <!-- <p class="mb-0">CEO of Infibeam</p> -->
                                                        </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    </div>
                        </b-tab>
                    </b-tabs>
                </div>
            </div>

        </sidebar-form>

    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
import { BPagination, BDropdown, BDropdownItem, BTabs, BTab } from 'bootstrap-vue'
import moment from 'moment'
import SidebarForm from '../../SidebarForm';
import { ListIcon, MessageSquareIcon, HomeIcon, UserIcon  } from 'vue-feather-icons'
import Hashids from 'hashids';
//import { MessageSquareIcon, SendIcon, CheckSquareIcon } from 'vue-feather-icons'

export default{
    name: 'IntakeWiseAgentList',
    components:{
        MainLayout,
        BPagination, BDropdown, BDropdownItem, BTabs, BTab,
        SidebarForm,
        ListIcon, HomeIcon, UserIcon,
        MessageSquareIcon,
        //BAvatar,
        //MessageSquareIcon, SendIcon, CheckSquareIcon,
    },
    data:()=>{
        return {
            pagination: {
                currentPage: 1,
                totalRows: 0,
                perPage: 2,
                slOffset: 1
            },
            activityItem: {},
            search: {
                agent_code: '',
                agent_name: ''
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
            },
            list:{
                //user_types:[],
                student_list_comments:[]
            }
        };
    },
    methods:{
        /* init_data: async function(){
            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/university/ajax/intake_agent_list_init_data');

            try{
                var res=await jq.get(url);
                ref.list.user_types=res.data.user_types;
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }
        }, */
        ClearSearchData () {
            this.search.agent_code = ''
        },
        toggle_filter : function(){
            this.flag.show_filter=!this.flag.show_filter;
        },
        toggle_modal_activity_log: function(){
            this.flag.show_modal_activity_log = !this.flag.show_modal_activity_log;
        },
        showActiviyLog: function (item) {
            this.activityItem = item
            this.flag.show_modal_activity_log = !this.flag.show_modal_activity_log;
        },
        isValidDate: function (value) {
            if (value) {
               moment(value).isValid();
            } else {
                return null
            }
        },
        gotoAgentWiseStudentListPage: function (item) {
            this.$router.push({ name: 'AgentWiseStudentList', params: { id: this.hash_id(item.list_id), intake_id: this.$route.params.id } })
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
        toggle_list_comment_form: async function(){

            var ref=this;
            var form=ref.form.list_comment;
            ref.flag.show_list_comment_form=!ref.flag.show_list_comment_form;

            if(!ref.flag.show_list_comment_form){
                form.visible_type='user_type_university';
                form.message='';
                form.list_id='';
                form.tab_index=0;
            }else{
                ref.get_student_list_comments();
            }

        },
        open_list_comment_form: function(agent_student_list){

            var ref=this;
            var form=ref.form.list_comment;
            form.list_id=agent_student_list.id;
            this.toggle_list_comment_form();

        },
        save_list_comment: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/university/ajax/save_student_list_comment');

            try{
                ref.wait_me('.sidebar-form');
                var res=await jq.post(url, ref.form.list_comment);
                //ref.toggle_list_comment_form();
                ref.form.list_comment.message='';
                ref.alert(res.msg);
                ref.get_student_list_comments();
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.sidebar-form', 'hide');
            }

        },
        list_comment_active_tab: async function(index){

            var ref=this;
            var form=ref.form.list_comment;

            if(index===0){ //Selected university visible type
                form.visible_type="user_type_university";
            }else if(index===1){ //Selected agent visible type
                form.visible_type="user_type_agent";
            }

            ref.get_student_list_comments();

        },
        get_student_list_comments: async function(){

            var ref=this;
            var jq=ref.jq();
            var form=ref.form.list_comment;

            var qstr={
                list_id: form.list_id,
                visible_type: form.visible_type
            }

            var url=ref.url('api/v1/university/ajax/get_student_list_comments');

            try{
                ref.list.student_list_comments=[];
                ref.wait_me('.comment-history');
                var res=await jq.get(url, qstr);
                ref.list.student_list_comments=res.data.student_list_comments; 
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.comment-history', 'hide');
            }

        }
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
        }
    },
    created: function(){
        this.setup_urls();
        this.gen_download_url();
    },
    mounted: function(){
        feather.replace();
        this.getListData();
        //this.init_data();
    }
}
</script>

<style scoped>
.form-label{
    font-size: 14px;
    font-weight: 500;
}
</style>
