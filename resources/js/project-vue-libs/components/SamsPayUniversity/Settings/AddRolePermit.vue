<template>
<section class="role-permit">
    <main-layout>

        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Settings</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><router-link to="/">Dashboard</router-link></li>
                                <li class="breadcrumb-item"><router-link to="/settings/role-permit-list">Role Permit</router-link></li>
                                <li class="breadcrumb-item active">Add Role Permit</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title text-primary" v-if="!form.role_permit.id">Add Role Permit</h5>
                <h5 class="card-title text-primary" v-if="form.role_permit.id">Edit Role Permit</h5>
                <div class="row add_role_permit_form">
                    <!-- <div class="col">
                        <div class="form-group">
                            <label for="role_id">Role</label>
                            <treeselect v-model="form.role_permit.role_id" :options="roleList" placeholder="Select role" id="role_id" autocomplete="off"/>
                        </div>
                    </div> -->
                    <div class="col">
                        <div class="form-group">
                            <label for="role_name">Role Name</label>
                            <input type="text" v-model="form.role_permit.role_name" class="form-control" id="role_name" placeholder="Enter role name">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="role_code">Role Code</label>
                            <input type="text" v-model="form.role_permit.role_code" class="form-control" id="role_code" placeholder="Enter role code">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="user_type_id">User Type <span class="text-danger">*</span></label>
                            <treeselect v-model="form.role_permit.user_type_id" :options="userTypes" placeholder="Select user type" id="user_type_id" autocomplete="off"/>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- <div class="col-4" v-if="form.role_permit.user_type_id">
                        <div class="form-group">
                            <label for="permit_ids">Permit</label>
                            <treeselect v-model="form.role_permit.permit_ids" :options="permitSelectList" multiple placeholder="Select permit" id="permit_ids" autocomplete="off"/>
                        </div>
                    </div> -->
                    <!-- <div class="col-4">
                        <div v-for="(permit, index) in permitList" :key="index">
                            <h4 v-if="permit.child" v-html="permit.permit_title"></h4>
                            <div v-if="permit.child">
                                <div v-for="(child, index2) in permit.child" :key="index2">
                                    <div class="demo-inline-spacing">
                                    </div>
                                </div>
                            </div>
                            <h4 v-if="!permit.child" v-html="permit.permit_title"></h4>
                        </div>
                    </div> -->
                    <div class="col-4" v-for="(permit, index) in parentPermitSelectList" :key="index">
                        <h4 v-html="permit.text"></h4>
                        <!-- <p>{{ permit.parent }}</p> -->
                        <b-form-checkbox-group
                            v-model="form.role_permit.permit_ids"
                            :options="parentPermitSelectList"
                            class="custom-control-success"
                        >
                        </b-form-checkbox-group>
                    </div>
                </div>
                <div class="row mt-1">
                    <div class="col-4">
                        <h4>All Permits</h4>
                        <b-form-checkbox-group
                            v-model="form.role_permit.permit_ids"
                            :options="permitSelectList"
                            class="custom-control-success"
                        >
                        </b-form-checkbox-group>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <button type="submit" class="btn btn-success pull-right" v-if="!form.role_permit.id" @click.prevent="insertFormData()">Save</button>
                        <button type="submit" class="btn btn-success pull-right" v-if="form.role_permit.id" @click.prevent="updateFormData()">Update</button>
                    <!-- <button type="button" @click="formClose()" class="btn btn-outline-secondary"><x-icon size="1.5x" class="custom-class"></x-icon> Close</button> -->
                    </div>
                </div>
            </div>
        </div>
    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
import Treeselect from '@riophae/vue-treeselect';
// import SidebarForm from '../../SidebarForm.vue';
// import { XIcon } from 'vue-feather-icons'
// import swal from 'bootstrap-sweetalert';
import { BFormCheckboxGroup } from 'bootstrap-vue'
import Swal from 'sweetalert2'

