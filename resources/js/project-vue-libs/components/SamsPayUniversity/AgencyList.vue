<template>
<section class="agency-list">
    <main-layout>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        Search Filter
                    </div>
                </div>
                <div class="row">
                    <div class="col">

                    </div>
                </div>
            </div>
        </div>

        <div class="card agency-list-card">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>Agency List</h3>
                    </div>
                    <div class="col-6 text-right">
                        <!-- <button type="button" class="btn btn-primary waves-effect waves-float waves-light" v-on:click="toggle_agent_form()"></button> -->
                        <router-link class="btn btn-primary waves-effect waves-float waves-light mr-1" to="/add-new-agent">
                            <i data-feather="plus-square"></i>
                            Add New Agent
                        </router-link>
                        <button v-show="form.send_invitation.agent_ids.length" class="btn btn-info waves-effect waves-float waves-light" v-on:click="invitation_confirmation()">
                            <i data-feather="send"></i>
                            Send Invitation Email
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="75px">Account Manager</th>
                                <th>Name / Country</th>
                                <th>Email / Mobile</th>
                                <th>Contact Person / Mobile</th>
                                <th>#Students</th>
                                <th>Status</th>
                                <th>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="check-all-invitation" v-model="form.send_invitation.checked_all" v-on:change="check_all_invitaion(true)">
                                        <label class="custom-control-label" for="check-all-invitation"></label>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody v-if="agencyList.length > 0">
                            <tr v-for="(item, index) in agencyList" :key="index">
                                <td>
                                    <div class="d-flex" v-if="cn(item, 'supervisor.user.name', null)">
                                        <div class="avatar-wrapper">
                                            <div style="text-align: center;" class="avatar  mr-1">
                                                <img :src="url('static/vuexy/app-assets/images/avatars/default.jpg')" alt="Avatar" height="32" width="32" :title="item.supervisor.user.name">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <span v-html="cn(item, 'supervisor.user.name', '')"></span> -->
                                </td>
                                <td>
                                    <span class="text-primary d-block" v-html="item.name"></span>
                                    <span class="emp_post text-muted" v-html="item.country.name"></span>
                                </td>
                                <td>
                                    <span class="d-block" v-html="item.email"></span>
                                    <span class="emp_post text-muted" v-html="'+' + item.agent_mobile_country_id + item.agent_mobile"></span>
                                </td>
                                <td>
                                    <span class="d-block" v-html="item.contact_person"></span>
                                    <span class="emp_post text-muted" v-html="'+' + item.contact_number_country_id + item.contact_number"></span>
                                </td>
                                <td class="text-center">0</td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-success dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Approved </button>
                                        <div class="dropdown-menu" style="">
                                            <a class="dropdown-item" href="javascript:void(0);">Inactive</a>
                                            <a class="dropdown-item" href="javascript:void(0);">Pending</a>
                                            <a class="dropdown-item" href="javascript:void(0);">Approved</a>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" :id="'invitation-checkbox-'+item.id" :value="item.id" v-model="form.send_invitation.agent_ids" v-on:change="check_all_invitaion()">
                                        <label class="custom-control-label" :for="'invitation-checkbox-'+item.id"></label>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <th colspan="7" class="text-center">
                                    <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                    Found no agent data.
                                </th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <b-modal class="pt-5" ref="invitation_confirmation">
            <template #modal-title>
                <span class="text-danger">Invitation email confirmation</span>
            </template>
            Are you sure do you want to Send Invitation for All?
            <template #modal-footer>
                <button type="button" class="btn btn-danger waves-effect waves-float waves-light" v-on:click="$refs.invitation_confirmation.hide()">No</button>
                <button type="button" class="btn btn-success waves-effect waves-float waves-light" v-on:click="send_invitation_email()">Yes</button>
            </template>
        </b-modal>

    </main-layout>
</section>
</template>

<script>

import MainLayout from './MainLayout.vue';
import feather from 'feather-icons';
//import SidebarForm from '../SidebarForm.vue';

import { BModal } from 'bootstrap-vue';

export default{
    name: 'AgencyList',
    components:{
        MainLayout,
        BModal
        //SidebarForm
    },
    data:()=>{
        return {
            agencyList: [],
            flag:{
                show_agent_form:false
            },
            form:{
                send_invitation:{
                    checked_all: false,
                    agent_ids:[]
                }
            }
        };
    },
    methods:{
        check_all_invitaion: function(check_all=false){

            var ref=this;
            var invitation_from=ref.form.send_invitation;

            if(check_all){

                if(invitation_from.checked_all){
                   ref.agencyList.forEach(row=>{
                       invitation_from.agent_ids.push(row.id);
                   });
                }else  invitation_from.agent_ids=[];

            }else{
                
                if(invitation_from.agent_ids.length==ref.agencyList.length){
                    invitation_from.checked_all=true;
                }else invitation_from.checked_all=false;
            }

        },
        toggle_agent_form: function(){
            this.flag.show_agent_form=!this.flag.show_agent_form;
        },
        getRegionalSupervisorList: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.agency-list-card');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_agency_list'));
                this.agencyList=res.data.agencyList;

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.agency-list-card', 'hide');
            }
        },
        invitation_confirmation: function(){
            this.$refs.invitation_confirmation.show();
        },
        send_invitation_email: async function(){

            this.$refs.invitation_confirmation.hide();

            var ref=this;
            var jq=this.jq();
            var url=ref.url('api/v1/university/ajax/send_invitation_emails');

            try{
                
                ref.wait_me('.agency-list-card');
                var res=await jq.post(url, ref.form.send_invitation);

                ref.form.send_invitation.checked_all=false;
                ref.form.send_invitation.agent_ids=[];
                ref.alert(res.msg);

            }catch(err){
                ref.alert(ref.err_msg(err), 'error')
            }finally{
                ref.wait_me('.agency-list-card', 'hide');
            }

        }
    },
    computed: {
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
    created: function(){
        this.setup_urls();
    },
    mounted: function(){
        this.getRegionalSupervisorList();
        feather.replace();
    }
}
</script>
