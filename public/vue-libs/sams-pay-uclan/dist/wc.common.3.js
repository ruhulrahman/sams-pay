((typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] = (typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] || []).push([[3],{

/***/ "01f9":
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
/* harmony import */ var _node_modules_mini_css_extract_plugin_dist_loader_js_ref_6_oneOf_1_0_node_modules_css_loader_dist_cjs_js_ref_6_oneOf_1_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_oneOf_1_2_node_modules_cache_loader_dist_cjs_js_ref_0_0_node_modules_vue_loader_lib_index_js_vue_loader_options_AdvancedSearchStudentList_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("e3a2");
/* harmony import */ var _node_modules_mini_css_extract_plugin_dist_loader_js_ref_6_oneOf_1_0_node_modules_css_loader_dist_cjs_js_ref_6_oneOf_1_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_oneOf_1_2_node_modules_cache_loader_dist_cjs_js_ref_0_0_node_modules_vue_loader_lib_index_js_vue_loader_options_AdvancedSearchStudentList_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_mini_css_extract_plugin_dist_loader_js_ref_6_oneOf_1_0_node_modules_css_loader_dist_cjs_js_ref_6_oneOf_1_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_oneOf_1_2_node_modules_cache_loader_dist_cjs_js_ref_0_0_node_modules_vue_loader_lib_index_js_vue_loader_options_AdvancedSearchStudentList_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* unused harmony reexport * */


/***/ }),

/***/ "d6ad":
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
// ESM COMPAT FLAG
__webpack_require__.r(__webpack_exports__);

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js?{"cacheDirectory":"node_modules/.cache/vue-loader","cacheIdentifier":"a437c44c-vue-loader-template"}!./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Gateway/AdvancedSearchStudentList.vue?vue&type=template&id=5e5d9cce&
var render = function () {var _vm=this;var _h=_vm.$createElement;var _c=_vm._self._c||_h;return _c('section',{staticClass:"advance-search-student-list"},[_c('main-layout',[_c('div',{staticClass:"content-header row"},[_c('div',{staticClass:"content-header-left col-md-6 col-6 mb-2"},[_c('div',{staticClass:"row breadcrumbs-top"},[_c('div',{staticClass:"col-12"},[_c('h5',{staticClass:"content-header-title float-left mt-50"},[_vm._v("Gateway")]),_c('div',{staticClass:"breadcrumb-wrapper"},[_c('ol',{staticClass:"breadcrumb"},[_c('li',{staticClass:"breadcrumb-item"},[_c('router-link',{attrs:{"to":"/"}},[_vm._v("Dashboard")])],1),_c('li',{staticClass:"breadcrumb-item active"},[_vm._v("Advanced Search")])])])])])]),_c('div',{staticClass:"col-md-6 col-6 text-right"})]),_c('div',{directives:[{name:"show",rawName:"v-show",value:(_vm.flag.show_filter),expression:"flag.show_filter"}],staticClass:"card bg-light-gray mb-3"},[_c('div',{staticClass:"card-body"},[_c('div',{staticClass:"row"},[_c('div',{staticClass:"col"},[_c('h5',[_vm._v("Search Filter")])])]),_c('div',{staticClass:"form-row mt-1"},[_c('div',{staticClass:"col-md-1"},[_c('input',{directives:[{name:"model",rawName:"v-model",value:(_vm.search.list_code),expression:"search.list_code"}],staticClass:"form-control",attrs:{"type":"text","id":"list_code","placeholder":"List ID"},domProps:{"value":(_vm.search.list_code)},on:{"input":function($event){if($event.target.composing){ return; }_vm.$set(_vm.search, "list_code", $event.target.value)}}})]),_c('div',{staticClass:"col-md-1"},[_c('input',{directives:[{name:"model",rawName:"v-model",value:(_vm.search.uni_ref_no),expression:"search.uni_ref_no"}],staticClass:"form-control",attrs:{"type":"text","id":"uni_ref_no","placeholder":"Student ID"},domProps:{"value":(_vm.search.uni_ref_no)},on:{"input":function($event){if($event.target.composing){ return; }_vm.$set(_vm.search, "uni_ref_no", $event.target.value)}}})]),_c('div',{staticClass:"col-md-2"},[_c('input',{directives:[{name:"model",rawName:"v-model",value:(_vm.search.first_name),expression:"search.first_name"}],staticClass:"form-control",attrs:{"type":"text","id":"first_name","placeholder":"First Name"},domProps:{"value":(_vm.search.first_name)},on:{"input":function($event){if($event.target.composing){ return; }_vm.$set(_vm.search, "first_name", $event.target.value)}}})]),_c('div',{staticClass:"col-md-2"},[_c('input',{directives:[{name:"model",rawName:"v-model",value:(_vm.search.last_name),expression:"search.last_name"}],staticClass:"form-control",attrs:{"type":"text","id":"last_name","placeholder":"Last Name"},domProps:{"value":(_vm.search.last_name)},on:{"input":function($event){if($event.target.composing){ return; }_vm.$set(_vm.search, "last_name", $event.target.value)}}})]),_c('div',{staticClass:"col-md-2"},[_c('treeselect',{attrs:{"options":_vm.countryList,"id":"country_id","placeholder":"Select Country","autocomplete":"off"},model:{value:(_vm.search.country_id),callback:function ($$v) {_vm.$set(_vm.search, "country_id", $$v)},expression:"search.country_id"}})],1),_c('div',{staticClass:"col-md-2"},[_c('treeselect',{attrs:{"options":_vm.courseLevelList,"id":"course_level_id","placeholder":"Select Course Level","autocomplete":"off"},model:{value:(_vm.search.course_level_id),callback:function ($$v) {_vm.$set(_vm.search, "course_level_id", $$v)},expression:"search.course_level_id"}})],1),_c('div',{staticClass:"col-md-2"},[_c('treeselect',{attrs:{"options":_vm.agencyTreeSelectList,"id":"agent_company_id","placeholder":"Select Agent Company","autocomplete":"off"},model:{value:(_vm.search.agent_company_id),callback:function ($$v) {_vm.$set(_vm.search, "agent_company_id", $$v)},expression:"search.agent_company_id"}})],1)]),_c('div',{staticClass:"form-row mt-1"},[_c('div',{staticClass:"col-md-2"},[_c('treeselect',{attrs:{"options":_vm.intakeList,"id":"course_level_id","placeholder":"Select Intake","autocomplete":"off"},model:{value:(_vm.search.intake_id),callback:function ($$v) {_vm.$set(_vm.search, "intake_id", $$v)},expression:"search.intake_id"}})],1),_c('div',{staticClass:"col-md-2"},[_c('treeselect',{attrs:{"options":_vm.verificationStatusList,"id":"verify","placeholder":"Verification Status","autocomplete":"off"},model:{value:(_vm.search.verification_status),callback:function ($$v) {_vm.$set(_vm.search, "verification_status", $$v)},expression:"search.verification_status"}})],1),_c('div',{staticClass:"col-md-2"},[_c('treeselect',{attrs:{"options":_vm.agent_tagged_statuses_treeselect,"id":"agent_tagged_status","placeholder":"Agent Status","autocomplete":"off"},model:{value:(_vm.search.agent_tagged_status),callback:function ($$v) {_vm.$set(_vm.search, "agent_tagged_status", $$v)},expression:"search.agent_tagged_status"}})],1),_c('div',{staticClass:"col-md-2"},[_c('treeselect',{attrs:{"options":_vm.student_enrollment_statuses_treeselect,"id":"student_enrollment_status","placeholder":"Student Status","autocomplete":"off"},model:{value:(_vm.search.student_enrollment_status),callback:function ($$v) {_vm.$set(_vm.search, "student_enrollment_status", $$v)},expression:"search.student_enrollment_status"}})],1),_c('div',{staticClass:"col-md-2"},[_c('treeselect',{attrs:{"options":_vm.io_statuses_treeselect,"id":"io_status","placeholder":"IO Status","autocomplete":"off"},model:{value:(_vm.search.io_status),callback:function ($$v) {_vm.$set(_vm.search, "io_status", $$v)},expression:"search.io_status"}})],1),_c('div',{staticClass:"col-md-2"},[_c('div',{staticClass:"form-row"},[_c('div',{staticClass:"col-md-6"},[_c('button',{staticClass:"btn btn-primary btn-block",on:{"click":function($event){return _vm.searchData()}}},[_vm._v("Search")])]),_c('div',{staticClass:"col-md-6"},[_c('button',{staticClass:"btn btn-outline-danger btn-block",on:{"click":function($event){return _vm.ClearSearchData()}}},[_vm._v("Clear")])])])])])])]),(_vm.searchOption)?_c('div',{staticClass:"card mt-1"},[_c('div',{staticClass:"col-md-12 d-flex content-header pt-2 pb-1"},[_c('div',{staticClass:"col-md-6 d-flex"}),_c('div',{staticClass:"col-md-6 text-right"},[_c('a',{staticClass:"btn btn-primary waves-effect mr-1",attrs:{"download":"","href":_vm.download_url}},[_c('i',{attrs:{"data-feather":"download"}}),_vm._v(" Download")])])])]):_vm._e(),(_vm.searchOption)?_c('div',{staticClass:"card"},[_c('div',{staticClass:"card-datatable table-responsive p-0"},[_c('table',{staticClass:"table"},[_c('thead',{staticClass:"thead-light"},[_c('tr',[_c('th',{staticClass:"px-1"},[_vm._v("#")]),_c('th',{staticClass:"px-1",attrs:{"width":"25%"}},[_vm._v(" Student Details ")]),_c('th',{staticClass:"px-1",attrs:{"width":"25%"}},[_vm._v(" COURSE Details ")]),_c('th',{staticClass:"text-right px-1",attrs:{"width":"5%"}},[_vm._v("Fees")]),_c('th',{staticClass:"px-1",attrs:{"width":"7%"}},[_vm._v("Agent Company")]),_c('th',{staticClass:"px-1",attrs:{"width":"7%"}},[_vm._v("Agent Status")]),_c('th',{staticClass:"px-1",attrs:{"width":"7%"}},[_vm._v("Student Status")]),_c('th',{staticClass:"px-1",attrs:{"width":"7%"}},[_vm._v("IO.Status")]),_c('th',{staticClass:"px-1 text-right",attrs:{"width":"8%"}},[_vm._v("Actions")])])]),(_vm.agentStudentListData && _vm.agentStudentListData.length > 0)?_c('tbody',_vm._l((_vm.agentStudentListData),function(item,index){return _c('tr',{key:index},[_c('td',{staticClass:"px-1"},[_c('div',{staticClass:"d-flex align-items-center"},[_c('span',{staticClass:"d-inline",domProps:{"innerHTML":_vm._s(index + _vm.pagination.slOffset)}}),(item.verified_at)?_c('i',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Auto Verified'),expression:"'Auto Verified'"}],staticClass:"fa fa-check text-success ml-25 d-inline"}):_vm._e()])]),_c('td',{staticClass:"px-1"},[_c('div',{staticClass:"d-flex justify-content-left align-items-center cursor-pointer"},[_c('div',{staticClass:"avatar-wrapper",on:{"click":function($event){return _vm.editData(item)}}},[_c('div',{directives:[{name:"tooltip",rawName:"v-tooltip",value:(_vm.cn(item, 'country.name', '')),expression:"cn(item, 'country.name', '')"}],staticClass:"avatar mr-1 position-relative"},[(item.country)?_c('img',{attrs:{"src":item.flag_url,"height":"32","width":"32"}}):_vm._e()])]),_c('div',{staticClass:"d-flex flex-column"},[_c('div',{staticClass:"text-dark",on:{"click":function($event){return _vm.editData(item)}}},[_c('span',{staticClass:"font-weight-bold",staticStyle:{"font-size":"12px"},domProps:{"innerHTML":_vm._s(item.student_name)}})]),_c('small',{staticClass:"emp_post text-muted",on:{"click":function($event){return _vm.editData(item)}}},[(item.dob)?[_c('span',{domProps:{"innerHTML":_vm._s(_vm.dDate(item.dob))}}),_vm._v(" ★ ")]:_vm._e(),_c('span',{domProps:{"innerHTML":_vm._s(item.funding_source)}})],2),_c('small',{staticClass:"text-truncate align-middle cursor-pointer"},[_c('span',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Student ID'),expression:"'Student ID'"}],staticClass:"badge badge-pill badge-light-primary font-size-10",staticStyle:{"font-size":"100%"}},[_c('strong',{domProps:{"innerHTML":_vm._s(item.uni_ref_no)}})]),(item.duplicate_exists && item.dispute_status > 0 && item.dispute_status < 11)?_c('i',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Dispute Case Exists'),expression:"'Dispute Case Exists'"}],staticClass:"fa fa-exclamation-triangle ml-50 text-warning",attrs:{"aria-hidden":"true"},on:{"click":function($event){return _vm.gotoDisputeListPage(item)}}}):_vm._e()])])])]),_c('td',{staticClass:"px-1"},[(item.programme)?_c('span',{staticClass:"align-middle cursor-pointer d-block",staticStyle:{"font-size":"13px"}},[_c('span',{directives:[{name:"tooltip",rawName:"v-tooltip",value:(item.programme.name),expression:"item.programme.name"}],domProps:{"innerHTML":_vm._s(_vm.limit_str(item.programme.name, 30))}})]):_vm._e(),_c('small',{staticClass:"emp_post text-muted",domProps:{"innerHTML":_vm._s(_vm.cn(item, 'course_level_data.name', '-'))}}),(item.intake)?_c('small',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Intake Name'),expression:"'Intake Name'"}],staticClass:"badge badge-pill badge-light-primary hand ml-25 font-size-10",domProps:{"innerHTML":_vm._s(item.intake.name)},on:{"click":function($event){return _vm.gotoIntakeWiseAgentListPage(item)}}}):_vm._e()]),_c('td',{staticClass:"px-1 text-right"},[_c('small',{staticClass:"text-truncate align-middle float-right",domProps:{"innerHTML":_vm._s('£ ' + _vm.float2(item.tuition_fee))}}),_c('br')]),_c('td',{staticClass:"px-1"},[(item.agent_company)?_c('div',{staticClass:"d-flex justify-content-left align-items-center cursor-pointer"},[(item.agent_company.country)?_c('div',{staticClass:"avatar-wrapper"},[_c('div',{directives:[{name:"tooltip",rawName:"v-tooltip",value:(item.agent_company.country.name),expression:"item.agent_company.country.name"}],staticClass:"avatar  mr-1"},[_c('img',{attrs:{"src":item.agent_company.country.flag_url,"alt":"Avatar","height":"32","width":"32"}})])]):_vm._e(),_c('div',{staticClass:"d-flex flex-column"},[_c('div',{staticClass:"text-dark"},[_c('span',{directives:[{name:"tooltip",rawName:"v-tooltip",value:(item.agent_company.name),expression:"item.agent_company.name"}],staticClass:"font-weight-bold",staticStyle:{"font-size":"12px"},domProps:{"innerHTML":_vm._s(_vm.limit_str(item.agent_company.name, 30))}})]),_c('div',{staticClass:"d-flex"},[_c('small',{staticClass:"text-truncate align-middle cursor-pointer",on:{"click":function($event){return _vm.gotoAgentProfilePage(item)}}},[_c('small',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Banner Code'),expression:"'Banner Code'"}],staticClass:"badge badge-pill badge-light-primary font-size-10",domProps:{"innerHTML":_vm._s(item.agent_company.agent_code)}})]),(item.list_info)?_c('small',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('List ID'),expression:"'List ID'"}],staticClass:"badge badge-pill badge-light-success hand ml-25 font-size-10",domProps:{"innerHTML":_vm._s(item.list_info.list_code)},on:{"click":function($event){return _vm.gotoAgentWiseStudentListPage(item)}}}):_vm._e()])])]):_vm._e()]),_c('td',{staticClass:"px-1"},[_c('div',{staticClass:"d-flex"},[(item.related_agent_tagged_status)?_c('span',{class:'font-size-10 badge badge-light-' + item.related_agent_tagged_status.parsed_data.color,domProps:{"innerHTML":_vm._s(item.related_agent_tagged_status.name)}}):_vm._e(),(item.agent_remarks)?_c('div',[(item.agent_remarks.remarks)?_c('i',{directives:[{name:"tooltip",rawName:"v-tooltip",value:(item.agent_remarks.remarks),expression:"item.agent_remarks.remarks"}],class:'fa fa-info-circle ml-50 text-' + _vm.agent_status_color(item)}):_vm._e(),(item.agent_remarks.remarks_date)?_c('i',{directives:[{name:"tooltip",rawName:"v-tooltip",value:(item.agent_remarks.remarks_date),expression:"item.agent_remarks.remarks_date"}],class:'fa fa-info-circle ml-50 text-' + _vm.agent_status_color(item)}):_vm._e()]):_vm._e()])]),_c('td',{staticClass:"px-1"},[_c('div',{staticClass:"d-flex"},[(item.related_student_enrollment_status)?_c('span',{class:'font-size-10 badge badge-light-' + item.related_student_enrollment_status.parsed_data.color,domProps:{"innerHTML":_vm._s(item.related_student_enrollment_status.name)}}):_vm._e(),(item.student_remarks)?_c('div',[(item.student_remarks.remarks)?_c('i',{directives:[{name:"tooltip",rawName:"v-tooltip",value:(item.student_remarks.remarks),expression:"item.student_remarks.remarks"}],class:'fa fa-info-circle ml-50 text-' + _vm.enroll_status_color(item)}):_vm._e(),(item.student_remarks.remarks_date)?_c('i',{directives:[{name:"tooltip",rawName:"v-tooltip",value:(item.student_remarks.remarks_date),expression:"item.student_remarks.remarks_date"}],class:'fa fa-info-circle ml-50 text-' + _vm.enroll_status_color(item)}):_vm._e()]):_vm._e()])]),_c('td',{staticClass:"px-1"},[_c('div',{staticClass:"d-flex"},[(item.related_io_status)?_c('span',{class:'font-size-10 badge badge-light-' + item.related_io_status.parsed_data.color,domProps:{"innerHTML":_vm._s(item.related_io_status.name)}}):_vm._e(),(item.io_status_remarks)?_c('div',[(item.io_status_remarks.remarks)?_c('i',{directives:[{name:"tooltip",rawName:"v-tooltip",value:(item.io_status_remarks.remarks),expression:"item.io_status_remarks.remarks"}],class:'fa fa-info-circle ml-50 text-' + _vm.enroll_status_color(item)}):_vm._e(),(item.io_status_remarks.remarks_date)?_c('i',{directives:[{name:"tooltip",rawName:"v-tooltip",value:(item.io_status_remarks.remarks_date),expression:"item.io_status_remarks.remarks_date"}],class:'fa fa-info-circle ml-50 text-' + _vm.enroll_status_color(item)}):_vm._e()]):_vm._e()])]),_c('td',{staticClass:"text-right px-1"},[_c('b-dropdown',{staticClass:"text-dark",attrs:{"size":"sm","variant":"link","toggle-class":"text-decoration-none","no-caret":""},scopedSlots:_vm._u([{key:"button-content",fn:function(){return [_c('span',[_c('i',{staticClass:"fa fa-ellipsis-v text-dark",attrs:{"aria-hidden":"true"}})])]},proxy:true}],null,true)},[_c('b-dropdown-item',{attrs:{"href":"javascript:void(0)"},on:{"click":function($event){return _vm.open_agent_student_activity_log(item)}}},[_c('i',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Activity List for the Student'),expression:"'Activity List for the Student'"}],staticClass:"fa fa-clock-o mr-50"}),_vm._v(" Activity Log ")])],1)],1)])}),0):_c('tbody',[_c('tr',[_c('th',{staticClass:"text-center",attrs:{"colspan":"9"}},[(_vm.agentStudentListData === null)?_c('span',[_vm._v("Processing...")]):_c('span',[_c('i',{staticClass:"fa fa-exclamation-triangle text-danger",attrs:{"aria-hidden":"true"}}),_vm._v(" Found no agent data. ")])])])])]),_c('b-pagination',{staticClass:"mt-1 mr-1",attrs:{"align":"right","pills":"","per-page":_vm.pagination.perPage,"total-rows":_vm.pagination.totalRows},on:{"input":_vm.searchData},model:{value:(_vm.pagination.currentPage),callback:function ($$v) {_vm.$set(_vm.pagination, "currentPage", $$v)},expression:"pagination.currentPage"}})],1)]):_vm._e(),_c('activity-log',{ref:"agent_student_activity_log_modal",attrs:{"log_data":_vm.agentStudentActivitylog}})],1)],1)}
var staticRenderFns = []


