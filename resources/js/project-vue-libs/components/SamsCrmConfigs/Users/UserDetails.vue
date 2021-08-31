<template>
<section class="user-details">

    <div class="row">
        <div class="col-3 border-right">

            <div class="row mb-2">
                <div class="col">
                    <span class="badge rounded-pill bg-soft-primary hand me-1" v-on:click="go_back_to_users()">
                        <i class="fa fa-arrow-left" aria-hidden="true"></i>
                        Go Back
                    </span>
                    <span class="sams-header">
                    <i class="uil uil-user"></i>
                    Select User
                    </span>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="widget">
                        <ul
                            class="list-unstyled sidebar-nav mb-0 user-list-widget p-2" id="navmenu-nav"
                        >
                            <li
                                class="navbar-item account-menu px-0"
                                v-for="(row_user, index) in users"
                                :key="index"
                                v-on:click="activate_user(row_user.id)"
                                :class="row_user.id==user.id?'active':''"
                            >

                                <a
                                    href="javascript:void(0)"
                                    class="navbar-link d-flex rounded shadow align-items-center p-2"
                                >
                                    
                                    <p class="mb-0 ms-2" v-html="row_user.agent.name"></p>                                             
                                    
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-9">
            <div class="row">
                <div class="col">
                    <div class="bg-soft-secondary rounded-pill d-inline-flex px-2">
                        <div class="sams-badge-text">
                            User details of: <span v-html="cn(user, 'agent.name', 'Loading..')"></span> <i class="fa fa-circle" :class="user.agent.status?'text-success':'text-danger'"></i>
                        </div>
                    </div>
                </div>
                <div class="col text-end">
                    <span class="badge rounded-pill bg-soft-primary hand" v-on:click="toggle_ud_form()">
                        <i class="fa fa-pencil" aria-hidden="true"></i>
                        Edit
                    </span>
                </div>
            </div>

            <div class="row gx-3 mt-2">
                <div class="col-2">
                    <vue-upload-avatar class="mt-1 user-avatar-uploader" :init_img="computed_user_avatar_url" v-on:confirmedUpload="upload_user_avatar"></vue-upload-avatar>
                </div>
                <div class="col-10">
                    <div class="row">
                        <div class="col-3">
                            <span class="sams-info-header">
                                Full Name
                            </span>
                            <p class="sams-info-content">
                                <span class="me-1" v-html="user.given_name"></span>
                                <span v-html="user.family_name"></span>
                            </p>
                        </div>
                        <div class="col-3">
                            <span class="sams-info-header">
                                Designation
                            </span>
                            <p class="sams-info-content">
                                <span v-html="user.designation"></span>
                            </p>
                        </div>
                        <div class="col-3">
                            <span class="sams-info-header">
                                Department
                            </span>
                            <p class="sams-info-content">
                                <span v-html="cn(user, 'department.name', 'Not Specified')"></span>
                            </p>
                        </div>
                        <div class="col-3">
                            <span class="sams-info-header">
                                Role
                            </span>
                            <p class="sams-info-content">
                                <span v-html="cn(user, 'agent.agent_role.related_role.name', 'Not Specified')"></span>
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">
                            <span class="sams-info-header">
                                Supervisor
                            </span>
                            <p class="sams-info-content" v-html="cn(user, 'supervisor_info.name', 'Not Specified')"></p>
                        </div>
                        <div class="col-3">
                            <span class="sams-info-header">
                                Joining Date
                            </span>
                            <p class="sams-info-content" v-html="user_dob(user.joining_date)"></p>
                        </div>
                        <div class="col-3">
                            <span class="sams-info-header">
                                Phone
                            </span>
                            <p class="sams-info-content" v-html="user_contact(user)"></p>
                        </div>
                        <div class="col-3">
                            <span class="sams-info-header">
                                Email
                            </span>
                            <p class="sams-info-content">
                                <span v-html="cn(user, 'agent.email', 'Not Specified')"></span>
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">
                            <span class="sams-info-header">
                                Status
                            </span>
                            <p class="sams-info-content">
                                <span v-html="experiance_status(user)"></span>
                            </p>
                        </div>
                        <div class="col-3">
                            <span class="sams-info-header">
                                Date of Birth
                            </span>
                            <p v-if="user.dob" class="sams-info-content" v-html="user_dob(user.dob)"></p>
                            <p v-else class="sams-info-content">Not Specified</p>
                        </div>
                        <div class="col-3">
                            <span class="sams-info-header">
                                Gender
                            </span>
                            <p class="sams-info-content" v-html="cn(user, 'gender', 'Not Specified')"></p>
                        </div>
                        <div class="col-3">
                            <span class="sams-info-header">
                                Marital Status
                            </span>
                            <p class="sams-info-content" v-html="cn(user, 'marital_status', 'Not Specified')"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">
                            <span class="sams-info-header">
                                Present Address
                            </span>
                            <p class="sams-info-content" v-html="cn(user, 'present_address', 'Not Specified')"></p>
                        </div>
                        <div class="col-3">
                            <span class="sams-info-header">
                                Permanent Address
                            </span>
                            <p class="sams-info-content" v-html="cn(user, 'permanent_address', 'Not Specified')"></p>
                        </div>
                        <div class="col-3">
                            <span class="sams-info-header">
                                Country
                            </span>
                            <p class="sams-info-content">
                                <span v-html="cn(user, 'contact_country.name', 'Not Specified')"></span>
                            </p>
                        </div>
                        <div class="col-3">
                            <span class="sams-info-header">
                                Religion
                            </span>
                            <p class="sams-info-content">
                                <span v-html="cn(user, 'religion', 'Not Specified')"></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <sidebar-form  :show_sidebar="flag.show_ud_form" v-on:toggle-sidebar="toggle_ud_form()" title="Edit User Details">

        <div class="row bg-soft-info">
            <div class="col text-center">
                <p class="sams-header mb-0 py-1">
                    User Primary Information
                </p>
            </div>
        </div>

        <div class="row gx-2">
            <div class="col">
                <label for="" class="form-label">
                    Given Name<span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control form-control-sm" v-model="f.ud.given_name"/>
            </div>
            <div class="col">
                <label for="" class="form-label">
                    Family Name<span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control form-control-sm" v-model="f.ud.family_name"/>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label for="" class="form-label">
                    Nick Name
                </label>
                <input type="text" class="form-control form-control-sm" v-model="f.ud.nick_name" placeholder="Nick name"/>
            </div>
        </div>
        <div class="row gx-2">
            <div class="col">
                <label for="" class="form-label">
                    Date of Birth<span class="text-danger">*</span>
                </label>
                <flat-pickr
                    :config="cfg.flatpickr_date"
                    class="form-control form-control-sm"
                    placeholder="Date of birth"
                    v-model="f.ud.dob"
                ></flat-pickr>
            </div>
            <div class="col">
                <label for="" class="form-label">
                    Gender<span class="text-danger">*</span>
                </label>
                <select class="form-control form-control-sm" v-model="f.ud.gender">
                    <option :value="null">Select Gender</option>
                    <option v-for="val in list.genders" :value="val" :key="val" v-html="val"></option>
                </select>
            </div>
        </div>
        <div class="row gx-2">
            <div class="col">
                <label for="" class="form-label">
                    Marital Status<span class="text-danger">*</span>
                </label>
                <select class="form-control form-control-sm" v-model="f.ud.marital_status">
                    <option :value="null">Select Status</option>
                    <option v-for="val in list.marital_statuses" :value="val" :key="val" v-html="val"></option>
                </select>
            </div>
            <div class="col">
                <label for="" class="form-label">
                    Religion<span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control form-control-sm" v-model="f.ud.religion" placeholder="User religion"/>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label for="" class="form-label">
                    Contact Number
                </label>
                <input type="text" class="form-control form-control-sm" v-model="f.ud.contact" placeholder="Contact number"/>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label for="" class="form-label">
                    Alt Contact Number
                </label>
                <input type="text" class="form-control form-control-sm" v-model="f.ud.alt_contact" placeholder="Alternative contact number"/>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label for="" class="form-label">
                    Present Address
                </label>
                <textarea class="form-control form-control-sm" v-model="f.ud.present_address" rows="1"  placeholder="Enter present address"></textarea>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label for="" class="form-label">
                    Permanent Address
                </label>
                <textarea class="form-control form-control-sm" v-model="f.ud.permanent_address" rows="1" placeholder="Enter permanent address"></textarea>
            </div>
        </div>

        <div class="row bg-soft-info mt-3">
            <div class="col text-center">
                <p class="sams-header mb-0 py-1">
                    User Office and Role
                </p>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col">
                <label for="" class="form-label">
                    Email Address<span class="text-danger">*</span>
                </label>
                <input type="email" class="form-control form-control-sm" v-model="f.ud.agent.email" placeholder="Enter vaild email address"/>
            </div>
        </div>

        <div class="row mt-1">
            <div class="col">
                <label for="" class="form-label">
                    Select Office<span class="text-danger">*</span>
                </label>
                <select class="form-control form-control-sm" v-model="f.ud.office_id">
                    <option value="">Select Office</option>
                    <option v-for="row in offices" :value="row.id" :key="row.id" v-html="row.label"></option>
                </select>
            </div>
        </div>

        <div class="row mt-1">
            <div class="col">
                <label for="" class="form-label">
                    Select Supervisor<span class="text-danger">*</span>
                </label>
                <select
                    class="form-control form-control-sm"
                    v-model="f.ud.supervisor_id"
                    placeholder="Select Supervisor"
                >
                    <option :value="null">Select Supervisor</option>
                    <option v-for="row in computed_supervisors" :value="row.agent.id" :key="row.agent.id" v-html="row.agent.name"></option>
                </select>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col">
                <label for="" class="form-label">
                    Designation<span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control form-control-sm" v-model="f.ud.designation" placeholder="Enter designation"/>
            </div>
        </div>

        <div class="row gx-2 mt-1">
            <div class="col">
                <label for="" class="form-label">
                    Department<span class="text-danger">*</span>
                </label>
                <select class="form-control form-control-sm" v-model="f.ud.department_id">
                    <option :value="null">Select Department</option>
                    <option v-for="row in departments" :value="row.id" :key="row.id" v-html="row.name"></option>
                </select>
            </div>
            <div class="col">
                <label for="" class="form-label">
                    Joining Date<span class="text-danger">*</span>
                </label>
                <flat-pickr
                    :config="cfg.flatpickr_date"
                    class="form-control form-control-sm"
                    placeholder="Joining Date"
                    v-model="f.ud.joining_date"
                ></flat-pickr>
            </div>
        </div>

        <div class="row gx-2 mt-1">
            <div class="col">
                <label for="" class="form-label">
                    User Type<span class="text-danger">*</span>
                </label>
                <select class="form-control form-control-sm" v-model="f.ud.agent.agent_role.role_id">
                    <option value="">Select Office</option>
                    <option v-for="row in roles" :value="row.id" :key="row.id" v-html="row.name"></option>
                </select>
            </div>
            <div class="col">
                <label for="" class="form-label">
                    Status<span class="text-danger">*</span>
                </label>
                <select class="form-control form-control-sm" v-model="f.ud.level">
                    <option value="">Select Status</option>
                    <option v-for="row in list.experience_status" :value="row.id" :key="row.id" v-html="row.label"></option>
                </select>
            </div>
        </div>

        <div v-if="f.ud.agent.agent_role && (f.ud.agent.agent_role.role_id==2 || f.ud.agent.agent_role.role_id==1)" class="row mt-2">
            <div class="col">
                <label class="form-label">Select Office</label>
                <treeselect :multiple="true" :options="offices" v-model="f.ud.offices" placeholder="Select country"/>
            </div>
        </div>

        <div class="row mt-3 gx-2">
            <div class="col-6">
                <button class="btn btn-secondary btn-sm w-100" v-on:click="toggle_ud_form()">
                    <i class="fa fa-times fa-lg" aria-hidden="true"></i>
                    Cancel
                </button>
            </div>
            <div class="col-6">
                <button class="btn btn-primary btn-sm w-100" v-on:click="save_ud_form()">
                    <i class="fa fa-save fa-lg"></i>
                    Save
                </button>
            </div>
        </div>

    </sidebar-form>

