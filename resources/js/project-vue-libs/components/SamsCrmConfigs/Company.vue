<template>
<section class="base">
    <configs-header></configs-header>

    <div class="section bg-light page-holder">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="card rounded border-0 shadow">
                        <div class="card-body p-3">
                            <div class="row border-bottom">
                                <div class="col">
                                    <h6 class="title m-0 mt-2" v-html="info.company.name"></h6>
                                </div>
                                <div class="col text-end">
                                    <a href="javascript:void(0)" class="btn btn-icon btn-pills btn-outline-primary mb-2" v-on:click="toggle_company_form()">
                                        <i class="uil uil-edit-alt"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3 text-center">
                                    <vue-upload-avatar class="company-logo-uploader" :init_img="info.company.logo_url" v-on:confirmedUpload="upload_company_logo"></vue-upload-avatar>
                                </div>
                                <div class="col-3 mt-3">
                                    <h5 class="mb-0">Address</h5>
                                    <div class="text-secondary">
                                        <h6 class="mb-0" v-html="info.company.address"></h6>
                                        <h6 class="mb-0" v-html="cn(info, 'company.company_country.name', '')"></h6>
                                    </div>

                                    <h5 class="mb-0 mt-2">Contact</h5>
                                    <div class="text-secondary">
                                        <h6 v-if="cn(info, 'company.contact', null)">
                                            <span v-html="info.company.contact"></span>                                            
                                        </h6>
                                    </div>
                                </div>
                                <div class="col-3 mt-3 border-right">
                                    <h5 class="mb-0 mt-2">Company Size</h5>
                                    <h6 class="text-secondary" v-html="info.company.company_size"></h6>
                                    <div v-if="cn(info, 'company.website', false)">
                                        <h5 class="mb-0 mt-2">Website</h5>
                                        <h6 class="text-secondary" v-html="info.company.website"></h6>
                                    </div>
                                </div>
                                <div class="col-3 mt-3">
                                    <p class="mb-0 mt-2">
                                        <strong>
                                        Main Contact of Correspondence
                                        </strong>
                                    </p>
                                    <div v-if="cn(info, 'company.director.exists', null)">
                                        <h6>
                                            <span class="me-1" v-html="info.company.director.given_name"></span>
                                            <span v-html="info.company.director.family_name"></span><br>
                                            <span
                                                class="text-secondary"
                                                v-show="info.company.director.designation"
                                                v-html="info.company.director.designation"
                                            ></span>
                                            <div class="text-secondary" v-show="info.company.director.phone">
                                            <i class="fa fa-phone me-1"></i>
                                            <span v-html="info.company.director.phone"></span>
                                            </div>
                                            <div class="text-secondary" v-show="info.company.director.email">
                                            <i class="fa fa-envelope-o me-1"></i>
                                            <span v-html="info.company.director.email"></span>
                                            </div>
                                        </h6>
                                        
                                    </div>
                                    <div v-else>
                                        <span>
                                            <i class="fa fa-warning text-warning me-1"></i>
                                            No Director Details Available.
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card rounded border-0 shadow mt-3">
                        <div class="card-body p-3">
                            <h6>Your customised Student Portal login page link</h6>
                            <div class="row">
                                <div class="col-7">
                                    <div class="input-group mb-3">
                                    <input
                                        type="text"
                                        class="form-control form-control-sm copy-to-clipboard"
                                        :value="info.company.student_login_link"
                                        readonly
                                    >
                                    <span class="input-group-text hand" v-on:click="copy_to_clipboard()">
                                        <i class="fa fa-copy"></i>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <sidebar-form
        :show_sidebar="flag.show_company_form"
        v-on:toggle-sidebar="toggle_company_form()"
        title="Edit Company Information"
    >
        <div class="row gx-2">
            <div class="col-12 mt-2">
                <label class="form-label">
                    Company Name<span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control form-control-sm" placeholder="Enter company name" v-model="form.company.name"/>
            </div>
            <div class="col-12 mt-2">
                <label class="form-label">Short Name (If any)</label>
                <input type="text" class="form-control form-control-sm" placeholder="Short Name" v-model="form.company.short_name"/>
            </div>
            <div class="col-12 mt-2">
                <label class="form-label" >Company size <span class="text-danger">*</span></label>
                <select class="form-control form-control-sm" v-model="form.company.company_size">
                    <option value="">Select Company Size</option>
                    <option :value="row.id" v-for="(row, index) in list.company_sizes" :key="index" v-html="row.name"></option>
                </select>
            </div>
            <div class="col-12 mt-2">
                <label class="form-label">
                    Address<span class="text-danger">*</span>
                </label>
                <textarea rows="1" class="form-control form-control-sm" placeholder="Address..." v-model="form.company.address"></textarea>
            </div>
            <div class="col-6 mt-2">
                <label class="form-label">
                    City<span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control form-control-sm" placeholder="City name" v-model="form.company.city"/>
            </div>
            <div class="col-6 mt-2">
                <label class="form-label">Postcode</label>
                <input type="text" class="form-control form-control-sm" placeholder="Postcode" v-model="form.company.zipcode"/>
            </div>
            <div class="col-12 mt-2">
                <label class="form-label" >Country<span class="text-danger">*</span> </label>
                <!-- <select class="form-control form-control-sm" v-model="form.company.country_id">
                    <option value="">Select County</option>
                    <option v-for="(row, index) in store_countries" :key="index" :value="row.id" v-html="row.name"></option>
                </select> -->
                <treeselect v-model="form.company.country_id" :options="store_countries" placeholder="Select country"/>
            </div>
            <div class="col-12 mt-2">
                <label class="form-label">Website</label>
                <input type="url" class="form-control form-control-sm" v-model="form.company.website" placeholder="Company Website URL">
            </div>
            <div class="col-6 mt-2">
                <button class="btn btn-secondary btn-sm w-100" v-on:click="toggle_company_form()">
                    <i class="fa fa-times fa-lg" aria-hidden="true"></i>
                    Cancel
                </button>
            </div>
            <div class="col-6 mt-2">
                <button class="btn btn-primary btn-sm w-100" v-on:click="save_company_form()">
                    <i class="fa fa-save fa-lg"></i>
                    Save
                </button>
            </div>
        </div>
    </sidebar-form>

