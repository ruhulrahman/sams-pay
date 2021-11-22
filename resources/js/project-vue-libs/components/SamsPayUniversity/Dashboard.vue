<template>
<section class="dashboard">
    <main-layout>

        <div class="row match-height" style="margin-bottom:25px;">
            <!-- Earnings Card -->
            <div class="col-lg-4 col-md-6 col-12">
                <div class="card earnings-card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-5">
                                <h4 class="card-title mb-1">Agents Statistics</h4>
                                <div class="font-small-2">Total Agent</div>
                                <h5 class="mb-1" v-html="cn(info, 'total_agents', 0)"></h5>
                                <p class="card-text text-muted font-small-2">
                                    <span class="font-weight-bolder" v-html="cn(info, 'newly_signed_agents', 0)">7</span><span> agents joined recently</span>
                                </p>
                            </div>
                            <div class="col-7">
                                <vue-apex-charts id="earnings-chart" width="250" type="donut" :options="agent_statistics.options" :series="agent_statistics.series"></vue-apex-charts>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/ Earnings Card -->
                <!-- Statistics Card -->
            <div class="col-xl-8 col-md-6 col-12">
                <div class="card card-statistics">
                    <div class="card-header">
                        <!-- <h4 class="card-title">September 2021</h4>
                        <div class="d-flex align-items-center">
                            <p class="card-text font-small-2 mr-25 mb-0">10 Oct 2021 - 20 Oct 2021</p>
                        </div> -->
                    </div>
                    <div class="card-body statistics-body">
                        <div class="row">
                            <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-xl-0">
                                <div class="media">
                                    <div class="avatar bg-light-primary mr-2">
                                        <div class="avatar-content">
                                            <i data-feather="inbox" class="avatar-icon"></i>
                                        </div>
                                    </div>
                                    <div class="media-body my-auto">
                                        <h4 class="font-weight-bolder mb-0" v-html="submission_statistics.agents_submitted"></h4>
                                        <p class="card-text font-small-3 mb-0">Total Agents Submitted</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-xl-0">
                                <div class="media">
                                    <div class="avatar bg-light-info mr-2">
                                        <div class="avatar-content">
                                            <i data-feather="clock" class="avatar-icon"></i>
                                        </div>
                                    </div>
                                    <div class="media-body my-auto">
                                        <h4 class="font-weight-bolder mb-0" v-html="submission_statistics.agent_due_to_submit"></h4>
                                        <p class="card-text font-small-3 mb-0">Agents Due to Submit</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
                                <div class="media">
                                    <div class="avatar bg-light-danger mr-2">
                                        <div class="avatar-content">
                                            <i data-feather="users" class="avatar-icon"></i>
                                        </div>
                                    </div>
                                    <div class="media-body my-auto">
                                        <h4 class="font-weight-bolder mb-0" v-html="submission_statistics.students_submitted"></h4>
                                        <p class="card-text font-small-3 mb-0">Total Students Submitted</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6 col-12">
                                <div class="media">
                                    <div class="avatar bg-light-success mr-2">
                                        <div class="avatar-content">
                                            <i data-feather="thermometer" class="avatar-icon"></i>
                                        </div>
                                    </div>
                                    <div class="media-body my-auto">
                                        <h4 class="font-weight-bolder mb-0">${{ submission_statistics.projected_commission }}</h4>
                                        <p class="card-text font-small-3 mb-0">Projected Commission</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/ Statistics Card -->
        </div>

        <div class="row match-height">
        <!-- Gateway Statistics -->
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card card-browser-states">
                <div class="card-header">
                    <div>
                        <h4 class="card-title">Gateway Statistics</h4>
                        <p class="card-text font-small-2">September 2021</p>
                    </div>
                    <div class="dropdown chart-dropdown">
                        <i data-feather="more-vertical" class="font-medium-3 cursor-pointer" data-toggle="dropdown"></i>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="javascript:void(0);">Last 28 Days</a>
                            <a class="dropdown-item" href="javascript:void(0);">Last Month</a>
                            <a class="dropdown-item" href="javascript:void(0);">Last Year</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="browser-states">
                        <div class="media"> 
                            <h6 class="align-self-center mb-0">Completed</h6>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="font-weight-bold text-body-heading mr-1">54.4%</div>
                                <vue-apex-charts width="40" type="radialBar" :options="gateway_statistics.options" :series="gateway_statistics.series"></vue-apex-charts>
                        </div>
                    </div>
                    <div class="browser-states">
                        <div class="media"> 
                            <h6 class="align-self-center mb-0">Dispute</h6>
                        </div>
                        <div class="d-flex align-items-center mt-1">
                            <div class="font-weight-bold text-body-heading mr-1">6.1%</div>
                            <vue-apex-charts width="40" type="radialBar" :options="gateway_statistics.options" :series="gateway_statistics.series"></vue-apex-charts>
                        </div>
                    </div>
                    <div class="browser-states">
                        <div class="media"> 
                            <h6 class="align-self-center mb-0">On Hold</h6>
                        </div>
                        <div class="d-flex align-items-center mt-1">
                            <div class="font-weight-bold text-body-heading mr-1">14.6%</div>
                            <vue-apex-charts width="40" type="radialBar" :options="gateway_statistics.options" :series="gateway_statistics.series"></vue-apex-charts>
                        </div>
                    </div>
                    <div class="browser-states">
                        <div class="media"> 
                            <h6 class="align-self-center mb-0">Declined</h6>
                        </div>
                        <div class="d-flex align-items-center mt-1">
                            <div class="font-weight-bold text-body-heading mr-1">4.2%</div>
                            <vue-apex-charts width="40" type="radialBar" :options="gateway_statistics.options" :series="gateway_statistics.series"></vue-apex-charts>
                        </div>
                    </div>
                    <div class="browser-states">
                        <div class="media"> 
                            <h6 class="align-self-center mb-0">Approved</h6>
                        </div>
                        <div class="d-flex align-items-center mt-1">
                            <div class="font-weight-bold text-body-heading mr-1">8%</div>
                            <vue-apex-charts width="40" type="radialBar" :options="gateway_statistics.options" :series="gateway_statistics.series"></vue-apex-charts>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/ Gateway Statistics -->
            <!-- Auto Verify -->
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Auto Verify</h4>
                    <i data-feather="help-circle" class="font-medium-3 text-muted cursor-pointer"></i>
                </div>
                <div class="card-body p-0 text-center">
                    <!-- <div id="goal-overview-radial-bar-chart" class="my-2"></div> -->
                    <vue-apex-charts type="radialBar" :options="auto_verified_statistics.options" :series="auto_verified_statistics.series"></vue-apex-charts>
                    <div class="row border-top text-center mx-0">
                        <div class="col-6 border-right py-1">
                            <p class="card-text text-muted mb-0">Total Submitted</p>
                            <h3 class="font-weight-bolder mb-0">16,339</h3>
                        </div>
                        <div class="col-6 py-1">
                            <p class="card-text text-muted mb-0">Auto Verified</p>
                            <h3 class="font-weight-bolder mb-0">13,561</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/ Auto Verify -->
        <!-- Conversion -->
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Conversion</h4>
                    <i data-feather="help-circle" class="font-medium-3 text-muted cursor-pointer"></i>
                </div>
                <div class="card-body p-0">
                    <vue-apex-charts type="radialBar" :options="conversion_statistics.options" :series="conversion_statistics.series"></vue-apex-charts>
                    <div class="row border-top text-center mx-0">
                        <div class="col-6 border-right py-1">
                            <p class="card-text text-muted mb-0">Total Submitted</p>
                            <h3 class="font-weight-bolder mb-0">16,339</h3>
                        </div>
                        <div class="col-6 py-1">
                            <p class="card-text text-muted mb-0">Approved</p>
                            <h3 class="font-weight-bolder mb-0">13,561</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/ Auto Verify -->
        </div>
				
    </main-layout>