</section> 
</template>

<script>
import VueUploadAvatar from '../../VueUploadAvatar.vue';
import SidebarForm from '../../SidebarForm.vue';
import moment from 'moment';
import Treeselect from '@riophae/vue-treeselect';

export default {
    name: 'UserDetails',
    props: ['user', 'users', 'all_users', 'offices', 'roles', 'departments'],
    components:{
        VueUploadAvatar,
        SidebarForm,
        Treeselect
    },
    data: ()=>{
        return {
            list:{
                experience_status:[
                    {id: 1, label: 'Fresher'},
                    {id: 2, label: 'Intern'},
                    {id: 3, label: 'Experienced'}
                ],
                genders:[
                    'Male', 'Female', 'Others'
                ],
                marital_statuses:[
                    'Single', 'Married', 'Divorced', 'Widowed'
                ]
            },
            flag:{
                show_ud_form: false
            },
            f:{ //f for form
                ud:{
                    agent:{
                        agent_role:{
                            role_id: null
                        }
                    }
                } //ud for user details
            },
            cfg:{
                flatpickr_date:{
                    dateFormat: "d M Y"
                }
            }
        }
    },
    methods:{
        activate_user: function(user_id){
            this.close_ud_form();
            this.$emit('change-active-user', user_id);
        },
        upload_user_avatar: function(form_data){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_upload_user_avatar');

            form_data.append('agent_info_id', ref.user.id);

            ref.wait_me('.user-avatar-uploader');

            jq.ajax({
                url: url,
                data: form_data,
                processData: false,
                contentType: false,
                type: 'POST',
                success: res=>{
                    ref.user.profile_picture=res.data.profile_picture
                    ref.alert(res.msg);
                }
            }).fail(
                err=>ref.alert(ref.err_msg(err), 'error')
            ).always(()=>ref.wait_me('.user-avatar-uploader', 'hide'));

        },
        go_back_to_users: function(){
            this.$emit('close-user-details');
        },
        user_dob: date=>{
            if(date) return moment(date).format('DD MMM YYYY');
            else return null;            
        },
        user_contact: user=>{

            if(user.contact_country && user.contact){
                return '+'+user.contact_country.calling_code+' '+user.contact;
            }else if(user.contact) return user.contact;
            else return 'Not Specified';

        },
        experiance_status: function(user){

            if(user.level){

                var status=this.list.experience_status.find(row=>{
                    return row.id==user.level;
                });

                if(status) return status.label;

            }

            return 'Not Specified';

        },
        toggle_ud_form: function(){
            
            var ref=this;
            ref.flag.show_ud_form=!ref.flag.show_ud_form;

            if(ref.flag.show_ud_form){
                ref.f.ud=ref.clone(ref.user);

                if(ref.cn(ref, 'f.ud.dob', null)){
                    ref.f.ud.dob=moment(ref.f.ud.dob).format('DD MMM YYYY');
                }

                if(ref.cn(ref, 'f.ud.joining_date', null)){
                    ref.f.ud.joining_date=moment(ref.f.ud.joining_date).format('DD MMM YYYY');
                }

                if(ref.cn(ref, 'f.ud.agent.agent_office', null)){
                    
                    ref.f.ud.offices=ref.user.agent.agent_office.map(row=>{
                        return row.office_id;
                    });

                }else ref.f.ud.offices=[];
                
            }else{
                ref.f.ud={
                    agent:{
                        agent_role:{
                            role_id: null
                        }
                    },
                    offices:[]
                };
            }

        },
        close_ud_form: function(){
            this.flag.show_ud_form=false;
            this.f.ud={
                agent:{
                    agent_role:{
                        role_id: null
                    }
                },
                offices:[]
            };
        },
        save_ud_form: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url("api/v1/agent/ajax/configs_save_user_details");
            var fd=ref.f.ud;

            try{

                ref.wait_me('.sidebar-form');

                var res=await jq.post(url, fd);
                ref.alert(res.msg);
                ref.$emit('user-details-updated', fd.id);
                ref.close_ud_form();

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.sidebar-form', 'hide');
            }

        }

    },
    computed:{
        computed_user_avatar_url: function(){
            var ref=this;
            var url=ref.url(`uploads/files/profile/${ref.user.profile_picture}`);
            //console.log(url);
            return url;
        },
        computed_supervisors: function(){
            var ref=this;
            return ref.all_users.filter(row=>{

                if(row.office_id==ref.f.ud.office_id && row.agent.status==1 && row.id!=ref.f.ud.id){
                    return true;
                }else return false;

            });
        }
    },
    created: function(){
        this.setup_urls();
    }
}
</script>

<style scoped>

.user-list-widget{
  max-height: 70vh;
  overflow-x: hidden; /* Hide horizontal scrollbar */
  overflow-y: auto;
}

.user-list-widget::-webkit-scrollbar {
    width: 6px;
}
 
.user-list-widget::-webkit-scrollbar-track {
    background-color: #e4e4e4;
    border-radius: 100px;
}
 
.user-list-widget::-webkit-scrollbar-thumb {
    background-color: #2f55d4;
    border-radius: 100px;
}
</style>
