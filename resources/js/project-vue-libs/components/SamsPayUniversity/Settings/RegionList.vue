<template>
<section class="dashboard">
    <main-layout>
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body region_list">
                        <h5 class="card-title text-primary">Region List</h5>
                        <table class="table">
                            <thead>
                                <tr>
                                <th scope="col">Serial No.</th>
                                <th scope="col">Region Name</th>
                                </tr>
                            </thead>
                            <tbody v-if="regionList.length > 0">
                                <tr v-for="(region, index) in regionList" :key="index">
                                    <td >{{ index + 1 }}</td>
                                    <td>{{ region.title }}</td>
                                </tr>
                            </tbody>
                            <tbody v-else>
                                <tr>
                                    <td colspan="2" class="text-danger text-center">Data not found!</td>
                                </tr>
                            </tbody>
                            </table>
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

export default{
    name: 'RegionList',
    components:{
        MainLayout
    },
    data:()=>{
        return {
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
        this.getRegionList();
    },
    methods:{
        getRegionList: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.region_list');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_region_list'));
                ref.alert(res.msg);
                this.regionList = res.data.regionList

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.region_list', 'hide');
            }
        },
    },
    mounted: function(){
        feather.replace();
    }
}
</script>
