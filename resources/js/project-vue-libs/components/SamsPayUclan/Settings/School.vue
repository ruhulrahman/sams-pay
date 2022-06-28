<template>
<section class="school">        <div class="card bg-light-gray mb-1" v-show="flag.show_filter">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <h5>Search Filter</h5>
                    </div>
                </div>
                <div class="form-row mt-1">
                    <div class="col-md-6">
                        <input type="text" v-model="search.name" class="form-control" id="name" placeholder="School name">
                    </div>
                    <div class="col-md-3">
                        <treeselect v-model="search.active" :options="activeList" placeholder="Select status" id="course_type_id" autocomplete="off"/>
                    </div>
                    <div class="col">
                        <button class="btn btn-primary mr-50" @click="searchData()"><i data-feather='search'></i> Search</button>
                        <button class="btn btn-outline-danger" @click="ClearSearchData()"><i data-feather='x'></i> Clear</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>School List</h3>
                        <small @click="getListData()" class="cursor-pointer badge badge-pill badge-light-primary mr-1" v-html="'Total - ' + getListTotalLength(listData)"></small>
                    </div>
                    <div class="col-6 text-right">
                        <button type="button" class="btn btn-primary waves-effect waves-float waves-light" v-on:click="toggle_right_sidebar_form()">
                            <i data-feather="plus-square"></i>
                            Add New School
                        </button>
                        <button type="button" @click="toggle_filter()" class="btn btn-secondary waves-effect waves-float waves-light ml-1"><i data-feather='filter'></i></button>
                        <!-- <router-link class="btn btn-primary waves-effect waves-float waves-light" to="/settings/add-user">
                            <i data-feather="plus-square"></i>
                            Add New Region
                        </router-link> -->
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive user-role-table">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>School Name</th>
                                <th>Active</th>
                                <th class="text-center" width="205">Action</th>
                            </tr>
                        </thead>
                        <tbody v-if="listData && listData.length > 0">
                            <tr v-for="(item, index) in listData" :key="index">
                                <td v-html="index + 1"></td>
                                <td>
                                    <span v-html="item.name"></span>
                                </td>
                                <td>
                                    <b-form-checkbox
                                        v-model="item.active"
                                        v-on:change="updateActiveStatus(item)"
                                        :id="'active'+item.id"
                                        class="custom-control-success"
                                        name="check-button"
                                        switch
                                    />
                                </td>
                                <td class="text-center">

                                    <button @click="editData(item)" class="btn btn-outline-info btn-sm"  style="margin-right: 5px;">
                                        <edit-icon size="1.5x" class="custom-class"></edit-icon>
                                    </button>                                                

                                    <button @click="deleteData(item, index)" class="btn btn-outline-danger btn-sm"  style="margin-right: 5px;">
                                        <trash-2-icon size="1.5x" class="custom-class" style="color:red"></trash-2-icon>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <th colspan="4" class="text-center">
                                    <span v-if="listData === null" >Processing...</span>
                                    <span v-else >
                                        <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                        Found no data.
                                    </span>
                                </th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <sidebar-form
            :show_sidebar="flag.show_right_sidebar_form"
            v-on:toggle-sidebar="toggle_right_sidebar_form()"
            title="Add New User Role"
        >
            
            <div class="card-body add-edit-form">
                <h5 class="card-title text-primary" v-if="!form.faculty.id">Add School</h5>
                <h5 class="card-title text-primary" v-if="form.faculty.id">Edit School</h5>
                <div class="add_user_form">
                    <div class="form-group">
                        <label for="name"><b>School Name</b> <span class="text-danger">*</span></label>
                        <input type="text" v-model="form.faculty.name" class="form-control" id="name" placeholder="Enter school name">
                    </div>
                    <div class="form-group" v-if="form.faculty.id">
                        <label for="active"><b>Active</b> <span class="text-danger">*</span></label>
                        <b-form-checkbox
                            v-model="form.faculty.active"
                            :id="'active'"
                            class="custom-control-success"
                            name="check-button"
                            switch
                        />
                    </div>
                    <button type="submit" class="btn btn-success pull-right" v-if="!form.faculty.id" @click.prevent="insertFormData()">Save</button>

                    <button type="submit" class="btn btn-success pull-right" v-if="form.faculty.id" @click.prevent="updateFormData()">Update</button>

                    <button type="button" @click="formClose()" class="btn btn-outline-secondary"><x-icon size="1.5x" class="custom-class"></x-icon> Close</button>
                    
                </div>
            </div>
        </sidebar-form>
