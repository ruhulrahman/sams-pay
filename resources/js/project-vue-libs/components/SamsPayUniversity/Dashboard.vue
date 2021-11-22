<template>
<section class="dashboard">
    <main-layout>

        <div class="row match-height" style="margin-bottom:25px;">
            <!-- Earnings Card -->
            <div class="col-lg-4 col-md-6 col-12">
                <div class="card earnings-card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-7">
                                <h4 class="card-title mb-1">Agents Statistics</h4>
                                <div class="font-small-2">Total Agent</div>
                                <h5 class="mb-1" v-html="cn(info, 'total_agents', 0)"></h5>
                                <p class="card-text text-muted font-small-2">
                                    <span class="font-weight-bolder" v-html="cn(info, 'newly_signed_agents', 0)">7</span><span> agents joined recently</span>
                                </p>
                            </div>
                            <div class="col-5 text-center">
                                <vue-apex-charts id="earnings-chart" type="donut" :options="agent_statistics.options" :series="agent_statistics.series"></vue-apex-charts>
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
										<b-dropdown  variant="link" toggle-class="text-decoration-none" no-caret size="sm">
											<template #button-content>
												<i data-feather="more-vertical" class="font-medium-3 cursor-pointer"></i>
											</template>
											<b-dropdown-item v-for="row in info.g_statistics_periods" href="javascript:void(0);" :key="row.id" :active="row.active">{{ row.label }}</b-dropdown-item>
										</b-dropdown>
                    <!-- <div class="dropdown chart-dropdown">
                        <i data-feather="more-vertical" class="font-medium-3 cursor-pointer" data-toggle="dropdown"></i>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="javascript:void(0);">Last 28 Days</a>
                            <a class="dropdown-item" href="javascript:void(0);">Last Month</a>
                            <a class="dropdown-item" href="javascript:void(0);">Last Year</a>
                        </div>
                    </div> -->
                </div>
                <div class="card-body">
                    <div class="browser-states" v-for="(row, index) in gateway_statistics" :key="index">
                        <div class="media"> 
                            <h6 class="align-self-center mb-0" v-html="row.label"></h6>
                        </div>
                        <div class="d-flex align-items-center mt-1">
                            <div class="font-weight-bold text-body-heading mr-1" v-html="row.series+'%'"></div>
                                <vue-apex-charts width="40" type="radialBar" :options="row.options" :series="[row.series]"></vue-apex-charts>
                        </div>
                    </div>
                    <!-- <div class="browser-states">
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
                    </div> -->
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
                <div class="card-body p-0">
                    <!-- <div id="goal-overview-radial-bar-chart" class="my-2"></div> -->
                    <vue-apex-charts height="245" type="radialBar" :options="auto_verified_statistics.options" :series="auto_verified_statistics.series"></vue-apex-charts>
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
                    <vue-apex-charts height="245" type="radialBar" :options="conversion_statistics.options" :series="conversion_statistics.series"></vue-apex-charts>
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
import { BDropdown, BDropdownItem } from 'bootstrap-vue';

