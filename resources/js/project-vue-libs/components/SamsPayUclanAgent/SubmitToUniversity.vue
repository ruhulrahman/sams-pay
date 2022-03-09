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
                                <th class="text-center">List Ref</th>
                                <th class="text-center">Student</th>
                                <th class="text-center">Dispute</th>
                                <th class="text-center">Confirmed</th>
                                <!-- <th class="text-center">Submitted</th>
                                <th class="text-center">Verified</th>
                                <th class="text-center">Unverified</th> -->
                                <!-- <th>Tution Fees</th>
                                <th>Commission</th> -->
                                <th class="text-center">Submission Timeline</th>
                                <!-- <th class="text-center">Projected Commission</th> -->
                                <th class="text-center">University Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody v-if="list.intakes && list.intakes.length > 0">
                            <tr v-for="(item, index) in list.intakes" :key="index">
                                <td><span class="ml-1" v-html="index + pagination.slOffset"></span></td>
                                <td>
                                    <span  @click="gotoIntakeWiseStudentListPage(item)" class="badge badge-pill badge-light-primary" v-html="item.intake_name"></span>
                                </td>
                                <td class="text-center">
                                    <span v-if="item.student_submitted_at" class="badge badge-pill badge-light-success" v-html="item.student_list_code"></span>
                                    <span v-else>-</span>
                                </td>
                                <td class="text-center">
                                    <span  @click="gotoIntakeWiseStudentListPage(item)" class="badge badge-pill badge-light-primary" v-html="item.student"></span>
                                </td>
                                <td class="text-center">
                                    <span v-if="item.dispute_count" @click="gotoDisputeStudentListPage(item)" class="badge badge-pill badge-light-primary" v-html="item.dispute_count">
                                    </span>
                                    <span v-else>-</span>  
                                </td>
                                <td class="text-center">
                                    <span v-if="item.as_confirm_count" @click="gotoConfirmStudentListPage(item)" class="badge badge-pill badge-light-primary" v-html="item.as_confirm_count">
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
                                <!-- <td class="text-center">-</td> -->
                                <td class="text-center">
                                    <div v-if="item.as_list">
                                        <div v-tooltip="'Working on International Office'" class="b-avatar badge badge-light-dark rounded ml-1" style="width: 42px; height: 42px;" v-if="item.as_list.io_status == null && item.as_list.fo_status == null && item.as_list.cl_status == null">
                                            <b class="avatar-content" v-html="'IO'"></b>
                                        </div>
                                        <div v-tooltip="'Working on Finance Office'" class="b-avatar badge badge-light-warning rounded ml-1" style="width: 42px; height: 42px;" v-if="item.as_list.io_status != null && item.as_list.fo_status == null && item.as_list.cl_status == null">
                                            <b class="avatar-content" v-html="'FO'"></b>
                                        </div>
                                        <div v-tooltip="'Preparing Confirmed List'" class="b-avatar badge badge-light-success rounded ml-1" style="width: 42px; height: 42px;" v-if="item.as_list.io_status != null && item.as_list.fo_status != null && item.as_list.cl_status == null">
                                            <b class="avatar-content" v-html="'CL'"></b>
                                        </div>
                                        <div v-tooltip="'Waiting for Invoice from Agent'" class="b-avatar badge badge-light-success rounded ml-1" style="width: 42px; height: 42px;" v-if="item.as_list.io_status != null && item.as_list.fo_status != null && item.as_list.cl_status != null">
                                            <b class="avatar-content" v-html="'WI'"></b>
                                        </div>
                                        <div v-tooltip="'Invoiced Received from Agent'" class="b-avatar badge badge-light-danger rounded ml-1" style="width: 42px; height: 42px;" v-if="item.as_list.fo_status != null && item.as_list.cl_status != null && item.as_list.in_status != null">
                                            <b class="avatar-content" v-html="'IR'"></b>
                                        </div>
                                        <div v-tooltip="'Invoice Paid'" class="b-avatar badge badge-light-blue rounded ml-1" style="width: 42px; height: 42px;" v-if="item.as_list.fo_status != null && item.as_list.cl_status != null && item.as_list.in_status != null && item.as_list.ir_status != null">
                                            <b class="avatar-content" v-html="'IP'"></b>
                                        </div>
                                        <!-- <small v-if="item.as_list.io_status == null && item.as_list.fo_status == null && item.as_list.cl_status == null" v-html="'International Office '" class="text-light-dark"></small> -->
                                        <!-- <small v-if="item.as_list.io_status != null && item.as_list.fo_status == null && item.as_list.cl_status == null" v-html="'Finance Office '" class="text-dark"></small> -->
                                        <!-- <small v-if="item.as_list.io_status != null && item.as_list.fo_status != null && item.as_list.cl_status == null" v-html="'Confirmed List '" class="text-warning"></small> -->
                                        <!-- <small v-if="item.as_list.io_status != null && item.as_list.fo_status != null && item.as_list.cl_status != null" v-html="'Confirmed List Sent '" class="text-success"></small> -->
                                        <!-- <small v-if="item.as_list.io_status != null && item.as_list.fo_status != null && item.as_list.cl_status != null && item.as_list.in_status == null" v-html="'Waiting for Invoice '" class="text-warning"></small> -->
                                        <!-- <small v-if="item.as_list.io_status != null && item.as_list.fo_status != null && item.as_list.cl_status != null && item.as_list.in_status !=null && item.as_list.ir_status == null" v-html="'Invoice Received '" class="text-uclan"></small> -->
                                        <!-- <small v-if="item.as_list.fo_status == null" v-html="'University Processing '" class="text-uclan"></small> -->
                                        <!-- <small v-if="item.as_list.pd_status != null" v-html="'Payment Disbursed'" class="text-success"></small> -->
                                    </div>
                                </td>
                                <td class="text-center">
                                    
                                    <!-- <i v-show="item.list_req_exists" v-tooltip="'Communicate with university'" class="fa fa-comment-o" aria-hidden="true" v-on:click="open_list_requests(item.as_list)"></i> -->
                                    <!-- <i v-tooltip="'Communicate with university'" class="fa fa-comment-o" aria-hidden="true" v-on:click="open_list_requests(item.as_list)"></i> -->
                                    <div v-if="item.as_list_exists" @click="open_list_requests(item.as_list)" class="position-relative d-inline-block">
                                        <i class="fa fa-comment-o" v-tooltip="'Communicate with university'"></i>
                                        <span v-if="item.as_list_req_count" class="badge badge-pill badge-light-success badge-up text-success" v-html="item.as_list_req_count"></span>
                                    </div>

                                </td>
                                <!-- <td><span class="badge badge-pill badge-light-success" :style="'color: ' + item.status_colour + '!important; background: ' + item.bg_colour_code + '!important;'" v-html="item.status"></span></td> -->
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <th colspan="10" class="text-center">
                                    <span v-if="list.intakes === null" >Processing...</span>
                                    <span v-else >
                                        <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                        Found no intake data.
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
                        >
                    </b-pagination>
                </div>
            </div>
        </div>

        <student-list-request ref="student_list_request"/>

    </main-layout>
