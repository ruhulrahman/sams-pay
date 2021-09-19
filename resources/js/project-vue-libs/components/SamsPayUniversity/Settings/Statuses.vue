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
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Create Student Status</h5>
                        </div>
                        <div class="card-body wait_me_insert_form">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="name">Status Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="name" placeholder="Enter status name">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="colour_code">Color Code <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="colour_code" placeholder="Enter color code">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="button" class="btn btn-success mr-1">Save</button>
                                    <button type="button" class="btn btn-outline-secondary">Reset</button>
                                </div>
                            </div>
                        </div>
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

export default {
    name: 'SettingsStatuses',
    components:{
        MainLayout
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
