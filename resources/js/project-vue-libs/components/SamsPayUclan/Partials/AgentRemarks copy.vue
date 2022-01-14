<template>
    <div>
        <!-- Remarks start here -->
        <div class="card wait_agent_remarks mt-2" v-if="permission_check('agent_remarks_view')">
            <!-- <div class="card-header">
                <h4 class="card-title">Blockquotes styling <small class="text-muted">Default</small></h4>
            </div> -->
            <div class="card-body">
                <b-tabs content-class="mt-3">
                    <b-tab title="Remarks" active>
                        <div class="row">
                            <div class="col-6" v-if="permission_check('agent_remarks_add')">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <!-- <vue-editor :editor-toolbar="bodyContentCustomToolbar" v-model="agent_remarks.remarks" placeholder="Enter remarks"></vue-editor> -->
                                        <textarea style="height: 258px" v-model="agent_remarks.remarks" placeholder="Enter remarks" class="form-control"></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-12 p-0">
                                    <button class="btn btn-primary mr-1 waves-effect waves-float waves-light float-right" @click="saveRemarks()">Save</button>
                                    <button class="btn btn-outline-secondary waves-effect float-right mr-2"  @click="clearRemarks()">Clear</button>
                                </div>
                            </div>
                            <div class="col-6" v-if="permission_check('agent_remarks_view')">
                                <div class="form-group row">
                                    <div class="col-sm-12 agent_remarks_list">
                                    <div class="media align-items-center mt-1" v-for="(item, index) in remarksListData" :key="index">
                                            <div class="avatar bg-light-danger  mr-50" v-if="item.created_by">
                                                <div class="avatar-content" v-html="avatarText(item.created_by.name)" v-tooltip="item.created_by.name"></div>
                                            </div>
                                            <div class="media-body">
                                                <h6 class="mb-0">
                                                    <small class="pull-right">{{ dNow(item.created_at) }}</small>
                                                </h6>
                                                <p class="mb-0" v-html="item.remarks"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </b-tab>
                </b-tabs>
            </div>
        </div>
    </div>
</template>

<script>

import feather from 'feather-icons';
// import { VueEditor } from "vue2-editor";
import { BTabs, BTab} from 'bootstrap-vue';

export default{
    name: 'AgentRemarks',
    props: ['agent_company_id'],
    components:{
        // VueEditor,
        BTabs, BTab,
    },
    data:()=>{
        return {
            bodyContentCustomToolbar: [
                ["bold", "italic", "underline", "link"],
                [{ list: "ordered" }, { list: "bullet" }],
            ],
            remarksListData: [],
            agent_remarks: {
                remarks: '',
            }
        };
    },
    watch: {
    },
    methods:{
        clearRemarks: function () {
            this.agent_remarks = {
                remarks: '',
            }
        },
        saveRemarks: async function(){

            var ref=this;
            var jq=this.jq();

            try{
                const params = Object.assign({}, this.agent_remarks, { agent_company_id: this.agent_company_id }) 
                var res = await jq.post(ref.url('api/v1/university/ajax/store_agent_remarks'), params);
                this.clearRemarks()
                this.getRemarksListData();
                ref.alert(res.msg);

            }catch(err){
                ref.alert(ref.err_msg(err), 'error')
            }

        },
        getRemarksListData: async function(){

            var ref=this;
            var jq=ref.jq();

            try {
                const params = Object.assign({}, { agent_company_id: this.agent_company_id })
                ref.wait_me('.wait_agent_remarks');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_agent_remarks_data'), params);
                this.remarksListData = res.data.list

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_agent_remarks', 'hide');
            }
        },
    },
    computed: {
    },
    created: async function(){
        this.setup_urls();
        console.log('list id from componant ', this.list_id)
    },
    mounted: function(){
        this.getRemarksListData()
        feather.replace();
        console.log('this.agent_company_id', this.agent_company_id)
    }
}
</script>

<style>
.agent_remarks_list {
    width: 100% !important;
    height: 258px !important;
    overflow-y: scroll !important;
    /* overflow-x: hidden; */
}

.agent_remarks_list::-webkit-scrollbar-track
{
    -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
    background-color: #F5F5F5;
    border-radius: 10px;
}

.agent_remarks_list::-webkit-scrollbar
{
    width: 10px;
    background-color: #F5F5F5;
}

.agent_remarks_list::-webkit-scrollbar-thumb
{
    background-color: #047EAF;
    border-radius: 10px;
    background-image: -webkit-linear-gradient(0deg,rgba(255, 255, 255, 0.5) 25%, transparent 25%, transparent 50%,rgba(255, 255, 255, 0.5) 50%,rgba(255, 255, 255, 0.5) 75%, transparent 75%,transparent)
}
</style>