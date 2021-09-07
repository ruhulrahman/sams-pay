<template>
<section class="region-list">
    <main-layout>
        <div class="card">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>Region List</h3>
                    </div>
                    <div class="col-6 text-right">
                        <button type="button" class="btn btn-primary waves-effect waves-float waves-light" v-on:click="toggle_add_region_form()">
                            <i data-feather="plus-square"></i>
                            Add New Region
                        </button>
                        <!-- <router-link class="btn btn-primary waves-effect waves-float waves-light" to="/settings/add-region">
                            <i data-feather="plus-square"></i>
                            Add New Region
                        </router-link> -->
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
                                <th>Country Names</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody v-if="regionList.length > 0">
                            <tr v-for="(region, index) in regionList" :key="index">
                                <td v-html="index + 1"></td>
                                <td v-html="region.title"></td>
                                <td>
                                    <!-- {{ region_countries }} -->
                                    <span class="badge badge-primary mr-1" v-for="(country, index2) in regionCountry(region)" :key="index2" v-html="country.name"></span>
                                </td>
                                <td><button class="btn btn-info" @click="editData(region)">Edit</button></td>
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
            v-on:toggle-sidebar="toggle_add_region_form()"
            title="Add New Region"
        >
            
            <div class="card-body">
                <h5 class="card-title text-primary">Add Region</h5>
                <div class="add_region_form">
                    <div class="form-group">
                        <label for="title">Region Title <span class="text-danger">*</span></label>
                        <input type="text" v-model="form.region.title" class="form-control" id="title" placeholder="Enter region title">
                    </div>
                    <div class="form-group">
                        <label for="title">Assign Countries <span class="text-danger">*</span></label>
                        <treeselect v-model="form.region.country_ids" :options="regionExcludedCountry" multiple placeholder="Select Coutries" autocomplete="off"/>
                    </div>
                    <button class="btn btn-danger" @click.prevent="formClose()">Close</button>
                    <button type="submit" class="btn btn-primary pull-right" v-if="saveData" @click.prevent="addRegion()">Save</button>
                    <button type="submit" class="btn btn-primary pull-right" v-if="!saveData" @click.prevent="updateRegion()">Update</button>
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
    name: 'RegionList',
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
                region: {
                    id: '',
                    title: '',
                    country_ids: []
                }
            },
            regionCountryList: [],
            regionList: []
        };
    },
    computed: {
        regionExcludedCountry: function () {
            var ref = this;
            if (ref.cn(ref.form.region, 'id', null)) {
                var country_ids = []
                ref.regionList.forEach(item => {
                    if (item.id == ref.form.region.id) {
                        return ;
                    }

                    item.region_countries.forEach(country => {
                        country_ids.push(country.country_id);
                    })
                })
                return this.treeselect_countries.filter(item => {
                    return !country_ids.includes(item.id);
                })
            } else {
                return this.treeselect_countries
            }
        },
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
        this.getRegionList();
    },
    methods:{
        toggle_add_region_form: function(){
            this.flag.show_add_region_form = !this.flag.show_add_region_form ;
        },
        formClose: function() {
            this.toggle_add_region_form()
        },
        regionCountry (region) {
            const countryList = region.region_countries.map(item => {
                return {
                    id: item.country.id,
                    name: item.country.name
                }
            })
            return countryList
        },
        getRegionList: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.region-list');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_region_list'));
                // ref.alert(res.msg);
                this.regionList = res.data.regionList

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.region-list', 'hide');
            }
        },
        addRegion: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.add_region_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/add_region'), ref.form.region);
                ref.alert(res.msg);
                this.getRegionList()
                this.form.region.title = '';
                this.form.region.country_ids = [];

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add_region_form', 'hide');
            }
        },
        updateRegion: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.add_region_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/update_region'), ref.form.region);
                this.getRegionList()
                ref.alert(res.msg);
                this.toggle_add_region_form()
                this.form.region.title = '';
                this.form.region.country_ids = [];
                this.saveData = true

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add_region_form', 'hide');
            }
        },
        editData: function (region) {
            this.toggle_add_region_form()
            this.saveData = false

            this.form.region.id = region.id
            this.form.region.title = region.title
            this.form.region.country_ids = region.region_countries.map(item => {
                return item.country.id
            })
        },
    },
    mounted: function(){
        feather.replace();
    }
}
</script>
