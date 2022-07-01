((typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] = (typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] || []).push([[5],{

/***/ "d23f":
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
// ESM COMPAT FLAG
__webpack_require__.r(__webpack_exports__);

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js?{"cacheDirectory":"node_modules/.cache/vue-loader","cacheIdentifier":"a437c44c-vue-loader-template"}!./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Gateway/AllApplication.vue?vue&type=template&id=74085a9e&
var render = function () {var _vm=this;var _h=_vm.$createElement;var _c=_vm._self._c||_h;return _c('section',{staticClass:"agency-list"},[_c('main-layout',[_c('div',{staticClass:"content-header row"},[_c('div',{staticClass:"content-header-left col-md-9 col-12 mb-2"},[_c('div',{staticClass:"row breadcrumbs-top"},[_c('div',{staticClass:"col-12"},[_c('h5',{staticClass:"content-header-title float-left mt-50"},[_vm._v("Gateway")]),_c('div',{staticClass:"breadcrumb-wrapper"},[_c('ol',{staticClass:"breadcrumb"},[_c('li',{staticClass:"breadcrumb-item"},[_c('router-link',{attrs:{"to":"/"}},[_vm._v("Dashboard")])],1),_c('li',{staticClass:"breadcrumb-item active"},[_vm._v("All Lists")])])])])])])]),_c('div',{staticClass:"card wait_me_list_data"},[_c('div',{staticClass:"card-header d-block"},[_c('div',{staticClass:"row"},[_c('div',{staticClass:"col-6 col-md-6"},[_c('h3',[_vm._v("All Lists")]),_c('small',{staticClass:"cursor-pointer badge badge-pill badge-light-primary mr-1",domProps:{"innerHTML":_vm._s('Total - ' + _vm.filterCountData.total_count)},on:{"click":function($event){return _vm.getListData()}}}),_c('small',{staticClass:"cursor-pointer badge badge-pill badge-light-success mr-1",domProps:{"innerHTML":_vm._s('Active - ' + _vm.filterCountData.active_count)},on:{"click":function($event){return _vm.getStatusWiseIntakeListData('intake_status_published')}}}),_c('small',{staticClass:"cursor-pointer badge badge-pill badge-light-warning mr-1",domProps:{"innerHTML":_vm._s('Draft - ' + _vm.filterCountData.draft_count)},on:{"click":function($event){return _vm.getStatusWiseIntakeListData('intake_status_draft')}}}),_c('small',{staticClass:"cursor-pointer badge badge-pill badge-light-danger mr-1",domProps:{"innerHTML":_vm._s('Closed - ' + _vm.filterCountData.closed_count)},on:{"click":function($event){return _vm.getStatusWiseIntakeListData('intake_status_closed')}}})])])]),_c('div',{staticClass:"card-body p-0"},[_c('div',{staticClass:"table-responsive"},[_c('table',{staticClass:"table table-hover"},[_c('thead',[_c('tr',[_c('th',[_vm._v("SL")]),_c('th',[_vm._v("Intake Name")]),_c('th',{staticClass:"text-center"},[_vm._v("Agent")]),_c('th',{staticClass:"text-center"},[_vm._v("Student")]),_c('th',[_vm._v("Submission Deadline")]),_c('th',[_vm._v("Status")]),_c('th',{staticClass:"text-center"},[_vm._v("Found")]),_c('th',{staticClass:"text-center"},[_vm._v("Verified")]),_c('th',[_vm._v("Actions")])])]),(_vm.listData && _vm.listData.length > 0)?_c('tbody',_vm._l((_vm.listData),function(item,index){return _c('tr',{key:index},[_c('td',{domProps:{"innerHTML":_vm._s(index + _vm.pagination.slOffset)}}),_c('td',{staticClass:"intake",on:{"click":function($event){return _vm.gotoIntakeWiseAgentListPage(item)}}},[_c('h5',[_c('span',{staticClass:"badge badge-pill badge-light-primary",domProps:{"innerHTML":_vm._s(item.intake_name)}})])]),_c('td',{staticClass:"text-center agent"},[(item.related_agents)?_c('div',[_c('div',[(_vm.checkCurrentDateGreaterThenDate(item.deadline))?_c('span',{directives:[{name:"show",rawName:"v-show",value:(item.related_agents),expression:"item.related_agents"},{name:"tooltip",rawName:"v-tooltip",value:(item.related_agents > 1 ? item.related_agents + ' Lists Submitted' : item.related_agents + ' List Submitted'),expression:"item.related_agents > 1 ? item.related_agents + ' Lists Submitted' : item.related_agents + ' List Submitted'"}],staticClass:"d-block",domProps:{"innerHTML":_vm._s(item.related_agents)}}):_c('strong',{directives:[{name:"show",rawName:"v-show",value:(item.related_agents),expression:"item.related_agents"},{name:"tooltip",rawName:"v-tooltip",value:(item.related_agents > 1 ? item.related_agents + ' Lists Submitted' : item.related_agents + ' List Submitted'),expression:"item.related_agents > 1 ? item.related_agents + ' Lists Submitted' : item.related_agents + ' List Submitted'"}],staticClass:"d-block",domProps:{"innerHTML":_vm._s(item.related_agents)}})])]):_c('span',[_vm._v("-")])]),_c('td',{staticClass:"text-center students"},[(item.related_students)?_c('div',[_c('div',[(_vm.checkCurrentDateGreaterThenDate(item.deadline))?_c('span',{directives:[{name:"show",rawName:"v-show",value:(item.related_students),expression:"item.related_students"},{name:"tooltip",rawName:"v-tooltip",value:(item.related_students > 1 ? item.related_students + ' Students Submitted' :  item.related_students + ' Student Submitted'),expression:"item.related_students > 1 ? item.related_students + ' Students Submitted' :  item.related_students + ' Student Submitted'"}],staticClass:"d-block",domProps:{"innerHTML":_vm._s(item.related_students)}}):_c('strong',{directives:[{name:"show",rawName:"v-show",value:(item.related_students),expression:"item.related_students"},{name:"tooltip",rawName:"v-tooltip",value:(item.related_students > 1 ? item.related_students + ' Students Submitted' :  item.related_students + ' Student Submitted'),expression:"item.related_students > 1 ? item.related_students + ' Students Submitted' :  item.related_students + ' Student Submitted'"}],staticClass:"d-block",domProps:{"innerHTML":_vm._s(item.related_students)}})])]):_c('span',[_vm._v("-")])]),_c('td',{staticClass:"timeline"},[(item.intake_status.color != 'danger')?_c('div',[_c('div',{class:_vm.beforeStartCheck(new Date(), new Date(item.start)) == true ? 'font-weight-bolder text-dark' : ''},[_c('span',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Submission Start Date'),expression:"'Submission Start Date'"}],staticClass:"d-block",domProps:{"innerHTML":_vm._s(_vm.dDate(item.start))}})]),_c('div',{class:_vm.withinDeadlineCheck(new Date(), new Date(item.start), new Date(item.deadline)) == true ? 'font-weight-bolder text-dark' : ''},[_c('span',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Submission End Date'),expression:"'Submission End Date'"}],staticClass:"d-block",domProps:{"innerHTML":_vm._s(_vm.dDate(item.deadline))}})])]):_c('div',{staticClass:"ml-3"},[_c('span',{staticClass:"d-block"},[_vm._v("-")])])]),_c('td',{staticClass:"status"},[_c('span',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Intake status is '+item.intake_status.name),expression:"'Intake status is '+item.intake_status.name"}],class:'badge badge-pill badge-light-' +
                      item.intake_status.color,domProps:{"innerHTML":_vm._s(item.intake_status.name)}})]),_c('td',{staticClass:"found text-center"},[(item.bulk_students)?_c('router-link',{attrs:{"to":'/gateway/bulk-verfication-list/'+_vm.hash_id(item.id)}},[_c('span',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Open Bulk Verification List'),expression:"'Open Bulk Verification List'"}],domProps:{"innerHTML":_vm._s(item.bulk_students)}})]):_c('span',[_vm._v("-")])],1),_c('td',{staticClass:"verified text-center"},[(item.bulk_v_students)?_c('span',{domProps:{"innerHTML":_vm._s(item.bulk_v_students)}}):_c('span',[_vm._v("-")])]),_c('td',{staticClass:"Auto-Verify"},[(_vm.permission_check('auto_verification_import_n_verify'))?_c('div',[_c('span',{directives:[{name:"show",rawName:"v-show",value:(_vm.cn(item, 'verification_status.code', null) && item.verification_status.code == 'upload_bulk_student'),expression:"cn(item, 'verification_status.code', null) && item.verification_status.code == 'upload_bulk_student'"},{name:"tooltip",rawName:"v-tooltip",value:('Upload data for auto verification'),expression:"'Upload data for auto verification'"}],staticClass:"badge badge-light-info mr-1",on:{"click":function($event){return _vm.goto_bulk_import(item)}}},[_c('upload-icon',{staticClass:"custom-class",attrs:{"size":"1.5x"}}),_vm._v(" Upload ")],1),(_vm.row_vstatus_check(item, 'uploaded_bulk_student'))?_c('span',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Click to verify bulk students'),expression:"'Click to verify bulk students'"}],staticClass:"badge badge-light-warning",on:{"click":function($event){return _vm.verify_bulk_students(item)}}},[_c('user-check-icon',{staticClass:"custom-class",attrs:{"size":"1.5x"}}),_vm._v(" Verify ")],1):_vm._e(),(_vm.row_vstatus_check(item, 'uploaded_bulk_student'))?_c('span',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Remove Uploaded Data'),expression:"'Remove Uploaded Data'"}],staticClass:"badge badge-light-danger ml-50",on:{"click":function($event){return _vm.remove_imported_data(item)}}},[_c('i',{staticClass:"fa fa-trash-o"})]):_vm._e()]):_vm._e(),_c('div',{directives:[{name:"show",rawName:"v-show",value:(_vm.row_vstatus_check(item, 'bulk_verfication_processing')),expression:"row_vstatus_check(item, 'bulk_verfication_processing')"}]},[_c('router-link',{staticClass:"d-block",attrs:{"to":'/gateway/bulk-verfication-list/'+_vm.hash_id(item.id)}},[(item.verified_at)?_c('span',{directives:[{name:"tooltip",rawName:"v-tooltip",value:(_vm.dDate(item.verified_at.created_at)),expression:"dDate(item.verified_at.created_at)"}],staticClass:"badge badge-pill badge-light-warning"},[_c('i',{staticClass:"fa fa-clock-o",attrs:{"aria-hidden":"true"}}),_vm._v(" Processing... ")]):_vm._e()]),_c('small',[_vm._v("You will be notified once completed")])],1),_c('div',{directives:[{name:"show",rawName:"v-show",value:(_vm.row_vstatus_check(item, 'bulk_student_verified')),expression:"row_vstatus_check(item, 'bulk_student_verified')"}]},[_c('router-link',{attrs:{"to":'/gateway/bulk-verfication-list/'+_vm.hash_id(item.id)}},[(item.verified_at)?_c('span',{directives:[{name:"tooltip",rawName:"v-tooltip",value:(_vm.dDate(item.verified_at.created_at)),expression:"dDate(item.verified_at.created_at)"}],staticClass:"badge badge-pill badge-light-success"},[_c('i',{staticClass:"fa fa-check mr-25 text-success"}),_vm._v(" Verified ")]):_vm._e()]),(item.verified_at)?_c('span',{directives:[{name:"tooltip",rawName:"v-tooltip",value:('Re-Upload'),expression:"'Re-Upload'"}],staticClass:"badge badge-pill badge-light-warning ml-50",on:{"click":function($event){return _vm.remove_and_reupload_bulk_v_data(item)}}},[_c('i',{staticClass:"fa fa-upload"})]):_vm._e(),_c('div',[(item.bulk_v_students)?_c('small',{staticClass:"d-block"},[_vm._v("Total Verified: "+_vm._s(item.bulk_v_students))]):_vm._e(),(item.bulk_v_agent_not_matched)?_c('small',{staticClass:"d-block"},[_vm._v("Agent Not Matched: "+_vm._s(item.bulk_v_agent_not_matched))]):_vm._e(),(item.bulk_v_student_not_matched)?_c('small',{staticClass:"d-block"},[_vm._v("Student Not Matched: "+_vm._s(item.bulk_v_student_not_matched))]):_vm._e(),(item.bulk_v_intake_not_matched)?_c('small',{staticClass:"d-block"},[_vm._v("Intake Not Matched: "+_vm._s(item.bulk_v_intake_not_matched))]):_vm._e()])],1)])])}),0):_c('tbody',[_c('tr',[_c('th',{staticClass:"text-center",attrs:{"colspan":"9"}},[(_vm.listData === null)?_c('span',[_vm._v("Processing...")]):_c('span',[_c('i',{staticClass:"fa fa-exclamation-triangle text-danger",attrs:{"aria-hidden":"true"}}),_vm._v(" Found no agent data. ")])])])])]),_c('b-pagination',{staticClass:"mt-1 mr-1",attrs:{"align":"right","pills":"","per-page":_vm.pagination.perPage,"total-rows":_vm.pagination.totalRows},on:{"input":_vm.searchData},model:{value:(_vm.pagination.currentPage),callback:function ($$v) {_vm.$set(_vm.pagination, "currentPage", $$v)},expression:"pagination.currentPage"}})],1)])])])],1)}
var staticRenderFns = []


// CONCATENATED MODULE: ./components/SamsPayUclan/Gateway/AllApplication.vue?vue&type=template&id=74085a9e&

// EXTERNAL MODULE: ./components/SamsPayUclan/MainLayout.vue + 9 modules
var MainLayout = __webpack_require__("a467");

// EXTERNAL MODULE: ./node_modules/feather-icons/dist/feather.js
var feather = __webpack_require__("77c6");
var feather_default = /*#__PURE__*/__webpack_require__.n(feather);

// EXTERNAL MODULE: ./node_modules/bootstrap-vue/esm/components/pagination/pagination.js + 1 modules
var pagination = __webpack_require__("26d2");

// EXTERNAL MODULE: ./node_modules/bootstrap-sweetalert/dist/sweetalert.js
var sweetalert = __webpack_require__("33fb");
var sweetalert_default = /*#__PURE__*/__webpack_require__.n(sweetalert);

// EXTERNAL MODULE: ./node_modules/vue-feather-icons/dist/vue-feather-icons.es.js
var vue_feather_icons_es = __webpack_require__("0a35");

// EXTERNAL MODULE: ./node_modules/sweetalert2/dist/sweetalert2.all.js
var sweetalert2_all = __webpack_require__("3d20");
var sweetalert2_all_default = /*#__PURE__*/__webpack_require__.n(sweetalert2_all);

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Gateway/AllApplication.vue?vue&type=script&lang=js&
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//



// import { BFormCheckbox } from 'bootstrap-vue'
//import { BPagination, BDropdown, BDropdownItem } from 'bootstrap-vue';

// import { BPagination } from 'bootstrap-vue'



// import { BModal } from 'bootstrap-vue';



/* harmony default export */ var AllApplicationvue_type_script_lang_js_ = ({
  name: "AllApplication",
  metaInfo: {
      titleTemplate: 'UCLan | All List'
  },
  components: {
    MainLayout: MainLayout["a" /* default */],
    BPagination: pagination["a" /* BPagination */],
    //BDropdown,
    //BDropdownItem,
    UploadIcon: vue_feather_icons_es["i" /* UploadIcon */],
    UserCheckIcon: vue_feather_icons_es["j" /* UserCheckIcon */],
  },
  data: () => {
    return {
      filterCountData: {},
      agencyList: [],
      listData: null,
      bv_status: [],
      flag: {
        show_agent_form: false,
      },
      form: {
        uni_course_level: {
          checked_all: false,
          agent_ids: [],
        },
      },
    };
  },
  methods: {
    async searchData() {
      this.getListData();
    },
    gotoIntakeWiseAgentListPage: function (item) {
      if (this.permission_check("intake_wise_agents")) {
        this.$router.push({
          name: "IntakeWiseAgentList",
          params: { id: this.hash_id(item.id) },
        });
      }
    },
    beforeStartCheck: function (currentDate, startDate) {
      if (currentDate < startDate) {
        return true;
      } else {
        return false;
      }
    },
    withinDeadlineCheck: function (currentDate, startDate, endDate) {
      if (currentDate >= startDate && currentDate <= endDate) {
        return true;
      } else {
        return false;
      }
    },
    verifiedCount: function (item) {
      const verfiedData = item.filter((data) => data.verified_at != null);
      return verfiedData.length;
    },
    unverifiedCount: function (item) {
      const verfiedData = item.filter((data) => data.verified_at == null);
      return verfiedData.length;
    },
    verification_status_name: function (row) {
      var ref = this;
      const status = ref.bv_status.find((item) => {
        if (item.id == row.bulk_verification_status_id) {
          return item;
        }
      });

      if (!status) {
        return "Loading ...";
      } else {
        return status.name;
      }
    },
    verification_status_color: function (row) {
      var ref = this;
      const status = ref.bv_status.find((item) => {
        if (item.id == row.bulk_verification_status_id) {
          return item;
        }
      });

      if (!status) {
        return "dark";
      } else {
        return status.color;
      }
    },
    statusDropdownDisable: function (dropdown, item) {
      if (
        dropdown.code == "uploaded_bulk_student" ||
        dropdown.code == "bulk_student_verified" ||
        item.bulk_verification_status_code == "bulk_student_verified"
      ) {
        return true;
      } else {
        return false;
      }
    },
    uni_course_level_insert_or_delete: async function (item) {
      var ref = this;
      var jq = ref.jq();
      try {
        var res = await jq.post(
          ref.url("api/v1/university/ajax/uni_course_level_insert_or_delete")
        );
        ref.alert(res.msg);
      } catch (err) {
        ref.alert(ref.err_msg(err), "error");
        item.mapped_with_uni = !item.mapped_with_uni;
      }
    },
    getListData: async function () {
      var ref = this;
      var jq = ref.jq();
      try {
        const params = Object.assign({}, { page: this.pagination.currentPage, per_page: this.pagination.perPage });
        ref.wait_me(".wait_me_list_data");
        var res = await jq.get(ref.url("api/v1/uclan/ajax/gateway_all_applications"), params);
        this.listData = res.data.map((item) => {
          const instakeStatus = Object.assign({}, item.intake_status, JSON.parse(item.intake_status.data));
          return Object.assign({}, item, JSON.parse(item.bulk_verification_status_data), { intake_status: instakeStatus });
        });
        this.paginationData(res);
        // console.log('this.listData', this.listData)
      } catch (err) {
        ref.alert(ref.err_msg(err), "error");
      } finally {
        ref.wait_me(".wait_me_list_data", "hide");
      }
    },
    getBulkStudentVerificationStatusList: async function () {
      var ref = this;
      var jq = ref.jq();
      try {
        var res = await jq.get(
          ref.url(
            "api/v1/university/ajax/get_bulk_student_verification_status_list"
          )
        );
        this.bv_status = res.data.bv_status.map((item) => {
          return Object.assign({}, item, JSON.parse(item.data));
        });

        // console.log('this.bv_status', this.bv_status)
      } catch (err) {
        ref.alert(ref.err_msg(err), "error");
      }
    },
    goto_bulk_import: function (item) {
      this.$router.push({
        name: "BulkVerficationUpload",
        params: { id: this.hash_id(item.id) },
      });
    },
    verify_bulk_students: async function (item) {

			var swal_confirm = sweetalert2_all_default.a.mixin({
				customClass: {
					confirmButton: 'btn btn-success mr-1',
					cancelButton: 'btn btn-light'
				},
				buttonsStyling: false
			});

			var {isConfirmed} = await swal_confirm.fire({
				title: 'Are you sure you want to auto verify the uploaded data?',
				text: 'This action will take time and can not be reverse or undo. Press Verify to start this operation or Cancel to close.',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Verify'
			});

			if(isConfirmed){

        var ref = this;
        var jq = ref.jq();

        ref.wait_me(".table-responsive");

        try {
          const params = Object.assign({}, { intake_id: item.id });
          jq.post(
            ref.url(
              "api/v1/uclan/ajax/intake_wise_bulk_agent_student_verify"
            ),
            params
          );

          ref.reload_to_all_lists();
          
        } catch (err) {
          ref.alert(ref.err_msg(err), "error");
        } finally {
          ref.wait_me(".table-responsive", "hide");
        }

      }
    },
    bulk_student_status_update: async function (item, dropdown) {
      var ref = this;
      var jq = ref.jq();

      if (dropdown.code == "upload_bulk_student") {
        this.$router.push({
          name: "BulkVerficationUpload",
          params: { id: this.hash_id(item.id) },
        });
      } else if (dropdown.code == "verify_bulk_student") {
        try {
          const params = Object.assign(
            {},
            { intake_id: item.id, status_id: dropdown.id }
          );
          var response = await jq.post(
            ref.url(
              "api/v1/university/ajax/intake_wise_bulk_agent_student_verify"
            ),
            params
          );
          this.getListData();
          // ref.alert(res.msg);
          sweetalert_default()("Bulk Student Verify!", response.msg, "success");
        } catch (err) {
          ref.alert(ref.err_msg(err), "error");
        }
      } else {
        try {
          const params = Object.assign(
            {},
            { id: item.id, bulk_verification_status_id: dropdown.id }
          );
          var res = await jq.post(
            ref.url("api/v1/university/ajax/update_bulk_student_verification"),
            params
          );
          this.getListData();
          // ref.alert(res.msg);
          sweetalert_default()("Bulk Student Verify!", res.msg, "success");
        } catch (err) {
          ref.alert(ref.err_msg(err), "error");
        }
      }
    },
    uni_course_level_email: async function () {
      this.$refs.invitation_confirmation.hide();

      var ref = this;
      var jq = this.jq();
      var url = ref.url("api/v1/university/ajax/uni_course_level_emails");

      try {
        ref.wait_me(".wait_me_list_data");
        var res = await jq.post(url, ref.form.uni_course_level);

        ref.form.uni_course_level.checked_all = false;
        ref.form.uni_course_level.agent_ids = [];
        ref.alert(res.msg);
      } catch (err) {
        ref.alert(ref.err_msg(err), "error");
      } finally {
        ref.wait_me(".wait_me_list_data", "hide");
      }
    },
    row_vstatus_check: function(row, code){
      return this.cn(row, 'verification_status.code', null) && row.verification_status.code==code
    },
    remove_imported_data: async function(intake){

			var swal_confirm = sweetalert2_all_default.a.mixin({
				customClass: {
					confirmButton: 'btn btn-danger mr-1',
					cancelButton: 'btn btn-light'
				},
				buttonsStyling: false
			});

			var {isConfirmed} = await swal_confirm.fire({
				title: 'Confirmation!',
				text: 'Do you want to remove this imported data.',
				icon: 'question',
				showCancelButton: true,
				confirmButtonText: 'Remove'
			});

			if(isConfirmed){

				var ref=this;
				var jq=ref.jq();
				var url=ref.url('api/v1/uclan/ajax/remove_imported_bulk_student_data');

				var form_data={
          intake_id: intake.id
				};

				try{

					ref.wait_me('.uni-comm-configs');
					var res=await jq.post(url, form_data);
					ref.alert(res.msg);
          ref.getListData();

				}catch(err){
					ref.alert(ref.err_msg(err), 'error');
				}finally{
					ref.wait_me('.uni-comm-configs', 'hide');
				}

			}

		},
    reload_to_all_lists: function(){

      sweetalert2_all_default.a.fire({
        title: 'Processing...',
        text: 'This process will take time. Meanwhile you can leave this page or visit other page.',
        showCancelButton: false,
        confirmButtonText: 'Ok',
				customClass: {
					confirmButton: 'btn btn-success',
				},
				buttonsStyling: false
      }).then(()=>{        
        this.getListData();
      });

    },
    getIntakeStatusCount: async function () {
        var ref=this;
        var jq=ref.jq();
        try {
            ref.wait_me('.intake-list-table');
            var res = await jq.get(ref.url('api/v1/university/ajax/get_university_intake_list'));
            this.filterCountData = res.data
        } catch (err) {
            ref.alert(ref.err_msg(err), 'error');
        }
        finally {
            ref.wait_me('.intake-list-table', 'hide');
        }
    },
    getStatusWiseIntakeListData: async function(status){

        var ref=this;
        var jq=ref.jq();

        try {
          const params = Object.assign({}, { page: this.pagination.currentPage, per_page: this.pagination.perPage, status: status });
          ref.wait_me(".wait_me_list_data");
          var res = await jq.get(ref.url("api/v1/uclan/ajax/gateway_all_applications"), params);
          this.listData = res.data.map((item) => {
            const instakeStatus = Object.assign({}, item.intake_status, JSON.parse(item.intake_status.data));
            return Object.assign({}, item, JSON.parse(item.bulk_verification_status_data), { intake_status: instakeStatus });
          });
          this.paginationData(res);
        } catch (err) {
          ref.alert(ref.err_msg(err), "error");
        } finally {
          ref.wait_me(".wait_me_list_data", "hide");
        }
    },
    remove_and_reupload_bulk_v_data: async function(intake){

      console.log(intake);

			var swal_confirm = sweetalert2_all_default.a.mixin({
				customClass: {
					confirmButton: 'btn btn-warning mr-1',
					cancelButton: 'btn btn-light'
				},
				buttonsStyling: false
			});

			var {isConfirmed} = await swal_confirm.fire({
				title: 'Confirmation!',
				html: `All previous auto verified data for the intake <strong>${intake.intake_name}</strong> will be deleted. To confirm re-upload process press <strong>Yes</strong>`,
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Yes'
			});

			if(isConfirmed){

				var ref=this;
				var jq=ref.jq();
				var url=ref.url('api/v1/uclan/ajax/remove_and_reupload_bulk_v_data');

				var form_data={
          intake_id: intake.id
				};

				try{

					ref.wait_me('.uni-comm-configs');
					var res=await jq.post(url, form_data);
					ref.alert(res.msg);

          ref.goto_bulk_import(intake);

				}catch(err){
					ref.alert(ref.err_msg(err), 'error');
				}finally{
					ref.wait_me('.uni-comm-configs', 'hide');
				}

			}

		}
  },
  computed: {
    store_countries: function () {
      return this.$store.state.site.countries;
    },
    treeselect_countries: function () {
      return this.store_countries.map((each) => {
        return {
          id: each.id,
          label: each.name,
        };
      });
    },
  },
  created: function () {
    this.setup_urls();
  },
  mounted: function () {
    feather_default.a.replace();
    this.getBulkStudentVerificationStatusList();
    this.getListData();
    this.getIntakeStatusCount()
  },
});

// CONCATENATED MODULE: ./components/SamsPayUclan/Gateway/AllApplication.vue?vue&type=script&lang=js&
 /* harmony default export */ var Gateway_AllApplicationvue_type_script_lang_js_ = (AllApplicationvue_type_script_lang_js_); 
// EXTERNAL MODULE: ./node_modules/vue-loader/lib/runtime/componentNormalizer.js
var componentNormalizer = __webpack_require__("2877");

// CONCATENATED MODULE: ./components/SamsPayUclan/Gateway/AllApplication.vue





/* normalize component */

var component = Object(componentNormalizer["a" /* default */])(
  Gateway_AllApplicationvue_type_script_lang_js_,
  render,
  staticRenderFns,
  false,
  null,
  null,
  null
  
)

/* harmony default export */ var AllApplication = __webpack_exports__["default"] = (component.exports);

/***/ })

}]);
//# sourceMappingURL=wc.common.5.js.map