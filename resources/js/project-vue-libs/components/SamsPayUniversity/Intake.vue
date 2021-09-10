<template>
<section class="component-data-list">
    <main-layout>
        <!-- BEGIN: Content-->
                <div class="content-header row">
                    <div class="content-header-left col-md-9 col-12 mb-2">
                        <div class="row breadcrumbs-top">
                            <div class="col-12">
                                <h2 class="content-header-title float-left mb-0">Intake</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-body">
                    <!-- Input Sizing start -->
                    <section id="input-sizing">
                        <div class="row match-height">
                            <div class="col-md-4 col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">
                                            List of Intake 
                                        </h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="alert alert-primary alert-dismissible fade show" role="alert" style="width: 100%;">
                                                    <div class="alert-body">
                                                    Summer 2021
                                                    </div>
                                                    <button type="button" @click="showModal = !showModal" data-toggle="modal" data-target="#send-invoice-sidebar" class="close" style="margin-right: 25px;">
                                                        <i data-feather='edit'  style="margin-top: -5px; cursor:pointer;"></i>
                                                    </button>                                                

                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                        <i data-feather='trash-2'  style="color:red;margin-top: -5px; cursor:pointer;"></i>
                                                    </button>
                                                </div>                                            
                                                <div class="alert alert-primary alert-dismissible fade show" role="alert" style="width: 100%;">
                                                    <div class="alert-body">
                                                    Fall 2021
                                                    </div>
                                                    <button type="button" data-toggle="modal" data-target="#send-invoice-sidebar" class="close" style="margin-right: 25px;">
                                                        <i data-feather='edit'  style="margin-top: -5px; cursor:pointer;"></i>
                                                    </button>                                                

                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                        <i data-feather='trash-2'  style="color:red;margin-top: -5px; cursor:pointer;"></i>
                                                    </button>
                                                </div>                                            
                                                <div class="alert alert-primary alert-dismissible fade show" role="alert" style="width: 100%;">
                                                    <div class="alert-body">
                                                    Spring 2021
                                                    </div>
                                                    <button type="button" data-toggle="modal" data-target="#send-invoice-sidebar" class="close" style="margin-right: 25px;">
                                                        <i data-feather='edit'  style="margin-top: -5px; cursor:pointer;"></i>
                                                    </button>                                                

                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="background:red;">
                                                        <i data-feather='trash-2'  style="color:red;margin-top: -5px; cursor:pointer;"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8 col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Create Intake</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <form class="form form-vertical">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="first-name-icon">Intake Name</label>
                                                        <div class="input-group input-group-merge">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><i data-feather="user"></i></span>
                                                            </div>
                                                            <input type="text" id="first-name-icon" class="form-control" name="fname-icon" placeholder="Summer 2000" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="email-id-icon">Starts</label>
                                                        <div class="input-group input-group-merge">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><i data-feather="calendar"></i></span>
                                                            </div>
                                                            <input type="text" id="starts" class="form-control flatpickr-basic" placeholder="YYYY-MM-DD" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="contact-info-icon">Deadline</label>
                                                        <div class="input-group input-group-merge">
                                                            <div class="input-group-prepend">
                                                            <span class="input-group-text"><i data-feather="calendar"></i></span>
                                                            </div>
                                                            <input type="text" id="ends" class="form-control flatpickr-basic" placeholder="YYYY-MM-DD" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="password-icon">Status</label> 
                                                        <select class="select2 form-control" id="default-select">
                                                                <option value="Draft">Draft</option> 
                                                                <option value="Active">Active</option> 
                                                                <option value="Closed">Closed</option> 
                                                            </select> 
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                    <label for="label-textarea">Description</label>
                                                    <textarea class="form-control" id="label-textarea" rows="3" placeholder="Description"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <button type="reset" class="btn btn-primary mr-1">Submit</button>
                                                    <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                                </div>
                                            </div>
                                        </form>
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
        <!-- Send Invoice Sidebar -->
        <div class="sidebar-form" v-show="showModal">
            <div class="">
                <div class="">
                    <button type="button" class="close" >Ã—</button>
                    <div class=" mb-1">
                        <h5 class="">
                            <span class="align-middle">Edit Intake</span>
                        </h5>
                    </div>
                    <div class="flex-grow-1">
                        <form>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="first-name-icon">Intake Name</label>
                                        <div class="input-group input-group-merge">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i data-feather="user"></i></span>
                                            </div>
                                            <input type="text" id="first-name-icon" class="form-control" name="fname-icon" placeholder="Summer 2000" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="email-id-icon">Starts</label>
                                        <div class="input-group input-group-merge">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i data-feather="calendar"></i></span>
                                            </div>
                                            <input type="text" id="starts" class="form-control flatpickr-basic" placeholder="YYYY-MM-DD" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="contact-info-icon">Deadline</label>
                                        <div class="input-group input-group-merge">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i data-feather="calendar"></i></span>
                                            </div>
                                            <input type="text" id="ends" class="form-control flatpickr-basic" placeholder="YYYY-MM-DD" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="password-icon">Status</label> 
                                            <select class="select2 form-control" id="default-select">
                                                <option value="Draft">Draft</option> 
                                                <option value="Active">Active</option> 
                                                <option value="Closed">Closed</option> 
                                            </select> 
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="label-textarea">Description</label>
                                        <textarea class="form-control" id="label-textarea" rows="3" placeholder="Description"></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="reset" class="btn btn-primary mr-1">Submit</button>
                                    <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Send Invoice Sidebar -->
        <div class="sidenav-overlay"></div>
        <div class="drag-target"></div>
    </main-layout>
