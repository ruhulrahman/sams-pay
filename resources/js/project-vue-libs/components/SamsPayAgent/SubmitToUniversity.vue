<template>
<section class="submit-to-student">
    <main-layout>
        <div class="row" v-if="visible">
            <div class="col-md-12">
                 <b-alert show variant="primary" >
                    <div class="alert-body">
                        <x-icon size="1.5x" class="pull-right close_button text-danger" @click="visible = !visible"></x-icon>
                        <span>Here you can see your existing students data and add them accordingly to the respective intake list. You should submit the list within the submission timeline shared by the university through email. Once the list is submitted to the university, you cannot edit, modify your list of student data. Once your list is confirmed, you’ll be notified and find your accepted list in the system.</span>
                    </div>
                </b-alert>
            </div>
        </div>

        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <!-- <h2 class="content-header-title float-left mb-0">Submit List</h2> -->
                        <h5 class="content-header-title float-left mb-0" style="margin-top: 5px">All Lists by Intake</h5>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><router-link to="/">Home</router-link></li>
                                <li class="breadcrumb-item active">Intake Lists</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>University Intake List</h3>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="75px"><span class="ml-1">#</span></th>
                                <th>Intake</th>
                                <th class="text-center">List Code</th>
                                <th class="text-center">Student</th>
                                <th class="text-center">Dispute</th>
                                <th class="text-center">Confirmed</th>
                                <!-- <th class="text-center">Submitted</th>
                                <th class="text-center">Verified</th>
                                <th class="text-center">Unverified</th> -->
                                <!-- <th>Tution Fees</th>
                                <th>Commission</th> -->
                                <th class="text-center">Submission Deadline</th>
                                <th class="text-center">Projected Commission</th>
                                <th class="text-center">University Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody v-if="list.intakes.length > 0">
                            <tr v-for="(item, index) in list.intakes" :key="index">
                                <td><span class="ml-1" v-html="index + pagination.slOffset"></span></td>
                                <td>
                                    <span  @click="gotoIntakeWiseStudentListPage(item)" class="badge badge-pill badge-light-primary" v-html="item.intake_name"></span>
                                </td>
                                <td class="text-center">
                                    <span v-if="item.student_submitted_at" class="badge badge-pill badge-light-success" v-html="item.student_list_code"></span>
                                    <span v-else>-</span>
                                </td>
                                <td class="text-center" v-html="item.student"></td>
                                <td class="text-center">-</td>
                                <td class="text-center">
                                    <span v-if="item.as_confirm_count && item.student_submitted_at" @click="gotoConfirmStudentListPage(item)" class="badge badge-pill badge-light-primary" v-html="item.as_confirm_count">
                                    </span>
                                    <span v-else>-</span>                                   
                                </td>
                                <!-- <td class="text-center" v-html="item.submitted_students"></td>
                                <td class="text-center" v-html="item.verified_students"></td>
                                <td class="text-center" v-html="item.unverified_students"></td> -->
                                <!-- <td v-html="item.tuition_fees"></td>
                                <td v-html="item.commission"></td> -->
                                <td class="text-center">
                                    <span v-html="dDate(item.start)"></span><br>
                                    <span v-html="dDate(item.deadline)"></span>
                                </td>
                                <td class="text-center">-</td>
                                <td class="text-center">-</td>
                                <td class="text-center">
                                    <message-square-icon v-if="item.student_submitted_at" style="margin-right: 5px;"  v-on:click="open_list_comment_form(item.student_list_id)"></message-square-icon>
                                    <i v-show="item.list_req_exists" class="fa fa-comments-o" aria-hidden="true"></i>
                                </td>
                                <!-- <td><span class="badge badge-pill badge-light-success" :style="'color: ' + item.status_colour + '!important; background: ' + item.bg_colour_code + '!important;'" v-html="item.status"></span></td> -->
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <th colspan="10" class="text-center">
                                    <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                    Found no intake data.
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
                        >
                    </b-pagination>
                </div>
            </div>
        </div>

        <sidebar-form 
            id="comment_sidebar"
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
                    </b-tabs>
                </div>
            </div>

        </sidebar-form>
    </main-layout>
</section>
</template>

<script>
import MainLayout from './MainLayout.vue';
import { BPagination, BAlert, BTabs, BTab } from 'bootstrap-vue';
import { XIcon, MessageSquareIcon, HomeIcon, UserIcon } from 'vue-feather-icons';
import SidebarForm from '../SidebarForm';

export default {
    name: 'SubmitToUniversity',
    components:{
        MainLayout,
        BPagination,
        BAlert,
        BTabs, BTab,
        XIcon, MessageSquareIcon, HomeIcon, UserIcon,
        SidebarForm
    },
    data:()=>{
        return {
            visible: true,
            list: {
                intakes:[]
            },
            pagination: {
                currentPage: 1,
                totalRows: 0,
                perPage: 2,
                slOffset: 1
            },
            flag:{
                show_list_comment_form: false
            },
            form:{
                list_comment:{
                    visible_type:'user_type_agent',
                    message:'',
                    list_id:'',
                    tab_index:0
                }
            },
        }
    },
    methods:{
        init_data: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/pre_uni_submit_intakes');

            try{

                ref.wait_me('.submit-to-student');
                var res= await jq.get(url);
                // console.log(res);
                ref.list.intakes=res.data;

            }catch(err){

                ref.alert(ref.err_msg(err), 'error');

            }

        },
        gotoIntakeWiseStudentListPage: function (item) {
            this.$router.push({ name: 'StudentListByIntake', params: { id: this.hash_id(item.id) } })
        },
        gotoConfirmStudentListPage: function (item) {
            if (item.as_confirm_count > 0) {
                this.$router.push({ name: 'ConfirmStudentList', params: { list_id: this.hash_id(item.asl_completed_list_id), intake_id: this.hash_id(item.id) } })
            }
        },
        toggle_list_comment_form: async function(){

            var ref=this;
            var form=ref.form.list_comment;
            ref.flag.show_list_comment_form=!ref.flag.show_list_comment_form;

            if(!ref.flag.show_list_comment_form){
                form.visible_type='user_type_agent';
                form.message='';
                form.list_id='';
                form.tab_index=0;
            }else{
                ref.get_student_list_comments();
            }

        },
        open_list_comment_form: function(student_list_id){

            var ref=this;
            var form=ref.form.list_comment;
            form.list_id=student_list_id;
            this.toggle_list_comment_form();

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

            var url=ref.url('api/v1/agent/ajax/get_student_list_comments');

            try{
                ref.list.student_list_comments = [];
                ref.wait_me('.comment-history');
                var res=await jq.get(url, qstr);
                ref.list.student_list_comments = res.data.student_list_comments; 
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.comment-history', 'hide');
            }

        },
        save_list_comment: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/save_student_list_comment');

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
    },
    created: function(){
        this.setup_urls();
        this.init_data();
    }
}
</script>
