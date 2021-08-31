<template>
<section class="institutes">
    <configs-header></configs-header>
    <div class="section bg-light page-holder">
        <div class="container-fluid">

            <div class="row">
                <div class="col">
                    <div class="card rounded border-0 shadow">
                        <div class="card-body p-2">
                            <div class="row border-bottom">
                                <div class="col">
                                    <span class="sams-header">
                                        <i class="fa fa-flag-o" aria-hidden="true"></i>
                                        Manage Destinations
                                    </span>
                                </div>
                            </div>
                            <div class="row dest-row gx-2">
                                <div
                                    class="col-3 col-sm-3 col-md-2 col-lg-1 mt-2 text-center"
                                    v-for="row in computed_destinations"
                                    :key="row.id"
                                >
                                    <div class="shadow rounded" :class="info.active_dest.id==row.id?'active-destination':''">

                                        <div class="row">
                                            <div class="col">
                                                <div style="padding: 10px 25px;">
                                                    <img class="img-fluid rounded-circle" :src="row.flag_url"/>
                                                </div>
                                                <strong class="text-muted" v-html="limit_str(row.name, 12, '..')" :title="row.name"></strong>
                                            </div>
                                        </div>

                                        <div class="row gx-0">
                                            <div v-show="info.active_office.id" class="col hand" v-on:click="assign_dest(row.id)">
                                                <div class="border-top border-right">
                                                    <small>
                                                        <i class="fa fa-plus text-success" aria-hidden="true"></i>
                                                    </small>
                                                </div>
                                            </div>
                                            <div v-show="!info.active_office.id" class="col hand" v-on:click="remove_dest(row.id)">
                                                <div class="border-top">
                                                    <small>
                                                        <i class="fa fa-times text-danger" aria-hidden="true"></i>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                                <div
                                    v-show="!info.active_office.id"
                                    class="col-3 col-sm-3 col-md-2 col-lg-1 mt-2 text-center hand"
                                >
                                    <div id="add-destination" class="rounded" v-on:click="toggle_dest_form(flag.show_dest_form)">
                                        <strong class="d-block">
                                            <i class="fa fa-plus-square-o fa-lg text-muted" aria-hidden="true"></i>
                                        </strong>
                                        <small class="text-muted">Add Destination</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="card rounded border-0 shadow mt-3">
                <div class="card-body p-2">
                        <div class="row gx-3">
                        <div class="col-3 border-right">
                            <div class="row">
                                <div class="col-8">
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
                                                class="navbar-item px-0"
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
                        <div class="col-9">
                            <div class="card" style="height: 100%">
                                <div class="card-header bg-white">
                                    <span class="sams-header">
                                        Assign destination to office.
                                    </span>
                                </div>
                                <div class="card-body p-1 assigned-dests-card">

                                    <div class="row" v-show="!cn(info, 'active_office.id', null)" >
                                        <div class="col text-center pt-5">
                                            <h6>
                                                <i aria-hidden="true" class="fa fa-th-list text-primary"></i> Please select an office from office list.                                    
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="row" v-show="cn(info, 'active_office.id', null) && !computed_assigned_dests.length" >
                                        <div class="col text-center pt-5">
                                            <h6>
                                                <i class="fa fa-hand-pointer-o text-primary" aria-hidden="true"></i>
                                                Please add destination from above list.                                    
                                            </h6>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- computed_assigned_dests -->
                                        <div class="col">

                                            <div
                                                class="shadow rounded text-center dest-tiles"
                                                v-for="row in computed_assigned_dests"
                                                :key="row.id"
                                            >

                                                <div style="padding: 10px 25px;">
                                                    <img class="img-fluid rounded-circle" :src="row.flag_url"/>
                                                </div>
                                                <strong class="text-muted" v-html="limit_str(row.name, 12, '..')" :title="row.name"></strong>

                                                <div class="border-top hand" v-on:click="remove_assigned_dest(row.id)">
                                                    <small>
                                                        <i class="fa fa-times text-danger" aria-hidden="true"></i>
                                                    </small>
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

    <sidebar-form
        :show_sidebar="flag.show_dest_form"
        v-on:toggle-sidebar="toggle_dest_form()"
        title="Add Destinations"
    >
        <div class="row mt-3" style="min-height: 60vh;">
            <div class="col">
                <label for="">Select Destinations</label>
                <treeselect
                    :options="computed_inverse_dest"
                    placeholder="Select destinations"
                    :multiple='true'
                    v-model="f.add_dest.destinations"
                />
            </div>
        </div>

        <div class="row my-2 gx-2">
            <div class="col-6">
                <button class="btn btn-secondary btn-sm w-100" v-on:click="toggle_dest_form()">
                    <i class="fa fa-times fa-lg" aria-hidden="true"></i>
                    Cancel
                </button>
            </div>
            <div class="col-6">
                <button class="btn btn-primary btn-sm w-100" v-on:click="save_dest_form()">
                    <i class="fa fa-save fa-lg"></i>
                    Save
                </button>
            </div>
        </div>

    </sidebar-form>

</section>
</template>

<script>
import SidebarForm from '../SidebarForm.vue';
import Header from './Header.vue';
import Treeselect from '@riophae/vue-treeselect';
import swal from 'bootstrap-sweetalert';

