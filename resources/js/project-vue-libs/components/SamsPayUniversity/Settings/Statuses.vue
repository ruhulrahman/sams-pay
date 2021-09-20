<template>
<section class="statuses">
<main-layout>

    <div class="content-header">
        <div class="row mb-1">
            <div class="col">
                <h2>All Status Settings</h2>
            </div>
        </div>
    </div>

    <div class="content-body">
        <!-- Input Sizing start -->
        <section id="input-sizing">
            <div class="row match-height">

                <div class="col-12 col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>
                                List of status groups
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Active</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(row, index) in list.status_groups" :key="row.id">
                                        <td v-html="index+1"></td>
                                        <td v-html="row.name"></td>
                                        <td>
                                            <span class="badge badge-pill badge-light-primary" v-html="row.code"></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-pill badge-light-success" v-show="row.active">Yes</span>
                                            <span class="badge badge-pill badge-light-danger" v-show="!row.active">No</span>
                                        </td>
                                        <td class="text-center">
                                            <edit-icon class="text-warning hand"></edit-icon>
                                        </td>
                                    </tr>
                                    <tr v-show="!list.status_groups.length">
                                        <td colspan="5" class="text-center">
                                            <alert-triangle-icon size="1.5x" class="text-warning"></alert-triangle-icon>
                                            Found no status group.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer"></div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>
                                List of status
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Name</th>
                                        <th>Group</th>
                                        <th>Code</th>
                                        <th>Active</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(row, index) in list.statuses" :key="row.id">
                                        <td v-html="index+1"></td>
                                        <td v-html="row.name"></td>
                                        <td></td>
                                        <td>
                                            <span class="badge badge-pill badge-light-primary" v-html="row.code"></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-pill badge-light-success" v-show="row.active">Yes</span>
                                            <span class="badge badge-pill badge-light-danger" v-show="!row.active">No</span>
                                        </td>
                                        <td class="text-center">
                                            <edit-icon class="text-warning hand"></edit-icon>
                                        </td>
                                    </tr>
                                    <tr v-show="!list.statuses.length">
                                        <td colspan="5" class="text-center">
                                            <alert-triangle-icon size="1.5x" class="text-warning"></alert-triangle-icon>
                                            Found no status.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer"></div>
                    </div>
                </div>

            </div>
        </section>
        <!-- Input Sizing end -->
    </div>

</main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import { AlertTriangleIcon, EditIcon  } from 'vue-feather-icons'

export default {
    name: 'SettingsStatuses',
    components:{
        MainLayout,
        AlertTriangleIcon, EditIcon
    },
    data:()=>{
        return {
            list:{
                status_groups:[],
                statuses:[]
            }
        }
    },
    methods:{
        init_data: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/university/ajax/get_statuses_with_groups');

            try{

                var res=await jq.get(url);
                ref.list=res.data;

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }

        }
    },
    created: function(){
        this.setup_urls();
        this.init_data();
    }
}
</script>
