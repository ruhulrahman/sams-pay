<template>
<section class="roles">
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
                                    <i class="fa fa-id-badge" aria-hidden="true"></i>
                                    List Of Role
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
                                                v-for="role in list.roles"
                                                :key="role.id"
                                                :class="role.id==info.active_role.id?'active':''"
                                            >

                                            <div class="navbar-link rounded shadow align-items-center p-1 ps-2">

                                                <div class="row">
                                                    <div class="col-9 mt-2 hand" v-on:click="activate_role(role)">
                                                        <span v-html="role.name"></span>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-check form-switch mt-2 float-end">
                                                            <input class="form-check-input" type="checkbox" v-model="role.active" v-on:change="toggle_role_status(role)"/>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                            </div>

                                                <!-- <div
                                                    class="navbar-link rounded shadow d-flex justify-content-between align-items-center p-1 ps-2"
                                                >                                                 


                                                    
                                                </div> -->

                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div id="permissions-section" class="col">

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="bg-soft-secondary rounded-pill d-inline-flex px-2">
                                        <span class="sams-badge-text" v-html="cn(info, 'active_role.name', 'Select a ')"></span>
                                        <span class="sams-badge-text ms-1">Role Details</span>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="permissions-edit-mode" v-model="flag.permissions_is_editable"/>
                                        <label class="form-check-label" for="permissions-edit-mode">Activate Edit Mode</label>
                                    </div>
                                </div>
                                <div class="col text-end">
                                    <span
                                        class="badge bg-soft-primary rounded-pill hand"
                                        v-on:click="toggle_role_form()"
                                    >
                                        <i class="fa fa-plus-circle"></i>                                        
                                        Add New 
                                    </span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="card mt-2" v-for="row in list.permission_maps" :key="row.id">
                                        <div class="card-header border-0 d-flex justify-content-between align-items-center px-2">

                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" :value="row.id" :id="'root-id-'+row.id" v-model="list.assigned_permission_ids" :disabled="!is_editable()"/>
                                                <label class="form-check-label" :for="'root-id-'+row.id" v-html="row.label"></label>
                                            </div>

                                            <!-- <span v-html="row.label"></span> -->

                                            <div>
                                                <div class="form-check form-switch d-inline-block me-3" v-if="row.children.length && is_editable()">
                                                    <input class="form-check-input" type="checkbox" :id="'select-all-'+row.id" v-model="row.select_all" v-on:change="toggle_inner_permissions(row)">
                                                    <label class="form-check-label" :for="'select-all-'+row.id">Select All</label>
                                                </div>

                                                <span v-show="is_editable()" class="badge bg-soft-primary rounded-pill hand shadow" v-on:click="update_all_permissions()">
                                                    Save Changes
                                                </span>
                                            </div>

                                        </div>
                                        <div class="card-body p-2" v-if="row.sub_group.length">
                                            <div class="sub-group" v-for="sub_group in row.sub_group" :key="sub_group.label">
                                                <div class="row my-2">
                                                    <div class="col">
                                                        <span class="sams-header" v-html="sub_group.label+':'"></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3" v-for="children in sub_group.children" :key="children.id">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" :id="'children-id-'+children.id" :value="children.id"  v-model="list.assigned_permission_ids" :disabled="!is_editable()"/>
                                                            <label class="form-check-label" :for="'children-id-'+children.id" >
                                                                <small v-html="children.label"></small>
                                                                <!-- <small class="text-danger" v-show="children.comment" v-html="children.comment"></small> -->
                                                            </label>
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <sidebar-form :show_sidebar="flag.show_role_form" v-on:toggle-sidebar="close_role_form()" title="Add New Role">
        <div class="row mt-2">
            <div class="col">
                <label class="form-label" for="">Role Name</label>
                <input type="text" class="form-control form-control-sm" placeholder="Enter role name" v-model="form.role.name"/>
            </div>
        </div>
        <div class="row mt-2" style="min-height: 60vh;">
            <div class="col">
                <label class="form-label" for="">Select Permissions</label>
                <treeselect
                    value-consists-of="ALL_WITH_INDETERMINATE"
                    :options="list.permission_maps"
                    placeholder="Select destinations"
                    :multiple='true'
                    v-model="form.role.permission_ids"
                />
            </div>
        </div>

        <div class="row my-2 gx-2">
            <div class="col-6">
                <button class="btn btn-secondary btn-sm w-100" v-on:click="toggle_role_form()">
                    <i class="fa fa-times fa-lg" aria-hidden="true"></i>
                    Cancel
                </button>
            </div>
            <div class="col-6">
                <button class="btn btn-primary btn-sm w-100" v-on:click="save_role_form()">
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
//import SidebarForm from '../SidebarForm.vue';
import swal from 'bootstrap-sweetalert';
import SidebarForm from '../SidebarForm.vue';
import Treeselect from '@riophae/vue-treeselect';

