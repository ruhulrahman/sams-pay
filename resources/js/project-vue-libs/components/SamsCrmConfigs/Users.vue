<template>
<section class="base">
    <configs-header></configs-header>
    <div class="section bg-light page-holder">
        <div class="container-fluid">
            <div class="card rounded border-0 shadow">
                <div class="card-body p-3">

                    <div class="row" v-if="!flag.show_user_details">
                        <div class="col-3 border-right">
                            <div class="row">
                                <div class="col">
                                    <span class="sams-header">
                                    <i class="uil uil-building"></i>
                                    Select Office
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

                        <div class="col-9">

                            <div class="row">
                                <div class="col">
                                    <div class="bg-soft-secondary rounded-pill d-inline-flex px-2">
                                        <div class="sams-badge-text">
                                            <span v-html="cn(info, 'active_office.name', 'Loading..')"></span>
                                            Related Users
                                        </div>
                                    </div>
                                </div>
                                <div class="col text-end">
                                    <span class="badge rounded-pill bg-soft-primary hand" v-on:click="toggle_user_form()">
                                        <i class="fa fa-user-plus"></i>
                                        Add User
                                    </span>
                                </div>
                            </div>

                            <div class="row mt-3 users">
                                <div class="col">
                                    <div class="table-responsive bg-white shadow rounded">
                                        <table class="table table-sm mb-0 table-center">
                                            <thead>
                                                <tr class="bg-soft-secondary">
                                                <th scope="col" class="border-bottom">#</th>
                                                <th scope="col" class="border-bottom">Full Name</th>
                                                <th scope="col" class="border-bottom">User Type</th>
                                                <th scope="col" class="border-bottom">Department</th>
                                                <th scope="col" class="border-bottom">Email</th>
                                                <th scope="col" class="border-bottom">Status</th>
                                                <th scope="col" class="border-bottom">Options</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(user, index) in computed_users" :key="index">
                                                    <td scope="row" v-html="index+1"></td>
                                                    <td>
                                                        <span class="me-1" v-html="user.given_name"></span>
                                                        <span v-html="user.family_name"></span><br>
                                                        <span class="badge rounded-pill bg-soft-secondary" v-html="user.designation"></span>
                                                    </td>
                                                    <td v-html="cn(user, 'agent.agent_role.related_role.name')"></td>
                                                    <td v-html="cn(user, 'department.name')"></td>
                                                    <td v-html="user.agent.email"></td>
                                                    <td>
                                                        <span v-show="user.agent.status" class="badge rounded-pill bg-success">Active</span>
                                                        <span v-show="!user.agent.status" class="badge rounded-pill bg-danger">Inactive</span>
                                                    </td>
                                                    <td class="text-center" v-on:click="toggle_user_details(user)">
                                                        <i class="fa fa-search text-muted hand"></i>
                                                    </td>
                                                </tr>
                                                <tr class="bg-soft-danger" v-show="!computed_users.length">
                                                    <td colspan="7" class="text-center">
                                                        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                                                        Found no user
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <user-details
                        v-else
                        :users="computed_users"
                        :user="info.active_user"
                        :offices="computed_offices"
                        :roles="list.roles"
                        :all_users="list.users"
                        :departments="list.departments"
                        v-on:close-user-details="close_user_details"
                        v-on:change-active-user="activate_user"
                        v-on:user-details-updated="update_user_details"
                    ></user-details>

                </div>
            </div>
        </div>
    </div>

    <sidebar-form :show_sidebar="flag.show_user_form" v-on:toggle-sidebar="toggle_user_form()" title="Add New User">
        <div class="row">
            <div class="col">
                <label class="form-label">Given Name</label>
                <input type="text" class="form-control form-control-sm" placeholder="Given name" v-model="form.user.given_name">
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label">Family Name</label>
                <input type="text" class="form-control form-control-sm" placeholder="Family name" v-model="form.user.family_name">
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control form-control-sm" placeholder="Email address" v-model="form.user.email">
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label">User Type</label>
                <select class="form-control form-control-sm" v-model="form.user.role">
                    <option value="">Select user type</option>
                    <option :value="row.id" v-for="(row, index) in list.roles" v-html="row.name" :key="index"></option>
                </select>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label">Designation</label>
                <input type="email" class="form-control form-control-sm" placeholder="Designation" v-model="form.user.designation">
            </div>
        </div>

        <div v-if="form.user.role && form.user.role==2" class="row mt-2">
            <div class="col">
                <label class="form-label">Select Office</label>
                <treeselect :multiple="true" :options="computed_offices" v-model="form.user.offices" placeholder="Select country"/>
            </div>
        </div>

        <div class="row mt-2 gx-2">
            <div class="col-6">
                <button class="btn btn-secondary btn-sm w-100" v-on:click="toggle_user_form()">
                    <i class="fa fa-times fa-lg" aria-hidden="true"></i>
                    Cancel
                </button>
            </div>
            <div class="col-6">
                <button class="btn btn-primary btn-sm w-100" v-on:click="save_user_form()">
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
import Treeselect from '@riophae/vue-treeselect';
import UserDetails from './Users/UserDetails.vue';

