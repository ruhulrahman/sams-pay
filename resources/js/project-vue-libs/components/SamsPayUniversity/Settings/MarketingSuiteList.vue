<template>
<section class="intake-list">
    <main-layout>

        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Settings</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><router-link to="/">Dashboard</router-link></li>
                                <li class="breadcrumb-item active">Marketing Suite List</li>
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
                        <h3>Marketing Suite List</h3>
                    </div>
                    <div class="col-6 text-right">
                        <button type="button" class="btn btn-primary waves-effect waves-float waves-light" v-on:click="add_new_marketing_suite()">
                            <i data-feather="plus-square"></i>
                            Add New Marketing Suite
                        </button>
                        <!-- <router-link class="btn btn-primary waves-effect waves-float waves-light" to="/settings/add-intake">
                            <i data-feather="plus-square"></i>
                            Add New Region
                        </router-link> -->
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive intake-list-table">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="1%">#</th>
                                <th width="40%">Subject</th>
                                <th width="10%">Receivers</th>
                                <th width="10%">Draft At</th>
                                <th width="10%">Sent At</th>
                                <th width="20%" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody v-if="listData && listData.length > 0">
                            <tr v-for="(item, index) in listData" :key="index">
                                <td v-html="index + 1"></td>
                                <td>
                                    <span v-html="item.subject"></span>
                                </td>
                                <td>
                                    <span v-html="item.total_receiver"></span>
                                </td>
                                <td>
                                    <span v-html="dDate(item.draft_at)"></span>
                                </td>
                                <td class="total-agents text-center">-</td>
                                <td class="text-right">

                                    <button v-show="cn(item, 'verification_status.code', null) && item.verification_status.code=='uploaded_bulk_student'" class="btn btn-outline-warning btn-sm" v-on:click="verify_bulk_students(item)"  style="margin-right: 5px;" v-tooltip="'Varify'">
                                        <user-check-icon size="1.5x" class="custom-class"></user-check-icon>
                                    </button>

                                    <button @click="editData()" class="btn btn-outline-info btn-sm"  style="margin-right: 5px;">
                                        <edit-icon size="1.5x" class="custom-class"></edit-icon>
                                    </button>                                                

                                    <button @click="deleteData(item, index)" class="btn btn-outline-danger btn-sm"  style="margin-right: 5px;">
                                        <trash-2-icon size="1.5x" class="custom-class" style="color:red"></trash-2-icon>
                                    </button>

                                    <button @click="intake_email(item)" class="btn btn-outline-danger btn-sm"  style="margin-right: 5px;">
                                        <mail-icon size="1.5x" class="custom-class"></mail-icon>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <th colspan="10" class="text-center">
                                    <span v-if="listData === null" >Processing...</span>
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
                        @input="searchData"
                        >
                    </b-pagination>
                </div>
            </div>
        </div>
    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
import { EditIcon, Trash2Icon, UserCheckIcon, MailIcon} from 'vue-feather-icons'
import { BPagination } from 'bootstrap-vue';
// import swal from 'bootstrap-sweetalert';
import Swal from 'sweetalert2'
import swal from 'bootstrap-sweetalert';

export default{
    name: 'IntakeList',
    components:{
        MainLayout,
        EditIcon,
        Trash2Icon,
        UserCheckIcon,
        MailIcon,
        BPagination
    },
    data:()=>{
        return {
            saveData: true,
            filterCountData: {},
            flag:{
                show_add_intake_form:false
            },
            form: {
                intake: {
                    id: '',
                    uni_id: null,
                    status: null,
                    name: '',
                    intake_month: null,
                    start_date: '',
                    end_date: '',
                    year: '',
                    month: '',
                }
            },
            statusTreeSlectList: [],
            configs: {
                flatpickr: {
                    dateFormat: 'd M Y',
                }        
            },
            intakeCountryList: [],
            listData: null,
            statusList:[]
        };
    },
    computed: {
        intakeExcludedCountry: function () {
            var ref = this;
            if (ref.cn(ref.form.intake, 'id', null)) {
                var country_ids = []
                ref.listData.forEach(item => {
                    if (item.id == ref.form.intake.id) {
                        return ;
                    }

                    item.intake_countries.forEach(country => {
                        country_ids.push(country.country_id);
                    })
                })
                return this.countryList.filter(item => {
                    return !country_ids.includes(item.id);
                })
            } else {
                return this.countryList
            }
        },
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
    created: async function(){
        this.setup_urls();
    },
    methods:{
        async searchData () {
            this.getListData()
        },
        getListData: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.intake-list-table');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_marketing_suite_list_data'));
                this.listData = res.data.list.data
                this.paginationData(res.data.list)
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.intake-list-table', 'hide');
            }
        },
        updateFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.wait_me_edit_form');
                const yearData = this.yearList.find(item => item.id == ref.form.intake.year)
                const params = Object.assign({}, ref.form.intake, { year: yearData.label })
                var res = await jq.post(ref.url('api/v1/university/ajax/update_university_intake'), params);
                this.getListData()
                ref.alert(res.msg);
                this.update_reset()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_edit_form', 'hide');
            }
        },
        add_new_marketing_suite: function () {
            this.$router.push('/settings/marketing-suite')
        },
        editData: function () {
            this.$router.push('/settings/marketing-suite')
        },
        deleteData: async function (item, index) {
            // swal({
            //     title: "Are you sure to delete?",
            //     // text: "Press Yes to confirm or Cancel",
            //     html: "Press Yes to delete <b>" + this.dMonth(item.intake_month) + "</b>",
            //     type: "warning",
            //     showCancelButton: true,
            //     cancelButtonClass: "btn-light",
            //     confirmButtonClass: "btn-danger",
            //     confirmButtonText: "Yes",
            //     cancelButtonText: "Cancel",
            // }, (isConfirm)=>{
            //     if(!isConfirm) return;
            //     this.deleteDataConfirm(item, index)
            // });

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Delete!',
                html: "Are you sure to delete <b>"+ this.dMonth(item.intake_month) + "</b>?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    this.deleteDataConfirm(item, index)
                }
            })
        },
        deleteDataConfirm: async function (item, index) {
            var ref=this;
                var jq=ref.jq();
                try {
                    var res = await jq.get(ref.url('api/v1/university/ajax/delete_intake_data'), item);
                    this.listData.splice(index, 1)
                    ref.alert(res.msg)
                } catch (err) {
                    ref.alert(ref.err_msg(err), 'error');
                }
        },
        intake_email: async function(item){

            var ref=this;
            var jq=ref.jq();

            ref.wait_me('.table-responsive');

            try {
                const params = Object.assign({}, { intake_id: item.id });
                var response = await jq.post(ref.url('api/v1/university/ajax/intake_email'), params);
                this.getListData();
                swal("Intake Email Send!", response.msg, "success")

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.table-responsive', 'hide');
            }

        }
    },
    mounted: function(){
        feather.replace();
        this.getListData();
    }
}
</script>
