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
                                    v-for="row in list.misc_menus"
                                    :key="row.id"
                                    v-on:click="activate_channel(row)"
                                    :class="info.active_channel.id==row.id?'bg-soft-primary':''"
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
                            <span class="sams-header" v-html="cn(info, 'active_channel.label', 'Loading...')"></span>
                        </div>
                        <div class="card-body p-1">

                            <h6 v-show="!show_channel_list() && cn(info.active_channel, 'id', null)!='manage_q_form'" class="text-center mt-2">
                                <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                                Found no channel list
                            </h6>

                            <ul v-if="show_channel_list()" class="list-group sams-scroll">
                                <li
                                    class="list-group-item"
                                    v-for="row in computed_channel_details"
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
                                                    :value="row.id"
                                                    v-model="list.chs[info.active_channel.selected_key]"
                                                    v-on:change="update_selected_channels()"
                                                />
                                                <!-- <label class="form-check-label" for="flexSwitchCheckDefault">Default switch checkbox input</label> -->
                                            </div>  
                                        </div>
                                    </div>
                                              
                                </li>
                            </ul>

                            <ul class="list-group sams-scroll" v-if="cn(info.active_channel, 'id', null)=='manage_q_form'">
                                <li class="list-group-item hand list-group-item-action">
                                    <div class="row">
                                        <div class="col-10">
                                            <span class="sams-list-text">
                                                Show Q Form
                                            </span>
                                        </div>
                                        <div class="col">
                                            <div class="d-inline form-check form-switch float-end">
                                                <input
                                                    class="form-check-input" value="1" type="checkbox"
                                                    v-model="list.chs.initial_setup.show_q_form"
                                                    v-on:change="update_selected_channels()"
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
                chs:{},            
                misc_menus:[
                    {
                        id: 'manage_channels',
                        label: 'Manage Channels',
                        selected_key: 'selected_channel_ids',
                        data_key: 'channels'
                    },{
                        id: 'crm_channels',
                        label: 'CRM Channels',
                        selected_key: 'selected_crm_channel_ids',
                        data_key: 'crm_channels'
                    },{
                        id: 'marketing_channels',
                        label: 'Marketing Channels',
                        selected_key: 'selected_market_category_ids',
                        data_key: 'market_categories'
                    },{
                        id: 'communication_preference',
                        label: 'Communication Preference',
                        selected_key: 'selected_contact_preference_ids',
                        data_key: 'contact_preferences'
                    },{
                        id: 'manage_task_type',
                        label: 'Manage Task Type',
                        selected_key: 'selected_task_category_ids',
                        data_key: 'task_categories'
                    },{
                        id: 'manage_event_type',
                        label: 'Manage Event Type',
                        selected_key: 'selected_event_type_ids',
                        data_key: 'event_types'
                    },{
                        id: 'manage_services',
                        label: 'Manage Services',
                        selected_key: 'selected_service_ids',
                        data_key: 'services'
                    },{
                        id: 'manage_q_form',
                        label: 'Manage Q Form',
                        selected_key: null,
                        data_key: null
                    }
                ]
            },
            info:{
                active_channel:{}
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
            var url=ref.url('api/v1/agent/ajax/configs_misc_channels');

            try{
                var res=await jq.get(url);
                ref.list.chs=res.data;
                ref.info.active_channel=ref.list.misc_menus[0];
            }catch(err){

                ref.alert(ref.err_msg(err), 'error');

            }

        },
        activate_channel: function(channel){
            var ref=this;
            ref.info.active_channel=channel;
        },
        show_channel_list: function(){
            var ref=this;
            if(ref.cn(ref.info.active_channel, 'data_key', null)){
                if(ref.computed_channel_details.length) return true;
                else return false;
            }return false;
        },
        update_selected_channels: async function(){

            var ref=this;
            var active_channel=ref.info.active_channel;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_update_selected_channels');
            var selected_ids=ref.list.chs[active_channel.selected_key];

            var form_data={
                channel_type: active_channel.id,
                selected_ids: selected_ids,
                show_q_form: ref.list.chs.initial_setup.show_q_form
            }

            try{
                var res=await jq.post(url, form_data);
                ref.alert(res.msg);
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }

        }
    },
    computed: {
        computed_channel_details: function(){
            var ref=this;
            var result=[];

            var data_key=ref.cn(ref.info.active_channel, 'data_key', null);

            if(data_key) result=ref.list.chs[data_key];

            return result;

        }
    },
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