</section>
</template>

<script>
//import { tns } from "tiny-slider/src/tiny-slider";
import Header from './Header.vue';
import VueUploadAvatar from '../VueUploadAvatar.vue';
import SidebarForm from '../SidebarForm.vue';
import Treeselect from '@riophae/vue-treeselect';

export default{
    name: 'Company',
    components:{
        'configs-header': Header,
        VueUploadAvatar,
        SidebarForm,
        Treeselect
    },
    data: ()=>{
        return {
            list:{
                company_sizes:[
                    {id: '1-10', name: '1-10'},
                    {id: '11-20', name: '11-20'},
                    {id: '21-40', name: '21-40'},
                    {id: '40+', name: '40+'}
                ]
            },
            info:{
                company:{}
            },
            form:{
                company:{
                    name:'',
                    short_name:'',
                    company_size:'',
                    address:'',
                    city:'',
                    zipcode:'',
                    country_id:'',
                    website:''
                }
            },
            flag:{
                show_company_form: false
            }
        }
    },
    methods:{
        fetch_initial_data: function(){

            var ref=this;
            var url=ref.url('api/v1/agent/ajax/configs_company_info');
            var jq=ref.jq();

            jq.get(url, (res)=>{
                ref.info.company=res.data.company;
            }).fail((err)=>{
                ref.alert(ref.err_msg(err), 'error');
            });

        },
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
        copy_to_clipboard: function(){
            
            var ref=this;
            var jq=ref.jq();
            jq('.copy-to-clipboard').select();
            document.execCommand("copy");
            ref.alert('Login URL copied to clipboard.');

        },
        toggle_company_form: function(){
            var ref=this;
            ref.flag.show_company_form=!ref.flag.show_company_form;
            var company=ref.form.company;
            var src_company=ref.info.company;

            if(ref.flag.show_company_form){
                company.name=src_company.name;
                company.short_name=src_company.short_name;
                company.company_size=src_company.company_size;
                company.address=src_company.address;
                company.city=src_company.city;
                company.zipcode=src_company.zipcode;
                company.country_id=src_company.country_id;
                company.website=src_company.website;
            }else{
                company.name='';
                company.short_name='';
                company.company_size='';
                company.address='';
                company.city='';
                company.zipcode='';
                company.country_id='';
                company.website='';
            }

        },
        save_company_form: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_update_company_info');
            var form=ref.form.company;

            ref.wait_me('.sidebar-form');
            
            try{

                var res=await jq.post(url, form);

                ref.alert(res.msg, 'success', ()=>{
                    ref.toggle_company_form();
                });

                ref.fetch_initial_data();
                

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.sidebar-form', 'hide');
            }

        }
    },
    computed:{
        store_countries: function(){
            return this.$store.state.site.countries;
        }
    },
	created: function(){
		this.setup_urls();
        this.ajax_setup();
        this.fetch_initial_data();
	}
}

</script>

<style>

</style>