export default {
    name: 'Roles',
    components:{
        'configs-header': Header,
        SidebarForm,
        Treeselect
    },
    data:()=>{
        return {
            list:{
                roles:[],
                company_roles:[],
                assigned_permission_ids:[],
                permission_maps:[]
            },
            info:{
                active_role:{
                    id:0
                }
            },
            flag:{
                permissions_in_edit_mode: false,
                show_role_form: false
            },
            form:{
                role:{
                    name:'',
                    permission_ids:[]
                }
            }
        };
    },
    methods:{
        init_data: async function(){
            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_roles');

            try{
                var res=await jq.get(url);
                ref.list.roles=res.data.roles;
                ref.list.company_roles=res.data.company_roles;
                ref.activate_role(res.data.roles[0]);
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }

        },
        activate_role: async function(role){
            var ref=this;
            ref.info.active_role=role;
            ref.fetch_permissions();
        },
        fetch_permissions: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_role_related_permissions');
            var qs={
                role_id: ref.info.active_role.id
            }

            try{
                ref.wait_me('#permissions-section');
                var res=await jq.get(url, qs);
                ref.list.assigned_permission_ids=res.data.assigned_permission_ids;
                ref.list.permission_maps=res.data.permission_maps;
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('#permissions-section', 'hide');
            }

        },
        is_editable: function(){
            return this.flag.permissions_is_editable;
        },
        toggle_inner_permissions: function(row){

            var ref=this;

            var all_inner_ids=row.children.map(children=>{
                return children.id;
            });

            all_inner_ids.push(row.id);

            if(row.select_all){
                ref.list.assigned_permission_ids=ref.list.assigned_permission_ids.concat(all_inner_ids);
            }else{
                ref.list.assigned_permission_ids=ref.list.assigned_permission_ids.filter(id=>{
                    return !all_inner_ids.includes(id);
                });
            }

        },
        toggle_role_status: function(role){

            var ref=this;
            var title='';

            if(role.active){
                title="To activate this disable role";
            }else{
                title="To disable this active role";
            }

            swal({
                title: title,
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
                    role.active=!role.active;
                    return;
                }

                var jq=ref.jq();
                var url=ref.url('api/v1/agent/ajax/configs_update_role_status');

                var form_data={
                    role_id: role.id,
                    active: role.active
                }

                try{

                    var res=await jq.post(url, form_data);
                    ref.alert(res.msg);
                    
                }catch(err){
                    ref.alert(ref.err_msg(err), 'error');
                    role.active=!role.active;
                }

            });

        },
        update_all_permissions: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_update_all_permissions');
            var form_data={
                role_id: ref.info.active_role.id,
                permission_ids: ref.list.assigned_permission_ids
            };

            try{
                ref.wait_me('#permissions-section');
                var res=await jq.post(url, form_data);
                ref.alert(res.msg);
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.fetch_permissions();
            }finally{
                ref.wait_me('#permissions-section', 'hide');
            }

        },
        toggle_role_form: function(){

            var ref=this;
            ref.flag.show_role_form=!ref.flag.show_role_form;

            if(!ref.flag.show_role_form){
                ref.form.role.name='';
                ref.form.role.permissions_ids=[];
            }

        },
        close_role_form: function(){

            var ref=this;
            ref.flag.show_role_form=false;

            ref.form.role.name='';
            ref.form.role.permissions_ids=[];

        },
        save_role_form: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_create_role');

            try{
                ref.wait_me('.sidebar-form');
                var res=await jq.post(url, ref.form.role);
                ref.init_data();
                ref.alert(res.msg);
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.sidebar-form', 'hide');
                ref.close_role_form();
            }

        }
    },
    computed:{
        computed_permission_map: function(){
            return [
                {'id':1,
                'label':'Some'
                }
            ];
        }
    },
    created: function(){
        var ref=this;
        ref.setup_urls();
        ref.ajax_setup('uni_api_token');
    },
    mounted: function(){
        this.init_data();
    }
}

</script>

<style scoped>
.form-check-input:checked{
    border: 1px solid #ddd !important;
}
</style>