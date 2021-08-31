<template>
<section class="institutes">
    <configs-header></configs-header>
    <div class="section bg-light page-holder">
        <div class="container-fluid">

            <div class="row">
                <div class="col">
                    <div class="card rounded border-0 shadow">
                        <div class="card-body p-2">
                            <div class="row border-bottom">
                                <div class="col">
                                    <span class="sams-header">
                                        <i class="fa fa-flag-checkered" aria-hidden="true"></i>
                                        Study Destinations
                                    </span>
                                </div>
                            </div>
                            <div class="row dest-row gx-2">
                                <div
                                    class="col-1 mt-2 text-center hand"
                                    v-for="row in computed_destinations"
                                    :key="row.id"
                                    v-on:click="activate_dest(row)"
                                >
                                    <div class="shadow rounded pb-2" :class="info.active_dest.id==row.id?'active-destination':''">
                                        <div style="padding: 10px 25px;">
                                            <img class="img-fluid rounded-circle" :src="row.flag_url"/>
                                        </div>
                                        <strong class="text-muted" v-html="limit_str(row.name, 12, '..')" :title="row.name"></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-show="cn(info, 'active_dest.id', null)" class="row mt-3 gx-3">
                <div class="col-3 inst-list">
                    <div class="card rounded border-0 shadow">
                        <div class="card-body p-2">
                            
                            <div class="row">
                                <div class="col text-center">
                                    <ul class="p-0 m-0">
                                        <li
                                            class="select-uni-type hand"
                                            v-for="row in list.inst_types"
                                            :key="row.id"
                                            :class="info.activate_ins_type.id==row.id?'uni-type-active':''"
                                            v-on:click="activate_ins_type(row)"
                                        >
                                            <span v-html="row.label"></span>
                                            <span class="badge rounded bg-soft-secondary p-0 px-1" v-html="row.count"></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div v-if="info.activate_ins_type.name=='universities'" id="unis-list">

                                <div class="row mt-2">
                                    <div class="col">
                                        <div class="form-icon position-relative">
                                            <i class="fa fa-search text-muted icon-sm icons"></i>
                                            <input type="text" class="form-control form-control-sm pe-5" placeholder="Search Universities" v-model="f.search_unis"/>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col">
                                        <p class="p-0 m-0 text-center sams-header" v-show="!computed_universities.length">
                                            <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                                            Found no university
                                        </p>

                                        <div class="sams-scroll">
                                            <ul class="list-group">
                                                <li
                                                    class="list-group-item list-group-item-action hand"
                                                    :class="info.active_inst.id==row.id?'bg-soft-primary':''"
                                                    v-for="row in computed_universities"
                                                    :key="row.id" v-html="row.sort"
                                                    v-on:click="activate_inst(row)"
                                                ></li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>

                            </div>

                            <div v-if="info.activate_ins_type.name=='colleges'" id="colleges-list">

                                <div class="row mt-2">
                                    <div class="col">
                                        <div class="form-icon position-relative">
                                            <i class="fa fa-search text-muted icon-sm icons"></i>
                                            <input type="text" class="form-control form-control-sm pe-5" placeholder="Search colleges" v-model="f.search_colleges"/>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col">
                                        <p class="p-0 m-0 text-center sams-header" v-show="!computed_colleges.length">
                                            <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                                            Found no colleges
                                        </p>

                                        <div class="sams-scroll">
                                            <ul class="list-group">
                                                <li
                                                    class="list-group-item list-group-item-action hand"
                                                    v-for="row in computed_colleges"
                                                    :key="row.id"
                                                    v-html="row.sort"
                                                    :class="info.active_inst.id==row.id?'bg-soft-primary':''"
                                                    v-on:click="activate_inst(row)"
                                                ></li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>

                            </div>

                            <div v-if="info.activate_ins_type.name=='pathway_providers'" id="pathway-providers-list">

                                <div class="row mt-2">
                                    <div class="col">
                                        <div class="form-icon position-relative">
                                            <i class="fa fa-search text-muted icon-sm icons"></i>
                                            <input type="text" class="form-control form-control-sm pe-5" placeholder="Search colleges" v-model="f.pathway_providers"/>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col">
                                        <p class="p-0 m-0 text-center sams-header" v-show="!computed_pathway_providers.length">
                                            <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                                            Found no pathway providers
                                        </p>

                                        <div class="sams-scroll">
                                            <ul class="list-group">
                                                <li
                                                    class="list-group-item p-2 bg-light" v-for="row in computed_pathway_providers"
                                                    :key="row.id"
                                                >

                                                    <div class="d-flex justify-content-between align-items-center">
                                                            <span v-html="row.uni_group.name"></span>

                                                            <span class="badge bg-soft-danger rounded-pill hand" v-show="row.expand" v-on:click="toggle_pathway(row.id)">
                                                                <i class="fa fa-minus" aria-hidden="true"></i>
                                                            </span>

                                                            <span class="badge bg-soft-success rounded-pill hand" v-show="!row.expand"  v-on:click="toggle_pathway(row.id)">
                                                                <i class="fa fa-plus" aria-hidden="true"></i>
                                                            </span>
                                                            
                                                    </div>

                                                    <div class="pt-1 mt-1" v-if="row.expand">
                                                        <ul class="list-group">
                                                            <li
                                                                class="list-group-item hand p-2"
                                                                v-for="inner_row in row.uni_list"
                                                                :key="inner_row.id"
                                                                v-on:click="activate_inst(inner_row)"
                                                                :class="info.active_inst.id==inner_row.id?'bg-soft-primary':''"
                                                            >
                                                                <span v-html="cn(inner_row, 'university.name', 'N/A')"></span>
                                                            </li>
                                                        </ul>
                                                    </div>

                                                    
                                                </li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card rounded border-0 shadow">
                        <div class="card-body p-0 inst-details-card">
                            <inst-details
                                :active_inst="info.active_inst"
                            ></inst-details>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
