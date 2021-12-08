<template>
<section class="agency-list">
    <main-layout>
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Agent List</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><router-link to="/">Dashboard</router-link></li>
                                <li class="breadcrumb-item"><router-link to="/agency-list">Agent List</router-link></li>
                                <li class="breadcrumb-item active">Agent Profile</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-body wait_me">
            <div id="user-profile">
                <!-- profile header -->
                <div class="row">
                    <div class="col-12">
                        <div class="card profile-header mb-2">
                            <!-- profile cover photo -->
                            <img class="card-img-top" :src="url('static/img/agent/agent_profile_background.png')" alt="Agent Profile background Image" />
                            <!--/ profile cover photo -->

                            <div class="position-relative">
                                <!-- profile picture -->
                                <div class="profile-img-container d-flex align-items-center">
                                    <div class="profile-img">
                                        <!-- <img :src="url('static/img/agent/avatar-2.png')" class="rounded img-fluid" alt="Card image" /> -->
                                        <!-- <img :src="cn(agentCompany, 'contact_person_country.flag_url')" class="rounded img-fluid" alt="Card image" /> -->
                                        <img :src="agentCompany.logo_url" class="rounded img-fluid" style="width: 100%; height: 100%" alt="Agent Profile Image" />
                                    </div>
                                    <!-- profile title -->
                                    <div class="profile-title ml-3">
                                        <h2 class="text-white" v-html="agentCompany.name"></h2>
                                        <p class="text-white" v-html="'Banner Code: ' + agentCompany.agent_code"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- tabs pill -->
                        </div>
                    </div>
                </div>
                <!--/ profile header -->

                <!-- profile info section -->
                <section id="profile-info">
                    <div class="row">
                        <div class="col-lg-4 col-12">
                            <div class="row">
                                <div class="col-12 order-2 order-lg-1">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="mb-1">Company Details</h5>
                                            <h6 v-html="agentCompany.name" class="mb-1"></h6>
                                            <div class="d-flex">
                                                <i class="fa fa-map-marker mr-1 mt-25"></i>
                                                <address>
                                                    {{ cn(agentCompany, 'office.address_one') }} {{ cn(agentCompany, 'office.address_one') ? ', ': '' }}
                                                    {{ cn(agentCompany, 'office.address_two') }} {{ cn(agentCompany, 'office.address_two') ? ', ': '' }}
                                                    {{ cn(agentCompany, 'office.state') }} {{ cn(agentCompany, 'office.state') ? ', ': '' }}
                                                    {{ cn(agentCompany, 'office.city') }} {{ cn(agentCompany, 'office.city') ? ', ': '' }}
                                                    {{ cn(agentCompany, 'country.name') }}
                                                </address>
                                            </div>
                                            <div class="d-flex" v-if="agentCompany.agent_mobile">
                                                <i class="fa fa-phone mr-1 mt-25" aria-hidden="true"></i>
                                                <p v-html="'+' + cn(agentCompany, 'country.calling_code') + agentCompany.agent_mobile"></p>
                                            </div>
                                            <div class="d-flex" v-if="agentCompany.email">
                                                <i class="fa fa-envelope mr-1 mt-25" aria-hidden="true"></i>
                                                <a :href="'mailto:' + agentCompany.email" v-html="agentCompany.email"></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-12 order-lg-1">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="mb-1">Contact Person</h5>
                                            <h6 class="mb-1" v-html="agentCompany.contact_person"></h6>
                                            <div class="d-flex" v-if="agentCompany.contact_number">
                                                <i class="fa fa-phone mr-1 mt-25" aria-hidden="true"></i>
                                                <p v-html="'+' + cn(agentCompany, 'country.calling_code') + agentCompany.contact_number"></p>
                                            </div>
                                            <div class="d-flex" v-if="agentCompany.contact_email">
                                                <i class="fa fa-envelope mr-1 mt-25" aria-hidden="true"></i>
                                                <a :href="'mailto:' + agentCompany.contact_email" v-html="agentCompany.contact_email"></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-1 bank_account_info">
                                <div class="col-12 order-lg-1">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="mb-1">Bank Details</h5>
                                            <div v-if="agentCompany.banks">
                                                <div class="mb-2" :class="bank.verified_at ? 'bank_block_verified' : 'bank_block'" v-for="(bank, index) in agentCompany.banks" :key="index">
                                                    <!-- <p class="card-text">Bank Name: {{ bank.bank_name }} <button @click="verify_agent_bank_data(bank, index)" v-if="!bank.verified_at" class="btn btn-success btn-sm">Verify</button><i v-if="bank.verified_at"  class="fa fa-check ml-1 text-success" v-tooltip="'Verified at ' + dDate(bank.verified_at)"></i></p> -->
                                                    <h6 class="mb-1 text-dark font-weight-bold">
                                                        <i class="fa fa-university"></i> {{ bank.bank_name }} 
                                                        <i class="fa fa-check-square-o cursor-pointer ml-1 text-warning" @click="verify_agent_bank_data(bank, index)" v-if="!bank.verified_at" v-tooltip="'Verify Bank Acount'"></i>
                                                        <i v-if="bank.verified_at"  class="fa fa-check ml-1 text-success" v-tooltip="'Verified at ' + dDate(bank.verified_at)"></i>
                                                        <small class="badge badge-light-success pull-right" v-if="bank.is_primary">Primary</small>
                                                    </h6>
                                                    <p class="card-text" v-html="'Account Name: ' + bank.beneficiary_name"></p>
                                                    <p class="card-text" v-html="'Account Number: ' + bank.account_number"></p>
                                                    <p class="card-text">
                                                        {{ 'Iban Number/Sort Code/Swift Code: ' + bank.iban_number + ' / ' + bank.sort_code + ' / ' + bank.swift_code}}
                                                    </p>
                                                    <p class="card-text" v-html="'Address: ' + bank.address"></p>
                                                    <p class="card-text" v-html="'Country: ' + bank.country.name"></p>
                                                </div>
                                            </div>
                                            <div v-else>
                                                <span>
                                                    <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                                    Bank data not found.
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-12 order-lg-1">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="mb-1">Which stage show ***</h5>
                                            <p class="card-text" v-html="'Which stage show Name'"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 col-12">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="mb-75">Agent's Account Summary</h5>
                                            <div class="row">
                                                <div class="col-6 border-right">
                                                    <div class="mt-1">
                                                        <!-- <h6>Banner Code:</h6> -->
                                                        <p class="card-text">
                                                            <b>Banner Code: </b>
                                                            <span v-html="agentCompany.agent_code"></span>
                                                        </p>
                                                    </div>
                                                    <div class="mt-1">
                                                        <!-- <h6>Account Manager: <i class="fa fa-calendar cursor-pointer pull-right" v-tooltip="'Account Manager History'"></i></h6> -->
                                                        <p class="card-text">
                                                            <b>Account Manager: </b>
                                                            <span v-if="agentCompany.account_manager">
                                                                <span v-html="agentCompany.account_manager.family_name + ' ' + agentCompany.account_manager.given_name"></span>
                                                                <i class="fa fa-calendar cursor-pointer ml-2" v-tooltip="'Account Manager History'"></i>
                                                            </span>
                                                        </p>
                                                    </div>
                                                    <div class="mt-1">
                                                        <!-- <h6 class="mb-75">Regional Manager:</h6> -->
                                                            <!-- <p class="card-text" v-if="agentCompany.supervisor.user" v-html="agentCompany.supervisor.user.name"></p> -->
                                                        <p class="card-text">
                                                            <b>Regional Manager: </b>
                                                            <span v-if="agentCompany.supervisor">
                                                                <span v-if="agentCompany.supervisor.user" v-html="agentCompany.supervisor.user.name"></span>
                                                            </span>
                                                        </p>
                                                    </div>
                                                    <div class="mt-1">
                                                        <div>
                                                            <!-- <p class="card-text" v-if="agentCompany.region_country.region">
                                                                {{ agentCompany.region_country.region.title }} <i class="fa fa-arrow-right" aria-hidden="true"></i> {{ agentCompany.country.name  }}
                                                            </p> -->
                                                            <p class="card-text">
                                                                <b>Primary market: </b>
                                                                <span v-if="agentCompany.region_country">
                                                                    <span v-if="agentCompany.region_country.region">
                                                                        {{ agentCompany.region_country.region.title }} <i class="fa fa-arrow-right" aria-hidden="true"></i> {{ agentCompany.country.name  }}
                                                                    </span>
                                                                </span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="mt-1">
                                                        <!-- <h6>Expiry:</h6>
                                                        <p class="card-text" v-if="agentCompany.agreement_expiry" v-html="dDate(agentCompany.agreement_expiry)"></p> -->
                                                        <p class="card-text">
                                                            <b>Expiry: </b>
                                                            <span v-if="agentCompany.agreement_expiry" v-html="dDate(agentCompany.agreement_expiry)"></span>
                                                        </p>
                                                    </div>
                                                    <div class="mt-1">
                                                        <!-- <h6>Renewal:</h6>
                                                        <p class="card-text" v-html="agentCompany.agreement_renewable + ' times'"></p> -->
                                                        <p class="card-text">
                                                            <b>Renewal: </b>
                                                            <span v-html="agentCompany.agreement_renewable + ' times'"></span>
                                                        </p>
                                                    </div>
                                                    <div class="mt-1">
                                                        <!-- <h6>Active since:</h6>
                                                        <p class="card-text" v-if="agentCompany.signed_up_at" v-html="dDate(agentCompany.signed_up_at)"></p> -->
                                                        <p class="card-text">
                                                            <b>Active since: </b>
                                                            <span v-if="agentCompany.signed_up_at" v-html="dDate(agentCompany.signed_up_at)"></span>
                                                        </p>
                                                    </div>
                                                    <div class="mt-1">
                                                        <!-- <h6>Active since:</h6>
                                                        <p class="card-text" v-if="agentCompany.signed_up_at" v-html="dDate(agentCompany.signed_up_at)"></p> -->
                                                        <p class="card-text">
                                                            <b>Commission Rate: </b>
                                                            <span v-html="'0'"></span>
                                                            <!-- <p>Note: if in special commission then a star icon/badge will be there</p> -->
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-12">
                                    <div class="card wait_me_apex_chart">
                                        <div class="card-body">
                                            <h5>Joined Students</h5>
                                            <!-- <div class="d-flex justify-content-between flex-wrap">
                                                <div class="mb-1 mb-sm-0">
                                                    <span class="text-muted">Commercial networks and enterprises</span>
                                                </div>
                                                <div class="d-flex align-content-center mb-1 mb-sm-0">
                                                    <h1 class="font-weight-bolder ">$ 183,382</h1>
                                                    <div class="pt-25 ml-75">
                                                    <div class="badge badge-light-secondary">
                                                        <span class="font-weight-bolder align-middle"> 24%</span>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div> -->

                                            <!-- echart -->
                                            <vue-apex-charts
                                                    ref="intake_wise_students_appex_chart"
                                                    type="area"
                                                    height="350"
                                                    :options="lineChartSimple.chartOptions"
                                                    :series="lineChartSimple.series"
                                                />

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body p-0">
                                            <div class="invoice_list">
                                                <h5 class="p-2">Invoice List</h5>
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th width="1%">#</th>
                                                                <th width="5%">List ID</th>
                                                                <th width="10%">Intake</th>
                                                                <th>Submitted</th>
                                                                <th>Amount</th>
                                                                <th>Status</th>
                                                                <th>Paid</th>
                                                                <th class="text-center" width="30%">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody v-if="agentCompany.agent_student_list_invoices && agentCompany.agent_student_list_invoices.length > 0">
                                                            <tr v-for="(item, index) in agentCompany.agent_student_list_invoices" :key="index">
                                                                <td v-html="index + 1"></td>
                                                                <td width="5%">
                                                                    <small v-on:click="gotoAgentWiseStudentListPage(item)" class="badge badge-light-primary" v-html="item.list_code"></small>
                                                                </td>
                                                                <td width="5%">
                                                                    <small v-html="item.intake.name"></small>
                                                                </td>
                                                                <td>
                                                                    <small v-html="dDate(item.submitted_at)"></small>
                                                                </td>
                                                                <td>
                                                                    <small v-html="'£ 5445'"></small>
                                                                </td>
                                                                <td>
                                                                    <small v-html="''"></small>
                                                                </td>
                                                                <td>
                                                                    <small v-html="''"></small>
                                                                </td>
                                                                <td class="text-center">
                                                                    <i @click="editData(item)" class="fa fa-pencil-square-o ml-1"></i>
                                                                    <i @click="gotoAgentProfilePage(item)" class="fa fa-eye text-primary ml-1" v-tooltip="'Agent Profile'"></i>
                                                                    <i @click="downloadInvoice(item)" class="fa fa-cloud-download text-info ml-1" v-tooltip="'Download Invoice'"></i>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                        <tbody v-else>
                                                            <tr>
                                                                <th colspan="8" class="text-center">
                                                                    <span v-if="listData === null" >Processing...</span>
                                                                    <span v-else >
                                                                        <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                                                        Invoice data not found.
                                                                    </span>
                                                                </th>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main-layout>
