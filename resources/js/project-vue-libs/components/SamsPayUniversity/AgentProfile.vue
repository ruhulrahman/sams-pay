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
                            <img class="card-img-top" :src="url('static/img/agent/timeline.jpg')" alt="User Profile Image" />
                            <!--/ profile cover photo -->

                            <div class="position-relative">
                                <!-- profile picture -->
                                <div class="profile-img-container d-flex align-items-center">
                                    <div class="profile-img">
                                        <img :src="url('static/img/agent/avatar-2.png')" class="rounded img-fluid" alt="Card image" />
                                    </div>
                                    <!-- profile title -->
                                    <div class="profile-title ml-3">
                                        <h2 class="text-white" v-html="agentCompany.name"></h2>
                                        <p class="text-white" v-html="'Banner Code: ' + agentCompany.agent_code"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- tabs pill -->
                            <div class="profile-header-nav">
                                <!-- navbar -->
                                <nav class="navbar navbar-expand-md navbar-light justify-content-end justify-content-md-between w-100">
                                    <button class="btn btn-icon navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                        <i data-feather="align-justify" class="font-medium-5"></i>
                                    </button>

                                    <!-- collapse  -->
                                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                        <div class="profile-tabs d-flex justify-content-between flex-wrap mt-1 mt-md-0">
                                            <ul class="nav nav-pills mb-0">
                                                <li class="nav-item">
                                                    <a class="nav-link font-weight-bold active" href="javascript:void(0)">
                                                        <span class="d-none d-md-block">About</span>
                                                        <i data-feather="rss" class="d-block d-md-none"></i>
                                                    </a>
                                                </li>
                                                <!-- <li class="nav-item">
                                                    <a class="nav-link font-weight-bold" href="javascript:void(0)">
                                                        <span class="d-none d-md-block">About</span>
                                                        <i data-feather="info" class="d-block d-md-none"></i>
                                                    </a>
                                                </li> -->
                                            </ul>
                                            <!-- edit button -->
                                            <!-- <button class="btn btn-primary">
                                                <i data-feather="edit" class="d-block d-md-none"></i>
                                                <span class="font-weight-bold d-none d-md-block">Edit</span>
                                            </button> -->
                                        </div>
                                    </div>
                                    <!--/ collapse  -->
                                </nav>
                                <!--/ navbar -->
                            </div>
                        </div>
                    </div>
                </div>
                <!--/ profile header -->

                

                    <!-- profile info section -->
                    <section id="profile-info">
                        <div class="row">
                            <div class="col-lg-3 col-12 order-2 order-lg-1">
                                <!-- about -->
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="mb-75">About Company</h5>
                                        <!-- <p class="card-text">
                                            Tart I love sugar plum I love oat cake. Sweet ⭐️ roll caramels I love jujubes. Topping cake wafer.
                                        </p> -->
                                        <div class="mt-2">
                                            <h5 class="mb-75">Active At:</h5>
                                            <p class="card-text" v-if="agentCompany.signed_up_at" v-html="dDate(agentCompany.signed_up_at)"></p>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Address 1:</h5>
                                            <div v-if="agentCompany.office">
                                                <p class="card-text" v-html="agentCompany.office.address_one"></p>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Address 2:</h5>
                                            <div v-if="agentCompany.office">
                                                <p class="card-text" v-html="agentCompany.office.address_two"></p>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">State:</h5>
                                            <div v-if="agentCompany.office">
                                                <p class="card-text" v-html="agentCompany.office.state"></p>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">City:</h5>
                                            <div v-if="agentCompany.office">
                                                <p class="card-text" v-html="agentCompany.office.city"></p>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Zipcode:</h5>
                                            <div v-if="agentCompany.office">
                                                <p class="card-text" v-html="agentCompany.office.zipcode"></p>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Country:</h5>
                                            <div class="avatar-wrapper" v-if="agentCompany.country">
                                                <div class="avatar mr-1" v-tooltip="agentCompany.country.name">
                                                    <img :src="agentCompany.country.flag_url" alt="Avatar" height="32" width="32">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Email:</h5>
                                            <p class="card-text" v-html="agentCompany.email"></p>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Mobile:</h5>
                                            <p class="card-text" v-html="agentCompany.agent_mobile"></p>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Region:</h5>
                                            <div v-if="agentCompany.region_country">
                                                <p class="card-text" v-if="agentCompany.region_country.region" v-html="agentCompany.region_country.region.title"></p>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Agreement Expiry:</h5>
                                            <p class="card-text" v-if="agentCompany.agreement_expiry" v-html="dDate(agentCompany.agreement_expiry)"></p>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Agreement Renewable:</h5>
                                            <p class="card-text" v-html="agentCompany.agreement_renewable"></p>
                                        </div>
                                    </div>
                                </div>
                                <!--/ about -->
                            </div>
                            <div class="col-lg-3 col-12 order-2 order-lg-1">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="mb-75">Contact Person</h5>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Name:</h5>
                                            <p class="card-text" v-html="agentCompany.contact_person"></p>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Designation:</h5>
                                            <p class="card-text" v-html="agentCompany.contact_person_designation"></p>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Email:</h5>
                                            <p class="card-text" v-html="agentCompany.contact_email"></p>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Mobile:</h5>
                                            <p class="card-text" v-html="agentCompany.contact_number"></p>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Country:</h5>
                                            <div class="avatar-wrapper" v-if="agentCompany.contact_person_country">
                                                <div class="avatar mr-1" v-tooltip="agentCompany.contact_person_country.name">
                                                    <img :src="agentCompany.contact_person_country.flag_url" alt="Avatar" height="32" width="32">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-12 order-2 order-lg-1">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="mb-75">Account Manager</h5>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Name:</h5>
                                            <p class="card-text" v-if="agentCompany.account_manager" v-html="agentCompany.account_manager.family_name + ' ' + agentCompany.account_manager.given_name"></p>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Designation:</h5>
                                            <p class="card-text" v-if="agentCompany.account_manager" v-html="agentCompany.account_manager.designation"></p>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Email:</h5>
                                            <p class="card-text" v-if="agentCompany.account_manager" v-html="agentCompany.account_manager.email"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-12 order-2 order-lg-1">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="mb-75">Supervisor</h5>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Name:</h5>
                                            <div v-if="agentCompany.supervisor">
                                                <p class="card-text" v-if="agentCompany.supervisor.user" v-html="agentCompany.supervisor.user.name"></p>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <h5 class="mb-75">Email:</h5>
                                            
                                            <div v-if="agentCompany.supervisor">
                                                <p class="card-text" v-if="agentCompany.supervisor.user" v-html="agentCompany.supervisor.user.email"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!--/ profile info section -->
            </div>

        </div>


    </main-layout>
</section>
</template>

<script>

import MainLayout from './MainLayout.vue';
import feather from 'feather-icons';

export default{
    name: 'AgentProfile',
    components:{
        MainLayout,
    },
    data:()=>{
        return {
            agent_id: {},
            agentCompany: {},
            countryList: []
        };
    },
    methods:{
        getAgentItemDataById: async function (agent_id) {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me');
                const params = { id: agent_id }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_agent_company_by_id'), params);
                this.agentCompany = res.data.agent_company
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me', 'hide');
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
        console.log('this.agent_id', this.agent_id)
        if (this.agent_id) {
            this.getAgentItemDataById(this.agent_id)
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

</style>
