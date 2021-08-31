<template>
<section class="base">
    <configs-header></configs-header>
    <div class="section bg-light page-holder">
        <div class="container-fluid">
            <div class="card rounded border-0 shadow">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-md-3 border-right">
                            <div class="row">
                                <div class="col-8">
                                    <span class="sams-header">
                                    <i class="uil uil-building"></i>
                                    List Of Office
                                    </span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="widget">
                                        <ul
                                            class="list-unstyled sidebar-nav mb-0" id="navmenu-nav"
                                        >
                                            <li
                                                class="navbar-item account-menu px-0"
                                                v-for="(office, index) in list.offices"
                                                :key="index"
                                                v-on:click="activate_office(office)"
                                                :class="office.id==info.active_office.id?'active':''"
                                            >

                                                <a
                                                    href="javascript:void(0)"
                                                    class="navbar-link d-flex rounded shadow align-items-center p-2"
                                                >
                                                    <img height="24" class="rounded-circle" :src="office.country_flag_url" v-tooltip="office.country_name">
                                                    <!-- <span class="h4 mb-0"><i class="uil uil-dashboard"></i></span> -->
                                                    <p class="mb-0 ms-2" v-html="office.name" v-tooltip="office.country"></p>

                                                    <span
                                                        v-show="office.officetype=='Head Office'"
                                                        class="badge rounded-pill bg-soft-success ms-2 float-end"
                                                        v-html="office.officetype">
                                                    </span>
                                                    
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End of sidebar office list -->

                        <div id="office-email-settings" class="col-6 border-right">

                            <div class="row">
                                <div class="col">
                                    <div class="bg-soft-secondary rounded-pill d-inline-flex px-2">
                                        <span class="sams-badge-text" v-html="cn(info, 'active_office.name', 'Loading..')"></span>
                                        <span class="sams-badge-text ms-1">email settings</span>
                                    </div>
                                </div>
                                <div class="col text-end">
                                    <span
                                        class="badge bg-soft-primary rounded-pill hand"
                                        v-on:click="toggle_email_form()"
                                    >
                                        <i class="fa fa-plus-circle"></i>                                        
                                        Add New 
                                    </span>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col">
                                    <div class="table-responsive bg-white shadow rounded">
                                        <table class="table table-sm mb-0 table-center">
                                            <thead>
                                                <tr>
                                                    <th scope="col" class="border-bottom">
                                                        <small>Sender Name</small>
                                                    </th>
                                                    <th scope="col" class="border-bottom">
                                                        <small>Sender Email</small>
                                                    </th>
                                                    <th scope="col" class="border-bottom text-center">
                                                        <small>Status</small>
                                                    </th>
                                                    <th scope="col" class="border-bottom">
                                                        <small>Primary</small>
                                                    </th>
                                                    <!-- <th scope="col" class="border-bottom">
                                                        <small>Email Sent</small>
                                                    </th> -->
                                                    <th scope="col" class="border-bottom">
                                                        <small>Action</small>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-show="!list.email_settings.length">
                                                    <th class="text-center" scope="col" colspan="5">
                                                        <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                                                        Found no email setting.
                                                    </th>
                                                </tr>
                                                <tr v-for="row in list.email_settings" :key="row.id">
                                                    <td class="ps-2" scope="row">
                                                        <span v-html="row.sender_name"></span>
                                                    </td>
                                                    <td>
                                                        <span v-html="row.sender_email"></span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span
                                                            class="badge bg-soft-warning rounded-pill hand"
                                                            v-show="row.status=='pending'"
                                                            v-on:click="verify_email_sender(row)"
                                                            title="Resend verification link"
                                                        >
                                                            Pending
                                                        </span>
                                                        <span
                                                            class="badge bg-soft-success rounded-pill"
                                                            v-show="row.status=='verified'"
                                                        >
                                                            Verified
                                                        </span>
                                                        <span
                                                            class="badge bg-soft-primary hand rounded-pill"
                                                            v-show="row.status=='unverified'"
                                                            v-on:click="verify_email_sender(row)"
                                                        >
                                                            Click to Verify
                                                        </span>
                                                        <span
                                                            class="badge bg-soft-primary hand rounded-pill"
                                                            v-show="!row.status"
                                                            v-on:click="verify_email_sender(row)"
                                                        >
                                                            Click to Verify
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="form-check form-switch">
                                                            <input
                                                                name="primary_email"
                                                                class="form-check-input"
                                                                type="radio"
                                                                :value="1"
                                                                v-model="row.is_primary"
                                                                v-on:change="change_primary_sender(row)"
                                                            />
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div v-if="show_action_buttons(row)">
                                                        <span class="badge bg-soft-primary hand me-1" v-on:click="toggle_email_form(row)">
                                                            <i class="fa fa-pencil-square-o"></i>
                                                        </span>
                                                        <span class="badge bg-soft-danger hand" v-on:click="delete_email_setting(row)">
                                                            <i class="fa fa-times"></i>
                                                        </span>
                                                        </div>
                                                        
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div id="email-counter-section" class="col-3">
                            <div class="row">
                                <div class="col">
                                    <div class="bg-soft-secondary rounded-pill d-inline-flex px-2">
                                        <span class="sams-badge-text">
                                            Total Email Sent
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row gx-2 mt-3">
                                <div class="col-8 col-md-9">
                                    <!-- <label class="form-label" for="email-count-date-filter">Select Date Range</label> -->
                                    <flat-pickr
                                        id="email-count-date-filter"
                                        :config="config.flatpickr_drange"
                                        class="form-control form-control-sm"
                                        placeholder="Select Date Range"
                                        v-model="form.email_filter.date_range"
                                    ></flat-pickr>
                                </div>
                                <div class="col-4 col-md-3">
                                    <div class="d-grid">
                                        <button
                                            class="btn btn-soft-primary btn-sm shadow"
                                            style="margin-top: 3px;"
                                            v-on:click="apply_email_counter_filter()"
                                        >
                                            Apply
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col">
                                    <div class="table-responsive bg-white shadow rounded">
                                        <table class="table mb-0 table-center table-sm">
                                            <tbody>
                                                <tr>
                                                    <td class="ps-2">
                                                        <small class="text-info">
                                                            <span class="d-block">
                                                                Email limit from
                                                            </span>
                                                            <strong v-html="cn(info.configs_email, 'date_range.start', '')"></strong> to <strong v-html="cn(info.configs_email, 'date_range.end', '')"></strong>
                                                        </small>
                                                    </td>
                                                    <th class="text-end pe-2">
                                                        <small v-html="cn(info.configs_email, 'allocated_email', 0)"></small>
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <td class="ps-2">
                                                        <small class="text-warning">
                                                            Total Email Sent
                                                        </small>
                                                    </td>
                                                    <th class="text-end pe-2">
                                                        <small v-html="cn(info.configs_email, 'total_email_sent', 0)"></small>
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <td class="ps-2">
                                                        <small class="text-success">
                                                            Available To Send
                                                        </small>
                                                    </td>
                                                    <th class="text-end pe-2">
                                                        <small v-html="computed_available_email"></small>
                                                    </th>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col">
                                    <div class="bg-soft-secondary rounded-pill d-inline-flex px-2">
                                        <span class="sams-badge-text">
                                            Reply To Email
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-2" v-if="cn(info.active_office, 'id', null)">
                                <div class="col">
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="radio" name="reply_to" id="reply-to-primary-email" :value="1" v-model="info.active_office.email_reply_to_primary_email" v-on:change="change_email_reply_to()"/>
                                        <label class="form-check-label" for="reply-to-primary-email">Primary Email</label>
                                    </div>
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="radio" name="reply_to" id="reply-to-lead-counsellor" :value="0" v-model="info.active_office.email_reply_to_primary_email" v-on:change="change_email_reply_to()"/>
                                        <label class="form-check-label" for="reply-to-lead-counsellor">Lead Counsellor</label>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <sidebar-form :show_sidebar="flag.show_email_form" v-on:toggle-sidebar="close_email_form()" title="Add/Edit Email Settings">
        <div class="row mt-2" v-show="form.email.warning">
            <div class="col">
                <div class="alert bg-soft-warning alert-dismissible fade show" role="alert">
                    <small>
                        <strong class="text-danger d-block mb-2">
                            <i class="fa fa-exclamation-triangle fa-lg" aria-hidden="true"></i>
                            Warning
                        </strong>
                        Public domain email address such as <span class="text-info">example@gmail.com</span>, <span class="text-info">example@yahoo.com</span> can not be verified as sender email. Only private domain are allowed to verifiy as sender email.
                    </small>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" v-on:click="form.email.warning=false"></button>
                </div>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label" for="">Sender Name</label>
                <input type="text" class="form-control form-control-sm" placeholder="Enter sender name" v-model="form.email.sender_name"/>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label" for="">Sender Email</label>
                <input type="text" class="form-control form-control-sm" placeholder="Enter sender email" v-model="form.email.sender_email"/>
            </div>
        </div>

        <div class="row my-2 gx-2">
            <div class="col-6">
                <button class="btn btn-secondary btn-sm w-100" v-on:click="toggle_email_form()">
                    <i class="fa fa-times fa-lg" aria-hidden="true"></i>
                    Cancel
                </button>
            </div>
            <div class="col-6">
                <button class="btn btn-primary btn-sm w-100" v-on:click="save_email_form()">
                    <i class="fa fa-save fa-lg"></i>
                    Save
                </button>
            </div>
        </div>

    </sidebar-form>

