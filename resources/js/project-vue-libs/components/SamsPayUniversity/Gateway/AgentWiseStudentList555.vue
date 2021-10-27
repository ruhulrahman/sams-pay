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
                                
                                <li class="breadcrumb-item active"><router-link :to="`/gateway/intake-wise-agent-list/${$route.params.id}`">{{ agentStudentListItem.list_code }}</router-link></li>
                                <li class="breadcrumb-item active">Agent wise students</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

            <div class="content-body">
                <section class="app-user-list">
                <section class="modern-horizontal-wizard">
                    <div class="bs-stepper wizard-modern modern-wizard-example">
                        <div class="bs-stepper-header">

                             <!-- <div>
                                <button v-on:click="goto_agent_wise_bulk_students()" class="step-trigger" style="text-decoration: none;">
                                    <span class="bs-stepper-box" style="width: 38px;height: 38px; color: #babfc7; background-color: rgba(186, 191, 199, 0.12); padding: 0.5em 0; border-radius: 0.35rem; font-weight: 500;">0</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">Bulk Verification 
                                        </span> 
                                    </span>
                                </button>
                            </div>

                            <div class="line">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right font-medium-2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </div> -->

                            <div class="step" :class="{ active: isActive('zero') }">
                                <button  @click="setActive('zero')" type="button" class="step-trigger" aria-selected="true">
                                    <span class="bs-stepper-box">0</span>
                                    <span class="bs-stepper-label">
                                        <!-- <span class="bs-stepper-title">Auto-Verification  <span class="badge badge-primary badge-pill"> {{ bulkStudentListData.length }} / {{ unbulkStudentListData.length }}</span></span> -->
                                        <span class="bs-stepper-title">Enrolled List by Uni</span>
                                    </span>
                                </button>
                            </div>
                            <div class="line">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right font-medium-2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </div>
                            <div class="step" :class="{ active: isActive('one') }">
                                <button  @click="setActive('one')" type="button" class="step-trigger" aria-selected="true">
                                    <span class="bs-stepper-box">1</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">International Office <span class="badge badge-primary badge-pill">8 / 16</span></span>
                                    </span>
                                </button>
                            </div>
                            <div class="line">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right font-medium-2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </div>
                            <div class="step" :class="{ active: isActive('two') }">
                                <button  @click="setActive('two')" type="button" class="step-trigger" aria-selected="false">
                                    <span class="bs-stepper-box">2</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">Finance Office <span class="badge badge-primary badge-pill">4 / 8</span></span> 
                                    </span>
                                </button>
                            </div>
                            <div class="line">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right font-medium-2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </div>
                            <div class="step" :class="{ active: isActive('three') }">
                                <button @click="setActive('three')" type="button" class="step-trigger" aria-selected="false">
                                    <span class="bs-stepper-box">3</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title"> Confirmed List <span class="badge badge-primary badge-pill">3 / 4</span></span> 
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content">
                            <div id="bulk-student" class="content wait_me_list_data" :class="{ active: isActive('zero') }">

                                <enrolled-uni-student-list></enrolled-uni-student-list>

                            </div>
                            <div id="international-office" class="content wait_me_list_data" :class="{ active: isActive('one') }">
                                <international-office-student-list></international-office-student-list>
                            </div>

                            <div id="finance-office" class="content wait_me_list_data" :class="{ active: isActive('two') }"> 
                                <finance-office-student-list></finance-office-student-list>
                            </div>

                            <div id="admin-step" class="content wait_me_list_data" :class="{ active: isActive('three') }"> 
                                <confirmed-student-list></confirmed-student-list>
                            </div>

                        </div>
                    </div>
                </section>
                </section>
            </div>

    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
// import { BPagination, BAvatar, BDropdown, BDropdownItem } from 'bootstrap-vue'

// import { MessageSquareIcon, SendIcon, CheckSquareIcon, MoreVerticalIcon, CheckCircleIcon } from 'vue-feather-icons'
//import { MessageSquareIcon, SendIcon, CheckSquareIcon, CheckCircleIcon } from 'vue-feather-icons'
import Swal from 'sweetalert2'
import EnrolledUniStudentList from './EnrolledUniStudentList .vue';
import InternationalOfficeStudentList from './InternationalOfficeStudentList .vue';
import FinanceOfficeStudentList from './FinanceOfficeStudentList .vue';
import ConfirmedStudentList from './ConfirmedStudentList .vue';

