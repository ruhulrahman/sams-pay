<template>
<section class="add-student">
    <main-layout>
        <!-- <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Submit List</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><router-link to="/">Dashboard</router-link></li>
                                <li class="breadcrumb-item"><router-link to="/student-list">Student List</router-link></li>
                                <li class="breadcrumb-item active">Add Student</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row">
                    <div class="col-12">
                        <h2 class="content-header-title">Add Student</h2>
                    </div>
                </div>
            </div>

            <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
                <div class="form-group breadcrumb-right">
                    <router-link class="dt-button btn btn-primary btn-add-record ml-2" to="/add-new-multiple-student"><span>Add Multiple Students</span>
                    </router-link>
                </div>
            </div>
        </div> -->

        
        <!-- <div class="row" v-if="visible">
            <div class="col-md-12">
                 <b-alert show variant="primary" >
                    <div class="alert-body">
                        <x-icon size="1.5x" class="pull-right close_button text-danger" @click="visible = !visible"></x-icon>
                        <span>Here you can add, edit all your students' details from this area. You can either add your students’ data one by one or you can upload/import a list of students in Microsoft Excel format. The list of all your existing students’ database will be displayed below and later you can add students into the respective intake list for the University submission.</span>
                    </div>
                </b-alert>
            </div>
        </div> -->

        <div class="content-header row content_header_breadcrumb">
            <!-- <button type="button" class="btn btn-primary save_button" @click.prevent="insertFormData()">Save</button> -->
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <!-- <h2 class="content-header-title float-left mb-0">Manage Students</h2> -->
                        <h5 class="content-header-title float-left mb-0" style="margin-top: 5px">Add Individual Student</h5>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><router-link to="/">Home</router-link></li>
                                <li class="breadcrumb-item"><router-link to="/student-list">Manage Students</router-link></li>
                                <li class="breadcrumb-item active">Add Student</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
                <div class="form-group breadcrumb-right">
                    <router-link class="dt-button btn btn-primary btn-add-record ml-2" to="/add-new-multiple-student"><span>Import Excel</span>
                    </router-link>
                </div>
            </div>
        </div>

        <div class="row add-student-form-section">
            <div class="col-12">
                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">Multiple Column</h4>
                    </div>
                    <button type="button" class="btn btn-primary save_button_top" @click.prevent="insertFormData()">Save</button>

                    <div class="card-body card-body-add-student">
                        <form class="form">
                            <div class="row">
                                <div class="gridtable">
                                    <table class="table table-striped table-bordered"  id="dynamicTable">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th width="6%">Uni Ref</th>
                                                <th width="7%">First Name</th>
                                                <th width="7%">Last Name</th>
                                                <!-- <th>Email</th>
                                                <th>Mobile</th> -->
                                                <th width="5%">DOB</th>
                                                <!-- <th>Gender</th> -->
                                                <th width="8%">Nationality</th>
                                                <!-- <th>Passport No</th> -->
                                                <th width="6%">Intake</th>
                                                <th width="7%">Course Level</th>
                                                <th width="8%">Subject Name</th>
                                                <th  width="6%">Tuition fee</th>
                                                <!-- <th>Progression</th> -->
                                                <th width="7%">Commission Type</th>
                                                <th width="7%">Funding</th>
                                                <th width="3%"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row, index) in form.students" :key="index">
                                                <td width="6%">
                                                    <input type="text" id="uni_ref_no" class="form-control form-control-sm" v-model="row.uni_ref_no"/>
                                                </td> 
                                                <td width="7%">
                                                    <input type="text" id="first_name" class="form-control form-control-sm" v-model="row.first_name"/>
                                                </td>                                                      
                                                <td width="7%">
                                                    <input type="text" id="last_name" class="form-control form-control-sm" v-model="row.last_name"/>
                                                </td> 
                                                <!-- <td>
                                                    <input type="text" id="email" class="form-control form-control-sm" v-model="row.email"/>
                                                </td>                            
                                                <td>
                                                    <input type="text" id="mobile" class="form-control form-control-sm flatpickr-basic" v-model="row.mobile"/>
                                                </td>   -->
                                                <td width="5%">
                                                    <flat-pickr
                                                        id="dob"
                                                        v-model="row.dob"
                                                        :config="configs.flatpickr"
                                                        class="form-control form-control-sm"/>
                                                </td>                                            
                                                <!-- <td>
                                                    <select class="form-control form-control-sm" id="gender" v-model="row.gender">
                                                        <option hidden=""></option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </td>-->
                                                <td width="8%">
                                                    <!-- <treeselect v-model="row.nationality_id" :options="treeselect_countries" placeholder="Select Country" autocomplete="off"/> -->
                                                    <v-select v-model="row.nationality_id" :options="treeselect_countries" :reduce="item => item.id"></v-select>
                                                </td>                                                  
                                                <!-- <td>
                                                    <input type="text" id="passport_no" class="form-control form-control-sm" v-model="row.passport_no"/>
                                                </td>-->
                                                <!-- <td width="6%">
                                                    <v-select v-model="row.intake_id" :options="intake_lists" :reduce="item => item.id"></v-select>
                                                </td> -->

                                                <td width="6%">
                                                    <!-- <flat-pickr
                                                        id="dob"
                                                        v-model="row.intake_month"
                                                        :config="configs.flatpickr"
                                                        class="form-control form-control-sm"/> -->
                                                        <v-select v-model="row.intake_month" :options="monthList" :reduce="item => item.id" placeholder="Month" id="intake_month" autocomplete="off"/>
                                                        <v-select v-model="row.intake_year" :options="yearList" :reduce="item => item.id" placeholder="Year" id="intake_year" autocomplete="off"/>
                                                </td>

                                                <td width="7%">
                                                    <!-- <treeselect v-model="row.course_level_id" :options="treeselect_course_levels" placeholder="Select Course" autocomplete="off"/> -->
                                                    <v-select v-model="row.course_level_id" :options="courseLevelList" :reduce="item => item.id"></v-select>
                                                </td>                                                    
                                                <td width="8%">
                                                    <input type="text" id="subject_name" class="form-control form-control-sm" v-model="row.subject_name"/>
                                                </td>                                                    
                                                <td width="6%">
                                                    <input type="text" id="tuition_fee" class="form-control form-control-sm" v-model="row.tuition_fee"/>
                                                </td>                                                             
                                                <!-- <td>
                                                    <select class="form-control form-control-sm" id="progression" v-model="row.progression">
                                                        <option hidden=""></option>
                                                        <option value="1">Yes</option>
                                                        <option value="0">No</option>
                                                    </select>
                                                </td> -->
                                                <td width="7%">
                                                    <!-- <input type="text" id="commission_type" class="form-control form-control-sm" v-model="row.commission_type"/> -->
                                                    <!-- <treeselect v-model="row.commission_type" :options="commissionTypeList" placeholder="Select" id="commission_type" autocomplete="off"/> -->
                                                    <v-select v-model="row.commission_type" :options="commissionTypeList" :reduce="item => item.id"></v-select>
                                                </td>
                                                <td width="7%">
                                                    <!-- <input type="text" id="commission_type" class="form-control form-control-sm" v-model="row.commission_type"/> -->
                                                    <!-- <treeselect v-model="row.commission_type" :options="commissionTypeList" placeholder="Select" id="commission_type" autocomplete="off"/> -->
                                                    <v-select v-model="row.funding_source" :options="list.funding_sources" :reduce="item => item.id"></v-select>
                                                </td>                  
                                                <td class="text-center" width="3%">
                                                    <button v-if="index==0" v-on:click="add_student_form_row(index)" type="button" class="btn btn-primary btn-sm btn-block">
                                                        <plus-icon size="1.5x" class="custom-class"></plus-icon>
                                                    </button>
                                                    <button v-else v-on:click="remove_student_form_row(index)" type="button" class="btn btn-danger btn-sm btn-block">
                                                        <x-icon size="1.5x" class="custom-class"></x-icon>
                                                    </button>                                 
                                                </td>
                                            </tr>                                               
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
                <!-- <div class="card">
                    <div class="col-12 mt-2  mb-2">
                        <button type="button" class="btn btn-primary float-right" @click.prevent="insertFormData()">Save</button>
                    </div>
                </div> -->
            </div>
        </div>

    </main-layout>