export default{
    name: 'Users',
    components:{
        'configs-header':Header,
        SidebarForm,
        Treeselect,
        UserDetails
    },
    data:()=>{
        return {
            list:{
                offices:[],
                users:[],
                roles:[],
                departments:[]
            },
            flag:{
                show_user_form: false,
                show_user_details: false
            },
            info:{
                active_office:{},
                active_user:{}
            },
            form:{
                user:{}
            },
            config:{
                flatpickr_time:{
                //wrap: true,
                enableTime: true,
                noCalendar: true,
                dateFormat: "h:i K"
                }
            }
        }
    },
    methods:{

        init_data: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_offices');
            var users_url=ref.url('api/v1/agent/ajax/configs_users');

            try{

                ref.wait_me('.users')

                var res=await jq.get(url);
                ref.list.offices=res.data.offices;
                ref.list.working_days=res.data.working_days;
                ref.info.active_office=res.data.offices[0];

                res=await jq.get(users_url);
                ref.list.users=res.data.users;
                ref.list.roles=res.data.roles;
                ref.list.departments=res.data.departments;

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.users', 'hide')
            }

        },
        activate_office: function(office){
            this.close_user_form();
            this.close_user_details();
            this.info.active_office=this.clone(office);
        },
        toggle_user_form: function(user=null){

            var ref=this;

            ref.flag.show_user_form=!ref.flag.show_user_form;

            if(!ref.flag.show_user_form){
                ref.form.user={};      
            }else if(user){
                ref.form.user=ref.clone(user);
            }else{
                ref.form.user={
                    office_id: ref.cn(ref, 'info.active_office.id', ''),
                    given_name: '',
                    family_name: '',
                    email: '',
                    role: '',
                    designation:'',
                    offices:[]
                };
            }

        },
        close_user_form: function(){
            this.flag.show_user_form=false;
            this.form.user={};
        },
        save_user_form: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_add_user');
            var form_data=ref.form.user;

            try{

                ref.wait_me('.sidebar-form');
                var res=await jq.post(url, form_data);

                ref.alert(res.msg, 'success', async ()=>{

                    var index=ref.info.active_office.index;
                    ref.toggle_user_form();
                    await ref.init_data();
                    ref.info.active_office=ref.list.offices[index];

                });

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.sidebar-form', 'hide');
            }            

        },
        toggle_user_details: function(user=null){

            var ref=this;

            ref.flag.show_user_details=!ref.flag.show_user_details;

            if(ref.flag.show_user_details && user){
                ref.flag.show_user_details=true;
                ref.info.active_user=user;
            }else{
                ref.flag.show_user_details=false;
                ref.info.active_user={};
            }


        },
        close_user_details: function(){
            var ref=this;
            ref.flag.show_user_details=false;
            ref.info.active_user={};
        },
        activate_user: function(user_id){
            var user=this.computed_users.find(row=>{
                return row.id==user_id;
            });
            this.info.active_user=user;
        },
        update_user_details: async function(user_id){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_users');

            try{

                var res=await jq.get(url);
                ref.list.users=res.data.users;
                ref.list.roles=res.data.roles;
                ref.list.departments=res.data.departments;

                this.info.active_user=ref.list.users.find(row=>{
                    return row.id==user_id;
                });

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }

        }

    },
    computed:{
        store_countries: function(){
            return this.$store.state.site.countries;
        },
        store_agents: function(){
            var agents=this.$store.state.site.agents;

            if(agents){

                agents.forEach(row=>{
                    row.label=row.name;
                });
                return agents;

            }else return [];
        },
        computed_users: function(){

            var ao=this.info.active_office;

            return this.list.users.filter(row=>{
                return row.office_id==ao.id
            });

        },
        computed_offices: function(){

            return this.list.offices.map(row=>{
                return {
                    id: row.id,
                    label: row.name
                };
            });

        }
    },
    created: function(){
        var ref=this;
        ref.setup_urls();
        
        //ref.reset_user_form();
    },
    mounted: function(){
        var ref=this;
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