</section>
</template>

<script>

import MainLayout from './MainLayout.vue';
import feather from 'feather-icons';
import VueApexCharts from 'vue-apexcharts'
import apexChatData from './Partials/apexChartData'
import { $themeColors } from './Partials/themeConfig'
import Swal from 'sweetalert2'

export default{
    name: 'AgentProfile',
    components:{
        MainLayout,
        VueApexCharts,
    },
    data:()=>{
        return {
            apexChatData,
            agent_id: '',
            agentCompany: {},
            countryList: [],
            intakeStudnetList: [],
            lineChartSimple: {
                series: [
                    {
                        name: 'Confirmed Students',
                        type: 'column',
                        data: [],
                    },
                    {
                        name: 'Commission Amount Paid',
                        type: 'line',
                        data: [],
                    },
                ],
                chartOptions: {
                    chart: {
                        zoom: {
                            enabled: false,
                        },
                        toolbar: {
                            show: true,
                        },
                    },
                    markers: {
                        strokeWidth: 7,
                        strokeOpacity: 1,
                        strokeColors: [$themeColors.light],
                        colors: [$themeColors.warning],
                    },
                    colors: [$themeColors.primary, $themeColors.success],
                    dataLabels: {
                        enabled: false,
                    },
                    stroke: {
                        curve: 'straight',
                        width: 2,
                    },
                    grid: {
                        xaxis: {
                            lines: {
                                show: true,
                            },
                        },
                    },
                    tooltip: {
                        // custom(data) {
                        //     return `${'<div class="px-1 py-50"><span>'}${
                        //         data.series[data.seriesIndex][data.dataPointIndex]
                        //     } students</span></div>`
                        // },
                    },
                    xaxis: {
                        labels: {
                            rotate: -45
                        },
                        categories: [],
                        title: {
                            text: 'Intake'
                        },
                        tickPlacement: 'on'
                    },
                    yaxis: [
                        {
                            title: {
                                text: 'Confimred Students',
                            },
                        },
                        // {
                        //     opposite: true,
                        //     title: {
                        //         text: 'Commission Amount Paid'
                        //     }
                        // }
                    ],
                },
            },
        };
    },
    methods:{
        gotoAgentWiseStudentListPage: function (item) {
            this.$router.push({ name: 'AgentWiseStudentList', params: { 
                id: this.hash_id(item.id),
                intake_id: this.hash_id(item.intake.id) ,
            }})
        },
        getAgentItemDataById: async function (agent_id) {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me');
                const params = { id: agent_id }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_agent_company_details_by_id'), params);
                this.agentCompany = res.data.agent_company
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me', 'hide');
            }
        },
        getIntakeWiseStudentsByAgentId: async function (agent_id) {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_apex_chart');
                const params = { id: agent_id }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_intake_agent_students_by_agent_company_id'), params);
                this.intakeStudnetList = res.data.list

                this.$refs.intake_wise_students_appex_chart.updateSeries([
                    {
                        name: 'Confirmed Students',
                        type: 'column',
                        data: res.data.students_numbers,
                    },
                    {
                        name: 'Commission Amount Paid',
                        type: 'line',
                        data: res.data.commission_amount_paid,
                    },
                ])
                this.$refs.intake_wise_students_appex_chart.updateOptions({
                    xaxis: {
                        labels: {
                            rotate: -45
                        },
                        categories: res.data.intake_names,
                        tickPlacement: 'on'
                    }
                })
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_apex_chart', 'hide');
            }
        },
        verify_agent_bank_data: async function (item, index) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Account Verify',
                html: "Do you want to verify this bank account?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    this.verify_agent_bank_data_confirmed(item, index)
                }
            })
        },
        verify_agent_bank_data_confirmed: async function (item, index) {
            console.log('item', item)

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.bank_account_info');
                var res = await jq.post(ref.url('api/v1/university/ajax/verify_agent_bank_account_information'), item);
                ref.alert(res.msg);
                this.getAgentItemDataById(this.agent_id)
                // this.agentCompany.banks.map((bankItem, bankIndex) => { 
                //     if (bankIndex == index) {
                //         bankItem = res.data.bank_item_data
                //     }
                // })
                console.log('index', index)
                // this.getListData()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.bank_account_info', 'hide');
            }
        },
    },
    computed: {
        store_auth_user:function(){
            return this.cn(this.$store.state, 'site.auth_user', null);
        },
    },
    created: async function(){
        this.setup_urls();
        const countries = await this.countries()
        this.countryList = countries.map(item => {
            return {
                id: item.id,
                label: item.name
            }
        })
        this.agent_id = this.hash_id(this.$route.params.id, false)[0]
        if (this.agent_id) {
            this.getAgentItemDataById(this.agent_id)
            this.getIntakeWiseStudentsByAgentId(this.agent_id);
        } else {
            this.$router.push('/agency-list')
        }
    },
    mounted: function(){
        feather.replace();
    }
}
</script>

