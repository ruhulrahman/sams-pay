<template>
<section class="agency-list">
    <main-layout>

        <div class="card wait_me_list_data">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>All Agent List</h3>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="3%">#</th>
                                <th width="15%">Agency</th>
                                <th width="5%">List ID</th>
                                <th width="15%">Students</th>
                                <th width="15%">Tution Fees/Commission</th>
                                <th width="10%">Accepted</th>
                                <th width="5%">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="check-all-invitation" v-model="form.send_invitation.checked_all" v-on:change="check_all_invitaion(true)">
                                        <label class="custom-control-label" for="check-all-invitation"></label>
                                    </div>
                                </th>
                                <th width="10%">Action</th>
                            </tr>
                        </thead>
                        <tbody v-if="listData.length > 0">
                            <tr v-for="(item, index) in listData" :key="index">
                                <td v-html="index + pagination.slOffset"></td>
                                <td>
                                    <div class="d-flex justify-content-left align-items-center">
                                        <div class="avatar-wrapper">
                                            <div class="avatar  mr-1">
                                                <img src="app-assets/images/avatars/2.png" alt="Avatar" height="32" width="32">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <a href="app-user-list.html" class="user_name text-truncate">
                                                <span class="font-weight-bold" v-html="item.intake_name"></span>
                                            </a>
                                            <small class="emp_post text-muted">
                                                <span class="badge badge-pill badge-light-warning">A54631</span>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-truncate align-middle font-weight-bold">
                                        <span class="badge badge-pill badge-light-secondary" v-html="item.intake_name"></span><br>
                                        <span class="text-truncate align-middle" title="Submitted Date" style="font-size:13px;">08 Aug 2021</span>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-truncate align-middle" v-html="item.student"></small>, 
                                    <small class="text-success" v-html="item.student"></small>, 
                                    <small class="text-info" v-html="item.student"></small>, 
                                    <small class="text-danger" v-html="item.student"></small>, 
                                </td>
                                <td>
                                    <span class="text-truncate align-middle float-right" v-html="item.tuition_fees"></span><br>
                                    <small class="emp_post text-muted text-truncate align-middle float-right" v-html="item.tuition_fees"></small><br>
                                </td>
                                <td>
                                    <span class="text-truncate align-middle" v-html="dDate(item.start)">
                                        <img src="app-assets/images/avatars/2.png" alt="Avatar" height="25" width="25" style="border-radius:50%">
                                    </span>
                                </td>
                                <td>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" :id="'invitation-checkbox-' + item.id" :value="item.id" v-model="form.send_invitation.agent_ids" v-on:change="check_all_invitaion()">
                                        <label class="custom-control-label" :for="'invitation-checkbox-' + item.id"></label>
                                    </div>
                                </td>
                                <td>
                                    <span title="Write message"><message-square-icon size="3x" class="custom-class mr-1"></message-square-icon></span>
                                    <span title="Send message"><send-icon size="3x" class="custom-class mr-1"></send-icon></span>
                                    <span title="Send message"><check-square-icon size="3x" class="custom-class"></check-square-icon></span>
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
                    <b-pagination
                        class="mt-1 mr-1"
                        align="right"
                        v-model="pagination.currentPage"
                        pills
                        :per-page="pagination.perPage"
                        :total-rows="pagination.totalRows"
                        @input="searchData"
                        >
                    </b-pagination>
                </div>
            </div>
        </div>

    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
// import { BFormCheckbox } from 'bootstrap-vue'
import { BPagination } from 'bootstrap-vue'

import { MessageSquareIcon, SendIcon, CheckSquareIcon } from 'vue-feather-icons'

export default{
    name: 'AgentListWithStudent',
    components:{
        MainLayout,
        BPagination,
        MessageSquareIcon, SendIcon, CheckSquareIcon
    },
    data:()=>{
        return {
            pagination: {
                currentPage: 1,
                totalRows: 0,
                perPage: 2,
                slOffset: 1
            },
            listData: [],
            flag:{
                show_agent_form:false
            },
            form:{
                send_invitation:{
                    checked_all: false,
                    agent_ids:[]
                },
            }
        };
    },
    methods:{
        paginationData (data) {
            this.pagination.currentPage = data.current_page
            this.pagination.totalRows = data.total
            this.pagination.slOffset = data.per_page * this.pagination.currentPage - data.per_page + 1
        },
        async searchData () {
            this.getListData()
        },
        check_all_invitaion: function(check_all=false){
            

            var ref=this;
            var invitation_from=ref.form.send_invitation;

            if(check_all){

                if(invitation_from.checked_all){
                   ref.listData.forEach(row=>{
                       invitation_from.agent_ids.push(row.id);
                   });
                }else  invitation_from.agent_ids=[];

            }else{
                
                if(invitation_from.agent_ids.length==ref.listData.length){
                    invitation_from.checked_all=true;
                }else invitation_from.checked_all=false;
            }

        },
        uni_course_level_insert_or_delete: async function(item){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.post(ref.url('api/v1/university/ajax/uni_course_level_insert_or_delete'));
                ref.alert(res.msg)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
                item.mapped_with_uni = !item.mapped_with_uni
            }
        },
        getListData: async function(){

            var ref=this;
            var jq=ref.jq();

            var intake_id = null;

            if (!ref.$route.params.id) {
               this.$router.push({ name: 'AllApplication' })
            } else {
                intake_id = this.hash_id(this.$route.params.id, false)[0]
                if (!intake_id) {
                    this.$router.push({ name: 'AllApplication' })
                }
            }

            try {
                console.log('intake_id', intake_id)
                const params = Object.assign({}, { page: this.pagination.currentPage, per_page: this.pagination.perPage })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/gateway_all_applications'), params);
                this.listData = res.data
                this.paginationData(res)
                // console.log('listData', this.listData)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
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
    },
    mounted: function(){
        feather.replace();
        this.getListData()
    }
}
</script>
