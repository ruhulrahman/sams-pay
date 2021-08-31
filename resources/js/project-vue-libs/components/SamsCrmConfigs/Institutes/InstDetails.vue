<template>
<section>

    <div v-show="!active_inst.id" class="row">
        <div class="col">
            <h5 class='text-center' style="margin-top: 100px;">
                <i class="fa fa-th-list text-primary" aria-hidden="true"></i>
                Please select an institute.
            </h5>
        </div>
    </div>

    <div v-show="active_inst.id" class="row mt-2">
        <div class="col">
            <div class="border-bottom">
            <ul class="p-0 ms-2 mb-2">

                <li
                    class="inst-details-tabs hand"
                    v-for="row in list.inst_details"
                    :key="row.name"
                    v-on:click="activate_details(row)"
                    :class="info.active_details.name==row.name?'inst-details-active':''"
                >
                    <i class="fa me-1" aria-hidden="true" :class="row.icon"></i>
                    <span v-html="row.label"></span>                    
                </li>

            </ul>
            </div>
        </div>
    </div>

    <div class="inst-general-info p-3" v-show="active_details('general_info')">

        <div class="row gx-3">

            <div class="col-md-6">
                <div>
                    <span class="sams-header text-muted">
                        Basic Information
                    </span>
                </div>
                <div class="border p-2 rounded">
                    <div class="row gx-2">
                        <div class="col-1">
                            <img class="img-fluid rounded-circle mt-3" :src="cn(remote, 'university.country.flag_url', 'https://via.placeholder.com/150')"/>
                        </div>
                        <div class="col">
                            <small v-html="cn(remote, 'university.country.name', 'N/A')"></small><br>
                            <span class="badge rounded bg-soft-secondary" v-html="cn(remote, 'university.uni_type', 'N/A')"></span>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col text-center">
                            <img style="width: 100px; border: 1px solid #dbe4ea; padding: 5px; border-radius: 20px;" :src="url('uploads/universities_image/logo/'+cn(remote, 'university.logo', null))" onerror="this.src='https://via.placeholder.com/150x75?text=Logo+Missing'"/>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col text-center">
                            <span class="sams-header" v-html="cn(remote, 'university.name', 'N/A')"></span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col text-center">
                            <small v-if="cn(remote, 'university.city', null)" class="text-muted">{{ remote.university.city  }}, </small>
                            <small v-if="cn(remote, 'university.country.name', null)" class="text-muted">{{ remote.university.country.name  }}</small>
                            <small v-if="cn(remote, 'university.description', null)" class="d-block text-muted" v-html="remote.university.description"></small>
                        </div>
                    </div>

                </div>

                <div v-if="remote.is_visible" class="border p-2 rounded mt-3">
                    <span class="sams-header">
                        Visible to Sub-agent
                    </span>
                    <input class="float-end mt-1 me-2" type="checkbox" checked readonly="readonly"/>
                </div>

            </div>

            <div class="col-md-6">
                <div>
                    <span class="sams-header text-muted">
                        Course Level
                    </span>
                </div>
                <div class="border p-2 rounded">
                    <p class="text-center m-0" v-show="!cn(remote, 'app_methods.length', null)">
                        <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                        <span class="sams-header">
                            Found no course level
                        </span>
                    </p>
                    <ul class="list-group">
                        <li class="list-group-item" v-for="row in remote.app_methods" :key="row.courseLevelId" v-html="row.course"></li>
                    </ul>
                </div>
                <div>
                    
                </div>
            </div>

        </div>

    </div>

</section>
</template>

<script>

export default {
    name: 'InstDetails',
    props: ['active_inst'],
    data: ()=>{
        return {
            list:{
                inst_details:[
                    {
                        name: 'general_info',
                        label: 'General Information',
                        icon: 'fa-home'
                    }/* ,{
                        name: 'app_method',
                        label: 'Application Method',
                        icon: 'fa-product-hunt'
                    },{
                        name: 'commission',
                        label: 'Commission',
                        icon: 'fa-percent'
                    } */
                    
                ]
            },
            info:{
                active_details:{},
                inst_details:{}
            },
            remote:{}
        }
    },
    methods:{
        activate_details: async function(inst_details){

            var ref=this;
            ref.info.active_details=inst_details;

        },
        active_details: function(name){
            var ad_name=this.cn(this, 'info.active_details.name', null);
            return ad_name==name;
        }
    },
    watch:{
        active_inst: async function(){

            var ref=this;
            ref.info.active_details={};

            if(ref.cn(ref, 'active_inst.id', false)){

                var jq=ref.jq();
                var url=ref.url('api/v1/agent/ajax/configs_inst_details');
                var qs={
                    inst_id: ref.active_inst.university_id
                };

                try{

                    ref.wait_me('.inst-general-info');
                    var res=await jq.get(url, qs);
                    ref.remote=res.data;
                    ref.info.active_details=ref.list.inst_details[0];

                }catch(err){
                    ref.alert(ref.err_msg(err), 'error');
                }finally{
                    ref.wait_me('.inst-general-info', 'hide');
                }

            }

        }
    },
    created: function(){
        this.setup_urls();
    }
}
</script>

<style scoped>
.inst-details-tabs{
    display: inline-block;
    font-size: 14px !important;
    font-weight: bold !important;
    color: rgb(98, 95, 139);
    margin-right: 16px;
}

.inst-details-active{

    border-bottom: 3px solid #2e58a6;

}
</style>