// CONCATENATED MODULE: ./components/SamsPayUclan/Gateway/AdvancedSearchStudentList.vue?vue&type=template&id=5e5d9cce&

// EXTERNAL MODULE: ./components/SamsPayUclan/MainLayout.vue + 9 modules
var MainLayout = __webpack_require__("a467");

// EXTERNAL MODULE: ./node_modules/feather-icons/dist/feather.js
var feather = __webpack_require__("77c6");
var feather_default = /*#__PURE__*/__webpack_require__.n(feather);

// EXTERNAL MODULE: ./node_modules/bootstrap-vue/esm/components/pagination/pagination.js + 1 modules
var pagination = __webpack_require__("26d2");

// EXTERNAL MODULE: ./node_modules/bootstrap-vue/esm/components/dropdown/dropdown.js + 4 modules
var dropdown = __webpack_require__("dd9a");

// EXTERNAL MODULE: ./node_modules/bootstrap-vue/esm/components/dropdown/dropdown-item.js
var dropdown_item = __webpack_require__("9eaa");

// EXTERNAL MODULE: ./node_modules/@riophae/vue-treeselect/dist/vue-treeselect.cjs.js
var vue_treeselect_cjs = __webpack_require__("ca17");
var vue_treeselect_cjs_default = /*#__PURE__*/__webpack_require__.n(vue_treeselect_cjs);