export default{
    name: 'ManageDesinations',
    components:{
        'configs-header':Header,
        SidebarForm,
        Treeselect
    },
    data: ()=>{
        return {
            list:{
                market_country_ids:[],
                offices:[]
            },
            info:{
                active_dest:{},
                active_office:{
                    id: 0
                }
            },
            f:{
                add_dest:{
                    destinations:[]
                }
            },
            flag:{
                show_dest_form: false
            }
        }
    },
    methods:{
        init_data:async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_market_countries');

            try{
                ref.wait_me('.dest-row');
                var res=await jq.get(url);
                ref.list.market_country_ids=res.data.destinations;

            }catch(err){

                ref.alert(ref.err_msg(err), 'error');

            }finally{

                ref.wait_me('.dest-row', 'hide');

            }

        },
        fetch_offices: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_offices');

            try{
                var res=await jq.get(url);
                ref.list.offices=res.data.offices;
                //ref.list.working_days=res.data.working_days;
                //ref.info.active_office=res.data.offices[0];
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }

        },
        activate_dest: async function(dest){
            this.info.active_dest=await dest;
            this.info.active_inst={};
        },
        toggle_dest_form: function(){
            var ref=this;
            ref.flag.show_dest_form=!ref.flag.show_dest_form;

            if(!ref.flag.show_dest_form){
                ref.f.add_dest.destinations=[];
            }

        },
        save_dest_form: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_add_destinations');
            var form_data=ref.f.add_dest;

            try{
                ref.wait_me('.sidebar-form');
                var res=await jq.post(url, form_data);
                ref.list.market_country_ids=res.data.destinations;
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.sidebar-form', 'hide');
                ref.toggle_dest_form();
            }

        },
        remove_dest: async function(dest_id){

            var ref=this;

            swal({
                title: "Are you sure?",
                text: "Press Yes to confirm or Cancel",
                type: "warning",
                showCancelButton: true,
                cancelButtonClass: "btn-light",
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
            },
            async (isConfirm)=>{

                if(!isConfirm) return;

                var jq=ref.jq();
                var url=ref.url('api/v1/agent/ajax/configs_remove_destination');
                var form_data={
                    dest_id: dest_id
                };

                try{
                    var res=await jq.post(url, form_data);
                    ref.list.market_country_ids=res.data.destinations;
                    ref.alert(res.msg);
                }catch(err){
                    ref.alert(ref.err_msg(err), 'error');
                }

            });

        },
        activate_office: function(office){

            var info=this.info;

            if(info.active_office.id && info.active_office.id==office.id){
                info.active_office={
                    id: 0
                };
            }else{
                info.active_office=this.clone(office);
            }

        },
        assign_dest: async function(dest_id){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_assign_office_destinations');

            var form_data={
                office_id: ref.info.active_office.id,
                dest_id: dest_id,
                action: 'assign'
            };

            try{
                ref.wait_me('.assigned-dests-card');
                var res=await jq.post(url, form_data);
                this.info.active_office.destinations.push(dest_id);
                ref.alert(res.msg)
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.assigned-dests-card', 'hide');
            }

        },
        remove_assigned_dest: async function(dest_id){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_assign_office_destinations');

            var form_data={
                office_id: ref.info.active_office.id,
                dest_id: dest_id,
                action: 'remove'
            };

            try{

                ref.wait_me('.assigned-dests-card');
                var res=await jq.post(url, form_data);

                var index = this.info.active_office.destinations.indexOf(dest_id);
                if(index !== -1){
                    this.info.active_office.destinations.splice(index, 1);
                }

                ref.alert(res.msg);

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.assigned-dests-card', 'hide');
            }

        }
    },
    computed: {
        computed_destinations: function(){

            var ref=this;
            var countries=ref.$store.state.site.countries;
            var result=[];

            result=countries.filter(row=>{
                return ref.list.market_country_ids.includes(row.id);
            });

            if(ref.cn(ref.info, 'active_office.destinations.length', 0)){
                result=result.filter(row=>{
                    return !ref.info.active_office.destinations.includes(row.id);
                });
            }

            return result;
        },
        computed_inverse_dest: function(){
            var ref=this;
            var countries=ref.$store.state.site.countries;

            countries=countries.filter((row)=>{
                return !ref.list.market_country_ids.includes(row.id);
            });

            return countries.map(row=>{
                return {
                    id: row.id,
                    label: row.name
                }
            });

        },
        computed_assigned_dests: function(){

            var ref=this;
            var countries=ref.$store.state.site.countries;
            var result=[];

            var destinations=countries.filter(row=>{
                return ref.list.market_country_ids.includes(row.id);
            });

            if(ref.cn(ref.info, 'active_office.destinations.length', 0)){
                result=destinations.filter(row=>{
                    return ref.info.active_office.destinations.includes(row.id);
                });
            }

            return result;

        }
    },
    created: function(){
        var ref=this;
        ref.setup_urls();
        ref.ajax_setup();
        ref.init_data();
        ref.fetch_offices();
    }
}
</script>

<style scoped>
.active-destination{
    background-color: #2e58a6;
    
}

.active-destination > .text-muted{
    color: #fff !important;
}

.dest-row{
    min-height: 116px;
}

.select-uni-type{
    display: inline-block;
    font-size: 12px !important;
    font-weight: bold !important;
    color: rgb(98, 95, 139);
    margin-right: 5px;
}

.uni-type-active{

    border-bottom: 3px solid #2e58a6;

}

.form-icon .icons {
    position: absolute;
    top: 10px;
    left: auto;
    right: 16px;
}

.inst-details-card{
    min-height: 60vh;
}

#add-destination{
    line-height: 1;
    padding-top: 28px;
    padding-bottom: 28px;
    border: 1px dashed #c7bcbc;
    height: 100%;
}

.active > .navbar-link{
    background: #0e3681;
}

.active > .navbar-link > p{
    color: #ffffff;
}

.dest-tiles{
    margin-top: 4px;
    margin-bottom: 4px;
    margin-right: 4px;
    margin-left: 4px;
    float: left;
    height: 120px;
    width: 100px;
}
</style>