</section>
</template>

<script>
import Header from './Header.vue';
import SidebarForm from '../SidebarForm.vue';
//import Treeselect from '@riophae/vue-treeselect';
import swal from 'bootstrap-sweetalert';

export default{
    name: 'EmailSettings',
    components:{
        'configs-header':Header,
        SidebarForm,
        //Treeselect
    },
    data:()=>{
        return {
            list:{
                offices:[],
                email_settings:[]
            },
            flag:{
                show_email_form: false
            },
            info:{
                active_office:{},
                configs_email:{},
                temp_configs_email:{}
            },
            form:{
                email:{
                    id:'',
                    office_id:'',
                    sender_name:'',
                    sender_email:'',
                    warning: true
                },
                email_filter:{
                    office_id:'',
                    date_range:''
                }
            },
            config:{
                flatpickr_drange:{
                    dateFormat: 'd M Y',
                    mode: "range"
                }
            }
        }
    },
    methods:{

        init_data: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_offices');
            var configs_email_url=ref.url('api/v1/agent/ajax/configs_email_settings');

            try{

                var res=await jq.get(url);
                ref.list.offices=res.data.offices;
                ref.info.active_office=res.data.offices[0];

                res=await jq.get(configs_email_url);
                ref.info.configs_email=res.data;
                ref.info.temp_configs_email=res.data;

                ref.fetch_email_settings(ref.info.active_office);

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }

        },
        fetch_email_settings: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_office_email_settings');

            var qs={
                office_id: ref.info.active_office.id
            }

            try{
                ref.wait_me('#office-email-settings');
                var res=await jq.get(url, qs);
                ref.list.email_settings=res.data.email_settings;
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('#office-email-settings', 'hide');
            }

        },
        reset_email_form: function(email_setting=null){

            var ref=this;

            var form=ref.form;

            if(email_setting){
                form.email=ref.clone(email_setting);                
                form.email.warning=true;
            }else{
                form.email.id='';
                form.email.office_id=ref.cn(ref.info.active_office, 'id', 0);
                form.email.sender_name='';
                form.email.sender_email='';
                form.email.warning=true;
            }

        },
        toggle_email_form: function(email_setting=null){

            var ref=this;

            ref.flag.show_email_form=!ref.flag.show_email_form;

            if(!ref.flag.show_email_form){
                ref.reset_email_form();
            }else{
                ref.reset_email_form(email_setting);
            }

        },
        close_email_form: function(ev){
            this.flag.show_email_form=ev;
        },
        activate_office: function(office){

            var ref=this;
            ref.info.active_office=ref.clone(office);
            ref.fetch_email_settings();
            ref.info.configs_email=ref.clone(ref.info.temp_configs_email);
            ref.close_email_form();
            ref.reset_email_counter();

        },
        save_email_form: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_email_settings');
            var form_data=ref.form.email;

            try{

                ref.wait_me('.sidebar-form');
                var res=await jq.post(url, form_data);
                ref.fetch_email_settings();

                ref.alert(res.msg, 'success', ()=>{

                    ref.toggle_email_form();

                });

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.sidebar-form', 'hide');
            }            

        },
        show_action_buttons: function(row){

            if(row.status=='verified') return false;
            else if(row.is_primary)  return false;
            else if(!row.status) return true;
            else return true;

        },
        delete_email_setting: function(row){

            var ref=this;

            swal({
                title: "Are you sure?",
                text: "Press Yes to confirm or Cancel",
                type: "warning",
                showCancelButton: true,
                cancelButtonClass: "btn-light",
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
            },
            async (isConfirm)=>{

                if(!isConfirm) return;

                var jq=ref.jq();
                var url=ref.url('api/v1/agent/ajax/configs_delete_email_setting');

                try{
                    var res=await jq.post(url, row);
                    ref.fetch_email_settings();
                    ref.alert(res.msg);
                }catch(err){
                    ref.alert(ref.err_msg(err), 'error');
                }

            });

        },
        verify_email_sender: function(row){

            var ref=this;
            var swal_text="To send sender email verification link";

            if(row.signature_id) swal_text="To resend sender email verification link";

            swal({
                title: swal_text,
                text: "Press Yes to confirm or Cancel",
                type: "warning",
                showCancelButton: true,
                cancelButtonClass: "btn-light",
                confirmButtonClass: "btn-warning",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
            },
            async (isConfirm)=>{

                if(!isConfirm) return;

                var jq=ref.jq();
                var url=ref.url('api/v1/agent/ajax/configs_verify_email_sender');

                try{
                    var res=await jq.post(url, row);
                    ref.fetch_email_settings();
                    ref.alert(res.msg);
                }catch(err){
                    ref.alert(ref.err_msg(err), 'error');
                }

            });

        },
        change_primary_sender: function(row){

            var ref=this;
            
            ref.list.email_settings.forEach(inner_row=>{
                if(inner_row.id!=row.id){
                    inner_row.is_primary=0;
                }
            });

            swal({
                title: 'To change primary email sender status.',
                text: "Press Yes to confirm or Cancel",
                type: "warning",
                showCancelButton: true,
                cancelButtonClass: "btn-light",
                confirmButtonClass: "btn-warning",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
            },
            async (isConfirm)=>{

                if(!isConfirm){
                    ref.fetch_email_settings();
                    return;
                }

                var jq=ref.jq();
                var url=ref.url('api/v1/agent/ajax/configs_primary_email_sender');

                try{
                    var res=await jq.post(url, row);
                    ref.alert(res.msg);
                }catch(err){
                    ref.alert(ref.err_msg(err), 'error');
                    ref.fetch_email_settings();
                }

            });

        },
        reset_email_counter: function(){
            var ref=this;
            ref.form.email_filter.date_range='';
            ref.form.email_filter.office_id='';
            ref.info.configs_email=ref.clone(ref.info.temp_configs_email);
        },
        apply_email_counter_filter: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_email_counter_filter');

            var qs=ref.form.email_filter;

            if(!qs.date_range){
                ref.alert('Plese select a date range', 'error');
                return;
            }

            qs.office_id=ref.cn(ref.info.active_office, 'id', 0);

            try{
                ref.wait_me('#email-counter-section');
                var res=await jq.get(url, qs);
                ref.info.configs_email=res.data;
                ref.alert(res.msg);
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('#email-counter-section', 'hide');
            }


        },
        change_email_reply_to: async function(){

            var ref=this;

            swal({
                title: 'To change reply to status.',
                text: "Press Yes to confirm or Cancel",
                type: "warning",
                showCancelButton: true,
                cancelButtonClass: "btn-light",
                confirmButtonClass: "btn-warning",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
            },
            async (isConfirm)=>{

                if(!isConfirm){
                    ref.info.active_office.email_reply_to_primary_email=ref.info.active_office.email_reply_to_primary_email===1?0:1;
                    return;
                }

                var reply_to_statuses=[
                    'lead_counsellor', 'primary_email'
                ];
                var jq=ref.jq();
                var url=ref.url('api/v1/agent/ajax/configs_update_reply_to_email');

                var form_data={
                    email_reply_to: reply_to_statuses[ref.info.active_office.email_reply_to_primary_email],
                    office_id: ref.info.active_office.id
                }

                try{
                    var res=await jq.post(url, form_data);

                    ref.list.offices.find(row=>{
                        return row.id==ref.info.active_office.id;
                    }).email_reply_to_primary_email=ref.info.active_office.email_reply_to_primary_email;

                    ref.alert(res.msg);
                    
                }catch(err){
                    ref.alert(ref.err_msg(err), 'error');
                    ref.info.active_office.email_reply_to_primary_email=ref.info.active_office.email_reply_to_primary_email==1?0:1;
                }

            });

        }

    },
    computed:{
        store_countries: function(){
            return this.$store.state.site.countries;
        },
        computed_available_email: function(){

            var ref=this;
            var ce=ref.info.configs_email;
            return ref.cn(ce, 'allocated_email', 0)-ref.cn(ce, 'total_email_sent', 0);

        }
    },
    created: function(){
        var ref=this;
        ref.setup_urls();
        ref.init_data();
    }
}
</script>

<style scoped>
.info-header{
    font-size: 12px;
    color: rgb(173, 183, 190);
}

.info-content{
    font-size: 13px !important;
    font-weight: bold;
    color: rgb(98, 95, 139);
}
</style>
