<template>
<section class="agency-list">
    <main-layout>
        <div class="card">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>Agency List</h3>
                    </div>
                    <div class="col-6 text-right">
                        <!-- <button type="button" class="btn btn-primary waves-effect waves-float waves-light" v-on:click="toggle_agent_form()"></button> -->
                        <router-link class="btn btn-primary waves-effect waves-float waves-light" to="/add-new-agent">
                            <i data-feather="plus-square"></i>
                            Add New Agent
                        </router-link>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Supervisor</th>
                                <th>Name &#38; Country</th>
                                <th>Email / Mobile</th>
                                <th>Contact Person / Mobile</th>
                                <th>Member Students</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
        <!-- <sidebar-form
            :show_sidebar="flag.show_agent_form"
            v-on:toggle-sidebar="toggle_agent_form()"
            title="Add New Agent"
        ></sidebar-form> -->
    </main-layout>
</section>
</template>

<script>

import MainLayout from './MainLayout.vue';
import feather from 'feather-icons';
//import SidebarForm from '../SidebarForm.vue';

export default{
    name: 'AgencyList',
    components:{
        MainLayout,
        //SidebarForm
    },
    data:()=>{
        return {
            flag:{
                show_agent_form:false
            }
        };
    },
    methods:{
        toggle_agent_form: function(){
            this.flag.show_agent_form=!this.flag.show_agent_form;
        }
    },
    mounted: function(){
        feather.replace();
    }
}
</script>
