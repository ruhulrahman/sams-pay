<template>
<section class="base">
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
                                    <i class="uil uil-building"></i>
                                    List Of Office
                                    </span>
                                </div>
                                <div class="col-4 text-end">
                                    <span class="badge rounded-pill bg-primary hand" v-on:click="toggle_office_form()">Add Office</span>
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

                        <div class="col-6 border-right">
                            <div class="row">
                                <div class="col">
                                    <div class="bg-soft-secondary rounded-pill d-inline-flex px-2">
                                        <span class="sams-badge-text" v-html="cn(info, 'active_office.name', 'Loading..')"></span>
                                    </div>
                                </div>
                                <div class="col text-end">
                                    <a href="javascript:void(0)" class="btn btn-sm btn-icon btn-pills btn-outline-primary mb-2" v-on:click="toggle_office_form(info.active_office)">
                                        <i class="fa fa-pencil fa-lg" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                            <div v-if="cn(info, 'active_office.name', null)" class="office-details">
                                <div class="row mt-2">
                                    <div class="col-7">
                                        <span class="info-header">Office Type</span>
                                        <h3 class="info-content" v-html="info.active_office.officetype"></h3>
                                    </div>
                                    <div class="col-5">
                                        <span class="info-header">Office Country</span>
                                        <h3 class="info-content" v-html="info.active_office.country_name"></h3>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-7">
                                        <span class="info-header">Office Address</span>
                                        <h3 class="info-content" v-html="info.active_office.address"></h3>
                                    </div>
                                    <div class="col-5">
                                        <span class="info-header">Branch Manager</span>
                                        <h3 class="info-content" v-html="cn(info, 'active_office.contact.name', 'Not Specified')"></h3>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-7">
                                        <span class="info-header">Email</span>
                                        <h3 class="info-content" v-html="info.active_office.email"></h3>
                                    </div>
                                    <div class="col-5">
                                        <span class="info-header">Working Hour</span>
                                        <h3 class="info-content">
                                            <span v-html="cn(info, 'active_office.working_start')"></span>
                                            to
                                            <span v-html="cn(info, 'active_office.working_end')"></span>
                                        </h3>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-7">
                                        <span class="info-header">Telephone</span>
                                        <h3 class="info-content" v-if="cn(info, 'active_office.telephone_code', null)">
                                            <span v-html="cn(info, 'active_office.telephone_code')"></span>
                                            -
                                            <span v-html="cn(info, 'active_office.telephone')"></span>
                                        </h3>
                                        <h3 class="info-content" v-else>
                                            <span v-html="cn(info, 'active_office.telephone', 'Not Specified')"></span>
                                        </h3>
                                    </div>
                                    <div class="col-5">
                                        <span class="info-header">Timezone</span>
                                        <h3 class="info-content" v-html="cn(info, 'active_office.timezone')"></h3>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-7">
                                        <span class="info-header">Mobile</span>
                                        <h3 class="info-content" v-if="cn(info, 'active_office.mobile_code', null)">
                                            <span v-html="cn(info, 'active_office.mobile_code')"></span>
                                            -
                                            <span v-html="cn(info, 'active_office.mobile')"></span>
                                        </h3>
                                        <h3 class="info-content" v-else>
                                            <span v-html="cn(info, 'active_office.mobile', 'Not Specified')"></span>
                                        </h3>
                                    </div>
                                    <div class="col-5">
                                        <span class="info-header">Weekly Holidays</span>
                                        <h3 class="info-content">
                                            <span
                                                class="badge rounded-pill bg-soft-dark me-1"
                                                v-for="(holyday, index) in holidays" :key="index" v-html="holyday"
                                            ></span>
                                            <span v-show="!holidays.length">Not Specified</span>
                                        </h3>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-7">
                                        <span class="info-header">Website</span>
                                        <h3 class="info-content" v-html="cn(info, 'active_office.website', 'Not Specified')"></h3>
                                    </div>
                                    <div class="col-5">
                                        <span class="info-header">Staff Size</span>
                                        <h3 class="info-content" v-html="info.active_office.office_staff.length"></h3>
                                    </div>
                                </div>
                            </div> <!--End of class="office-details"-->

                            <div class="row mt-3">
                                <div class="col">
                                    <div class="bg-soft-secondary rounded-pill d-inline-flex px-2">
                                        <span class="sams-badge-text">
                                            Social Media Channels
                                        </span>
                                    </div>
                                </div>
                                <div class="col text-end">
                                    <a href="javascript:void(0)" class="btn btn-sm btn-icon btn-pills btn-outline-primary mb-2" v-on:click="toggle_social_form()">
                                        <i class="fa fa-lg" aria-hidden="true" :class="flag.show_social_form?'fa-minus':'fa-plus'"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="table-responsive bg-white shadow rounded mt-1">
                                        <table class="table mb-0 table-center table-sm">
                                            <thead>
                                                <tr class="bg-soft-secondary">
                                                <th scope="col" class="border-bottom">#</th>
                                                <th scope="col" class="border-bottom">Channel Name</th>
                                                <th scope="col" class="border-bottom">Channel Link</th>
                                                </tr>
                                            </thead>
                                            <tbody v-if="computed_office_sm_channels.length">
                                                <tr v-for="(row, key) in computed_office_sm_channels" :key="key">
                                                    <td scope="row" v-html="key+1"></td>
                                                    <td v-html="row.name"></td>
                                                    <td v-html="row.url"></td>
                                                </tr>
                                            </tbody>
                                            <tbody v-else>
                                                <tr class="bg-soft-warning">
                                                    <td colspan="3" class="text-center">
                                                        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                                                        Found no social link
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-3">
                            <div class="row">
                                <div class="col">
                                    <div class="bg-soft-secondary rounded-pill d-inline-flex px-2">
                                        <span class="sams-badge-text">
                                            Working Hour
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <div class="table-responsive bg-white shadow rounded mt-1">
                                        <table class="table mb-0 table-center table-sm">
                                            <tbody>
                                                <tr v-for="(val, key) in list.working_days" :key="key">
                                                    <!-- <td scope="row" v-html="key+1"></td> -->
                                                    <td v-html="val" class="ps-2"></td>
                                                    <td>
                                                        <div v-if="info.active_office.working_days.includes(val)">
                                                            <small v-html="info.active_office.working_start"></small> - <small v-html="info.active_office.working_end"></small>
                                                        </div>
                                                        <div class="text-danger" v-else>
                                                            <small>Closed</small> 
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <sidebar-form :show_sidebar="flag.show_new_office_form" v-on:toggle-sidebar="close_office_form()" title="Add / Edit Office">
        <div class="row mt-2">
            <div class="col">

                <label class="form-label d-block">Office Type</label>


                <div class="form-check form-check-inline">
                    <input name="officetype" class="form-check-input" type="radio" id="radio-head-office" value="Head Office" v-model="form.office.officetype"/>
                    <label class="form-check-label" for="radio-head-office">Head Office</label>
                </div>

                <div class="form-check form-check-inline">
                    <input name="officetype" class="form-check-input" type="radio" id="radio-branch-office" value="Branch Office" v-model="form.office.officetype"/>
                    <label class="form-check-label" for="radio-branch-office">Branch Office</label>
                </div>

            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label">
                    Office Name<span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control form-control-sm" placeholder="Enter office name" v-model="form.office.name"/>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label">
                    Office Short Name
                </label>
                <input type="text" class="form-control form-control-sm" placeholder="Enter office short name" v-model="form.office.short_name"/>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label" >
                    Office Country<span class="text-danger">*</span>
                </label>
                <!-- <select class="form-control form-control-sm">
                    <option value="">Select County</option>
                    <option v-for="(row, index) in store_countries" :key="index" :value="row.id" v-html="row.name"></option>
                </select> -->
                <treeselect :options="store_countries" v-model="form.office.country_id" placeholder="Select country"/>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label">
                    Business Email<span class="text-danger">*</span>
                </label>
                <input type="email" class="form-control form-control-sm" placeholder="Enter email address" v-model="form.office.email"/>
            </div>
        </div>
        <div class="row mt-2 gx-2">
            <label class="form-label">
                Telephone
            </label>
            <div class="col">
                <select class="form-control form-control-sm" v-model="form.office.telephone_code">
                    <option value="">Select Country</option>
                    <option v-for="(row, index) in store_countries" :key="index" :value="row.phone_code_value" v-html="row.phone_code"></option>
                </select>
            </div>
            <div class="col">
                <input type="text" class="form-control form-control-sm" placeholder="Phone number" v-model="form.office.telephone"/>
            </div>
        </div>
        <div class="row mt-2 gx-2">
            <label class="form-label">
                Mobile
            </label>
            <div class="col">
                <select class="form-control form-control-sm" v-model="form.office.mobile_code">
                    <option value="">Select Country</option>
                    <option v-for="(row, index) in store_countries" :key="index" :value="row.phone_code_value" v-html="row.phone_code"></option>
                </select>
            </div>
            <div class="col">
                <input type="text" class="form-control form-control-sm" placeholder="Mobile number" v-model="form.office.mobile"/>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label">
                    Website<span class="text-danger">*</span>
                </label>
                <input type="email" class="form-control form-control-sm" v-model="form.office.website" placeholder="Enter website URL"/>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label">
                    Address<span class="text-danger">*</span>
                </label>
                <textarea rows="1" class="form-control form-control-sm" placeholder="Address..." v-model="form.office.address"></textarea>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label">
                    City<span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control form-control-sm" placeholder="City name" v-model="form.office.city"/>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col">
                <label class="form-label">
                    Working Hour<span class="text-danger">*</span>
                </label>
                <div class="input-group">
                <flat-pickr
                    :config="config.flatpickr_time"
                    class="form-control form-control-sm"
                    placeholder="Start"
                    v-model="form.office.working_start"
                ></flat-pickr>
                <flat-pickr
                    :config="config.flatpickr_time"
                    class="form-control form-control-sm"
                    placeholder="End"
                    v-model="form.office.working_end"
                ></flat-pickr>
                </div>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col">
                <label class="form-label" >
                    Branch Manager<span class="text-danger">*</span>
                </label>
                <treeselect v-model="form.office.contact_person" :options="store_agents" placeholder="Select branch manager" autocomplete="false"/>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col">
                <label class="form-label">
                Set Timezone<span class="text-danger">*</span>
                </label>
                <select class="form-control form-control-sm" v-model="form.office.timezone">
                <option value="" disabled="" selected="">
                    Select Timezone
                </option>
                <option v-for="(row, index) in list.timezones" :key="index" :value="row.offset" v-html="row.text"></option>
                </select>
            </div>
        </div>


        <div class="row mt-2">
            <div class="col">
                <label class="form-label d-block">
                Working Days<span class="text-danger">*</span>
                </label>

                <div class="form-check form-check-inline" v-for="value in list.working_days" :key="value">
                    <input name="working_days" class="form-check-input" type="checkbox" v-model="form.office.working_days" :value="value" :id="value">
                    <label class="form-check-label" :for="value" v-html="value"></label>
                </div>

            </div>
        </div>

        <div class="row mt-2">
            <div class="col">
                <span class="sams-header">
                    Billing Related information:
                </span>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col">
                <label class="form-label">
                    Billing Address
                </label>
                <textarea rows="1" class="form-control form-control-sm" placeholder="Address..."></textarea>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col">
                <label class="form-label">
                    Billing Email
                </label>
                <input type="email" class="form-control form-control-sm" placeholder="Enter email address"/>
            </div>
        </div>

        <div class="row mt-2 gx-2">
            <label class="form-label">
                Billing Phone
            </label>
            <div class="col">
                <select class="form-control form-control-sm">
                    <option value="">Select Country</option>
                    <option v-for="(row, index) in store_countries" :key="index" :value="row.id" v-html="row.phone_code"></option>
                </select>
            </div>
            <div class="col">
                <input type="text" class="form-control form-control-sm" placeholder="Phone number"/>
            </div>
        </div>

        <div class="row mt-2 gx-2">
            <div class="col-6">
                <button class="btn btn-secondary btn-sm w-100" v-on:click="toggle_office_form()">
                    <i class="fa fa-times fa-lg" aria-hidden="true"></i>
                    Cancel
                </button>
            </div>
            <div class="col-6">
                <button class="btn btn-primary btn-sm w-100" v-on:click="save_office_form()">
                    <i class="fa fa-save fa-lg"></i>
                    Save
                </button>
            </div>
        </div>

    </sidebar-form>

    <sidebar-form :show_sidebar="flag.show_social_form" v-on:toggle-sidebar="close_social_form()" title="Edit Social Information">
        <div class="row">
            <div class="col">
                <label class="form-label">Facebook</label>
                <div class="form-icon position-relative">
                    <i class="fa fa-facebook icon-sm icons"></i>
                    <input type="text" class="form-control ps-5" placeholder="ex. http://www.facebook.com/username" v-model="form.social.facebook"/>
                </div>
            </div>
        </div>
        <div class="row mt-1">
            <div class="col">
                <label class="form-label">Linkedin</label>
                <div class="form-icon position-relative">
                    <i class="fa fa-linkedin icon-sm icons"></i>
                    <input type="text" class="form-control ps-5" placeholder="ex. http://www.linkedin.com/in..." v-model="form.social.linkedin"/>
                </div>
            </div>
        </div>
        <div class="row mt-1">
            <div class="col">
                <label class="form-label">Instagram</label>
                <div class="form-icon position-relative">
                    <i class="fa fa-instagram icon-sm icons"></i>
                    <input type="text" class="form-control ps-5" placeholder="ex. http://www.instagram.com/username" v-model="form.social.instagram"/>
                </div>
            </div>
        </div>
        <div class="row mt-1">
            <div class="col">
                <label class="form-label">Vibar</label>
                <div class="form-icon position-relative">
                    <i class="fa fa-volume-control-phone icon-sm icons"></i>
                    <input type="text" class="form-control ps-5" placeholder="XXX XXX XXXX" v-model="form.social.viber"/>
                </div>
            </div>
        </div>
        <div class="row mt-1">
            <div class="col">
                <label class="form-label">Twitter</label>
                <div class="form-icon position-relative">
                    <i class="fa fa-twitter icon-sm icons"></i>
                    <input type="text" class="form-control ps-5" placeholder="ex. http://www.twitter.com/#!/username" v-model="form.social.twitter"/>
                </div>
            </div>
        </div>
        <div class="row mt-1">
            <div class="col">
                <label class="form-label">Youtube</label>
                <div class="form-icon position-relative">
                    <i class="fa fa-youtube icon-sm icons"></i>
                    <input type="text" class="form-control ps-5" placeholder="ex. http://www.youtube.com/user/example" v-model="form.social.youtube"/>
                </div>
            </div>
        </div>
        <div class="row mt-1">
            <div class="col">
                <label class="form-label">Whatsapp</label>
                <div class="form-icon position-relative">
                    <i class="fa fa-whatsapp icon-sm icons"></i>
                    <input type="text" class="form-control ps-5" placeholder="ex. http://www.youtube.com/user/example" v-model="form.social.whatsapp"/>
                </div>
            </div>
        </div>
        <div class="row mt-1">
            <div class="col">
                <label class="form-label">Skype</label>
                <div class="form-icon position-relative">
                    <i class="fa fa-skype icon-sm icons"></i>
                    <input type="text" class="form-control ps-5" placeholder="ex. example_skypeId0" v-model="form.social.skype"/>
                </div>
            </div>
        </div>
        <div class="row my-2 gx-2">
            <div class="col-6">
                <button class="btn btn-secondary btn-sm w-100" v-on:click="toggle_social_form()">
                    <i class="fa fa-times fa-lg" aria-hidden="true"></i>
                    Cancel
                </button>
            </div>
            <div class="col-6">
                <button class="btn btn-primary btn-sm w-100" v-on:click="save_social_form()">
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
import timezones from '../../src/custom/timezones.json';