<style scoped>
#user-profile {
  /*-------------profile header section---------*/
  /*-------- profile info section --------*/ }

#user-profile .profile-header {
  overflow: hidden; }

#user-profile .profile-header .profile-img-container {
  position: absolute;
  bottom: -2rem;
  left: 2.14rem;
  z-index: 2; }

#user-profile .profile-header .profile-img-container .profile-img {
  height: 8.92rem;
  width: 8.92rem;
  border: 0.357rem solid #fff;
  background-color: #fff;
  border-radius: 0.428rem;
  box-shadow: 0 4px 24px 0 rgba(34, 41, 47, 0.1); }

#user-profile .profile-header .profile-header-nav .navbar {
  padding: 0.8rem 1rem; }

#user-profile .profile-header .profile-header-nav .navbar .navbar-toggler {
  line-height: 0; }

#user-profile .profile-header .profile-header-nav .navbar .profile-tabs .nav-item i,
#user-profile .profile-header .profile-header-nav .navbar .profile-tabs .nav-item svg {
  margin-right: 0; }

#user-profile #profile-info .profile-star {
  color: #babfc7; }

#user-profile #profile-info .profile-star i.profile-favorite,
#user-profile #profile-info .profile-star svg.profile-favorite {
  fill: #ff9f43;
  stroke: #ff9f43; }