</template>

<script>
import Header from './Header.vue';
import InstDetails from './Institutes/InstDetails.vue';

export default{
    name: 'Institutes',
    components:{
        'configs-header':Header,
        InstDetails
    },
    data: ()=>{
        return {
            list:{
                market_country_ids:[],
                inst_types:[
                    {
                        id: 1,
                        name: 'universities',
                        label: 'Universities',
                        count: 0
                    }, {
                        id: 2,
                        name: 'colleges',
                        label: 'Colleges',
                        count: 0
                    }, {
                        id: 3,
                        name: 'pathway_providers',
                        label: 'Pathway Providers',
                        count: 0
                    }
                ],
                universities:[],
                colleges:[],
                pathway_providers:[]
            },
            info:{
                active_dest:{},
                activate_ins_type:{},
                active_inst:{}
            },
            f:{
                search_unis:'',
                search_colleges:'',
                pathway_providers:''
            }
        }
    },
    methods:{
        init_data:async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_market_countries');

            try{
                ref.wait_me('.dest-row');
                var res=await jq.get(url);
                ref.list.market_country_ids=res.data.destinations;

            }catch(err){

                ref.alert(ref.err_msg(err), 'error');

            }finally{

                ref.wait_me('.dest-row', 'hide');

            }

        },
        activate_dest: async function(dest){
            this.info.active_dest=await dest;
            this.info.active_inst={};
            await this.fetch_institutes();
        },
        activate_ins_type: function(type){
            this.info.activate_ins_type=type;
            this.info.active_inst={};
        },
        fetch_institutes: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/agent/ajax/configs_destinations_institutes');

            ref.wait_me('.inst-list');

            try{
                var res=await jq.get(url, {dest_id: ref.info.active_dest.id});
                ref.list.universities=res.data.universities;
                ref.list.colleges=res.data.colleges;
                
                res.data.pathway_providers.forEach(row=>{
                    row.expand=false;
                });

                ref.list.pathway_providers=res.data.pathway_providers;

                ref.list.inst_types.forEach((row)=>{
                    row.count=res.data[row.name].length;
                });

            }catch(err){
                console.log(err);
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.inst-list', 'hide');
            }

        },
        toggle_pathway: function(id){

            var pathway=this.list.pathway_providers.find(row=>{
                return row.id==id;
            });

            pathway.expand=!pathway.expand;

        },
        activate_inst: function(inst){
            var ref=this;
            ref.info.active_inst=inst;
        }
    },
    computed: {
        computed_destinations: function(){
            var ref=this;
            var countries=ref.$store.state.site.countries;
            return countries.filter((row)=>{
                return ref.list.market_country_ids.includes(row.id);
            });
        },
        computed_universities: function(){

            var ref=this;
            var result=[];

            if(ref.f.search_unis){
                result=ref.list.universities.filter(row=>{
                    return row.sort.toLowerCase().includes(ref.f.search_unis.toLowerCase());
                });
            }else result=ref.list.universities;

            ref.list.inst_types[0].count=result.length;

            return result;

        },
        computed_colleges: function(){

            var ref=this;            
            var result=[];
            
            if(ref.f.search_colleges){
                result=ref.list.colleges.filter(row=>{
                    return row.sort.toLowerCase().includes(ref.f.search_colleges.toLowerCase());
                });
            }else result=ref.list.colleges;

            ref.list.inst_types[1].count=result.length;

            return result;

        },
        computed_pathway_providers: function(){

            var ref=this;                        
            var result=[];
            
            if(ref.f.search_unis){
                result=ref.list.pathway_providers.filter(row=>{
                    return row.sort.toLowerCase().includes(ref.f.search_unis.toLowerCase());
                });
            }else result=ref.list.pathway_providers;

            ref.list.inst_types[2].count=result.length;

            return result;

        }
    },
    created: function(){
        var ref=this;
        ref.setup_urls();
        ref.ajax_setup();        
    },
    mounted: function(){
        var ref=this;
        ref.init_data();
        ref.activate_ins_type(ref.list.inst_types[0]);
    }
}
</script>

<style scoped>
.active-destination{
    background-color: #2e58a6;
    
}

.active-destination > .text-muted{
    color: #fff !important;
}

.dest-row{
    min-height: 116px;
}

.select-uni-type{
    display: inline-block;
    font-size: 12px !important;
    font-weight: bold !important;
    color: rgb(98, 95, 139);
    margin-right: 5px;
}

.uni-type-active{

    border-bottom: 3px solid #2e58a6;

}

.form-icon .icons {
    position: absolute;
    top: 10px;
    left: auto;
    right: 16px;
}

.inst-details-card{
    min-height: 60vh;
}
</style>