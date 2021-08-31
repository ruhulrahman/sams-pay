<template>
<section class="misc">
    <configs-header></configs-header>
    <div class="section bg-light page-holder">
        <div class="container-fluid">

            <div class="row gx-3">
                <div class="col-3">
                    <div class="card rounded border-0 shadow">
                        <div class="card-header bg-white">
                            <span class="sams-header">
                                <i class="fa fa-cog"></i>
                                Miscellaneous Settings
                            </span>
                        </div>
                        <div class="card-body p-2">
                            <ul class="list-group">
                                <li
                                    class="list-group-item hand list-group-item-action"
                                    v-for="row in list.settings_menu"
                                    :key="row.id"
                                    v-on:click="activate_setting(row)"
                                    :class="info.active_setting.id==row.id?'bg-soft-primary':''"
                                >
                                    <span class="sams-list-text" v-html="row.label"></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="card rounded border-0 shadow">
                        <div class="card-header bg-white">
                            <span class="sams-header" v-html="cn(info, 'active_setting.label', 'Loading...')"></span>
                        </div>
                        <div class="card-body p-1">

                            <h6 v-show="!list.lead_notifications.length" class="text-center mt-2">
                                <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                                Found no channel list
                            </h6>

                            <ul class="list-group sams-scroll">
                                <li
                                    class="list-group-item"
                                    v-for="row in list.lead_notifications"
                                    :key="row.id"
                                >
                                    <div class="row">
                                        <div class="col-10">
                                            <span class="sams-list-text" v-html="row.name"></span>
                                        </div>
                                        <div class="col">
                                            <div class="d-inline form-check form-switch float-end">
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input hand"
                                                    :value="1"
                                                    v-model="row.status"
                                                    v-on:change="update_selected_setting(row)"
                                                />
                                                <!-- <label class="form-check-label" for="flexSwitchCheckDefault">Default switch checkbox input</label> -->
                                            </div>  
                                        </div>
                                    </div>
                                              
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>

                <div class="col-3 d-none">
                    <div class="card rounded border-0 shadow">
                        <div class="card-header bg-white">
                            <span class="sams-header">
                                <i class="fa fa-question-circle" aria-hidden="true"></i>
                                Ask for experts help
                            </span>
                        </div>
                        <div class="card-body">
                            <span class="sams-list-text">
                                If you need expert help, please feel free to book appointment.
                            </span>
                            <a :href="url('book-a-demo')" class="d-block btn btn-primary btn-sm mt-3 rounded-pill">
                                Book Appointment
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</section>
</template>

<script>
//import SidebarForm from '../SidebarForm.vue';
import Header from './Header.vue';
//import Treeselect from '@riophae/vue-treeselect';
//import swal from 'bootstrap-sweetalert';

export default{
    name: 'Misc',
    components:{
        'configs-header':Header,
        //SidebarForm,
        //Treeselect
    },
    data: ()=>{
        return {
            list:{
                lead_notifications:[],            
                settings_menu:[
                    {
                        id: 'lead_management',
                        label: 'Lead Management',
                        selected_key: 'selected_channel_ids',
                        data_key: 'channels'
                    }
                ]
            },
            info:{
                active_setting:{}
            },
            f:{},
            flag:{
                show_dest_form: false
            }
        }
    },
    methods:{
        init_data:async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_notification_settings');

            try{
                var res=await jq.get(url);
                ref.list.lead_notifications=res.data.lead_notifications;
                ref.info.active_setting=ref.list.settings_menu[0];
            }catch(err){

                ref.alert(ref.err_msg(err), 'error');

            }

        },
        activate_setting: function(setting){
            var ref=this;
            ref.info.active_setting=setting;
        },
        update_selected_setting: async function(setting){

            var ref=this;
            var active_setting=ref.info.active_setting;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_update_notification_settings');

            var form_data={
                setting_type: active_setting.id,
                setting: setting
            }

            try{
                var res=await jq.post(url, form_data);
                ref.alert(res.msg);
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
                setting.status=!setting.status;
            }

        }
    },
    computed: {},
    created: function(){
        var ref=this;
        ref.setup_urls();
        ref.ajax_setup();
    },
    mounted: async function(){
        var ref=this;
        await ref.init_data();
    }
}
</script>

<style scoped>
.sams-list-text{
    font-size: 13px;
    color: rgb(98, 95, 139) !important;
    font-weight: bold;
    width: 100%;
    /* margin-bottom: 10px !important; */
}
</style>