export default{
    name: 'RolePermit',
    components:{
        MainLayout,
        Treeselect,
        BFormCheckboxGroup
        // SidebarForm,
        // EditIcon,
        // Trash2Icon,
        // XIcon,
    },
    data:()=>{
        return {
            roleId: '',
            selected: ['A', 'C', 'CC', 'B', 'D', 'E', 'F', 'G'],
            saveData: true,
            flag:{
                show_right_sidebar_form:false
            },
            form: {
                role_permit: {
                    id: '',
                    role_name: '',
                    role_code: '',
                    user_type_id: null,
                    permit_ids: [],
                }
            },
            listData: [],
            roleList:[],
            permitList:[],
            parentPermitList:[],
            withoutParentPermitList:[],
            userTypes:[],
        };
    },
    computed: {
        permitSelectList: function () {
            const permitList = this.permitList.filter(item => item.user_type_id == this.form.role_permit.user_type_id)
            return permitList.map(item => {
                return {
                    value: item.id,
                    text: item.permit_title,
                }
            })
        },
        parentPermitSelectList: function () {
            const parentPermitList = this.parentPermitList.filter(item => item.user_type_id == this.form.role_permit.user_type_id)
            return parentPermitList.map(item => {
                return {
                    value: item.id,
                    text: item.permit_title,
                    parent_id: item.parent_id,
                    permit_code: item.permit_code,
                    active: item.active,
                }
            })
        }
    },
    created: async function(){
        this.setup_urls();
        if (this.$route.params.id) {
            this.roleId = this.hash_id(this.$route.params.id, false)[0]
           this.getEditingData(this.roleId)
        }
    },
    watch: {
        // 'form.role_permit.user_type_id': function (value) {
        //     console.log('value', value)
        //     this.permitSelectList = this.getPermitSelectList(value)
        // },
    },
    methods:{
        toggle_right_sidebar_form: function() {
            this.flag.show_right_sidebar_form = !this.flag.show_right_sidebar_form;
            this.form.role_permit = {}
        },
        update_reset: function () {
            this.form.role_permit = {};
            this.flag.show_right_sidebar_form = !this.flag.show_right_sidebar_form;
        },
        formClose: function() {
            this.toggle_right_sidebar_form()
        },
        getEditingData: async function (roleId) {
            var ref=this;
            var jq=ref.jq();
            try {
                const params = { id: roleId }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_role_item_by_id'), params);
                this.form.role_permit = res.data.role
                this.form.role_permit.permit_ids = res.data.rolePermit
                console.log('this.form.role_permit', this.form.role_permit)
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getListData: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.role-permit-table');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_role_permit_list'));
                this.listData = res.data.list
                // console.log('this.listData', this.listData)
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.role-permit-table', 'hide');
            }
        },
        getRoleList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                const params = { group_code: 'role_user_types' }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_statuses_by_groups'), params);
                const userTypeList = res.data.statuses.filter(item => item.code == 'role_user_type_university')

                if(userTypeList[0] && userTypeList[0].roles){

                    this.roleList = userTypeList[0].roles.map(item => {
                        return {
                            id: item.id,
                            label: item.role_name
                        }
                    });

                }else{
                    this.roleList=[];
                }

            } catch (err) {
                // console.log('here...');
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getUserTypeList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                const params = { group_code: 'role_user_types' }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_statuses_by_groups'), params);

                this.userTypes = res.data.statuses.map(item => {
                    return {
                        id: item.id,
                        label: item.name,
                    }
                })
                this.userTypes.shift()
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getPermitList: async function () {
            var ref=this;
            var jq=ref.jq();
            var res = await jq.get(ref.url('api/v1/university/ajax/get_permits_list_by_parent_group'));
            this.permitList = res.data.list
            this.parentPermitList = res.data.list.filter(item => item.parent_id != null)
            this.withoutParentPermitList = res.data.list.filter(item => item.parent_id == null)
        },
        insertFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_insert_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/add_role_permit'), ref.form.role_permit);
                this.$router.push('/settings/role-permit-list')
                ref.alert(res.msg);
                this.update_reset()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_insert_form', 'hide');
            }
        },
        updateFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.wait_me_edit_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/update_role_permit'), ref.form.role_permit);
                this.$router.push('/settings/role-permit-list')
                ref.alert(res.msg);
                this.update_reset()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_edit_form', 'hide');
            }
        },
        // editData: function (item) {
        //     this.toggle_right_sidebar_form()
        //     this.saveData = false

        //     this.form.role_permit = JSON.parse(JSON.stringify(item))
        // },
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
        deleteDataConfirm: async function (item, index) {
            var ref=this;
                var jq=ref.jq();
                try {
                    var res = await jq.get(ref.url('api/v1/university/ajax/delete_role_permit'), item);
                    this.listData.splice(index, 1)
                    ref.alert(res.msg)
                } catch (err) {
                    ref.alert(ref.err_msg(err), 'error');
                }
        },
    },
    mounted: function(){
        feather.replace();
        this.getUserTypeList();
        this.getPermitList();
        // this.getListData();
        // this.getRoleList();
    }
}
</script>