#user-profile #profile-info .profile-likes {
  fill: #ea5455;
  stroke: #ea5455; }

#user-profile #profile-info .profile-polls-info .progress {
  height: 0.42rem; }

#user-profile .profile-latest-img {
  transition: all 0.2s ease-in-out; }

#user-profile .profile-latest-img:hover {
  transform: translateY(-4px) scale(1.2);
  z-index: 10; }

#user-profile .profile-latest-img img {
  margin-top: 1.28rem; }

#user-profile .block-element .spinner-border {
  border-width: 0.14rem; }

@media (max-width: 991.98px) {
  #user-profile .profile-latest-img img {
    width: 100%; } }

@media (min-width: 768px) {
  .profile-header-nav .profile-tabs {
    width: 100%;
    margin-left: 13.2rem; } }

@media (max-width: 575.98px) {
  #user-profile .profile-header .profile-img-container .profile-img {
    height: 100px;
    width: 100px; }
  #user-profile .profile-header .profile-img-container .profile-title h2 {
    font-size: 1.5rem; } }

#user-profile .profile-header .profile-img-container {
    position: absolute;
    bottom: 1rem;
    left: 1rem;
    z-index: 2;
}
.bank_block {
    /* border: 2px solid #3BAAFF;
    background: #F6FCFF; */
    border: 2px solid #acacac;
    background: #F3F2F7;
    padding: 15px;
    border-radius: 10px;
}
.bank_block_verified {
    border: 2px solid #28C76F;
    padding: 15px;
    border-radius: 10px;
    background: #f6fff8;
}
</style>