</section>
</template>

<script>

import MainLayout from './MainLayout.vue';
import feather from 'feather-icons';
// import Treeselect from '@riophae/vue-treeselect';
// import SidebarForm from '../SidebarForm.vue';

export default{
    name: 'RegionalSupervisor',
    components:{
        MainLayout,
        // Treeselect,
        // SidebarForm
    },
    data:()=>{
        return {
            saveData: true,
            showModal: false,
            flag:{
                show_add_region_form:false
            },
            form: {
                intake: {
                    id: '',
                    uni_id: null,
                    name: '',
                    intake_month: '',
                    start_date: '',
                    end_date: ''
                }
            },
            listData: [],
            universityList: []
        };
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
        }
    },
    created () {
        this.setup_urls();
        this.getIntakeList();
        this.getUniversityList();
        console.log('this=>', this)
    },
    methods:{
        toggle_add_regional_supervisor_form: function(){
            this.flag.show_add_region_form = !this.flag.show_add_region_form ;
        },
        formClose: function() {
            this.toggle_add_regional_supervisor_form()
        },
        getIntakeList: async function () {
            var ref=this;
            var jq=ref.jq();
            var res = await jq.get(ref.url('api/v1/university/ajax/get_university_intake_list'));
            this.listData = res.data.list
        },
        getUniversityList: async function () {
            var ref=this;
            var jq=ref.jq();
            var res = await jq.get(ref.url('api/v1/university/ajax/get_university_list'));
            this.universityList = res.data.list.map(item => {
                return {
                    id: item.id,
                    label: item.name
                }
            })
        },
        insertFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.add_intake_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/add_university_intake'), ref.form.intake);
                this.getRegionalSupervisorList()
                ref.alert(res.msg);
                this.form.intake.uni_id = null
                this.form.intake.name = ''
                this.form.intake.intake_month = ''
                this.form.intake.start_date = ''
                this.form.intake.end_date = ''
                this.form.intake.start_date = ''

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add_intake_form', 'hide');
            }
        },
        updateFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                var res = await jq.post(ref.url('api/v1/university/ajax/update_university_intake'), ref.form.intake);
                this.getRegionalSupervisorList()
                ref.alert(res.msg);
                this.toggle_add_regional_supervisor_form()
                this.form.intake.uni_id = null
                this.form.intake.name = ''
                this.form.intake.intake_month = ''
                this.form.intake.start_date = ''
                this.form.intake.end_date = ''
                this.form.intake.start_date = ''
                this.saveData = true

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        editRegionalSupervisorData: function (item) {
            this.toggle_add_regional_supervisor_form()
            this.saveData = false

            this.form.intake = item
        },
        modalOpen(){
            // $('#formModal').modal('show')
        },
    },
    mounted: function(){
        feather.replace();
    }
}
</script>

<style scoped>
    /* .regional-form-section {
        min-height: 100% !important;
    } */
    .sidebar-form {
        /* float: right; */
        height: 100% !important;
        width: 420px;
        position: fixed;
        top: 0px;
        right: 0px;
        z-index: 99999999;
        background: #FFF;
        padding: 10px;
        box-shadow: 0 20px 60px -2px rgba(27,33,58,.4);
    }
</style>