// EXTERNAL MODULE: ./node_modules/hashids/esm/index.js
var esm = __webpack_require__("f629");

// EXTERNAL MODULE: ./components/SamsPayUclan/Partials/ActivityLog.vue + 4 modules
var ActivityLog = __webpack_require__("a493");

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Gateway/AdvancedSearchStudentList.vue?vue&type=script&lang=js&
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//



// import { BPagination, BAvatar, BDropdown, BDropdownItem } from 'bootstrap-vue'
// import { BPagination, BDropdown, BDropdownItem, BFormCheckbox } from 'bootstrap-vue'

// import swal from 'bootstrap-sweetalert';
// import moment from 'moment';
// import Swal from 'sweetalert2'
// import flatPickr from 'vue-flatpickr-component';

// import { UserPlusIcon, ListIcon} from 'vue-feather-icons';
// import { UserPlusIcon } from 'vue-feather-icons';
// import StudentListRequest from '../Partials/StudentListRequest.vue';



/* harmony default export */ var AdvancedSearchStudentListvue_type_script_lang_js_ = ({
    name: 'AdvanceSearchStudentList',
    metaInfo: {
        titleTemplate: 'UCLan | Advanced Search'
    },
    props: ['userTreeselect', 'asVisitorListInfo', 'programmeList'],
    components:{
        MainLayout: MainLayout["a" /* default */],
        BPagination: pagination["a" /* BPagination */],
        BDropdown: dropdown["a" /* BDropdown */],
        BDropdownItem: dropdown_item["a" /* BDropdownItem */],
        // BFormCheckbox,
        // flatPickr,
        Treeselect: vue_treeselect_cjs_default.a,
        // UserPlusIcon,
        // ListIcon,
        // StudentListRequest,
        // BTabs,
        // BTab,
        // VueEditor,
        ActivityLog: ActivityLog["a" /* default */],
    },
    data:()=>{
        return {
            searchOption: false,
            studentNameAsc: 'student_unsort',
            courseNameAsc: 'course_unsort',
            list:{
                user_types:[]
            },
            disabled: false,
            pagination: {
                currentPage: 1,
                totalRows: 0,
                perPage: 2,
                slOffset: 1
            },
            agentStudentActivitylog: [],
            agentStudentListData: null,
            totalAgentStudent: 0,
            agentListStudentCount: {
                total_students: 0,
                total_student_tagged: 0,
                total_student_not_tagged: 0,
                total_student_untagged: 0,
                total_student_verified: 0,
                total_student_unverified: 0,
            },
            statusGroupList: [],
            courseLevelList: [],
            agencyTreeSelectList: [],
            intakeList: [],
            countryList: [],
            flag: {
                show_edit_modal_form: false,
                show_modal_agent_student_activity_log: false,
                show_filter: true,
            },
            selected: [],
            editItem: {},
            search: {
                course_level_id: null,
                agent_company_id: null,
                country_id: null,
                uni_ref_no: '',
                first_name: '',
                last_name: '',
                start_date: '',
                submission_status_id: null,
                funding_source: null,
                intake_id: null,
                verification_status: null,
                agent_tagged_status: null,
                student_enrollment_status: null,
                io_status: null,
                status: '',
                agency_name: '',
                list_code: '',
            },
            io_select_student: [],
            batch_checked: false,
            batch_all: false,
            download_url: '#',
        };
    },
    methods:{
        gotoIntakeWiseAgentListPage: function (item) {
            if (this.permission_check("intake_wise_agents")) {
                let routeData = this.$router.resolve({ name: 'IntakeWiseAgentList', params: { 
                    id: this.hash_id(item.intake_id)
                }})

                window.open(routeData.href, '_blank');
            }
        },
        gotoAgentWiseStudentListPage: function (item) {
            if(this.permission_check('agent_wise_students')) {
                if (item.list_info) {
                    
                    let routeData = this.$router.resolve({ name: 'AgentWiseStudentList', params: { 
                        id: this.hash_id(item.list_info.id),
                        intake_id: this.hash_id(item.list_info.intake_id),
                        // active_tab: 'one',
                    }})

                    window.open(routeData.href, '_blank');
                }
            }
        },
        gotoAgentProfilePage: function (item) {
            if(this.permission_check('agent_profile')) {
                // this.$router.push({ name: 'AgentProfile', params: { id: this.hash_id(item.agent_company_id) } })
                let routeData = this.$router.resolve({name: 'AgentProfile', params: { id: this.hash_id(item.agent_company_id) }});
                window.open(routeData.href, '_blank');
            }
        },
        ClearSearchData () {
            this.search = {
                course_level_id: null,
                country_id: null,
                uni_ref_no: '',
                first_name: '',
                last_name: '',
                start_date: '',
                submission_status_id: null,
                funding_source: null,
                intake_id: null,
                verification_status: null,
                agent_tagged_status: null,
                student_enrollment_status: null,
                io_status: null,
                status: '',
                agency_name: '',
                list_code: '',
            }
            this.searchData()
            this.searchOption = false
        },
        checkNotInTerritory: function(item){
            if(item.recruitment_market_type) {
                if (!item.io_status) {
                    return 'bg-light-orange'
                } else {
                    return ''
                }
            } else {
                return ''
            }
        },
        toggle_filter : function(){
            this.flag.show_filter=!this.flag.show_filter;
        },
        gotoDisputeListPage: function (item) {
            // this.$router.push(`/gateway/dispute-list/${item.uni_ref_no}`)
            // this.$router.push({ name: 'DisputedStudentList', params: { uni_ref_no: item.uni_ref_no } })
            let routeData = this.$router.resolve({ name: 'DisputedStudentListByIntake', query: { 
                uni_ref_no: item.uni_ref_no,
                list_id: this.hash_id(item.list_id),
                intake_id: this.hash_id(item.intake_id),
            }})

            window.open(routeData.href, '_blank');
        },
        open_agent_student_activity_log: async function (item) {
            var ref=this;
            var jq=ref.jq();
            this.agentStudentActivitylog = []
            this.$refs.agent_student_activity_log_modal.show_modal()

            try {
                const params = Object.assign({id: item.id})
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_student_activity_log_by_model_id'), params);
                 if (res.data.data.length) {
                    this.agentStudentActivitylog = res.data.data
                } else {
                    this.agentStudentActivitylog = null
                }

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        async searchData () {
            this.getListData()
            this.searchOption = true
        },
        getListData: async function(){

            var ref=this;
            var jq=ref.jq();

            try {
                const params = Object.assign({}, this.search, { page: this.pagination.currentPage, per_page: this.pagination.perPage, list_id: this.list_id })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_advance_search_agent_student_list'), params);
                if (res.data.list.data) {
                    this.agentStudentListData = res.data.list.data.map(item => {
                        item.domicile = item.domicile == 1 ? true : false
                        item.batch_checked = item.batch_checked == 1 ? true : false
                        item.approval_status = item.approval_status ? Object.assign({}, item.approval_status, JSON.parse(item.approval_status.data)) : ''
                        return Object.assign({}, item)
                    });
                    const batch_checked = this.agentStudentListData.find(item => item.batch_checked)
                    if (batch_checked) {
                        this.batch_checked = true
                    } else {
                        this.batch_checked = false
                    }

                    if (res.total) {
                        this.totalAgentStudent = res.total
                    }
                }

                this.paginationData(res.data.list);
                this.gen_download_url()
                // console.log('listData', this.listData)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        getStatusWiseListData: async function(status){

            var ref=this;
            var jq=ref.jq();

            this.search.status = status

            if (status == 'student_unsort') {
                this.studentNameAsc = 'student_name'
            }

            if (status == 'student_name') {
                this.studentNameAsc = 'student_name_desc'
            }
            
            if (status == 'student_name_desc') {
                this.studentNameAsc = 'student_unsort'
            }

            if (status == 'course_unsort') {
                this.courseNameAsc = 'course_name'
            }

            if (status == 'course_name') {
                this.courseNameAsc = 'course_name_desc'
            }

            if (status == 'course_name_desc') {
                this.courseNameAsc = 'course_unsort'
            }

            try {
                const params = Object.assign({}, this.search, 
                { 
                    page: this.pagination.currentPage, 
                    per_page: this.pagination.perPage, 
                    list_id: this.list_id,
                    status: status,
                })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_advance_search_agent_student_list'), params);
                if (res.data.list.data) {
                    this.agentStudentListData = res.data.list.data.map(item => {
                        item.domicile = item.domicile == 1 ? true : false
                        item.batch_checked = item.batch_checked == 1 ? true : false
                        item.approval_status = item.approval_status ? Object.assign({}, item.approval_status, JSON.parse(item.approval_status.data)) : ''
                        return Object.assign({}, item)
                    });
                    const batch_checked = this.agentStudentListData.find(item => item.batch_checked)
                    if (batch_checked) {
                        this.batch_checked = true
                    } else {
                        this.batch_checked = false
                    }

                    if (res.total) {
                        this.totalAgentStudent = res.total
                    }
                }

                this.paginationData(res.data.list);
                this.gen_download_url()
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        agent_status_color: function(row){

            var ref=this;
            const status =  ref.agentTaggedStatuses.find(item=>{
                if (item.id == row.agent_tagged_status) {
                    return item
                }
            });

            if (!status) {
                return 'secondary'
            } else {
                return status.color
            }

        },
        enroll_status_color: function(row){

            var ref=this;
            const status =  ref.studentEnrollStatuses.find(item=>{
                if (item.id == row.student_enrollment_status) {
                    return item
                }
            });

            if (!status) {
                return 'secondary'
            } else {
                return status.color
            }

        },
        open_list_req_with_student: function(agent_student){
            if(!this.permission_check('communications')) {
                return;
            }
            this.$refs.student_list_request.open_list_req_with_student(agent_student);
        },
        toggle_modal_agent_student_activity_log: function(){
            this.flag.show_modal_agent_student_activity_log = !this.flag.show_modal_agent_student_activity_log;
        },
        getStatusesByGroup: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_status_groups_with_statuses'));
                this.statusGroupList = res.data.status_groups
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getCourseLevelList: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_university_course_level_list'));
                this.courseLevelList = res.data.list.map(item => {
                    return {
                        id: item.course_level.id,
                        label: item.course_level.name
                    }
                });

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getAgencyList: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_agents_list_for_dropdown'));
                if (res.data.list) {
                    this.agencyTreeSelectList = res.data.list.map(item => {
                        return {
                            id: item.id,
                            label: item.name
                        }
                    });
                }

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getIntakeList: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_intake_list'));
                this.intakeList = res.data.list.map(item => {
                    return {
                        id: item.id,
                        label: item.name
                    }
                });

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        gen_download_url: function () {
            var ref=this;
            var jq=this.jq();
            var hash_ids  = new esm["a" /* default */]('sams_pay_export_hash_salt', 30);
            var institute_id = ref.store_auth_user.institute_id;
            ref.download_url = ref.url('download/advanced_search_student_list/'+hash_ids.encode(institute_id));
            this.search.auth_id = ref.store_auth_user.id
            var search_query = jq.param(this.search)
            ref.download_url += '?' + search_query

        },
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
        },
        store_auth_user:function(){
            return this.cn(this.$store.state, 'site.auth_user', null);
        },
        agentTaggedStatuses: function() {
            const agentTaggedStatusGroup = this.statusGroupList.find(item => item.code == 'agent_tagged_statuses')
            if (agentTaggedStatusGroup) {
                
                return agentTaggedStatusGroup.statuses.map(item => {
                        return Object.assign({}, item, JSON.parse(item.data))
                    })
            } else {
                return []
            }
        },
        studentEnrollStatuses: function() {
            const statusGroup = this.statusGroupList.find(item => item.code == 'student_enroll_statuses')
            if (statusGroup) {
                return statusGroup.statuses.map(item => {
                        return Object.assign({}, item, JSON.parse(item.data))
                    })
            } else {
                return []
            }
        },
        studentIoStatuses: function() {
            const statusGroup = this.statusGroupList.find(item => item.code == 'student_international_office_statuses')
            if (statusGroup) {
                return statusGroup.statuses.map(item => {
                        return Object.assign({}, item, JSON.parse(item.data))
                    })
            } else {
                return []
            }
        },
        io_statuses_treeselect: function() {
            // const filterData = this.studentIoStatuses.filter(item => item.code != 'student_io_status_on_hold')
            return this.studentIoStatuses.map(item => {
                return {
                    id: item.id,
                    label: item.name
                }
            })
        },
        agent_tagged_statuses_treeselect: function() {
            return this.agentTaggedStatuses.map(item => {
                return {
                    id: item.id,
                    label: item.name
                }
            })
        },
        student_enrollment_statuses_treeselect: function() {
            return this.studentEnrollStatuses.map(item => {
                return {
                    id: item.id,
                    label: item.name
                }
            })
        }
    },
    created: function(){
        this.setup_urls();
        this.getStatusesByGroup()
        this.getCourseLevelList()
        this.getIntakeList()
        this.getAgencyList()
        this.gen_download_url();
    },
    mounted: async function() {
        feather_default.a.replace();
        // this.getListData()
        const countries = await this.countries()
        this.countryList = countries.map(item => {
            return {
                id: item.id,
                label: item.name
            }
        });

    }
});

// CONCATENATED MODULE: ./components/SamsPayUclan/Gateway/AdvancedSearchStudentList.vue?vue&type=script&lang=js&
 /* harmony default export */ var Gateway_AdvancedSearchStudentListvue_type_script_lang_js_ = (AdvancedSearchStudentListvue_type_script_lang_js_); 
// EXTERNAL MODULE: ./components/SamsPayUclan/Gateway/AdvancedSearchStudentList.vue?vue&type=style&index=0&lang=css&
var AdvancedSearchStudentListvue_type_style_index_0_lang_css_ = __webpack_require__("01f9");

// EXTERNAL MODULE: ./node_modules/vue-loader/lib/runtime/componentNormalizer.js
var componentNormalizer = __webpack_require__("2877");

// CONCATENATED MODULE: ./components/SamsPayUclan/Gateway/AdvancedSearchStudentList.vue






/* normalize component */

var component = Object(componentNormalizer["a" /* default */])(
  Gateway_AdvancedSearchStudentListvue_type_script_lang_js_,
  render,
  staticRenderFns,
  false,
  null,
  null,
  null
  
)

/* harmony default export */ var AdvancedSearchStudentList = __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "e3a2":
/***/ (function(module, exports, __webpack_require__) {

// extracted by mini-css-extract-plugin

/***/ })

}]);
//# sourceMappingURL=wc.common.3.js.map