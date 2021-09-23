<template>
<section class="account-settings">
<!-- BEGIN: Content-->
    <div class="app-content content" style="margin-top:125px">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-left mb-0">Account Settings</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- account setting page -->
                <section id="page-account-settings">
                    <div class="row">
                        <!-- left menu section -->
                        <div class="col-md-3 mb-2 mb-md-0">
                            <ul class="nav nav-pills flex-column nav-left">
                                <!-- general -->
                                <li class="nav-item">
                                    <a class="nav-link" :class="{ active: active_tab === 'general' }" @click="onChangeTab('general')" id="account-pill-general" data-toggle="pill" aria-expanded="true">
                                        <i data-feather="home" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">General </span>
                                    </a>
                                </li>                                

                                <!-- general -->
                                <li class="nav-item">
                                    <a class="nav-link" id="agent-pill-address" data-toggle="pill" :class="{ active: active_tab === 'headquarter' }" @click="onChangeTab('headquarter')" aria-expanded="true">
                                        <i data-feather="map-pin" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">Headquarter</span>
                                    </a>
                                </li>
                                <!-- information -->
                                <li class="nav-item">
                                    <a class="nav-link" id="account-pill-info" data-toggle="pill" :class="{ active: active_tab === 'contact_person' }" @click="onChangeTab('contact_person')" aria-expanded="false">
                                        <i data-feather="user" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">Contact Person</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!--/ left menu section -->

                        <!-- right content section -->
                        <div class="col-md-9">
                            <div class="card">
                                <div class="tab-content" style="padding:15px;">
                                    <!-- general tab -->
                                    <div role="tabpanel" class="tab-pane" :class="{ active: active_tab === 'general' }" id="account-vertical-general" aria-labelledby="account-pill-general" aria-expanded="true">
                                        <!-- header media -->
                                        <div class="media">
                                                <!-- <img :src="url('static/vuexy/images/150.png')" id="account-upload-img" class="rounded mr-50" alt="profile image" height="80" width="80" /> -->
                                                <div style="height: 150px; width: 200px">
                                                    <vue-upload-avatar class="company-logo-uploader" :init_img="null" v-on:confirmedUpload="upload_company_logo"></vue-upload-avatar>
                                                </div>
                                            <!-- upload and reset button -->
                                            <div class="media-body mt-75 ml-1">
                                                <!-- <label for="account-upload" class="btn btn-sm btn-primary mb-75 mr-75">Upload Logo</label>
                                                <input type="file" id="account-upload" hidden accept="image/*" />
                                                <button class="btn btn-sm btn-outline-secondary mb-75">Remove Logo</button> -->
                                                <p class="mt-2">Allowed JPG, GIF or PNG. Max size of 800kB</p>
                                            </div>
                                            <!--/ upload and reset button -->
                                        </div>
                                        <!--/ header media -->

                                        <div class="row">
                                            <div class="col-12 col-sm-12">
                                                <div class="form-group">
                                                    <label for="account-username">Company Name</label>
                                                    <input type="text" class="form-control" id="account-username" v-model="form.general.company_name" placeholder="Agent Name" value="" />
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-name">Admin E-mail</label>
                                                    <input type="text" class="form-control" id="account-name" v-model="form.general.admin_email" placeholder="Admin E-mail" value="" />
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-company">Primary Phone</label>
                                                    <input type="text" class="form-control  country-phone" id="account-company" v-model="form.general.primary_phone" placeholder="Primary Phone" value="" />
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="button" v-on:click="agent_general_data()" class="btn btn-primary mt-2 mr-1">Next</button>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/ general tab -->                                        

                                    <!-- agent-address tab -->
                                    <div role="tabpanel" class="tab-pane" :class="{ active: active_tab === 'headquarter' }" id="agent-address" aria-labelledby="agent-pill-address" aria-expanded="true">
                                        <!-- header media -->
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-name">Address 1</label>
                                                    <input type="text" class="form-control" id="account-name" name="name" placeholder="Address 1" value="" />
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-name">Address 2 [Optional]</label>
                                                    <input type="text" class="form-control" id="account-name2" name="name2" placeholder="Address 2" value="" />
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-username">State</label>
                                                    <input type="text" class="form-control" id="account-username" name="username" placeholder="State" value="" />
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-name">City</label>
                                                    <input type="text" class="form-control" id="account-name" name="name" placeholder="City" value="" />
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-company">Zipcode</label>
                                                    <input type="text" class="form-control" id="account-company" name="zipcode" placeholder="Zipcode" value="" />
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <label class="form-label" for="country">Country</label>
                                                <select class="select2 form-control" name="country">
                                                    <option hidden> Select Country</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-sm-12">
                                                <div class="form-group">
                                                    <label for="account-twitter">Website</label>
                                                    <input type="text" id="account-twitter" class="form-control" placeholder="Website" value="" />
                                                </div>
                                            </div> 
                                            <div class="col-12">
                                                <button type="button" v-on:click="agent_headquarter_data()" class="btn btn-primary mt-2 mr-1">Next</button>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/ general tab -->

                                    <!-- information -->
                                    <div class="tab-pane fade"  :class="{ active: active_tab === 'contact_person' }" id="account-vertical-info" role="tabpanel" aria-labelledby="account-pill-info" aria-expanded="false">
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-birth-date">Name</label>
                                                    <input type="text" class="form-control" placeholder="Name" id="account-birth-date" name="Name" />
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-website">Designation</label>
                                                    <input type="text" class="form-control" name="website" id="account-website" placeholder="Designation" />
                                                </div>
                                            </div>                                                    
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-website">Phone</label>
                                                    <input type="text" class="form-control country-phone" name="website" id="account-website" placeholder="Phone" />
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-phone">E-mail</label>
                                                    <input type="text" class="form-control" id="account-phone" placeholder="E-mail" value="" name="phone" />
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="button" v-on:click="agent_contact_person_data()" class="btn btn-primary mt-1 mr-1">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/ information -->
                                </div>
                            </div>
                        </div>
                        <!--/ right content section -->
                    </div>
                </section>
                <!-- / account setting page -->

            </div>
        </div>
    </div>
    <!-- END: Content-->