export default{
	name: 'Dashbaord',
	components:{
		MainLayout,
		VueApexCharts,
		BDropdown, BDropdownItem
	},
	data:()=>{
		return {
			info:{
				total_agents:0,
				newly_signed_agents:0,
				g_statistics_periods:[
					{id:'last_30_days', label:'Last 30 Days', active: true},
					{id:'last_month', label:'Last Month', active: false},
					{id:'last_year', label:'Last Year', active: false}
				]
			},
			submission_statistics:{
				agents_submitted: 0,
				agent_due_to_submit: 0,
				students_submitted: 0,
				projected_commission: 0
			},
			agent_statistics:{
				options:{
					toolbar: {
						show: false
					},
					dataLabels: {
					enabled: false
					},
					plotOptions: {
						pie: {
							startAngle: -10,
							donut: {
								labels: {
									show: true,
									name: {
										offsetY: 15
									},
									value: {
										offsetY: -15,
										formatter: function (val, m) {
											
											var total=0;

											m.config.series.forEach(row_val=>{
												total+=row_val;
											});

											if(total){
												return parseInt((val/total)*100)+'%';
											}else{
												return '0%';
											}

										}
									},
									total: {
										show: true,
										offsetY: 15,
										label: 'Active',
										formatter: function(m){

											var total=0;
											var active=0;

											m.config.series.forEach(val=>{
												total+=val;
											});

											active=m.config.series[0];

											if(active){
												return parseInt((active/total)*100)+'%';
											}else{
												return '0%';
											}

										}
									}
								}
							}
						}
					},
					/* responsive: [
						{
							breakpoint: 1325,
							options: {
								chart: {
									height: 100
								}
							}
						},
						{
							breakpoint: 1200,
							options: {
								chart: {
									height: 120
								}
							}
						},
						{
							breakpoint: 1045,
							options: {
								chart: {
									height: 100
								}
							}
						},
						{
							breakpoint: 992,
							options: {
								chart: {
									height: 120
								}
							}
						}
					], */
					legend: { show: false },
					comparedResult: [2, -3, 8],
					labels: ['Active', 'Inactive'],
					stroke: { width: 0 },
					colors: ['#28c76f', '#efd30d'],
					grid: {
						padding: {
							right: -20,
							bottom: -8,
							left: -20
						}
					}
				},
				series: [0, 0]
			},
			gateway_statistics: [],
			auto_verified_statistics:{
				options:{
					chart:{
						sparkline: {
							enabled: true
						},
						dropShadow: {
							enabled: true,
							blur: 3,
							left: 1,
							top: 1,
							opacity: 0.1
						}
					},
					plotOptions: {
							radialBar: {
								offsetY: -10,
								startAngle: -150,
								endAngle: 150,
								hollow: {
										//margin: 15,
										size: "77%"
								},
								track: {
									background: '#ebe9f1',
									strokeWidth: '50%'
								},
								dataLabels: {
									name: {
										show: false
									},
									value: {
										color: '#5e5873',
										fontSize: '2.86rem',
										fontWeight: '600'
									}
								}
							}
					},
					grid: {
						padding: {
							bottom: 30
						}
					},
					stroke: {
							lineCap: "round",
					},
					fill: {
						type: 'gradient',
						gradient: {
							shade: 'dark',
							type: 'horizontal',
							shadeIntensity: 0.5,
							gradientToColors: ['#28c76f'],
							inverseColors: true,
							opacityFrom: 1,
							opacityTo: 1,
							stops: [0, 100]
						}
					},
					labels: ["Auto Verify"],
				},
				series: [55]
			},
			conversion_statistics:{
					
				options:{
					chart:{
						sparkline: {
							enabled: true
						},
						dropShadow: {
							enabled: true,
							blur: 3,
							left: 1,
							top: 1,
							opacity: 0.1
						}
					},
					plotOptions: {
							radialBar: {
								offsetY: -10,
								startAngle: -150,
								endAngle: 150,
								hollow: {
										//margin: 15,
										size: "77%"
								},
								track: {
									background: '#ebe9f1',
									strokeWidth: '50%'
								},
								dataLabels: {
									name: {
										show: false
									},
									value: {
										color: '#5e5873',
										fontSize: '2.86rem',
										fontWeight: '600'
									}
								}
							}
					},
					grid: {
						padding: {
							bottom: 30
						}
					},
					stroke: {
							lineCap: "round",
					},
					fill: {
						type: 'gradient',
						gradient: {
							shade: 'dark',
							type: 'horizontal',
							shadeIntensity: 0.5,
							gradientToColors: ['#28c76f'],
							inverseColors: true,
							opacityFrom: 1,
							opacityTo: 1,
							stops: [0, 100]
						}
					},
					labels: ["Auto Verify"],
				},
				series: [80]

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
		dashboard_gateway_statistics: async function(){

			var ref=this;
			var jq=ref.jq();
			var url=ref.url('api/v1/university/ajax/dashboard_gateway_statistics');

			try{
				var res=await jq.get(url);
				ref.gateway_statistics=res.data.gateway_statistics;
			}catch(error){
				console.log(error);
			}

		}
	},
	created: function(){
		this.setup_urls();
	},
	mounted: function(){
		feather.replace();
		this.dashboard_init_data();
		this.dashboard_gateway_statistics();
	}
}
</script>

<style>
.card-browser-states .browser-states {
  margin-top: 0rem !important;
}
</style>