</section>
</template>

<script>

import feather from 'feather-icons';
import SidebarForm from '../../SidebarForm.vue';
import { EditIcon, Trash2Icon, XIcon } from 'vue-feather-icons'
import { BFormCheckbox } from 'bootstrap-vue'
import Treeselect from '@riophae/vue-treeselect';
// import swal from 'bootstrap-sweetalert';
import Swal from 'sweetalert2'

export default{
    name: 'School',
    metaInfo: {
        titleTemplate: 'UCLan | School'
    },
    components:{
        SidebarForm,
        EditIcon,
        Trash2Icon,
        XIcon,
        BFormCheckbox,
        Treeselect
    },
    data:()=>{
        return {
            saveData: true,
            flag:{
                show_right_sidebar_form:false,
                show_filter:false
            },
            form: {
                faculty: {
                    id: '',
                    name: '',
                    active: '',
                }
            },
            search: {
                name: '',
                active: null,
            },
            listData: null,
            activeList: [
                {
                    id: 1,
                    label: 'Active'
                },
                {
                    id: 2,
                    label: 'Inactive'
                }
            ]
        };
    },
    computed: {
    },
    created: async function(){
        this.setup_urls();
    },
    methods:{
        searchData: function() {
            this.getListData()
        },
        ClearSearchData () {
            this.search = {
                name: '',
                active: null,
            }
            this.getListData()
        },
        toggle_filter : function(){
            this.flag.show_filter=!this.flag.show_filter;
        },
        getListTotalLength: function (listData) {
            if (listData && listData.length) {
                return listData.length
            } else {
                return '0'
            }
        },
        toggle_right_sidebar_form: function(){
            this.flag.show_right_sidebar_form = !this.flag.show_right_sidebar_form;
            this.form.faculty = {}
        },
        update_reset: function () {
            this.form.faculty = {};
            this.flag.show_right_sidebar_form = !this.flag.show_right_sidebar_form;
        },
        formClose: function() {
            this.toggle_right_sidebar_form()
        },
        getListData: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.user-role-table');
                const params = Object.assign({}, this.search)
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_faculty_list'), params);
                if (res.data.list.length) {
                    this.listData = res.data.list.map(item => {
                        const objData = { active : item.active == 1 ? true : false }
                        return Object.assign({}, item, objData)
                    })
                } else {
                    this.listData = []
                }
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.user-role-table', 'hide');
            }
        },
        insertFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.add-edit-form');
                var res = await jq.post(ref.url('api/v1/uclan/ajax/store_faculty_data'), ref.form.faculty);
                this.getListData()
                ref.alert(res.msg);
                this.update_reset()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add-edit-form', 'hide');
            }
        },
        updateActiveStatus: async function (item) {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.wait_me_edit_form');
                var res = await jq.post(ref.url('api/v1/uclan/ajax/update_faculty_active_status'), item);
                ref.alert(res.msg);

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_edit_form', 'hide');
            }
        },
        updateFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.add-edit-form');
                var res = await jq.post(ref.url('api/v1/uclan/ajax/update_faculty_data'), ref.form.faculty);
                this.getListData()
                ref.alert(res.msg);
                this.update_reset()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add-edit-form', 'hide');
            }
        },
        editData: function (item) {
            this.toggle_right_sidebar_form()
            this.saveData = false

            this.form.faculty = JSON.parse(JSON.stringify(item))
        },
        deleteData: async function (item, index) {

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Delete!',
                html: "Are you sure to delete?",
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
        deleteDataConfirm: async function(item, index){

            var ref=this;
            var jq=ref.jq();

            var form_data={
                id: item.id
            }

            try{

                var res = await jq.post(
                    ref.url('api/v1/uclan/ajax/delete_faculty_data'), form_data
                );

                this.listData.splice(index, 1);
                ref.alert(res.msg);

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }

        }
    },
    mounted: function(){
        feather.replace();
        this.getListData();
    }
}
</script>