</section>
</template>

<script>
import VueUploadAvatar from '../VueUploadAvatar.vue'
export default {
    name: 'AccountSettings',
    components: {
        VueUploadAvatar
    },
    data:()=>{
        return {
            form: {
                general: {
                    id: '',
                    company_name: '',
                    admin_email: '',
                    primary_phone: '',
                }
            },
            active_tab:'general'
        };
    },
    methods:{
        upload_company_logo: function(form_data){

          var ref=this;
          ref.ajax_setup();
          var jq=ref.jq();
          var url=ref.url('api/v1/agent/ajax/configs_upload_company_logo');

         ref.wait_me('.company-logo-uploader');

          jq.ajax({
            url: url,
            data: form_data,
            processData: false,
            contentType: false,
            type: 'POST',
            success: res=>{
              ref.info.company.logo_url=res.data.logo_url;

              ref.$store.commit('siteInfo', {
                  key: 'company',
                  val: ref.info.company
              });

              ref.alert(res.msg);
            }
          }).fail(
            err=>ref.alert(ref.err_msg(err), 'error')
          ).always(()=>ref.wait_me('.company-logo-uploader', 'hide'));
          
        },
        agent_general_data: async function () {
            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('#account-vertical-general');
                var res = await jq.post(ref.url('api/v1/agent/ajax/update_agency_general_data'), ref.form.general);
                ref.alert(res.msg);
                ref.onChangeTab('headquarter');
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('#account-vertical-general', 'hide');
            }
        },
        agent_headquarter_data: async function () {
            var ref=this;
            ref.$router.push('/dashboard');
            // ref.onChangeTab('contact_person');
            // var ref=this;
            // var jq=ref.jq();
            // try{
            //     ref.wait_me('#account-vertical-general');
            //     var res = await jq.post(ref.url('api/v1/agent/ajax/update_agency_general_data'), ref.form.general);
            //     ref.alert(res.msg);
                
            // } catch (err) {
            //     ref.alert(ref.err_msg(err), 'error');
            // }
            // finally {
            //     ref.wait_me('#account-vertical-general', 'hide');
            // }
        },
        agent_contact_person_data: async function () {
            var ref=this;
            ref.$router.push('/dashboard');
        },
        onChangeTab:function(value){
            var ref=this;
            ref.active_tab = value;
        },
        reset_general_form: function(){
            var ref=this;
            ref.form.general.company_name = '';
            ref.form.general.admin_email = '';
            ref.form.general.primary_phone = '';
        },
        set_general_form_data: function(){
            var ref=this;
            ref.form.general.id = this.cn(this.$store.state, 'site.auth_user.agent.id', null);
            ref.form.general.company_name = this.cn(this.$store.state, 'site.auth_user.agent.name', null);
            ref.form.general.admin_email = this.cn(this.$store.state, 'site.auth_user.agent.email', null);
            ref.form.general.primary_phone = this.cn(this.$store.state, 'site.auth_user.agent.agent_mobile', null);
        }
    },
    computed:{
        store_auth_user:function(){
            return this.cn(this.$store.state, 'site.auth_user', null);
        }
    },
    mounted: function(){
        var jq=this.jq();
        jq('body').addClass('blank-page');
        this.set_general_form_data();
        
    },
    created () {
        this.setup_urls();
        this.set_general_form_data();
    },
}
</script>
