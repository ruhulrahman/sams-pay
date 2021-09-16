<template>
<section class="component-data-list">
    <main-layout>
        <div class="card">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>Regional Supervisor List</h3>
                    </div>
                    <div class="col-6 text-right">
                        <button type="button" class="btn btn-primary waves-effect waves-float waves-light" v-on:click="toggle_add_regional_supervisor_form()">
                            <i data-feather="plus-square"></i>
                            Add New Regional Supervisor
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Serial No.</th>
                                <th>Region Name</th>
                                <th>Supervisor Names</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody v-if="regionList.length > 0">
                            <tr v-for="(item, index) in regionSupervisorList" :key="index">
                                <td v-html="index + 1"></td>
                                <td v-html="item.region.title"></td>
                                <td v-html="item.user.name"></td>
                                <td><button class="btn btn-info" @click="editRegionalSupervisorData(item)">Edit</button></td>
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <td colspan="4" class="text-danger text-center">Data not found!</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <sidebar-form
            :show_sidebar="flag.show_add_region_form"
            v-on:toggle-sidebar="toggle_add_regional_supervisor_form()"
            title="Add Regional Supervisor"
        >
        <div class="regional-form-section" style="padding-bottom: 250px">
            <div class="form-element">
                <div class="add_region_form">
                    <div class="form-group">
                        <label for="region_name">Region <span class="text-danger">*</span></label>
                        <treeselect v-model="form.regional_supervisor.region_id" :options="regionList" placeholder="Select Region" autocomplete="off"/>
                    </div>
                    <div class="form-group">
                        <label for="title">Assign Countries <span class="text-danger">*</span></label>
                        <treeselect v-model="form.regional_supervisor.uni_user_id" :options="usersList" placeholder="Select user" autocomplete="off"/>
                    </div>
                    <button class="btn btn-danger" @click.prevent="formClose()">Close</button>
                    <button type="submit" class="btn btn-primary pull-right" v-if="saveData" @click.prevent="insertFormData()">Save</button>
                    <button type="submit" class="btn btn-primary pull-right" v-if="!saveData" @click.prevent="updateFormData()">Update</button>
                </div>
            </div>
        </div>
        </sidebar-form>
    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
import Treeselect from '@riophae/vue-treeselect';
import SidebarForm from '../../SidebarForm.vue';

export default{
    name: 'RegionalSupervisor',
    components:{
        MainLayout,
        Treeselect,
        SidebarForm
    },
    data:()=>{
        return {
            saveData: true,
            flag:{
                show_add_region_form:false
            },
            form: {
                regional_supervisor: {
                    id: '',
                    region_id: null,
                    uni_user_id: null
                }
            },
            regionSupervisorList: [],
            usersList: [],
            regionList: []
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
        this.getRegionList();
        this.getUsersList();
    },
    methods:{
        toggle_add_regional_supervisor_form: function(){
            this.flag.show_add_region_form = !this.flag.show_add_region_form ;
        },
        formClose: function() {
            this.toggle_add_regional_supervisor_form()
        },
        getRegionalSupervisorList: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.component-data-list');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_regional_supervisor_list'));
                this.regionSupervisorList = res.data.regionSupervisorList

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.component-data-list', 'hide');
            }
        },
        getRegionList: async function () {
            var ref=this;
            var jq=ref.jq();
            var res = await jq.get(ref.url('api/v1/university/ajax/get_region_dropdown_list'));
            this.regionList = res.data.regionList.map(item => {
                return {
                    id: item.id,
                    label: item.title
                }
            })
        },
        getUsersList: async function () {
            var ref=this;
            var jq=ref.jq();
            var res = await jq.get(ref.url('api/v1/university/ajax/get_uni_users_list'));
            this.usersList = res.data.usersList.map(item => {
                return {
                    id: item.id,
                    label: item.name
                }
            })
        },
        insertFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.add_region_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/add_regional_supervisor'), ref.form.regional_supervisor);
                this.getRegionalSupervisorList()
                ref.alert(res.msg);
                this.form.regional_supervisor.region_id = null;
                this.form.regional_supervisor.uni_user_id = null;

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add_region_form', 'hide');
            }
        },
        updateFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                var res = await jq.post(ref.url('api/v1/university/ajax/update_regional_supervisor'), ref.form.regional_supervisor);
                this.getRegionalSupervisorList()
                ref.alert(res.msg);
                this.toggle_add_regional_supervisor_form()
                this.form.regional_supervisor.region_id = null;
                this.form.regional_supervisor.uni_user_id = null;
                this.saveData = true

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        editRegionalSupervisorData: function (item) {
            this.toggle_add_regional_supervisor_form()
            this.saveData = false

            this.form.regional_supervisor = item
        },
    },
    mounted: function(){
        feather.replace();
    }
}
</script>

<style>
    .regional-form-section {
        min-height: 100% !important;
    }
</style>