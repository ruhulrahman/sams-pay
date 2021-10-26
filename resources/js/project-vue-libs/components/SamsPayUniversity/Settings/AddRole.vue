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
                                <li class="breadcrumb-item"><router-link to="/settings/access-roles">Access Roles</router-link></li>
                                <li class="breadcrumb-item active">Add Role</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title text-primary" v-if="!form.role.id">Add Role</h5>
                <h5 class="card-title text-primary" v-if="form.role.id">Edit Role</h5>
                <div class="form-row add_role_form">

                    <div class="col">
                        <div class="form-group">
                            <label for="role_name">
                                Role Name
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" v-model="form.role.role_name" class="form-control" id="role_name" placeholder="Enter role name">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="role_code">
                                Role Code
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" v-model="form.role.role_code" class="form-control" id="role_code" placeholder="Enter role code">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="user_type_id">
                                User Type<span class="text-danger">*</span>
                            </label>
                            <treeselect v-model="form.role.user_type_id" :options="userTypes" placeholder="Select user type" id="user_type_id" autocomplete="off" v-on:input="get_permits()"/>
                        </div>
                    </div>
                    <div class="col-md-2">

                        <button type="submit" class="btn btn-primary btn-block mt-2" v-if="!form.role.id" @click.prevent="insertFormData()">Submit</button>

                        <button type="submit" class="btn btn-primary btn-block mt-2" v-if="form.role.id" @click.prevent="updateFormData()">Update</button>

                    </div>
                </div>
                
            </div>
        </div>

        <div class="permits-cards" v-if="form.role.user_type_id">
            <div v-for="(permit, index) in list.permits" class="card mt-1" :key="index">
                <div class="card-header border-bottom p-1">
                    <b-form-checkbox class="custom-control-primary"
                        :value="permit.id"
                        v-model="form.role.permit_ids"
                    >
                        <strong class="text-primary" v-html="permit.permit_title"></strong>
                    </b-form-checkbox>
                    <b-form-checkbox
                        class="custom-control-success"
                        v-on:change="select_all_childs(permit)"
                    >
                        All
                    </b-form-checkbox>
                </div>
                <div v-if="permit.childs.length" class="card-body p-1">
                    <div class="row">
                        <div class="col-md-3" v-for="child_permit in permit.childs" :key="child_permit.id">
                            <b-form-checkbox class="custom-control-primary"
                                :value="child_permit.id"
                                v-model="form.role.permit_ids"
                            >
                                <span v-html="child_permit.permit_title"></span>
                            </b-form-checkbox>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="card mt-1">
            <div class="card-body p-1">
                <div class="alert alert-warning text-center p-1 mb-0" role="alert">
                    Please select an user type to assign role permissions.
                </div>
            </div>
        </div>

        <div class="row mt-1" v-if="form.role.user_type_id">
            <div class="col-md-12 mt-2" v-for="(permit, index) in parentPermitList" :key="index">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">
                            <span v-html="permit.text"></span>
                            <span class="pull-right">
                                <b-form-checkbox
                                    v-model="form.role.permit_ids"
                                    class="custom-control-success"
                                >
                                Select All
                                </b-form-checkbox>
                            </span>
                        </div>
                        <b-form-checkbox-group
                            v-model="form.role.permit_ids"
                            :options="permit.childs"
                            class="custom-control-success"
                        >
                        </b-form-checkbox-group>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-1">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">
                            <span>All Permits</span>
                            <span class="pull-right">
                                <b-form-checkbox
                                    v-show="!form.role.checked_all"
                                    v-model="form.role.checked_all"
                                    @change="selectAllPermissions(true)"
                                    class="custom-control-success"
                                >
                                All
                                </b-form-checkbox>
                                <b-form-checkbox
                                    v-show="form.role.checked_all"
                                    v-model="form.role.checked_all"
                                    @change="selectAllPermissions(false)"
                                    class="custom-control-success"
                                >
                                All
                                </b-form-checkbox>
                            </span>
                        </div>
                        <b-form-checkbox-group
                            v-model="form.role.permit_ids"
                            :options="permitSelectList"
                            class="custom-control-success"
                        >
                        </b-form-checkbox-group>
                        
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
import { BFormCheckbox, BFormCheckboxGroup } from 'bootstrap-vue'
import Swal from 'sweetalert2'