</section>
</template>

<script>

import MainLayout from './MainLayout.vue';
import feather from 'feather-icons';
// import Treeselect from '@riophae/vue-treeselect';
import swal from 'bootstrap-sweetalert';
import flatPickr from 'vue-flatpickr-component';
import { PlusIcon, XIcon } from 'vue-feather-icons'
// import { BAlert } from 'bootstrap-vue';

export default{
    name: 'AddStudent',
    components:{
        MainLayout,
        // Treeselect,
        flatPickr,
        PlusIcon, XIcon,
        // BAlert
    },
    data:()=>{
        return {
            visible: true,
            list:{
                countries:[],
                course_levels:[],
                funding_sources:[
                    {id:'Self Funded', label: 'Self Funded'},
                    {id:'Sponsored', label: 'Sponsored'}
                ]
            },
            saveData: true,
            configs: {
                flatpickr: {
                    dateFormat: 'd M Y',
                    maxDate: 'today'
                }        
            },
            intake_id: '',
            form:{
                students: [{
                    uni_ref_no: '',
                    first_name:'',
                    last_name:'',
                    email:'',
                    dob:'',
                    mobile:'',
                    gender:'',
                    passport_no:'',
                    nationality_id: null,
                    intake_id: null,
                    intake_month: null,
                    intake_year: null,
                    course_level_id: null,
                    subject_name:'',
                    tuition_fee:'',
                    progression:'',
                    commission_type: 4,
                    funding_source:null
                }]
            },
            row: {
                uni_ref_no: '',
                first_name:'',
                last_name:'',
                email:'',
                dob:'',
                mobile:'',
                gender:'',
                passport_no:'',
                nationality_id: null,
                intake_id: null,
                intake_month:'',
                course_level_id: null,
                subject_name:'',
                tuition_fee:'',
                progression:'',
                commission_type: null
            },
            intake_lists:[],
            commissionTypeList:[],
            courseLevelList:[],
            monthList:[],
            yearList:[]
        };
    },
    created () {
        this.setup_urls();

        this.init_data();
        this.getMonghYearData();
        this.getStatusListByGroupCode();
    },
    methods:{
        init_data: async function(){

            var ref=this;
            var jq=this.jq();
            var url=ref.url('api/v1/agent/ajax/auth_user_info');

            try{
                var res=await jq.get(url);
                ref.list.countries=res.data.countries;
                ref.list.course_levels=res.data.course_level;
            }catch(err){
                res.msg(res.err_msg(err));
            }

        },
        getMonghYearData: async function(){
            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/mulitiple_student_inport_init_data');
            try{
                var res=await jq.get(url);
                this.monthList = res.data.months;
                this.yearList = res.data.years;

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getStatusListByGroupCode: async function(){

            var ref = this;
            var jq = this.jq();
            const params = { group_code: 'agent_commission_type_statuses' }
            var url = ref.url('api/v1/agent/ajax/get_statuses_list_by_group_code');

            try{
                var res = await jq.get(url, params);
                this.commissionTypeList = res.data.list.map(item => {
                    return {
                        id: item.id,
                        label: item.name,
                    }
                })
            }catch(err){
                res.msg(res.err_msg(err));
            }

        },
        student_form_row: ()=>{
            return {
                uni_ref_no: '',
                first_name:'',
                last_name:'',
                email:'',
                dob:'',
                mobile:'',
                gender:'',
                passport_no:'',
                nationality_id: null,
                intake_id: null,
                course_level_id: null,
                subject_name:'',
                tuition_fee:'',
                progression:'',
                commission_type: null
            }
        },
        add_student_form_row: function(){
            var ref=this;
            ref.form.students.push(ref.student_form_row());
            feather.replace();
        },
        remove_student_form_row: function (index) {

            swal({
                title: "Are you sure?",
                text: "Press Yes to confirm or Cancel",
                type: "warning",
                showCancelButton: true,
                cancelButtonClass: "btn-light",
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
            }, (isConfirm)=>{

                if(!isConfirm) return;
                this.form.students.splice(index, 1);
                

            });
        },
        insertFormData: async function () {
            var ref=this;
            // console.log(ref.url('api/v1/agent/ajax/add_student'));
            var jq=ref.jq();
            
            try {

                ref.wait_me('.add-student-form-section');

                var formData = {
                    students: ref.form.students
                }
                console.log('formData', formData)
                var res = await jq.post(ref.url('api/v1/agent/ajax/add_student'), formData);
                ref.alert(res.msg, 'success', ()=>{
                    ref.$router.push('/student-list')
                });
                
                this.student_form_row();


            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add-student-form-section', 'hide');
            }
        },
        getIntakeList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/agent/ajax/get_company_university_intake_list'));
                this.intake_lists = res.data.list.map(item => {
                    return {
                        id: item.id,
                        label: item.name
                    }
                })
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getCourseLevelList: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/agent/ajax/get_uni_course_level_list'));
                this.courseLevelList = res.data.list.map(item => {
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
    computed:{
        /* store_countries: function(){
            return this.$store.state.site.countries
        }, */
        treeselect_countries: function(){
            return this.list.countries.map(each=>{
                return {
                    id: each.id,
                    label: each.name
                }
            });
        },/* ,
        store_course_levels: function(){
            return this.$store.state.site.course_levels
        }, */
        treeselect_course_levels: function(){
            return this.list.course_levels.map(each=>{
                return {
                    id: each.id,
                    label: each.name
                }
            });
        }
    },
    mounted: function(){
        feather.replace();
        this.getIntakeList();
        this.getCourseLevelList();
    }
}
</script>

<style>

    /* .gridtable tbody{
      display: block;
      height: 300px;
      overflow-y: scroll;
    } */
    
    .gridtable thead, .gridtable tbody tr{
      display: table;
      table-layout: fixed;
      width: 100%;
    }
    .gridtable thead{
      width: calc(100% - 1.1em);
    }
    .gridtable thead{
      position: relative;
    }
    .gridtable thead th:last-child:after{
      content: ' ';
      position: absolute;
      background-color: #337ab7;
      width: 1.3em;
      height: 38px;
      right: -1.3em;
      top: 0;
      border-bottom: 2px solid #ddd;
    }

    .gridtable .table td {
        padding: 0rem 0rem;
        vertical-align: middle;
    }.gridtable .form-control-sm{
        border-radius: unset;
    }
    .gridtable.table-bordered td {
         border: 0px solid #ebe9f1; 
    }
    .icon{
        padding:5px;
        margin-top:22px;
    }
    .bg-primary{
        text-align: center;
    }

    .form-control:disabled, .form-control[readonly] {
        background-color: unset;
        opacity: 1;
    }
    .select2-container--classic .select2-selection--single, .select2-container--default .select2-selection--single {
        min-height: 2rem;
        padding: 0px;
        border: 1px solid #d8d6de;
    }

    .select2-container--default .select2-selection--single {
         background-color: #fff; 
        border: 1px solid #aaa;
         border-radius: 0px; 
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #444;
        line-height: 26px;
    }
    .select2-container--classic .select2-selection--single .select2-selection__arrow b, .select2-container--default .select2-selection--single .select2-selection__arrow b {
        background-image: url(data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23d8d6de' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='feather feather-chevron-down'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E);
        background-size: 18px 14px, 18px 14px;
        background-repeat: no-repeat;
        height: 1rem;
        padding-right: 1.5rem;
        margin-left: 0;
        margin-top: -6px;
        left: -2px;
        border-style: none;
    }
    .select2-container--classic .select2-search--dropdown .select2-search__field, .select2-container--default .select2-search--dropdown .select2-search__field {
        outline: none !important;
         border-radius: 0rem; 
        border-color: #d8d6de;
        padding: unset;
    }

    .card {
        margin-bottom: 0rem; 

    }
    .vue-treeselect--focused, .vue-treeselect--open {
        z-index: 9999999 !important;
        max-height: 150px !important;
    }
    .content_header_breadcrumb {
        position: relative;
    }
    .save_button {
        /* position: absolute; */
        position: fixed;
        top: 235px;
        right: 50px;
        z-index: 9999;
    }
    .save_button_top {
        position: absolute;
        top: 20px;
        right: 10px;
    }
</style>
