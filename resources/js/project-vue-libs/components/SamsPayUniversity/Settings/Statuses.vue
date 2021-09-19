<template>
<section class="statuses">
<main-layout>

    <div class="content-header row">
        <div class="content-header-left col-md-9 col-12 mb-2">
            <div class="row">
                <div class="col-12">
                    <h2 class="content-header-title mb-0">All Status Settings</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="content-body">
        <!-- Input Sizing start -->
        <section id="input-sizing">
            <div class="row match-height">
                <div class="col-md-4 col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">
                                List of Student Status
                            </h4>
                        </div>
                        <div class="card-body wait_me_list_data">
                            <div class="row">
                                <div class="col-12">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Create Student Status</h4>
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
    created: function(){
        this.setup_urls();
    }
}
</script>
