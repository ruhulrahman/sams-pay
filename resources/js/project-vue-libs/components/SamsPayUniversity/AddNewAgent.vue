<template>
<section class="add-new-agency">
    <main-layout>
        <div class="card">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>Add Agency</h3>
                    </div>
                    <div class="col-6 text-right">
                        <!-- <button type="button" class="btn btn-primary waves-effect waves-float waves-light" v-on:click="toggle_agent_form()"></button> -->
                        <router-link class="btn btn-primary waves-effect waves-float waves-light" to="/add-new-multiple-agent">
                            <i data-feather="plus-square"></i>
                            Add Multiple Agent
                        </router-link>
                    </div>
                </div>
            </div>
            <div class="card-body">

                <div class="form-row new-agent-form mt-1" v-for="(row, index) in form.agents" :key="index">
                    <div class="col">
                        <treeselect :options="treeselect_countries" placeholder="Select Country" autocomplete="off"/>
                    </div>
                    <div class="col">
                        <select name="" id="" class="form-control">
                            <option value="">Select Supervisor</option>
                        </select>
                    </div>
                    <div class="col-2">
                        <input type="text" class="form-control" placeholder="Agent Name">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" placeholder="Agent Email">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" placeholder="Agent Mobile">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" placeholder="Contact Person">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" placeholder="Contact Mobile">
                    </div>
                    <div class="col-1 text-right">
                        <button class="btn btn-block btn-outline-primary waves-effect" type="button" data-repeater-create="" v-on:click="add_agent_form_row()">
                            <i data-feather='plus'></i>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </main-layout>
</section>
</template>

<script>
import MainLayout from './MainLayout.vue';
import Treeselect from '@riophae/vue-treeselect';
import feather from 'feather-icons';

export default {
    name: 'AddNewAgent',
    components:{
        MainLayout,
        Treeselect
    },
    data:()=>{
        return {
            form:{
                agents:[{
                    country_id: null,
                    supervisor_id: null,
                    agent_name:'',
                    agent_email:'',
                    agent_mobile:'',
                    contact_person:'',
                    contact_person_mobile:''
                }]
            }
        }
    },
    methods:{
        agent_form_row: ()=>{
            return {
                country_id: null,
                supervisor_id: null,
                agent_name:'',
                agent_email:'',
                agent_mobile:'',
                contact_person:'',
                contact_person_mobile:''
            }
        },
        add_agent_form_row: function(){
            var ref=this;
            ref.form.agents.push(ref.agent_form_row());
            feather.replace();
        }
    },
    computed:{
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
    }
}
</script>