export default{
    name: 'AgentWiseStudentList',
    components:{
        MainLayout,
        // BPagination, BAvatar, BDropdown, BDropdownItem,
        //MessageSquareIcon, SendIcon, CheckSquareIcon, CheckCircleIcon,
        EnrolledUniStudentList,
        InternationalOfficeStudentList,
        FinanceOfficeStudentList,
        ConfirmedStudentList
    },
    data:()=>{
        return {
            list_id: null,
            intake_id: null,
            bulkStudentListData: [],
            activeItem: 'zero',
            pagination: {
                currentPage: 1,
                totalRows: 0,
                perPage: 2,
                slOffset: 1
            },
            agentStudentListData: [],
            agentStudentListItem: {},
            flag: {
                show_agent_form:false
            },
            sendStudentButtonShow: false,
            form: {
                student_approval_status: {
                    checked_all: false,
                    agent_student_ids: []
                },
            },
            selected: [],
            editItem: {},
            approvalStudentIds: [],
            info:{
                intake:{
                    name: ''
                }
            }
        };
    },
    methods:{
        editData: function (item) {
            this.editItem = item
            // console.log('edit data', item)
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

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Student Submit',
                html: "Do you want to submit to Finance Office?",
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit_to_finance_office_confirm()
                }
            })
        },
        submit_to_finance_office_confirm: async function(){

            var ref=this;
            var jq=this.jq();

            try{
                // console.log('ref.form.student_approval_status', ref.form.student_approval_status)

                var res = await jq.post(ref.url('api/v1/university/ajax/agent_student_submit_to_finance_office'), ref.form.student_approval_status);

                ref.form.student_approval_status.checked_all = false;
                ref.form.student_approval_status.agent_student_ids = [];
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

            if (!ref.$route.params.id) {
               this.$router.push({ name: 'IntakeWiseAgentList' })
            } else {
                this.list_id = this.hash_id(this.$route.params.id, false)[0]
                if (!this.list_id) {
                    this.$router.push({ name: 'IntakeWiseAgentList', params: { id: this.list_id } })
                }
                this.intake_id = this.hash_id(this.$route.params.intake_id, false)[0]
                if (!this.intake_id) {
                    this.$router.push({ name: 'IntakeWiseAgentList', params: { id: this.list_id } })
                }else{

                    var url=ref.url('api/v1/university/ajax/get_uni_intake_info');

                    try{
                        var intake_res= await jq.get(url, {intake_id: this.intake_id});
                        ref.info.intake=intake_res.data.intake;
                    }catch(err){
                        console.log(err);
                    }

                }
            }

            try {
                // console.log('list_id', list_id)
                const params = Object.assign({}, { page: this.pagination.currentPage, per_page: this.pagination.perPage, list_id: this.list_id })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/gateway_agent_wise_student_list'), params);
                this.agentStudentListData = res.data.map(item => {
                    item.approval_status = item.approval_status ? Object.assign({}, item.approval_status, JSON.parse(item.approval_status.data)) : ''
                    return Object.assign({}, item)
                });
                // console.log('this.agentStudentListData', this.agentStudentListData)
                this.paginationData(res)
                // console.log('listData', this.listData)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        getAgentStudentListCodeByListId: async function(){

            var ref=this;
            var jq=ref.jq();

            if (!ref.$route.params.id) {
               this.$router.push({ name: 'IntakeWiseAgentList' })
            } else {
                this.list_id = this.hash_id(this.$route.params.id, false)[0]
                if (!this.list_id) {
                    this.$router.push({ name: 'IntakeWiseAgentList', params: { id: this.list_id } })
                }
                this.intake_id = this.hash_id(this.$route.params.intake_id, false)[0]
                if (!this.intake_id) {
                    this.$router.push({ name: 'IntakeWiseAgentList', params: { id: this.list_id } })
                }
            }

            try {
                const params = Object.assign({}, { list_id: this.list_id })
                var res = await jq.get(ref.url('api/v1/university/ajax/ger_agent_wise_student_list_code'), params);
                this.agentStudentListItem = res.data.item

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },        
        async searcVerifiedBulkStudenthData () {
            this.getbulkStudentListData()
        },
        getbulkStudentListData: async function(){

            var ref=this;
            var jq=ref.jq();

            if (!ref.$route.params.id) {
               this.$router.push({ name: 'AgentWiseStudentList' })
            } else {
                this.list_id = this.hash_id(ref.$route.params.id, false)[0]
                if (!this.list_id) {
                    this.$router.push({ name: 'AgentWiseStudentList', params: { id: this.list_id } })
                }
            }

            try {
                const params = Object.assign({}, { list_id: this.list_id, page: this.paginationVerified.currentPage, per_page: this.paginationVerified.perPage })
                ref.wait_me('.wait_me_verified_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_bulk_agent_student_list'), params);
                // console.log('this.bulkStudentListData', res.data)
                this.bulkStudentListData = res.data
                this.paginationVerifiedData(res)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_verified_list_data', 'hide');
            }
        },
        bulkAgentStudentVerify: async function(item){

            var ref=this;
            var jq=ref.jq();

            ref.wait_me('.wait_me_unverified_list_data');

            try {
                var res = await jq.post(ref.url('api/v1/university/ajax/verify_unverified_agent_student'), item);
                ref.alert(res.msg)
                this.getbulkStudentListData();
                this.getUnbulkStudentListData();

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
                //item.mapped_with_uni = !item.mapped_with_uni
            }finally{
                ref.wait_me('.wait_me_unverified_list_data', 'hide');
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
        }
    },
    created: function(){
        this.setup_urls();
    },
    mounted: function(){
        feather.replace();
        this.getbulkStudentListData()
        this.getAgentStudentListCodeByListId()
        this.getInternationListData()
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
</style>