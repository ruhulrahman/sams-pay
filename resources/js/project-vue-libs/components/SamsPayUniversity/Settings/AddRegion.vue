<template>
<section class="dashboard">
    <main-layout>
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Add Region</h5>
                        <div class="add_region_form">
                            <div class="form-group">
                                <label for="title">Region Title <span class="text-danger">*</span></label>
                                <input type="text" v-model="form.region.title" class="form-control" id="title" placeholder="Enter region title">
                            </div>
                            <div class="form-group">
                                <label for="title">Assign Countries <span class="text-danger">*</span></label>
                                <treeselect v-model="form.region.country_ids" :options="treeselect_countries" multiple placeholder="Select Coutries" autocomplete="off"/>
                            </div>
                            <button type="submit" class="btn btn-primary" @click.prevent="addRegion()">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
import Treeselect from '@riophae/vue-treeselect';

export default{
    name: 'AddRegion',
    components:{
        MainLayout, Treeselect
    },
    data:()=>{
        return {
            form: {
                region: {
                    title: '',
                    country_ids: []
                }
            }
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
    },
    methods:{
        addRegion: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.add_region_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/add_region'), ref.form.region);
                ref.alert(res.msg);
                this.form.region.title = '';
                this.form.region.country_ids = [];

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add_region_form', 'hide');
            }
        },
    },
    mounted: function(){
        feather.replace();
    }
}
</script>
