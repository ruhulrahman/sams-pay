((typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] = (typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] || []).push([[6],{

/***/ "4255":
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
// ESM COMPAT FLAG
__webpack_require__.r(__webpack_exports__);

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js?{"cacheDirectory":"node_modules/.cache/vue-loader","cacheIdentifier":"a437c44c-vue-loader-template"}!./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Settings/RolePermissions.vue?vue&type=template&id=120fb196&
var render = function () {var _vm=this;var _h=_vm.$createElement;var _c=_vm._self._c||_h;return _c('section',{staticClass:"role-permit"},[_c('main-layout',[_c('div',{staticClass:"content-header row"},[_c('div',{staticClass:"content-header-left col-md-9 col-12 mb-2"},[_c('div',{staticClass:"row breadcrumbs-top"},[_c('div',{staticClass:"col-12"},[_c('h5',{staticClass:"content-header-title float-left mt-50"},[_vm._v("Settings")]),_c('div',{staticClass:"breadcrumb-wrapper"},[_c('ol',{staticClass:"breadcrumb"},[_c('li',{staticClass:"breadcrumb-item"},[_c('router-link',{attrs:{"to":"/"}},[_vm._v("Dashboard")])],1),_c('li',{staticClass:"breadcrumb-item"},[_vm._v("Settings")]),_c('li',{staticClass:"breadcrumb-item active"},[_vm._v("Role Permissions")])])])])])])]),_c('div',{staticClass:"card"},[_c('div',{staticClass:"card-header d-block"},[_c('div',{staticClass:"row"},[_c('div',{staticClass:"col-6 col-md-6"},[_c('h3',[_vm._v("Role Permissions")])]),_c('div',{staticClass:"col-6 text-right"},[_c('router-link',{staticClass:"btn btn-primary waves-effect waves-float waves-light",attrs:{"to":"/settings/add-edit-role","type":"button"}},[_c('i',{attrs:{"data-feather":"plus-square"}}),_vm._v(" Add New Role ")])],1)])]),_c('div',{staticClass:"card-body p-0"},[_c('div',{staticClass:"table-responsive role-permit-table"},[_c('table',{staticClass:"table table-hover"},[_c('thead',[_c('tr',[_c('th',[_vm._v("SL")]),_c('th',[_vm._v("Role")]),_c('th',[_vm._v("Role Code")]),_c('th',[_vm._v("Active")]),_c('th',{staticClass:"text-center",attrs:{"width":"205"}},[_vm._v("Action")])])]),(_vm.listData && _vm.listData.length > 0)?_c('tbody',_vm._l((_vm.listData),function(item,index){return _c('tr',{key:index},[_c('td',{domProps:{"innerHTML":_vm._s(index + 1)}}),_c('td',[_c('span',{domProps:{"innerHTML":_vm._s(item.role_name)}})]),_c('td',[_c('span',{domProps:{"innerHTML":_vm._s(item.role_code)}})]),_c('td',[(item.role_type=='general')?_c('b-form-checkbox',{staticClass:"custom-control-success",attrs:{"id":'active'+item.id,"name":"check-button","switch":""},on:{"change":function($event){return _vm.updateActiveStatus(item)}},model:{value:(item.active),callback:function ($$v) {_vm.$set(item, "active", $$v)},expression:"item.active"}}):_vm._e()],1),_c('td',{staticClass:"text-center"},[(item.role_type=='general')?_c('div',[_c('button',{staticClass:"btn btn-outline-info btn-sm",staticStyle:{"margin-right":"5px"},on:{"click":function($event){return _vm.editData(item)}}},[_c('edit-icon',{staticClass:"custom-class",attrs:{"size":"1.5x"}})],1),_c('button',{staticClass:"btn btn-outline-danger btn-sm",staticStyle:{"margin-right":"5px"},on:{"click":function($event){return _vm.deleteData(item, index)}}},[_c('trash-2-icon',{staticClass:"custom-class",staticStyle:{"color":"red"},attrs:{"size":"1.5x"}})],1)]):_vm._e()])])}),0):_c('tbody',[_c('tr',[_c('th',{staticClass:"text-center",attrs:{"colspan":"6"}},[(_vm.listData === null)?_c('span',[_vm._v("Processing...")]):_c('span',[_c('i',{staticClass:"fa fa-exclamation-triangle text-danger",attrs:{"aria-hidden":"true"}}),_vm._v(" Found no data. ")])])])])])])])])])],1)}
var staticRenderFns = []


// CONCATENATED MODULE: ./components/SamsPayUclan/Settings/RolePermissions.vue?vue&type=template&id=120fb196&

// EXTERNAL MODULE: ./components/SamsPayUclan/MainLayout.vue + 9 modules
var MainLayout = __webpack_require__("a467");

// EXTERNAL MODULE: ./node_modules/feather-icons/dist/feather.js
var feather = __webpack_require__("77c6");
var feather_default = /*#__PURE__*/__webpack_require__.n(feather);

// EXTERNAL MODULE: ./node_modules/vue-feather-icons/dist/vue-feather-icons.es.js
var vue_feather_icons_es = __webpack_require__("0a35");

// EXTERNAL MODULE: ./node_modules/sweetalert2/dist/sweetalert2.all.js
var sweetalert2_all = __webpack_require__("3d20");
var sweetalert2_all_default = /*#__PURE__*/__webpack_require__.n(sweetalert2_all);

// EXTERNAL MODULE: ./node_modules/bootstrap-vue/esm/components/form-checkbox/form-checkbox.js + 1 modules
var form_checkbox = __webpack_require__("c3e6");

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Settings/RolePermissions.vue?vue&type=script&lang=js&
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//




// import Treeselect from '@riophae/vue-treeselect';
// import SidebarForm from '../../SidebarForm.vue';

// import swal from 'bootstrap-sweetalert';



/* harmony default export */ var RolePermissionsvue_type_script_lang_js_ = ({
    name: 'RolePermissions',
    metaInfo: {
        titleTemplate: 'UCLan | Role Permissions'
    },
    components:{
        MainLayout: MainLayout["a" /* default */],
        // Treeselect,
        // SidebarForm,
        EditIcon: vue_feather_icons_es["e" /* EditIcon */],
        Trash2Icon: vue_feather_icons_es["h" /* Trash2Icon */],
        // XIcon,
        BFormCheckbox: form_checkbox["a" /* BFormCheckbox */]
    },
    data:()=>{
        return {
            saveData: true,
            flag:{
                show_right_sidebar_form:false
            },
            form: {
                role_permit: {
                    id: '',
                    permit_id: null,
                    role_id: null,
                }
            },
            listData: null,
            roleList:[],
            permitList:[]
        };
    },
    computed: {
    },
    created: async function(){
        this.setup_urls();
    },
    methods:{
        updateActiveStatus: async function (item) {

            var ref=this;
            var jq=ref.jq();
            try{
                var res = await jq.post(ref.url('api/v1/university/ajax/update_role_active_status'), item);
                ref.alert(res.msg);

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        toggle_right_sidebar_form: function(){
            this.flag.show_right_sidebar_form = !this.flag.show_right_sidebar_form;
            this.form.role_permit = {}
        },
        update_reset: function () {
            this.form.role_permit = {};
            this.flag.show_right_sidebar_form = !this.flag.show_right_sidebar_form;
        },
        formClose: function() {
            this.toggle_right_sidebar_form()
        },
        getListData: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.role-permit-table');
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_role_permit_list'));
                this.listData = res.data.list.map(item => {
                    const objData = { active : item.active == 1 ? true : false }
                    return Object.assign({}, item, objData)
                })
                // console.log('this.listData', this.listData)
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.role-permit-table', 'hide');
            }
        },
        getRoleList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                const params = { group_code: 'role_user_types' }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_statuses_by_groups'), params);
                const userTypeList = res.data.statuses.filter(item => item.code == 'role_user_type_university')

                if(userTypeList[0] && userTypeList[0].roles){

                    this.roleList = userTypeList[0].roles.map(item => {
                        return {
                            id: item.id,
                            label: item.role_name
                        }
                    });

                }else{
                    this.roleList=[];
                }

            } catch (err) {
                // console.log('here...');
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getPermitList: async function () {
            var ref=this;
            var jq=ref.jq();
            var res = await jq.get(ref.url('api/v1/university/ajax/get_permits_list'));
            this.permitList = res.data.list.map(item => {
                return {
                    id: item.id,
                    label: item.permit_name
                }
            })
        },
        insertFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.wait_me_insert_form');
                var res = await jq.post(ref.url('api/v1/uclan/ajax/add_role_permit'), ref.form.role_permit);
                this.getListData()
                ref.alert(res.msg);
                this.update_reset()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_insert_form', 'hide');
            }
        },
        updateFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.wait_me_edit_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/update_role_permit'), ref.form.role_permit);
                this.getListData()
                ref.alert(res.msg);
                this.update_reset()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_edit_form', 'hide');
            }
        },
        editData: function (item) {
            this.$router.push({ name: 'AddEditRole', params: { id: this.hash_id(item.id) } })
            // this.toggle_right_sidebar_form()
            // this.saveData = false

            // this.form.role_permit = JSON.parse(JSON.stringify(item))
        },
        deleteData: async function (item, index) {

            const swalWithBootstrapButtons = sweetalert2_all_default.a.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Delete!',
                html: "Are you sure to delete?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    this.deleteDataConfirm(item, index)
                }
            })
        },
        deleteDataConfirm: async function (item, index) {
            var ref=this;
                var jq=ref.jq();
                try {
                    var res = await jq.get(ref.url('api/v1/university/ajax/delete_role_permit'), item);
                    this.listData.splice(index, 1)
                    ref.alert(res.msg)
                } catch (err) {
                    ref.alert(ref.err_msg(err), 'error');
                }
        },
        getRelatedPermissions: function (permissions, type_id = 87) {
            console.log('permissions', permissions)
            return permissions.filter(item => {
                return item.permit.type_id == type_id
            })
        },
    },
    mounted: function(){
        feather_default.a.replace();
        this.getPermitList();
        this.getRoleList();
        this.getListData();
    }
});

// CONCATENATED MODULE: ./components/SamsPayUclan/Settings/RolePermissions.vue?vue&type=script&lang=js&
 /* harmony default export */ var Settings_RolePermissionsvue_type_script_lang_js_ = (RolePermissionsvue_type_script_lang_js_); 
// EXTERNAL MODULE: ./node_modules/vue-loader/lib/runtime/componentNormalizer.js
var componentNormalizer = __webpack_require__("2877");

// CONCATENATED MODULE: ./components/SamsPayUclan/Settings/RolePermissions.vue





/* normalize component */

var component = Object(componentNormalizer["a" /* default */])(
  Settings_RolePermissionsvue_type_script_lang_js_,
  render,
  staticRenderFns,
  false,
  null,
  null,
  null
  
)

/* harmony default export */ var RolePermissions = __webpack_exports__["default"] = (component.exports);

/***/ })

}]);
//# sourceMappingURL=wc.common.6.js.map