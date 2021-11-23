<template>
<section class="component-data-list ">
    <main-layout>
        <!-- BEGIN: Content-->
                
                <div class="content-header row">
                    <div class="content-header-left col-md-9 col-12 mb-2">
                        <div class="row breadcrumbs-top">
                            <div class="col-12">
                                <h2 class="content-header-title float-left mb-0">Settings</h2>
                                <div class="breadcrumb-wrapper">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><router-link to="/">Dashboard</router-link></li>
                                        <li class="breadcrumb-item"><router-link to="/settings/marketing-suite-list">Marketing Suite List</router-link></li>
                                        <li class="breadcrumb-item active">Add Or Update Marketing Suite</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-body">
                    <!-- Input Sizing start -->
                    <section id="input-sizing">
                        <div class="row match-height">
                            <!-- <div class="col-md-4 col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">
                                            Email Setting Item 
                                        </h4>
                                    </div>
                                    <div class="card-body wait_me_list_data">
                                        <div class="row">
                                            <div class="col-12">
                                                <div v-for="(item, index) in listData" :key="index" class="alert alert-primary alert-dismissible fade show" role="alert" style="width: 100%;">
                                                    <div class="alert-body">
                                                        <span v-html="item.name"></span>
                                                        <small class="badge badge-dark ml-1" v-html="getStatusName(item)"></small>
                                                    </div>
                                                    <button type="button" @click="editData(item)" class="close" style="margin-right: 25px;">
                                                        <edit-icon size="1.5x" class="custom-class"></edit-icon>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <div class="col-sm-12 col-md-6 wait_me_edit_form">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">New Email Campaign</h4>
                                    </div>
                                    <div class="card-body wait_me_insert_form">
                                        <div class="form-row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="subject">Subject <span class="text-danger">*</span></label>
                                                    <input type="text" v-model="form.suite_email.subject" class="form-control" id="subject" placeholder="Enter subject">
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label for="status">Intake <span class="text-danger">*</span></label>
                                                    <treeselect v-model="form.suite_email.intake_id" :options="intakeList" placeholder="Select Intake" id="intake_id" autocomplete="off"/>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label for="status">Agent Compnay <span class="text-danger">*</span></label>
                                                    <div class="d-flex">
                                                        <treeselect multiple v-model="form.suite_email.agent_company_id" :options="agentCompanyList" placeholder="Select Intake" id="intake_id" autocomplete="off"/>
                                                        <!-- <button class="btn btn-primary" @click="treeSelectAllAgentCompany()">Select All</button> -->
                                                        <b-form-checkbox
                                                            v-if="agentCompanyList.length"
                                                            class="ml-1"
                                                            id="checkbox-1"
                                                            v-model="form.selectAll"
                                                            @change="treeSelectAllAgentCompany()"
                                                            >
                                                            All
                                                            </b-form-checkbox>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6">
                                <div class="form-row mb-1"  v-for="(row, index) in form.suite_email_sections" :key="index">
                                    <div class="col-12">
                                        <div class="card">
                                            <i class="fa fa-times text-danger fs-6 cursor-pointer text-right mt-1 mr-1" @click="remove_suite_email_seciton_form_row(index)"></i>
                                            <div class="card-header">
                                                <!-- <h4 class="card-title">Email Body Section</h4> -->
                                            </div>
                                            <div class="card-body wait_me_insert_form">
                                                <div class="form-row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label for="title">Title <span class="text-danger">*</span></label>
                                                            <input type="text" v-model="row.title" class="form-control" id="title" placeholder="Enter title">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="body_content">Email Body <span class="text-danger">*</span></label>
                                                            <vue-editor :editor-toolbar="bodyContentCustomToolbar" v-model="row.body_text" id="body_content" placeholder="Enter email body content"></vue-editor>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="btn">Button Text <span class="text-danger">*</span></label>
                                                            <input type="text" v-model="row.btn" class="form-control" id="btn" placeholder="Enter button text">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="url">Button Url <span class="text-danger">*</span></label>
                                                            <input type="url" v-model="row.url" class="form-control" id="url" placeholder="Enter button url">
                                                        </div>
                                                    </div>
                                                    <!-- <div class="col-12">
                                                        <div class="form-group">
                                                            <label for="footer_content"><h4>Email Signature <span class="text-danger">*</span></h4></label>
                                                            <vue-editor :editor-toolbar="footerContentCustomToolbar" v-model="form.email_settings.footer_content" id="footer_content" placeholder="Enter email footer content"></vue-editor>
                                                        </div>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="form-row">
                                                    <div class="col-6">
                                                        <span>Email Body Section</span>
                                                    </div>
                                                    <div class="col-6 text-right">
                                                        <i class="fa fa-plus-circle text-info fs-6 cursor-pointer mr-1" @click="add_suite_email_seciton_form_row()" aria-hidden="true"></i>
                                                        <button type="button" class="btn btn-outline-warning btn-sm mr-1" @click.prevent="draftFormData()">Save as draft</button>
                                                        <button type="button" class="btn btn-outline-primary btn-sm" @click.prevent="draftFormData()">Send Mail</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Input Sizing end -->
                </div>
        <!-- END: Content-->


        <div class="sidenav-overlay"></div>
        <div class="drag-target"></div>
    </main-layout>
