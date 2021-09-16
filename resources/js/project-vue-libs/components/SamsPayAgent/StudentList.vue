<template>
<section class="dashboard">
    <main-layout>
        <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <!-- <h2 class="content-header-title float-left mb-0">Add Student</h2> -->
                            <div class="content-header-left col-md-9 col-12 mb-2">
                                <div class="row breadcrumbs-top">
                                    <div class="col-12">
                                        <h2 class="content-header-title float-left mb-0">Manage Student</h2>
                                        <div class="breadcrumb-wrapper">
                                            <ol class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="index.html">Home</a>
                                                </li>
                                                <li class="breadcrumb-item"><a href="#">Add Student</a>
                                                </li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
                    <div class="form-group breadcrumb-right">
                        <a href="stadent-add.html" class="dt-button btn btn-primary btn-add-record ml-2" tabindex="0" aria-controls="DataTables_Table_0"><span>Add Multiple Students</span></a>
                    </div>
                </div>
            </div>
        
        <div class="row">
            <div class="col-12">
                <div class="card" style="overflow: hidden;overflow-x: scroll">
                    <div class="card-header">
                        <h4 class="card-title">Multiple Column</h4>
                    </div>
                    <div class="card-body">
                        <form class="form">
                            <div class="row">
                                <div class="gridtable">
                                    <table class="table table-striped table-bordered"  id="dynamicTable">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th>Uni Ref No</th>
                                                <th>First Name</th>
                                                <th>Last Name</th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th>DOB</th>
                                                <th>Gender</th>
                                                <th>Nationality</th>
                                                <th>Passport No</th>
                                                <th>Intake</th>
                                                <th>Course Level</th>
                                                <th>Subject Name</th>
                                                <th>Tuition fee</th>
                                                <th>Progression</th>
                                                <th>Commission Type</th>
                                                <th style="width: 34px;"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row, index) in form.students" :key="index">
                                                <td>
                                                    <input type="text" id="uni_ref_no" class="form-control form-control-sm" v-model="row.uni_ref_no"/>
                                                </td> 
                                                <td>
                                                    <input type="text" id="first_name" class="form-control form-control-sm" v-model="row.first_name"/>
                                                </td>                                                      
                                                <td>
                                                    <input type="text" id="last_name" class="form-control form-control-sm" v-model="row.last_name"/>
                                                </td> 
                                                <td>
                                                    <input type="text" id="email" class="form-control form-control-sm" v-model="row.email"/>
                                                </td>                            
                                                <td>
                                                    <input type="text" id="mobile" class="form-control form-control-sm flatpickr-basic" v-model="row.mobile"/>
                                                </td>  
                                                <td>
                                                    <flat-pickr
                                                        id="dob"
                                                        v-model="row.dob"
                                                        :config="configs.flatpickr"
                                                        class="form-control form-control-sm"
                                                        placeholder="DOB"/>
                                                </td>                                            
                                                <td>
                                                    <select class="form-control form-control-sm" id="gender" v-model="row.gender">
                                                        <option hidden=""></option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </td>                                                    
                                                <td>
                                                    <treeselect v-model="row.nationality_id" :options="treeselect_countries" placeholder="Select Country" autocomplete="off"/>
                                                </td>                                                  
                                                <td>
                                                    <input type="text" id="passport_no" class="form-control form-control-sm" v-model="row.passport_no"/>
                                                </td>                                                
                                                <td>
                                                    <treeselect v-model="row.intake_id" :options="intake_lists" placeholder="Select Status" id="intake_id" autocomplete="off"/>
                                                </td>                                                             
                                                <td>
                                                    <treeselect v-model="row.course_level_id" :options="treeselect_course_levels" placeholder="Select Country" autocomplete="off"/>
                                                </td>                                                    
                                                <td>
                                                    <input type="text" id="subject_name" class="form-control form-control-sm" v-model="row.subject_name"/>
                                                </td>                                                    
                                                <td>
                                                    <input type="text" id="tuition_fee" class="form-control form-control-sm" v-model="row.tuition_fee"/>
                                                </td>                                                             
                                                <td>
                                                    <select class="form-control form-control-sm" id="progression" v-model="row.progression">
                                                        <option hidden=""></option>
                                                        <option value="1">Yes</option>
                                                        <option value="0">No</option>
                                                    </select>
                                                </td>                                                    
                                                <td>
                                                    <input type="text" id="commission_type" class="form-control form-control-sm" v-model="row.commission_type"/>
                                                </td>                              
                                                <td  style="width: 34px;">
                                                    <button v-if="index==0" v-on:click="add_student_form_row(index)" type="button" class="btn btn-primary btn-sm" style="height:30px;width: 30px;margin-top: -1px;">+
                                                    </button>
                                                    <button v-else v-on:click="remove_student_form_row(index)" type="button" class="btn btn-danger btn-sm" style="height:30px;width: 30px;margin-top: -1px;">x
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
                <div class="card">
                    <div class="col-12 mt-2  mb-2">
                        <button type="button" class="btn btn-primary float-right" @click.prevent="insertFormData()">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </main-layout>
</section>
</template>

<script>

import MainLayout from './MainLayout.vue';
import feather from 'feather-icons';
import Treeselect from '@riophae/vue-treeselect';
import swal from 'bootstrap-sweetalert';
import flatPickr from 'vue-flatpickr-component';

export default{
    name: 'StudentList',
    components:{
        MainLayout,
        Treeselect,
        flatPickr
    },
    data:()=>{
        return {
            saveData: true,
            configs: {
                flatpickr: {
                    dateFormat: 'd M Y',
                }        
            },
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
                    course_level_id: null,
                    subject_name:'',
                    tuition_fee:'',
                    progression:'',
                    commission_type:''
                }]
            },
            row: [{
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
                commission_type:''
            }],
            intake_lists:[]
        };
    },
    created () {
        this.setup_urls();
    },
    methods:{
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
                commission_type:''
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
            console.log(ref.url('api/v1/agent/ajax/add_student'));
            var jq=ref.jq();
            
            try {
                var formData = {
                    students: ref.form.students
                }
                ref.wait_me('.new-agent-form');
                var res = await jq.post(ref.url('api/v1/agent/ajax/add_student'), formData);
                ref.alert(res.msg);
                // ref.form.agents = this.row
                this.$router.push('/add-student')
                this.student_form_row()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.new-agent-form', 'hide');
            }
        },

        getStatusList: async function () {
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
    },
    computed:{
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
        store_course_levels: function(){
            return this.$store.state.site.course_levels
        },
        treeselect_course_levels: function(){
            return this.store_course_levels.map(each=>{
                return {
                    id: each.id,
                    label: each.name
                }
            });
        }
    },
    mounted: function(){
        feather.replace();
        this.getStatusList();
    }
}
</script>

<style>
    .card-body{
      width: 2600px;
      /*height: 500px;*/
      overflow-x: hidden;
      /*overflow-y: scroll;*/
      padding-bottom: 0rem;
    }

    .gridtable tbody{
      display: block;
      height: 300px;
      overflow-y: scroll;
    }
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
</style>