</section>
</template>

<script>
import MainLayout from './MainLayout.vue';
import { BPagination, BAlert } from 'bootstrap-vue';
import { XIcon } from 'vue-feather-icons';
import StudentListRequest from './Partials/StudentListRequest';

export default {
    name: 'SubmitToUniversity',
    metaInfo: {
        titleTemplate: 'UCLan | Intake Lists'
    },
    components:{
        MainLayout,
        BPagination,
        BAlert,
        XIcon,
        StudentListRequest
    },
    data:()=>{
        return {
            visible: true,
            list: {
                intakes: null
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
            // this.$router.push({ name: 'StudentListByIntake', params: { id: this.hash_id(item.id) } })
            // this.$router.push({ name: 'IntakeWiseStudentList', params: { list_id: this.hash_id(item.asl_completed_list_id), intake_id: this.hash_id(item.id) } })
            if (item.student_list_id) {
                this.$router.push({ name: 'IntakeWiseStudentList', params: { list_id: this.hash_id(item.student_list_id), intake_id: this.hash_id(item.id) } })
            } else {
                this.$router.push({ name: 'StudentListByIntake', params: { id: this.hash_id(item.id) } })
            }
        },
        gotoConfirmStudentListPage: function (item) {
            if (item.as_confirm_count > 0) {
                // this.$router.push({ name: 'ConfirmedStudentList', params: { list_id: this.hash_id(item.student_list_id), intake_id: this.hash_id(item.id) } })
                this.$router.push({ name: 'IntakeWiseStudentList', params: { 
                    list_id: this.hash_id(item.student_list_id),
                    intake_id: this.hash_id(item.id),
                    active_tab: 'two',
                }})
            }
        },
        gotoDisputeStudentListPage: function (item) {
            if (item.as_confirm_count > 0) {
                // this.$router.push({ name: 'ConfirmedStudentList', params: { list_id: this.hash_id(item.student_list_id), intake_id: this.hash_id(item.id) } })
                this.$router.push({ name: 'IntakeWiseStudentList', params: { 
                    list_id: this.hash_id(item.student_list_id),
                    intake_id: this.hash_id(item.id),
                    active_tab: 'three',
                }})
            }
        },
        gotoStudentListPage: function (item) {
            if (item.as_confirm_count > 0) {
                // this.$router.push({ name: 'ConfirmedStudentList', params: { list_id: this.hash_id(item.student_list_id), intake_id: this.hash_id(item.id) } })
                this.$router.push({ name: 'IntakeWiseStudentList', params: { 
                    list_id: this.hash_id(item.student_list_id),
                    intake_id: this.hash_id(item.id),
                    active_tab: 'zero',
                }})
            }
        },
        open_list_requests: function(as_list){
            this.$refs.student_list_request.open_list_request_form(as_list);
        }
    },
    created: function(){
        this.setup_urls();
        this.init_data();
    }
}
</script>