</section>
</template>

<script>
import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
import { VueEditor } from "vue2-editor";
import Treeselect from '@riophae/vue-treeselect';
import { BFormCheckbox } from 'bootstrap-vue'
// import swal from 'bootstrap-sweetalert';
// import { EditIcon } from 'vue-feather-icons'

export default{
    name: 'MarketingSuite',
    components:{
        MainLayout,
        VueEditor,
        Treeselect,
        BFormCheckbox
        // EditIcon,
    },
    data:()=>{
        return {
            saveData: true,
            showModal: false,
            icon: 'edit',
            flag:{
                show_modal_form:false
            },
            form: {
                selectAll: false,
                suite_email: {
                    subject: '',
                    intake_id: null,
                    agent_company_id: null,
                },
                suite_email_sections: [{
                    title: '',
                    body_text: '',
                    btn: '',
                    url: '',
                    img_id: '',
                }],
            },
            row: [{
                id: '',
                suite_email_id: '',
                title: '',
                img_id: '',
                btn: '',
                url: '',
                body_text: '',
            }],
            bodyContentCustomToolbar: [
                ["bold", "italic", "underline", "link"],
                [{ list: "ordered" }, { list: "bullet" }],
            ],
            footerContentCustomToolbar: [
                ["bold", "italic", "underline", "link"],
            ],
            editItem: {},
            listData: [],
            intakeList: [],
            agentCompanyList: [],
        };
    },
    computed: {
    },
    created () {
        this.setup_urls();
    },
    watch: {
        'form.suite_email.intake_id': function (value) {
            this.getAgentCompanyList(value)
        }
    },
    methods:{
        treeSelectAllAgentCompany: function () {
            this.form.suite_email.agent_company_id = []
            if (this.form.selectAll) {
                console.log('this.form.selectAll = ', this.form.selectAll)
                this.agentCompanyList.map(item => {
                    this.form.suite_email.agent_company_id.push(item.id)
                })
            } else {
                console.log('this.form.selectAll = ', this.form.selectAll)
                this.form.suite_email.agent_company_id = []
            }
        },
       suite_email_seciton_form_row: function () {
            this.form.suite_email_sections = {
                suite_email_id: '',
                title: '',
                img_id: '',
                btn: '',
                url: '',
                body_text: '',
            }
        },
        add_suite_email_seciton_form_row: function () {
            this.form.suite_email_sections.push(this.suite_email_seciton_form_row)
        },
        remove_suite_email_seciton_form_row: function (index) {
            this.form.suite_email_sections.splice(index, 1);
        },
        getIntakeList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_university_intake_list'));
                this.intakeList = res.data.list.map(item => {
                    return {
                        id: item.id,
                        label: item.name,
                    }
                })
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getAgentCompanyList: async function (intakeId) {
            var ref=this;
            var jq=ref.jq();
            console.log('intakeId', intakeId)
            try {
                const params = { intake_id: intakeId }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_agent_company_list_by_intake_id'), params);
                console.log('res', res)
                this.agentCompanyList = res.data.list.map(item => {
                    return {
                        id: item.agent_company ? item.agent_company.id : '',
                        label: item.agent_company ? item.agent_company.name : '',
                    }
                })
                // const all = {
                //     id: 'all',
                //     label: 'All',
                // }
                // this.agentCompanyList.push(all)
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getEmailSettingsData: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_insert_form');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_email_settings_data'));
                ref.form.email_settings = res.data.email_settings
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_insert_form', 'hide');
            }
        },
        draftFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.wait_me_edit_form');
                const params = Object.assign({}, this.form.suite_email, { sections: this.form.suite_email_sections, total_receiver: this.form.suite_email.agent_company_id.length })
                var res = await jq.post(ref.url('api/v1/university/ajax/draft_marketing_suite_data'), params);
                ref.alert(res.msg);
                this.$router.push('/settings/marketing-suite-list')

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_edit_form', 'hide');
            }
        },
    },
    mounted: function(){
        feather.replace();
        this.getIntakeList();
        this.getEmailSettingsData();
    }
}
</script>

<style scoped>
    /* .regional-form-section {
        min-height: 100% !important;
    } */
    .email_template p br{
        display:none !important;
    }

</style>