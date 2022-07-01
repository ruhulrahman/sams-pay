((typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] = (typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] || []).push([[2],{

/***/ "8d04":
/***/ (function(module, exports, __webpack_require__) {

// extracted by mini-css-extract-plugin

/***/ }),

/***/ "bb11":
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
// ESM COMPAT FLAG
__webpack_require__.r(__webpack_exports__);

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js?{"cacheDirectory":"node_modules/.cache/vue-loader","cacheIdentifier":"a437c44c-vue-loader-template"}!./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Dashboard.vue?vue&type=template&id=03f3d82f&
var render = function () {var _vm=this;var _h=_vm.$createElement;var _c=_vm._self._c||_h;return _c('section',{staticClass:"dashboard"},[_c('main-layout',{staticClass:"content-wrapper"},[(_vm.permission_check('reset_all_data'))?_c('div',{staticClass:"row mb-2 clear-or-reset"},[_c('div',{staticClass:"col text-right"},[(_vm.info.intake_exists)?_c('button',{staticClass:"btn btn-outline-danger mr-1",on:{"click":function($event){return _vm.confirm_clear_all_data()}}},[_c('i',{staticClass:"fa fa-trash",attrs:{"aria-hidden":"true"}}),_vm._v(" Clear All Data ")]):_c('button',{staticClass:"btn btn-outline-warning",on:{"click":function($event){return _vm.confirm_reset_all_data()}}},[_c('i',{staticClass:"fa fa-refresh",attrs:{"aria-hidden":"true"}}),_vm._v(" Restore Dummy Data ")])])]):_vm._e(),_c('div',{staticClass:"row mb-1"},[_c('div',{staticClass:"col-12"},[_c('div',{staticClass:"card"},[_c('div',{staticClass:"card-body"},[_c('div',{staticClass:"row"},[(_vm.intakeItem)?_c('div',{staticClass:"col"},[_c('p',{staticClass:"text-center"},[_vm._v("Showing data for "+_vm._s(_vm.intakeItem.name)+" Intake. You can change Intake from the settings icon.")])]):_vm._e()])])])])]),_c('div',{staticClass:"row match-height wait_me",staticStyle:{"margin-bottom":"25px"}},[_c('div',{staticClass:"col-lg-4 col-md-6 col-12"},[_c('div',{staticClass:"card earnings-card"},[_c('div',{staticClass:"card-body"},[_c('div',{staticClass:"row"},[_c('div',{staticClass:"col-7"},[_c('h4',{staticClass:"card-title mb-1"},[_vm._v("Agents Statistics")]),_c('div',{staticClass:"font-small-2"},[_vm._v("Total Agent")]),_c('h5',{staticClass:"mb-1",domProps:{"innerHTML":_vm._s(_vm.cn(_vm.info, 'total_agents', 0))}}),_c('p',{staticClass:"card-text text-muted font-small-2"},[_c('span',{staticClass:"font-weight-bolder",domProps:{"innerHTML":_vm._s(_vm.cn(_vm.info, 'newly_signed_agents', 0))}},[_vm._v("7")]),_c('span',[_vm._v(" agents joined recently")])])]),_c('div',{staticClass:"col-5 text-center"},[_c('vue-apex-charts',{attrs:{"id":"earnings-chart","type":"donut","options":_vm.agent_statistics.options,"series":_vm.agent_statistics.series}})],1)])])])]),_c('div',{staticClass:"col-xl-8 col-md-6 col-12"},[_c('div',{staticClass:"card card-statistics"},[(_vm.flag.show_filter)?_c('div',{staticClass:"row mt-2"},[_c('div',{staticClass:"col-sm-12 mx-auto"},[_c('div',{staticClass:"row text-center"},[_c('label',{staticClass:"col-sm-3 col-form-label",attrs:{"for":"intake_id"}},[_vm._v("Default Intake")]),_c('div',{staticClass:"col-sm-6"},[_c('treeselect',{attrs:{"options":_vm.treeselectIntakeList,"id":"intake_id","placeholder":"Select intake","autocomplete":"off"},model:{value:(_vm.search.intake_id),callback:function ($$v) {_vm.$set(_vm.search, "intake_id", $$v)},expression:"search.intake_id"}})],1),_c('button',{staticClass:"btn btn-primary btn-sm waves-effect waves-float waves-light",on:{"click":function($event){return _vm.setDefaultUniIntake()}}},[_vm._v("Set Default")])])])]):_vm._e(),_c('div',{staticClass:"card-header"},[(_vm.intakeItem)?_c('h4',{staticClass:"card-title",domProps:{"innerHTML":_vm._s(_vm.intakeItem.name)}}):_vm._e(),_c('button',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Set Default Intake'),expression:"'Set Default Intake'"}],staticClass:"btn btn-primary btn-sm waves-effect waves-float waves-light",attrs:{"type":"button"},on:{"click":function($event){return _vm.toggle_filter()}}},[_c('i',{staticClass:"fa fa-cog"})])]),_c('div',{staticClass:"card-body statistics-body"},[_c('div',{staticClass:"row"},[_c('div',{staticClass:"col-xl-3 col-sm-6 col-12 mb-2 mb-xl-0"},[_c('div',{staticClass:"media"},[_c('div',{staticClass:"avatar bg-light-primary mr-2"},[_c('div',{staticClass:"avatar-content"},[_c('i',{staticClass:"avatar-icon",attrs:{"data-feather":"inbox"}})])]),_c('div',{staticClass:"media-body my-auto"},[_c('h4',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.submission_statistics.agents_submitted)}}),_c('p',{staticClass:"card-text font-small-3 mb-0"},[_vm._v("Agents Submitted")])])])]),_c('div',{staticClass:"col-xl-3 col-sm-6 col-12 mb-2 mb-xl-0"},[_c('div',{staticClass:"media"},[_c('div',{staticClass:"avatar bg-light-primary mr-2"},[_c('div',{staticClass:"avatar-content"},[_c('i',{staticClass:"avatar-icon",attrs:{"data-feather":"inbox"}})])]),_c('div',{staticClass:"media-body my-auto"},[_c('h4',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.submission_statistics.agents_no_issue)}}),_c('p',{staticClass:"card-text font-small-3 mb-0"},[_vm._v("No Issue Agents")])])])]),_c('div',{staticClass:"col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0"},[_c('div',{staticClass:"media"},[_c('div',{staticClass:"avatar bg-light-danger mr-2"},[_c('div',{staticClass:"avatar-content"},[_c('i',{staticClass:"avatar-icon",attrs:{"data-feather":"users"}})])]),_c('div',{staticClass:"media-body my-auto"},[_c('h4',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.submission_statistics.students_submitted)}}),_c('p',{staticClass:"card-text font-small-3 mb-0"},[_vm._v("Students Submitted")])])])]),_c('div',{staticClass:"col-xl-3 col-sm-6 col-12"},[_c('div',{staticClass:"media"},[_c('div',{staticClass:"avatar bg-light-success mr-2"},[_c('div',{staticClass:"avatar-content"},[_c('i',{staticClass:"avatar-icon",attrs:{"data-feather":"thermometer"}})])]),_c('div',{staticClass:"media-body my-auto"},[_c('h4',{staticClass:"font-weight-bolder mb-0"},[_vm._v("£ "+_vm._s(_vm.integer(_vm.autoVerifyData.projected_commission)))]),_c('p',{staticClass:"card-text font-small-3 mb-0"},[_vm._v("Projected Commission")])])])])])])])])]),_c('div',{staticClass:"row match-height wait_me",staticStyle:{"margin-bottom":"25px"}},[_c('div',{staticClass:"col-xl-12 col-md-12 col-12"},[_c('div',{staticClass:"card card-statistics"},[_c('div',{staticClass:"card-body statistics-body"},[_c('div',{staticClass:"row"},[_c('div',{staticClass:"col-12"},[_c('h4',{staticClass:"card-title p-0"},[_vm._v("Students' Statistics "),_c('br'),(_vm.intakeItem)?_c('span',{staticClass:"font-small-2",domProps:{"innerHTML":_vm._s(_vm.intakeItem.name)}}):_vm._e()])])]),_c('div',{staticClass:"row"},[_c('div',{staticClass:"col-xl-2 col-sm-6 col-12 mb-2 mb-xl-0"},[_c('div',{staticClass:"media"},[_c('div',{staticClass:"avatar bg-light-secodary mr-2"},[_c('div',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Working on International Office'),expression:"'Working on International Office'"}],staticClass:"avatar-content"},[_c('b',{staticClass:"text-dark font-size-15"},[_vm._v("IO")])])]),_c('div',{staticClass:"media-body my-auto"},[_c('h4',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.integer(_vm.agentStudentList.total_io_students))}})])])]),_c('div',{staticClass:"col-xl-2 col-sm-6 col-12 mb-2 mb-xl-0"},[_c('div',{staticClass:"media"},[_c('div',{staticClass:"avatar bg-light-warning mr-2"},[_c('div',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Working on Finance Office'),expression:"'Working on Finance Office'"}],staticClass:"avatar-content"},[_c('b',{staticClass:"font-size-15"},[_vm._v("FO")])])]),_c('div',{staticClass:"media-body my-auto"},[_c('h4',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.integer(_vm.agentStudentList.total_fo_students))}})])])]),_c('div',{staticClass:"col-xl-2 col-sm-6 col-12  mb-2 mb-xl-0"},[_c('div',{staticClass:"media"},[_c('div',{staticClass:"avatar bg-light-success mr-2"},[_c('div',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Preparing Confirmed List'),expression:"'Preparing Confirmed List'"}],staticClass:"avatar-content"},[_c('b',{staticClass:"font-size-15"},[_vm._v("CL")])])]),_c('div',{staticClass:"media-body my-auto"},[_c('h4',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.integer(_vm.agentStudentList.total_cl_students))}})])])]),_c('div',{staticClass:"col-xl-2 col-sm-6 col-12  mb-2 mb-xl-0"},[_c('div',{staticClass:"media"},[_c('div',{staticClass:"avatar bg-light-success mr-2"},[_c('div',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Waiting for Invoice'),expression:"'Waiting for Invoice'"}],staticClass:"avatar-content"},[_c('b',{staticClass:"font-size-15"},[_vm._v("WI")])])]),_c('div',{staticClass:"media-body my-auto"},[_c('h4',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.integer(_vm.agentStudentList.total_in_students))}})])])]),_c('div',{staticClass:"col-xl-2 col-sm-6 col-12  mb-2 mb-xl-0"},[_c('div',{staticClass:"media"},[_c('div',{staticClass:"avatar bg-light-danger mr-2"},[_c('div',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Invoice Received'),expression:"'Invoice Received'"}],staticClass:"avatar-content"},[_c('b',{staticClass:"font-size-15"},[_vm._v("IR")])])]),_c('div',{staticClass:"media-body my-auto"},[_c('h4',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.integer(_vm.agentStudentList.total_ir_students))}})])])]),_c('div',{staticClass:"col-xl-2 col-sm-6 col-12 mb-2 mb-xl-0"},[_c('div',{staticClass:"media"},[_c('div',{staticClass:"avatar bg-light-blue mr-2"},[_c('div',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Invoice Paid'),expression:"'Invoice Paid'"}],staticClass:"avatar-content"},[_c('b',{staticClass:"font-size-15"},[_vm._v("IP")])])]),_c('div',{staticClass:"media-body my-auto"},[_c('h4',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.integer(_vm.agentStudentList.total_ip_students))}})])])])])])])])]),_c('div',{staticClass:"row match-height wait_me"},[_c('div',{staticClass:"col-lg-4 col-md-6 col-12"},[_c('div',{staticClass:"card card-browser-states"},[_c('div',{staticClass:"card-header"},[_c('div',[_c('h4',{staticClass:"card-title"},[_vm._v("Gateway Statistics")]),(_vm.intakeItem)?_c('p',{staticClass:"card-text font-small-2 font-weight-bold",domProps:{"innerHTML":_vm._s(_vm.intakeItem.name)}}):_vm._e()])]),_c('div',{staticClass:"card-body"},_vm._l((_vm.gateway_statistics),function(row,index){return _c('div',{key:index,staticClass:"browser-states"},[_c('div',{staticClass:"media"},[_c('h6',{staticClass:"align-self-center mb-0",domProps:{"innerHTML":_vm._s(row.label)}})]),_c('div',{staticClass:"d-flex align-items-center mt-1"},[_c('div',{staticClass:"font-weight-bold text-body-heading mr-1",domProps:{"innerHTML":_vm._s(row.series+'%')}}),_c('vue-apex-charts',{attrs:{"width":"40","type":"radialBar","options":row.options,"series":[row.series]}})],1)])}),0)])]),_c('div',{staticClass:"col-lg-4 col-md-6 col-12"},[_c('div',{staticClass:"card"},[_c('div',{staticClass:"card-header d-flex justify-content-between align-items-center"},[_c('div',[_c('h4',{staticClass:"card-title"},[_vm._v("Auto Verify")]),(_vm.intakeItem)?_c('p',{staticClass:"card-text font-small-2 font-weight-bold",domProps:{"innerHTML":_vm._s(_vm.intakeItem.name)}}):_vm._e()]),_c('i',{staticClass:"font-medium-3 text-muted cursor-pointer",attrs:{"data-feather":"help-circle"}})]),_c('div',{staticClass:"card-body p-0"},[_c('vue-apex-charts',{attrs:{"height":"245","type":"radialBar","options":_vm.auto_verified_statistics.options,"series":_vm.auto_verified_statistics.series}}),_c('div',{staticClass:"row border-top text-center mx-0"},[_c('div',{staticClass:"col-6 border-right py-1"},[_c('p',{staticClass:"card-text text-muted mb-0"},[_vm._v("Total Submitted")]),_c('h3',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.autoVerifyData.total_submitted_count)}},[_vm._v("16,339")])]),_c('div',{staticClass:"col-6 py-1"},[_c('p',{staticClass:"card-text text-muted mb-0"},[_vm._v("Auto Verified")]),_c('h3',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.autoVerifyData.total_verify_count)}},[_vm._v("13,561")])])])],1)])]),_c('div',{staticClass:"col-lg-4 col-md-6 col-12"},[_c('div',{staticClass:"card"},[_c('div',{staticClass:"card-header d-flex justify-content-between align-items-center"},[_c('div',[_c('h4',{staticClass:"card-title"},[_vm._v("Conversion")]),(_vm.intakeItem)?_c('p',{staticClass:"card-text font-small-2 font-weight-bold",domProps:{"innerHTML":_vm._s(_vm.intakeItem.name)}}):_vm._e()]),_c('i',{staticClass:"font-medium-3 text-muted cursor-pointer",attrs:{"data-feather":"help-circle"}})]),_c('div',{staticClass:"card-body p-0"},[_c('vue-apex-charts',{attrs:{"height":"245","type":"radialBar","options":_vm.conversion_statistics.options,"series":_vm.conversion_statistics.series}}),_c('div',{staticClass:"row border-top text-center mx-0"},[_c('div',{staticClass:"col-6 border-right py-1"},[_c('p',{staticClass:"card-text text-muted mb-0"},[_vm._v("Total Submitted")]),_c('h3',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.autoVerifyData.total_submitted_count)}},[_vm._v("16,339")])]),_c('div',{staticClass:"col-6 py-1"},[_c('p',{staticClass:"card-text text-muted mb-0"},[_vm._v("Approved")]),_c('h3',{staticClass:"font-weight-bolder mb-0",domProps:{"innerHTML":_vm._s(_vm.conversionData.total_approved_count)}},[_vm._v("13,561")])])])],1)])])])])],1)}
var staticRenderFns = []


// CONCATENATED MODULE: ./components/SamsPayUclan/Dashboard.vue?vue&type=template&id=03f3d82f&

// EXTERNAL MODULE: ./components/SamsPayUclan/MainLayout.vue + 9 modules
var MainLayout = __webpack_require__("a467");

// EXTERNAL MODULE: ./node_modules/feather-icons/dist/feather.js
var feather = __webpack_require__("77c6");
var feather_default = /*#__PURE__*/__webpack_require__.n(feather);

// EXTERNAL MODULE: ./node_modules/vue-apexcharts/dist/vue-apexcharts.js
var vue_apexcharts = __webpack_require__("1321");
var vue_apexcharts_default = /*#__PURE__*/__webpack_require__.n(vue_apexcharts);

// EXTERNAL MODULE: ./node_modules/@riophae/vue-treeselect/dist/vue-treeselect.cjs.js
var vue_treeselect_cjs = __webpack_require__("ca17");
var vue_treeselect_cjs_default = /*#__PURE__*/__webpack_require__.n(vue_treeselect_cjs);

// EXTERNAL MODULE: ./node_modules/sweetalert2/dist/sweetalert2.all.js
var sweetalert2_all = __webpack_require__("3d20");
var sweetalert2_all_default = /*#__PURE__*/__webpack_require__.n(sweetalert2_all);

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Dashboard.vue?vue&type=script&lang=js&
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//





// import { BDropdown, BDropdownItem } from 'bootstrap-vue';



/* harmony default export */ var Dashboardvue_type_script_lang_js_ = ({
	name: 'Dashbaord',
    metaInfo: {
        titleTemplate: 'UCLan | Dashbaord'
    },
	components:{
		MainLayout: MainLayout["a" /* default */],
		VueApexCharts: vue_apexcharts_default.a,
		// BDropdown, BDropdownItem,
		Treeselect: vue_treeselect_cjs_default.a
	},
	data:()=>{
		return {
      windowWidth: window.innerHeight,
			treeselectIntakeList: [],
			flag: {
				show_filter: false
			},
			search: {
				intake_id: null,
			},
			intakeItem: {},
			autoVerifyData: {},
			conversionData: {},
			info:{
				intake_exists: true,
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
				agents_no_issue: 0,
				agent_due_to_submit: 0,
				students_submitted: 0,
				projected_commission: 0
			},
			agentStudentList:{},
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
	watch: {
		// 'search.intake_id': function(intake_id) {
		// 	this.getDataByIntake(intake_id)
		// }
	},
	methods:{
        toggle_filter : function(){
            this.flag.show_filter=!this.flag.show_filter;
        },
		getDataByIntake: async function(intake_id) {
			// const ObjectIntake = this.intakeList.find(item => item.id == intake_id)
			let ObjectIntake
			if (this.intakeList && this.intakeList.length) {
				ObjectIntake = this.intakeList.find(item => item.id == intake_id)
			}
			this.intakeItem = ObjectIntake ? ObjectIntake : {}
			this.dashboard_init_data(intake_id)
			this.dashboard_gateway_statistics(intake_id)
			this.getAutoVerifyStudentData(intake_id)
		},
		dashboard_init_data: async function(intake_id){

			var ref=this;
			var jq=ref.jq();
			var url=ref.url('api/v1/uclan/ajax/dashboard_init_data');

			try{
				const params = { intake_id: intake_id}
				var res=await jq.get(url, params);
				ref.info.total_agents=res.data.total_agents;
				ref.info.newly_signed_agents=res.data.newly_signed_agents;
				ref.agent_statistics.series=res.data.agent_statistics_series;
				ref.submission_statistics=res.data.submission_statistics;
				ref.agentStudentList=res.data.agentStudentList;

				ref.info.intake_exists=res.data.intake_exists;

			}catch(error){
				console.log(error);
			}

		},
		dashboard_gateway_statistics: async function(intake_id){

			var ref=this;
			var jq=ref.jq();
			var url=ref.url('api/v1/university/ajax/dashboard_gateway_statistics');

			try{
				const params = { intake_id: intake_id}
				var res=await jq.get(url, params);
				ref.gateway_statistics=res.data.gateway_statistics
				// console.log('ref.gateway_statistics', ref.gateway_statistics)
			}catch(error){
				console.log(error);
			}

		},
		getIntakeList: async function(){

				var ref=this;
				var jq=ref.jq();
				try {
						var res = await jq.get(ref.url('api/v1/university/ajax/get_intake_list'));
		if (res.data.list) {
			this.intakeList = res.data.list
			this.treeselectIntakeList = res.data.list.map(item => {
				return {
					id: item.id,
					label: item.name
				}
			})
			if (this.treeselectIntakeList && this.treeselectIntakeList.length) {
				this.search.intake_id = this.treeselectIntakeList[0].id
			}
		}

				} catch (err) {
						ref.alert(ref.err_msg(err), 'error');
				}
		},
		getAutoVerifyStudentData: async function(intake_id){

				var ref=this;
				var jq=ref.jq();
				try {
		ref.wait_me(".wait_me");
		const params = { intake_id: intake_id}
						var res = await jq.get(ref.url('api/v1/university/ajax/get_auto_verify_student_data_by_intake'), params);
		this.autoVerifyData = res.data.auto_verify_data
		this.auto_verified_statistics.series = [res.data.auto_verify_data.total_verify_percentage]
		this.conversionData = res.data.conversion_data
		this.conversion_statistics.series = [res.data.conversion_data.total_approved_percentage]
		// console.log('Res', res)
				} catch (err) {
						ref.alert(ref.err_msg(err), 'error');
				} finally {
		ref.wait_me(".wait_me", "hide");
	}
		},
		getDefaultIntake: async function(){

				var ref=this;
				var jq=ref.jq();
				try {
		ref.wait_me(".wait_me");
						var res = await jq.get(ref.url('api/v1/university/ajax/get_default_intake_by_auth_user'));
		if (res.data.intake) {
			this.search.intake_id = res.data.intake.intake_id
		}
		this.getDataByIntake(this.search.intake_id)
				} catch (err) {
						ref.alert(ref.err_msg(err), 'error');
				} finally {
		ref.wait_me(".wait_me", "hide");
	}
		},
		setDefaultUniIntake: async function(){

				var ref=this;
				var jq=ref.jq();
				try {
		ref.wait_me(".wait_me");
						var res = await jq.post(ref.url('api/v1/university/ajax/set_defualt_uni_intake_for_user'), this.search);
		this.getDefaultIntake()
		this.toggle_filter()
		ref.alert(res.msg)
				} catch (err) {
						ref.alert(ref.err_msg(err), 'error');
				} finally {
		ref.wait_me(".wait_me", "hide");
	}
		},
		confirm_clear_all_data: function(){

			var ref=this;

			const customSwal = sweetalert2_all_default.a.mixin({
				customClass: {
					confirmButton: 'btn btn-outline-danger mr-1',
					cancelButton: 'btn btn-outline-secondary'
				},
				buttonsStyling: false
			});

			customSwal.fire({
				title: 'Are you sure?',
				text: "All data will be removed and this action can't be undo.",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Yes, Clear Data',
				reverseButtons: true
			}).then((result)=>{
				if (result.isConfirmed){

					customSwal.fire({
						title: 'Password',
						text: 'Insert login password',
						input: 'password',
						inputPlaceholder: 'Password',
						inputAttributes: {
							autocapitalize: 'off'
						},
						showCancelButton: true,
						confirmButtonText: 'Confirm',
						reverseButtons: true,
						showLoaderOnConfirm: true,
						preConfirm: (password) => {

							if(!password){
								sweetalert2_all_default.a.showValidationMessage(
									"Please insert valid password"
								)
							}

						},
						allowOutsideClick: () => !sweetalert2_all_default.a.isLoading()
					}).then((result)=>{
						if(result.isConfirmed){

							(async function(){

								let jq=ref.jq();
								let url=ref.url('api/v1/uclan/ajax/clear_all_gateway_data');

								ref.wait_me('.content-wrapper');

								try{

									var res=await jq.post(url, {
										password: result.value
									});

									ref.alert(res.msg);

									await ref.getIntakeList();
									await ref.getDefaultIntake();
									
								}catch(err){
									ref.alert(ref.err_msg(err), 'error');
								}finally{
									ref.wait_me('.content-wrapper', 'hide');
								}

							})();

						}
					});

				}
			});
			
		},
		confirm_reset_all_data: function(){

			var ref=this;

			const customSwal = sweetalert2_all_default.a.mixin({
				customClass: {
					confirmButton: 'btn btn-outline-danger mr-1',
					cancelButton: 'btn btn-outline-secondary'
				},
				buttonsStyling: false
			});

			customSwal.fire({
				title: 'Are you sure?',
				text: "All data will be reset to default and this action can't be undo.",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Yes, Restore Data',
				reverseButtons: true
			}).then((result)=>{
				if (result.isConfirmed){

					customSwal.fire({
						title: 'Password',
						text: 'Insert login password',
						input: 'password',
						inputPlaceholder: 'Password',
						inputAttributes: {
							autocapitalize: 'off'
						},
						showCancelButton: true,
						confirmButtonText: 'Confirm',
						reverseButtons: true,
						showLoaderOnConfirm: true,
						preConfirm: (password) => {

							if(!password){
								sweetalert2_all_default.a.showValidationMessage(
									"Please insert valid password"
								)
							}

						},
						allowOutsideClick: () => !sweetalert2_all_default.a.isLoading()
					}).then((result)=>{
						if(result.isConfirmed){

							(async function(){

								let jq=ref.jq();
								let url=ref.url('api/v1/uclan/ajax/reset_all_gateway_data');

								ref.wait_me('.content-wrapper');

								try{

									var res=await jq.post(url, {
										password: result.value
									});

									ref.alert(res.msg);

									await ref.getIntakeList();
									await ref.getDefaultIntake();
									
								}catch(err){
									ref.alert(ref.err_msg(err), 'error');
								}finally{
									ref.wait_me('.content-wrapper', 'hide');
								}

							})();

						}
					});

				}
			});
			
		}
	},
	created: function(){
		this.setup_urls();
	},
	mounted: function(){
		feather_default.a.replace();
		// this.dashboard_init_data();
		// this.dashboard_gateway_statistics();
		this.getIntakeList()
		this.getDefaultIntake()
	}
});

// CONCATENATED MODULE: ./components/SamsPayUclan/Dashboard.vue?vue&type=script&lang=js&
 /* harmony default export */ var SamsPayUclan_Dashboardvue_type_script_lang_js_ = (Dashboardvue_type_script_lang_js_); 
// EXTERNAL MODULE: ./components/SamsPayUclan/Dashboard.vue?vue&type=style&index=0&lang=css&
var Dashboardvue_type_style_index_0_lang_css_ = __webpack_require__("f629d");

// EXTERNAL MODULE: ./node_modules/vue-loader/lib/runtime/componentNormalizer.js
var componentNormalizer = __webpack_require__("2877");

// CONCATENATED MODULE: ./components/SamsPayUclan/Dashboard.vue






/* normalize component */

var component = Object(componentNormalizer["a" /* default */])(
  SamsPayUclan_Dashboardvue_type_script_lang_js_,
  render,
  staticRenderFns,
  false,
  null,
  null,
  null
  
)

/* harmony default export */ var Dashboard = __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "f629d":
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
/* harmony import */ var _node_modules_mini_css_extract_plugin_dist_loader_js_ref_6_oneOf_1_0_node_modules_css_loader_dist_cjs_js_ref_6_oneOf_1_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_oneOf_1_2_node_modules_cache_loader_dist_cjs_js_ref_0_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("8d04");
/* harmony import */ var _node_modules_mini_css_extract_plugin_dist_loader_js_ref_6_oneOf_1_0_node_modules_css_loader_dist_cjs_js_ref_6_oneOf_1_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_oneOf_1_2_node_modules_cache_loader_dist_cjs_js_ref_0_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_mini_css_extract_plugin_dist_loader_js_ref_6_oneOf_1_0_node_modules_css_loader_dist_cjs_js_ref_6_oneOf_1_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_oneOf_1_2_node_modules_cache_loader_dist_cjs_js_ref_0_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* unused harmony reexport * */


/***/ })

}]);
//# sourceMappingURL=wc.common.2.js.map