</section>
</template>

<script>

import MainLayout from './MainLayout.vue';
import feather from 'feather-icons';
import VueApexCharts from 'vue-apexcharts';

export default{
	name: 'Dashbaord',
	components:{
		MainLayout,
		VueApexCharts
	},
	data:()=>{
		return {
			info:{
				total_agents:0,
				newly_signed_agents:0
			},
			submission_statistics:{
				agents_submitted: 0,
				agent_due_to_submit: 0,
				students_submitted: 0,
				projected_commission: 0
			},
			agent_statistics:{
					options: {
						plotOptions: {},
						legend: {
								show: false
						},
						show: true,
						labels: ['Active', 'New', 'Terminated', 'Suspended'],
						colors: ['#28c76f', '#00cfe8', '#95e5b1', '#ffc107']
					},
					series: []
			},
			auto_verified_statistics:{
				options:{
					plotOptions: {
							radialBar: {
								hollow: {
										margin: 15,
										size: "80%"
								},							
								dataLabels: {
										showOn: "always",
										name: {
										offsetY: -10,
										show: true,
										color: "#888",
										fontSize: "13px"
										},
										value: {
										color: "#111",
										fontSize: "30px",
										show: true
										}
								}
							}
					},
					labels: ["Auto Verify"],
					stroke: {
							lineCap: "round",
					},
				},
				series: [55]

			},
			conversion_statistics:{
					
				options:{
					plotOptions: {
							radialBar: {
								hollow: {
										margin: 15,
										size: "80%"
								},							
								dataLabels: {
										showOn: "always",
										name: {
										offsetY: -10,
										show: true,
										color: "#888",
										fontSize: "13px"
										},
										value: {
										color: "#111",
										fontSize: "30px",
										show: true
										}
								}
							}
					},
					labels: ["Conversion"],
					stroke: {
							lineCap: "round",
					},
				},
				series: [45]

			},
			gateway_statistics:{
					options: {
						grid: {
							show: false,
							padding: {
								left: -15,
								right: -15,
								top: -12,
								bottom: -15
							}
						},
						plotOptions: {
							radialBar: {
								hollow: {
									size: '22%'
								},
								track: {
									background: '#EBEBEB'
								},
								dataLabels: {
									showOn: 'always',
									name: {
										show: false
									},
									value: {
										show: false
									}
								}
							}
						},
						legend: {
								show: false
						},
						dataLabels: {
								enabled: false
						},
						//labels: ['Active', 'New', 'Terminated', 'Suspended'],
						colors: ['#00cfe8', '#EEEEEE'],
						stroke: {
							lineCap: 'round'
						},
						tooltip:{
							enabled: false
						}
					},
					series: [50]
			}
		};
	},
	methods:{
		dashboard_init_data: async function(){

			var ref=this;
			var jq=ref.jq();
			var url=ref.url('api/v1/university/ajax/dashboard_init_data');

			try{
				var res=await jq.get(url);
				ref.info.total_agents=res.data.total_agents;
				ref.info.newly_signed_agents=res.data.newly_signed_agents;
				ref.agent_statistics.series=res.data.agent_statistics_series;
				ref.submission_statistics=res.data.submission_statistics;
			}catch(error){
				console.log(error);
			}

		},
		gateway_statistics: function(){
			//var chart_config=this.clone(this.gateway_statistics);
			
		}
	},
	created: function(){
		this.setup_urls();
	},
	mounted: function(){
		feather.replace();
		this.dashboard_init_data();
	}
}
</script>

<style>
.card-browser-states .browser-states {
  margin-top: 0rem !important;
}
</style>
