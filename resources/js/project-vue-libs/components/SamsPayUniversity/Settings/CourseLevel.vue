<template>
<section class="agency-list">
    <main-layout>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        Search Filter
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mt-1">
                        <input type="text" class="form-control" id="colFormLabel" placeholder="Course level name">
                    </div>
                </div>
            </div>
        </div>

        <div class="card wait_me_list_data">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>Course Level List</h3>
                    </div>
                    <div class="col-6 text-right">
                        <button v-show="form.uni_course_level.agent_ids.length" class="btn btn-info waves-effect waves-float waves-light" v-on:click="invitation_confirmation()">
                            <i data-feather="send"></i>
                            University Course level Add
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="75px">Serial No.</th>
                                <th>Name</th>
                                <th>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="check-all-invitation" v-model="form.uni_course_level.checked_all" v-on:change="check_all_course_level(true)">
                                        <label class="custom-control-label" for="check-all-invitation"></label>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody v-if="listData.length > 0">
                            <tr v-for="(item, index) in listData" :key="index">
                                <td v-html="index + 1"></td>
                                <td>
                                    <span class="text-primary d-block" v-html="item.name"></span>
                                </td>
                                <td>
                                    <div class="custom-control custom-checkbox">
                                        <input class="form-check-input" type="checkbox" :id="'checkbox-'+item.id" checked :value="item.id" v-model="form.uni_course_level.agent_ids" v-on:change="check_all_course_level()">
                                        <label class="form-check-label" :for="'checkbox-'+item.id">Mark</label>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <th colspan="7" class="text-center">
                                    <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                    Found no agent data.
                                </th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <b-modal class="pt-5" ref="invitation_confirmation">
            <template #modal-title>
                <span class="text-danger">Invitation email confirmation</span>
            </template>
            Are you sure do you want to Send Invitation for All?
            <template #modal-footer>
                <button type="button" class="btn btn-danger waves-effect waves-float waves-light" v-on:click="$refs.invitation_confirmation.hide()">No</button>
                <button type="button" class="btn btn-success waves-effect waves-float waves-light" v-on:click="uni_course_level_email()">Yes</button>
            </template>
        </b-modal>

    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
//import SidebarForm from '../SidebarForm.vue';

import { BModal } from 'bootstrap-vue';

export default{
    name: 'CourseLevel',
    components:{
        MainLayout,
        BModal
        //SidebarForm
    },
    data:()=>{
        return {
            agencyList: [],
            listData: [],
            flag:{
                show_agent_form:false
            },
            form:{
                uni_course_level:{
                    checked_all: false,
                    agent_ids:[]
                }
            }
        };
    },
    methods:{
        check_all_course_level: function(check_all=false){

            var ref=this;
            var course_level=ref.form.uni_course_level;

            if(check_all){

                if(course_level.checked_all){
                   ref.agencyList.forEach(row=>{
                       course_level.agent_ids.push(row.id);
                   });
                }else  course_level.agent_ids=[];

            }else{
                
                if(course_level.agent_ids.length==ref.agencyList.length){
                    course_level.checked_all=true;
                }else course_level.checked_all=false;
            }

        },
        toggle_agent_form: function(){
            this.flag.show_agent_form=!this.flag.show_agent_form;
        },
        getRegionalSupervisorList: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_agency_list'));
                this.agencyList=res.data.agencyList;

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        getListData: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_course_level_with_uni_course_list'));
                this.listData = res.data.list;
                console.log('listData', this.listData)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        invitation_confirmation: function(){
            this.$refs.invitation_confirmation.show();
        },
        uni_course_level_email: async function(){

            this.$refs.invitation_confirmation.hide();

            var ref=this;
            var jq=this.jq();
            var url=ref.url('api/v1/university/ajax/uni_course_level_emails');

            try{

                ref.wait_me('.wait_me_list_data');
                var res=await jq.post(url, ref.form.uni_course_level);

                ref.form.uni_course_level.checked_all=false;
                ref.form.uni_course_level.agent_ids=[];
                ref.alert(res.msg);

            }catch(err){
                ref.alert(ref.err_msg(err), 'error')
            }finally{
                ref.wait_me('.wait_me_list_data', 'hide');
            }

        }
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
    created: function(){
        this.setup_urls();
        this.getListData()
    },
    mounted: function(){
        this.getRegionalSupervisorList();
        feather.replace();
    }
}
</script>