export default{
    name: 'AddRole',
    components:{
        MainLayout,
        Treeselect,
        BFormCheckbox,
        BFormCheckboxGroup
        // SidebarForm,
        // EditIcon,
        // Trash2Icon,
        // XIcon,
    },
    data:()=>{
        return {
            list:{
                permits:[]
            },
            roleId: '',
            selected: ['A', 'C', 'CC', 'B', 'D', 'E', 'F', 'G'],
            saveData: true,
            form: {
                role: {
                    id: '',
                    role_name: '',
                    role_code: '',
                    user_type_id: null,
                    permit_ids: [],
                    checked_all: true,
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
            const permitList = this.permitList.filter(item => item.user_type_id == this.form.role.user_type_id)
            return permitList.map(item => {
                return {
                    value: item.id,
                    text: item.permit_title,
                }
            })
        },
        parentSelectPermitList: function () {
            let parentPermitData = []
            if (this.form.role.user_type_id) {
                parentPermitData = this.parentPermitList.filter(item => item.user_type_id == this.form.role.user_type_id)
            } else {
                parentPermitData = this.parentPermitList
            }
            // console.log('parentPermitList', parentPermitList)
            return parentPermitData.map(item => {
                let childs = []
                if (item.childs) {
                    childs = item.childs.map(child => {
                        return {
                            value: child.id,
                            text: child.permit_title,
                            parent_id: child.parent_id,
                            user_type_id: child.user_type_id,
                        }
                    })
                }
                
                return {
                    value: item.id,
                    text: item.permit_title,
                    parent_id: item.parent_id,
                    user_type_id: item.user_type_id,
                    childs: childs
                }
            })
        },
    },
    created: async function(){
        this.setup_urls();
        if (this.$route.params.id) {
            this.roleId = this.hash_id(this.$route.params.id, false)[0]
           this.getEditingData(this.roleId)
        }
    },
    watch: {
        'form.role.user_type_id': function (user_type_id) {
            this.filterpermitListByUserType(user_type_id)
        },
    },
    methods:{
        filterpermitListByUserType: function (user_type_id) {
            console.log('user_type_id', user_type_id)
            const parentFilterData = this.parentPermitList.filter(item => item.user_type_id == user_type_id)
            console.log('parentFilterData', parentFilterData)
            this.parentPermitList = parentFilterData.map(item => {
                let childs = []
                if (item.childs) {
                    childs = item.childs.map(child => {
                        return {
                            value: child.id,
                            text: child.permit_title,
                            parent_id: child.parent_id,
                            user_type_id: child.user_type_id,
                        }
                    })
                }
                
                return {
                    value: item.id,
                    text: item.permit_title,
                    parent_id: item.parent_id,
                    user_type_id: item.user_type_id,
                    childs: childs
                }
            })
        },
        selectAllPermissions: function(checked_all) {
            // console.log('check_all', this.form.role.checked_all)
            if(checked_all){
                this.form.role.checked_all = true;
                if(this.form.role.checked_all){
                   this.permitSelectList.forEach(row=>{
                       this.form.role.permit_ids.push(row.value);
                   });
                } else {
                    this.form.role.permit_ids = []
                }
            } else{
                this.form.role.permit_ids = []
                this.form.role.checked_all = false;
            }
            // console.log('this.form.role.permit_ids', this.form.role.permit_ids)
        },
        update_reset: function () {
            this.form.role = {};
            this.flag.show_right_sidebar_form = !this.flag.show_right_sidebar_form;
        },
        getEditingData: async function (roleId) {
            var ref=this;
            var jq=ref.jq();
            try {
                const params = { id: roleId }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_role_item_by_id'), params);
                this.form.role = res.data.role
                this.form.role.permit_ids = res.data.rolePermit
                // console.log('this.form.role', this.form.role)
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getListData: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.role-permit-table');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_role_list'));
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
        get_permits: async function () {

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/university/ajax/get_permits_by_user_type');

            var qstr={
                user_type_id: ref.form.role.user_type_id
            };

            try {
                ref.wait_me('.permits-cards');
                var res = await jq.get(url, qstr);
                ref.list.permits=res.data.permits;

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.permits-cards', 'hide');
            }



        },
        getParentPermitList: async function () {
            var ref=this;
            var jq=ref.jq();
            var res = await jq.get(ref.url('api/v1/university/ajax/get_permits_list_by_parent'));
            this.parentPermitList = res.data.list
        },
        insertFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_insert_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/add_role'), ref.form.role);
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
                var res = await jq.post(ref.url('api/v1/university/ajax/update_role'), ref.form.role);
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

        //     this.form.role = JSON.parse(JSON.stringify(item))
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
                    var res = await jq.get(ref.url('api/v1/university/ajax/delete_role'), item);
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
        //this.getParentPermitList();
    }
}
</script>