export default{
    name: 'EmailSettings',
    components:{
        'configs-header':Header,
        SidebarForm,
        Treeselect
    },
    data:()=>{
        return {
            list:{
                offices:[],
                working_days:[],
                timezones: timezones
            },
            flag:{
                show_new_office_form: false,
                show_social_form: false
            },
            info:{
                active_office:{}
            },
            form:{
                office:{},
                social:{}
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

            try{
                var res=await jq.get(url);
                ref.list.offices=res.data.offices;
                ref.list.working_days=res.data.working_days;
                ref.info.active_office=res.data.offices[0];
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }

        },
        reset_office_form: function(office=null){

            var of=this.form.office;

            if(office){
                of.id=office.id;
                of.officetype=office.officetype;
                of.name=office.name;
                of.short_name=office.short_name;
                of.country_id=office.country_id;
                of.email=office.email;
                of.telephone_code=office.telephone_code;
                of.telephone=office.telephone;
                of.mobile_code=office.mobile_code;
                of.mobile=office.mobile;
                of.website=office.website;
                of.address=office.address;
                of.city=office.city;
                of.working_start=office.working_start;
                of.working_end=office.working_end;
                of.contact_person=office.contact_person;
                of.timezone=office.timezone;
                of.working_days=office.working_days;
            }else{
                of.id='';
                of.officetype='';
                of.name='';
                of.short_name='';
                of.country_id=null;
                of.email='';
                of.telephone_code='';
                of.telephone='';
                of.mobile_code='';
                of.mobile='';
                of.website='';
                of.address='';
                of.city='';
                of.working_start='';
                of.working_end='';
                of.contact_person=null;
                of.timezone='';
                of.working_days=[]
            }

        },
        toggle_office_form: function(office=null){

            var ref=this;

            ref.flag.show_new_office_form=!ref.flag.show_new_office_form;

            if(!ref.flag.show_new_office_form){
                ref.reset_office_form()
            }else{
                ref.reset_office_form(office)
                ref.close_social_form();
            }

        },
        close_office_form: function(ev){
            this.flag.show_new_office_form=ev;
        },
        activate_office: function(office){
            this.close_office_form();
            this.close_social_form();
            this.info.active_office=this.clone(office);
        },
        save_office_form: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_add_edit_office');
            var form_data=ref.form.office;

            try{

                ref.wait_me('.sidebar-form');
                var res=await jq.post(url, form_data);

                ref.alert(res.msg, 'success', ()=>{

                    if(form_data.id){

                        var index=ref.info.active_office.index;
                        ref.info.active_office=res.data.office;
                        ref.info.active_office.index=index;
                        ref.list.offices[index]=res.data.office;

                    }else{

                        ref.init_data();

                    }

                    ref.toggle_office_form();
                });

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.sidebar-form', 'hide');
            }            

        },
        toggle_social_form: function(){

            var ref=this;
            ref.flag.show_social_form=!ref.flag.show_social_form;

            if(ref.flag.show_social_form){
                ref.form.social=ref.clone(ref.info.active_office.contact_details);
                ref.close_office_form();
            }

        },
        close_social_form: function(ev){
            this.flag.show_social_form=ev;
        },
        save_social_form: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_update_office_social_links');
            var form_data=ref.form.social;

            form_data.office_id=ref.info.active_office.id;

            try{

                ref.wait_me('.sidebar-form');
                var res=await jq.post(url, form_data);

                ref.alert(res.msg, 'success', ()=>{

                    var index=ref.info.active_office.index;
                    ref.info.active_office.contact_details=res.data.contact_details;
                    ref.list.offices[index].contact_details=res.data.contact_details;

                    ref.toggle_social_form();
                });

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.sidebar-form', 'hide');
            }

        }

    },
    computed:{
        holidays:function(){
            var ref=this;
            var ao=ref.info.active_office;

            if(ref.cn(ao, 'working_days.length', 0)){

                return ref.list.working_days.filter(val=>{
                    return !ao.working_days.includes(val);
                });

            }else return [];

        },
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
        computed_timezones: function(){

            this.list.timezones.forEach(row=>{
                row.id=row.offset;
                row.label=row.text;
            });

            return this.list.timezones

        },
        computed_office_sm_channels: function(){

            var contact_details=this.cn(this, 'info.active_office.contact_details', {});
            var temp=[];

            for(var [name, url] of Object.entries(contact_details)){

                if(url) temp.push({
                    name: name,
                    url: url
                });

            }

            return temp;

        }
    },
    created: function(){
        var ref=this;
        ref.setup_urls();
        ref.init_data();
        ref.reset_office_form();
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
