((typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] = (typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] || []).push([[9],{

/***/ "9c37":
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
// ESM COMPAT FLAG
__webpack_require__.r(__webpack_exports__);

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js?{"cacheDirectory":"node_modules/.cache/vue-loader","cacheIdentifier":"a437c44c-vue-loader-template"}!./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Settings/Users.vue?vue&type=template&id=dd9732b6&
var render = function () {var _vm=this;var _h=_vm.$createElement;var _c=_vm._self._c||_h;return _c('section',{staticClass:"user-role"},[_c('main-layout',[_c('div',{staticClass:"content-header row"},[_c('div',{staticClass:"content-header-left col-md-9 col-12 mb-2"},[_c('div',{staticClass:"row breadcrumbs-top"},[_c('div',{staticClass:"col-12"},[_c('h5',{staticClass:"content-header-title float-left mt-50"},[_vm._v("Settings")]),_c('div',{staticClass:"breadcrumb-wrapper"},[_c('ol',{staticClass:"breadcrumb"},[_c('li',{staticClass:"breadcrumb-item"},[_c('router-link',{attrs:{"to":"/"}},[_vm._v("Dashboard")])],1),_c('li',{staticClass:"breadcrumb-item"},[_vm._v("Settings")]),_c('li',{staticClass:"breadcrumb-item active"},[_vm._v("Users")])])])])])])]),_c('div',{staticClass:"card"},[_c('div',{staticClass:"card-header d-block"},[_c('div',{staticClass:"row"},[_c('div',{staticClass:"col-6 col-md-6"},[_c('h3',[_vm._v("Users")]),_c('small',{staticClass:"cursor-pointer badge badge-pill badge-light-primary mr-1",domProps:{"innerHTML":_vm._s('Total - ' + _vm.getListTotalLength(_vm.listData))},on:{"click":function($event){return _vm.getListData()}}})]),_c('div',{staticClass:"col-6 text-right"},[_c('button',{staticClass:"btn btn-primary waves-effect waves-float waves-light",attrs:{"type":"button"},on:{"click":function($event){return _vm.toggle_right_sidebar_form()}}},[_c('i',{attrs:{"data-feather":"plus-square"}}),_vm._v(" Add New User ")])])])]),_c('div',{staticClass:"card-body p-0"},[_c('div',{staticClass:"table-responsive user-role-table"},[_c('table',{staticClass:"table table-hover"},[_c('thead',[_c('tr',[_c('th',[_vm._v("SL")]),_c('th',[_vm._v("Name")]),_c('th',[_vm._v("Email")]),_c('th',[_vm._v("Role")]),_c('th',[_vm._v("Active")]),_c('th',{staticClass:"text-center",attrs:{"width":"205"}},[_vm._v("Action")])])]),(_vm.listData && _vm.listData.length > 0)?_c('tbody',_vm._l((_vm.listData),function(item,index){return _c('tr',{key:index},[_c('td',{domProps:{"innerHTML":_vm._s(index + 1)}}),_c('td',[_c('span',{domProps:{"innerHTML":_vm._s(item.name)}})]),_c('td',[_c('span',{domProps:{"innerHTML":_vm._s(item.email)}})]),_c('td',[(item.user_role)?_c('span',{domProps:{"innerHTML":_vm._s(item.user_role.role.role_name)}}):_vm._e()]),_c('td',[(!_vm.is_super_admin(item))?_c('b-form-checkbox',{staticClass:"custom-control-success",attrs:{"id":'active'+item.id,"name":"check-button","switch":""},on:{"change":function($event){return _vm.updateActiveStatus(item)}},model:{value:(item.active),callback:function ($$v) {_vm.$set(item, "active", $$v)},expression:"item.active"}}):_vm._e()],1),_c('td',{staticClass:"text-center"},[(!_vm.is_super_admin(item))?_c('div',[_c('button',{staticClass:"btn btn-outline-info btn-sm",staticStyle:{"margin-right":"5px"},on:{"click":function($event){return _vm.editData(item)}}},[_c('edit-icon',{staticClass:"custom-class",attrs:{"size":"1.5x"}})],1),_c('button',{staticClass:"btn btn-outline-danger btn-sm",staticStyle:{"margin-right":"5px"},on:{"click":function($event){return _vm.deleteData(item, index)}}},[_c('trash-2-icon',{staticClass:"custom-class",staticStyle:{"color":"red"},attrs:{"size":"1.5x"}})],1)]):_vm._e()])])}),0):_c('tbody',[_c('tr',[_c('th',{staticClass:"text-center",attrs:{"colspan":"4"}},[(_vm.listData === null)?_c('span',[_vm._v("Processing...")]):_c('span',[_c('i',{staticClass:"fa fa-exclamation-triangle text-danger",attrs:{"aria-hidden":"true"}}),_vm._v(" Found no data. ")])])])])])])])]),_c('sidebar-form',{attrs:{"show_sidebar":_vm.flag.show_right_sidebar_form,"title":"Add New User Role"},on:{"toggle-sidebar":function($event){return _vm.toggle_right_sidebar_form()}}},[_c('div',{staticClass:"card-body add-edit-user"},[(!_vm.form.user.id)?_c('h5',{staticClass:"card-title text-primary"},[_vm._v("Add User")]):_vm._e(),(_vm.form.user.id)?_c('h5',{staticClass:"card-title text-primary"},[_vm._v("Edit User")]):_vm._e(),_c('div',{staticClass:"add_user_form"},[_c('div',{staticClass:"form-group"},[_c('label',{attrs:{"for":"name"}},[_c('b',[_vm._v("Name")]),_vm._v(" "),_c('span',{staticClass:"text-danger"},[_vm._v("*")])]),_c('input',{directives:[{name:"model",rawName:"v-model",value:(_vm.form.user.name),expression:"form.user.name"}],staticClass:"form-control",attrs:{"type":"text","id":"name","placeholder":"Enter name"},domProps:{"value":(_vm.form.user.name)},on:{"input":function($event){if($event.target.composing){ return; }_vm.$set(_vm.form.user, "name", $event.target.value)}}})]),_c('div',{staticClass:"form-group"},[_c('label',{attrs:{"for":"email"}},[_c('b',[_vm._v("Email")]),_vm._v(" "),_c('span',{staticClass:"text-danger"},[_vm._v("*")])]),_c('input',{directives:[{name:"model",rawName:"v-model",value:(_vm.form.user.email),expression:"form.user.email"}],staticClass:"form-control",attrs:{"type":"email","id":"email","placeholder":"Enter email"},domProps:{"value":(_vm.form.user.email)},on:{"input":function($event){if($event.target.composing){ return; }_vm.$set(_vm.form.user, "email", $event.target.value)}}})]),_c('div',{staticClass:"form-group"},[_c('label',{attrs:{"for":"role_id"}},[_c('b',[_vm._v("Role")]),_vm._v(" "),_c('span',{staticClass:"text-danger"},[_vm._v("*")])]),_c('treeselect',{attrs:{"options":_vm.roleList,"placeholder":"Select role","id":"role_id","autocomplete":"off"},model:{value:(_vm.form.user.role_id),callback:function ($$v) {_vm.$set(_vm.form.user, "role_id", $$v)},expression:"form.user.role_id"}})],1),(!_vm.form.user.id)?_c('button',{staticClass:"btn btn-success pull-right",attrs:{"type":"submit"},on:{"click":function($event){$event.preventDefault();return _vm.insertFormData()}}},[_vm._v("Save")]):_vm._e(),(_vm.form.user.id)?_c('button',{staticClass:"btn btn-success pull-right",attrs:{"type":"submit"},on:{"click":function($event){$event.preventDefault();return _vm.updateFormData()}}},[_vm._v("Update")]):_vm._e(),_c('button',{staticClass:"btn btn-outline-secondary",attrs:{"type":"button"},on:{"click":function($event){return _vm.formClose()}}},[_c('x-icon',{staticClass:"custom-class",attrs:{"size":"1.5x"}}),_vm._v(" Close")],1)])])])],1)],1)}
var staticRenderFns = []


// CONCATENATED MODULE: ./components/SamsPayUclan/Settings/Users.vue?vue&type=template&id=dd9732b6&

// EXTERNAL MODULE: ./components/SamsPayUclan/MainLayout.vue + 9 modules
var MainLayout = __webpack_require__("a467");

// EXTERNAL MODULE: ./node_modules/feather-icons/dist/feather.js
var feather = __webpack_require__("77c6");
var feather_default = /*#__PURE__*/__webpack_require__.n(feather);

// EXTERNAL MODULE: ./node_modules/@riophae/vue-treeselect/dist/vue-treeselect.cjs.js
var vue_treeselect_cjs = __webpack_require__("ca17");
var vue_treeselect_cjs_default = /*#__PURE__*/__webpack_require__.n(vue_treeselect_cjs);

// EXTERNAL MODULE: ./components/SidebarForm.vue + 4 modules
var SidebarForm = __webpack_require__("0c2a");

// EXTERNAL MODULE: ./node_modules/vue-feather-icons/dist/vue-feather-icons.es.js
var vue_feather_icons_es = __webpack_require__("0a35");

// EXTERNAL MODULE: ./node_modules/bootstrap-vue/esm/components/form-checkbox/form-checkbox.js + 1 modules
var form_checkbox = __webpack_require__("c3e6");

// EXTERNAL MODULE: ./node_modules/sweetalert2/dist/sweetalert2.all.js
var sweetalert2_all = __webpack_require__("3d20");
var sweetalert2_all_default = /*#__PURE__*/__webpack_require__.n(sweetalert2_all);

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Settings/Users.vue?vue&type=script&lang=js&
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//








// import swal from 'bootstrap-sweetalert';


/* harmony default export */ var Usersvue_type_script_lang_js_ = ({
    name: 'UserRole',
    metaInfo: {
        titleTemplate: 'UCLan | Users'
    },
    components:{
        MainLayout: MainLayout["a" /* default */],
        Treeselect: vue_treeselect_cjs_default.a,
        SidebarForm: SidebarForm["a" /* default */],
        EditIcon: vue_feather_icons_es["e" /* EditIcon */],
        Trash2Icon: vue_feather_icons_es["h" /* Trash2Icon */],
        XIcon: vue_feather_icons_es["m" /* XIcon */],
        BFormCheckbox: form_checkbox["a" /* BFormCheckbox */]
    },
    data:()=>{
        return {
            saveData: true,
            flag:{
                show_right_sidebar_form:false
            },
            form: {
                user: {
                    id: '',
                    name: '',
                    email: '',
                    // password: '',
                    role_id: null,
                }
            },
            listData: null,
            roleList:[],
            usersList:[]
        };
    },
    computed: {
    },
    created: async function(){
        this.setup_urls();
    },
    methods:{
        getListTotalLength: function (listData) {
            if (listData && listData.length) {
                return listData.length
            } else {
                return '0'
            }
        },
        toggle_right_sidebar_form: function(){
            this.flag.show_right_sidebar_form = !this.flag.show_right_sidebar_form;
            this.form.user = {}
        },
        update_reset: function () {
            this.form.user = {};
            this.flag.show_right_sidebar_form = !this.flag.show_right_sidebar_form;
        },
        formClose: function() {
            this.toggle_right_sidebar_form()
        },
        getListData: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.user-role-table');
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_uni_user_role_list'));
                if (res.data.list.length) {
                    this.listData = res.data.list.map(item => {
                        const objData = { active : item.active == 1 ? true : false }
                        return Object.assign({}, item, objData)
                    })
                } else {
                    this.listData = []
                }
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.user-role-table', 'hide');
            }
        },
        getRoleList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/uclan/ajax/get_university_active_role_list'));
                this.roleList = res.data.list.map(item => {
                    return {
                        id: item.id,
                        label: item.role_name,
                    }
                });

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        insertFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try {
                ref.wait_me('.add-edit-user');
                var res = await jq.post(ref.url('api/v1/uclan/ajax/add_user_with_role'), ref.form.user);
                this.getListData()
                ref.alert(res.msg);
                this.update_reset()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add-edit-user', 'hide');
            }
        },
        updateActiveStatus: async function (item) {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.wait_me_edit_form');
                var res = await jq.post(ref.url('api/v1/university/ajax/update_university_user_active_status'), item);
                ref.alert(res.msg);

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_edit_form', 'hide');
            }
        },
        updateFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.add-edit-user');
                var res = await jq.post(ref.url('api/v1/university/ajax/update_user_with_role'), ref.form.user);
                this.getListData()
                ref.alert(res.msg);
                this.update_reset()

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.add-edit-user', 'hide');
            }
        },
        editData: function (item) {
            this.toggle_right_sidebar_form()
            this.saveData = false

            const editItem = {
                id: item.id,
                name: item.name,
                email: item.email,
                role_id: item.user_role ? item.user_role.role_id : null,
            }

            this.form.user = JSON.parse(JSON.stringify(editItem))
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
        deleteDataConfirm: async function(item, index){

            var ref=this;
            var jq=ref.jq();

            var form_data={
                id: item.id
            }

            try{

                var res = await jq.post(
                    ref.url('api/v1/uclan/ajax/delete_user'), form_data
                );

                this.listData.splice(index, 1);
                ref.alert(res.msg);

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }

        },
        is_super_admin: function(user){
            let role_code=this.cn(user, 'user_role.role.role_code', null);
            if(role_code && role_code=='super_admin'){
                return true;
            }else return false;
        }
    },
    mounted: function(){
        feather_default.a.replace();
        this.getRoleList();
        this.getListData();
    }
});

// CONCATENATED MODULE: ./components/SamsPayUclan/Settings/Users.vue?vue&type=script&lang=js&
 /* harmony default export */ var Settings_Usersvue_type_script_lang_js_ = (Usersvue_type_script_lang_js_); 
// EXTERNAL MODULE: ./node_modules/vue-loader/lib/runtime/componentNormalizer.js
var componentNormalizer = __webpack_require__("2877");

// CONCATENATED MODULE: ./components/SamsPayUclan/Settings/Users.vue





/* normalize component */

var component = Object(componentNormalizer["a" /* default */])(
  Settings_Usersvue_type_script_lang_js_,
  render,
  staticRenderFns,
  false,
  null,
  null,
  null
  
)

/* harmony default export */ var Users = __webpack_exports__["default"] = (component.exports);

/***/ })

}]);
//# sourceMappingURL=wc.common.9.js.map