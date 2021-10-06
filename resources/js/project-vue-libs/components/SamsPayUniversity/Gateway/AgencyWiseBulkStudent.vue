<template>
<section class="agency-list">
    <main-layout>
        <div class="row">
            <div class="col-md-12 text-right">
                <router-link to="/gateway/all-application" class="btn btn-outline-primary mb-2">Go Back</router-link>
            </div>
        </div>

        <div class="card wait_me_verified_list_data">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>Verified Student List</h3>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="75px">#</th>
                                <!-- <th>Agent Ref.</th> -->
                                <th>Student Name</th>
                                <th>Intake</th>
                                <!-- <th>University</th> -->
                                <!-- <th>University Ref.</th> -->
                                <th>Start Date</th>
                                <th>Added By</th>
                                <!-- <th>Verified At</th> -->
                            </tr>
                        </thead>
                        <tbody v-if="verifiedBulkStudentListData.length > 0">
                            <tr v-for="(item, index) in verifiedBulkStudentListData" :key="index">
                                <td v-html="index + paginationVerified.slOffset"></td>
                                <!-- <td v-html="item.agent_ref_no"></td> -->
                                <td>
                                    <span class="d-block" v-html="item.first_name + ' ' + item.last_name"></span>
                                    <span class="badge badge-pill badge-light-info">
                                        Uni Ref: <span v-html="item.uni_ref_no"></span>
                                    </span>
                                </td>
                                <td v-html="item.intake.name">
                                    <!-- <span  @click="gotoIntakeWiseAgentListPage(item)" class="badge badge-pill badge-light-primary" v-html="item.intake_name"></span> -->
                                </td>
                                <!-- <td v-html="item.university.name"></td> -->
                                <!-- <td v-html="item.uni_ref_no"></td> -->
                                <td v-html="dDate(item.start_date)"></td>
                                <td v-html="item.added_by.name"></td>
                                <!-- <td>
                                    <button v-if="item.verified_at == null" class="btn btn-success" @click="bulkAgentStudentVerify(item)">Verify</button>
                                    <small v-else class="badge badge-success" v-html="'Vefified at : ' + dDate(item.verified_at)"></small>
                                </td> -->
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
                        v-model="paginationVerified.currentPage"
                        pills
                        :per-page="paginationVerified.perPage"
                        :total-rows="paginationVerified.totalRows"
                        @input="searcVerifiedBulkStudenthData"
                        >
                    </b-pagination>
                </div>
            </div>
        </div>

        <div class="card wait_me_unverified_list_data">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>Unverified Student List</h3>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="75px">#</th>
                                <!-- <th>Agent Ref.</th> -->
                                <th>Student Name</th>
                                <th>Intake</th>
                                <!-- <th>University</th> -->
                                <!-- <th>University Ref.</th> -->
                                <th>Start Date</th>
                                <th>Added By</th>
                                <!-- <th>Verified At</th> -->
                            </tr>
                        </thead>
                        <tbody v-if="unverifiedBulkStudentListData.length > 0">
                            <tr v-for="(item, index) in unverifiedBulkStudentListData" :key="index">
                                <td v-html="index + paginationUnverified.slOffset"></td>
                                <!-- <td v-html="item.agent_ref_no"></td> -->
                                <td>
                                    <span class="d-block" v-html="item.first_name + ' ' + item.last_name"></span>
                                    <span class="badge badge-pill badge-light-info">
                                        Uni Ref: <span v-html="item.uni_ref_no"></span>
                                    </span>
                                </td>
                                <td v-html="item.intake.name">
                                    <!-- <span  @click="gotoIntakeWiseAgentListPage(item)" class="badge badge-pill badge-light-primary" v-html="item.intake_name"></span> -->
                                </td>
                                <!-- <td v-html="item.university.name"></td> -->
                                <!-- <td v-html="item.uni_ref_no"></td> -->
                                <td v-html="dDate(item.start_date)"></td>
                                <td v-html="item.added_by.name"></td>
                                <!-- <td>
                                    <button v-if="item.verified_at == null" class="btn btn-success" @click="bulkAgentStudentVerify(item)">Verify</button>
                                    <small v-else class="badge badge-success" v-html="'Vefified at : ' + dDate(item.verified_at)"></small>
                                </td> -->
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
                        v-model="paginationUnverified.currentPage"
                        pills
                        :per-page="paginationUnverified.perPage"
                        :total-rows="paginationUnverified.totalRows"
                        @input="searchUnverifiedBulkStudentData"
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
import { BPagination } from 'bootstrap-vue'

export default{
    name: 'BulkVerficationList',
    components:{
        MainLayout,
        BPagination
    },
    data:()=>{
        return {
            agencyList: [],
            verifiedBulkStudentListData: [],
            unverifiedBulkStudentListData: [],
            flag:{
                show_agent_form: false
            },
            form:{
                uni_course_level:{
                    checked_all: false,
                    agent_ids:[]
                }
            },
            list_id: '',
        };
    },
    methods:{
        gotoIntakeWiseAgentListPage: function (item) {
            this.$router.push({ name: 'IntakeWiseAgentList', params: { id: this.hash_id(item.id) } })
        },
        bulkAgentStudentVerify: async function(item){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.post(ref.url('api/v1/university/ajax/bulk_agent_student_verify'), item);
                ref.alert(res.msg)
                this.getVerifiedBulkStudentListData()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
                item.mapped_with_uni = !item.mapped_with_uni
            }
        },
        async searcVerifiedBulkStudenthData () {
            this.getVerifiedBulkStudentListData()
        },
        async searchUnverifiedBulkStudentData () {
            this.getUnverifiedBulkStudentListData()
        },
        getVerifiedBulkStudentListData: async function(){

            var ref=this;
            var jq=ref.jq();

            if (!ref.$route.params.id) {
               this.$router.push({ name: 'AgentWiseStudentList' })
            } else {
                this.list_id = this.hash_id(ref.$route.params.id, false)[0]
                if (!this.list_id) {
                    this.$router.push({ name: 'AgentWiseStudentList', params: { id: this.list_id } })
                }
            }

            try {
                const params = Object.assign({}, { list_id: this.list_id, page: this.paginationVerified.currentPage, per_page: this.paginationVerified.perPage })
                ref.wait_me('.wait_me_verified_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_verified_bulk_agent_student_list'), params);
                this.verifiedBulkStudentListData = res.data
                this.paginationVerifiedData(res)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_verified_list_data', 'hide');
            }
        },
        getUnverifiedBulkStudentListData: async function(){

            var ref=this;
            var jq=ref.jq();

            if (!ref.$route.params.id) {
               this.$router.push({ name: 'AgentWiseStudentList' })
            } else {
                this.list_id = this.hash_id(ref.$route.params.id, false)[0]
                if (!this.list_id) {
                    this.$router.push({ name: 'AgentWiseStudentList', params: { id: this.list_id } })
                }
            }

            try {
                const params = Object.assign({}, { list_id: this.list_id, page: this.paginationUnverified.currentPage, per_page: this.paginationUnverified.perPage })
                ref.wait_me('.wait_me_unverified_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_unverified_bulk_agent_student_list'), params);
                this.unverifiedBulkStudentListData = res.data
                this.paginationUnverifiedData(res)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_unverified_list_data', 'hide');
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
        this.getVerifiedBulkStudentListData()
        this.getUnverifiedBulkStudentListData()
    }
}
</script>
