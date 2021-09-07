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
                                <th>Sl. No.</th>
                                <th>Supervisor</th>
                                <th>Name</th>
                                <th>Country</th>
                                <th>Email / Mobile</th>
                                <th>Contact Person / Mobile</th>
                                <th>Member Students</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody v-if="agencyList.length > 0">
                            <tr v-for="(item, index) in agencyList" :key="index">
                                <td v-html="index + 1"></td>
                                <td v-if="item.supervisor != null">{{ item.supervisor.user.name }}</td>
                                <td v-else></td>
                                <td v-html="item.name"></td>
                                <td v-html="item.country.name"></td>
                                <td>
                                    <span v-html="item.email"></span><br>
                                    <span class="badge badge-primary" v-html="'+' + item.agent_mobile_country_id + item.agent_mobile"></span>
                                </td>
                                <td>
                                    <span v-html="item.contact_person"></span><br>
                                    <span class="badge badge-primary" v-html="'+' + item.contact_number_country_id + item.contact_number"></span>
                                </td>
                                <td>Membered</td>
                                <td>{{  item.status == 1 ? 'Active' : 'Deactive' }}</td>
                                <!-- <td><button class="btn btn-info" @click="editRegionalSupervisorData(item)">Edit</button></td> -->
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <td colspan="8" class="text-danger text-center">Data not found!</td>
                            </tr>
                        </tbody>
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
            },
            agencyList: []
        };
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
    created () {
        this.setup_urls();
        this.getRegionalSupervisorList();
    },
    methods:{
        toggle_agent_form: function(){
            this.flag.show_agent_form=!this.flag.show_agent_form;
        },
        getRegionalSupervisorList: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.agency-list');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_agency_list'));
                this.agencyList = res.data.agencyList

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.agency-list', 'hide');
            }
        },
    },
    mounted: function(){
        feather.replace();
    }
}
</script>
