((typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] = (typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] || []).push([[7],{

/***/ "a0d8":
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
// ESM COMPAT FLAG
__webpack_require__.r(__webpack_exports__);

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js?{"cacheDirectory":"node_modules/.cache/vue-loader","cacheIdentifier":"a437c44c-vue-loader-template"}!./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Settings/AddEditRole.vue?vue&type=template&id=ff759632&
var render = function () {var _vm=this;var _h=_vm.$createElement;var _c=_vm._self._c||_h;return _c('section',{staticClass:"role-permit"},[_c('main-layout',[_c('div',{staticClass:"content-header row"},[_c('div',{staticClass:"content-header-left col-md-9 col-12 mb-2"},[_c('div',{staticClass:"row breadcrumbs-top"},[_c('div',{staticClass:"col-12"},[_c('h5',{staticClass:"content-header-title float-left mt-50"},[_vm._v("Settings")]),_c('div',{staticClass:"breadcrumb-wrapper"},[_c('ol',{staticClass:"breadcrumb"},[_c('li',{staticClass:"breadcrumb-item"},[_c('router-link',{attrs:{"to":"/"}},[_vm._v("Dashboard")])],1),_c('li',{staticClass:"breadcrumb-item"},[_vm._v("Settings")]),_c('li',{staticClass:"breadcrumb-item active"},[_c('router-link',{attrs:{"to":"/settings/role-permissions"}},[_vm._v("Role Permissions")])],1),_c('li',{staticClass:"breadcrumb-item active"},[_vm._v(_vm._s(_vm.form.role.id ? 'Edit Role' : 'Add New Role'))])])])])])])]),_c('section',{staticClass:"form-section"},[_c('div',{staticClass:"card"},[_c('div',{staticClass:"card-body"},[(!_vm.form.role.id)?_c('h5',{staticClass:"card-title text-primary"},[_vm._v("Add Role")]):_vm._e(),(_vm.form.role.id)?_c('h5',{staticClass:"card-title text-primary"},[_vm._v("Edit Role")]):_vm._e(),_c('div',{staticClass:"form-row add_role_form"},[_c('div',{staticClass:"col-6"},[_c('div',{staticClass:"form-group"},[_c('label',{attrs:{"for":"role_name"}},[_vm._v(" Role Name "),_c('span',{staticClass:"text-danger"},[_vm._v("*")])]),_c('input',{directives:[{name:"model",rawName:"v-model",value:(_vm.form.role.role_name),expression:"form.role.role_name"}],staticClass:"form-control",attrs:{"type":"text","id":"role_name","placeholder":"Enter role name"},domProps:{"value":(_vm.form.role.role_name)},on:{"input":function($event){if($event.target.composing){ return; }_vm.$set(_vm.form.role, "role_name", $event.target.value)}}})])])])])]),_c('div',{staticClass:"permits-cards"},_vm._l((_vm.list.permits),function(permit,index){return _c('div',{key:index,staticClass:"card mt-1"},[_c('div',{staticClass:"card-header border-bottom p-1"},[_c('b-form-checkbox',{staticClass:"custom-control-primary",attrs:{"value":permit.id},model:{value:(_vm.form.role.permit_ids),callback:function ($$v) {_vm.$set(_vm.form.role, "permit_ids", $$v)},expression:"form.role.permit_ids"}},[_c('strong',{staticClass:"text-primary",domProps:{"innerHTML":_vm._s(permit.permit_title)}})]),_c('b-form-checkbox',{staticClass:"custom-control-success",on:{"change":function($event){return _vm.select_all_with_childs(permit)}},model:{value:(permit.select_all),callback:function ($$v) {_vm.$set(permit, "select_all", $$v)},expression:"permit.select_all"}},[_vm._v(" Select All ")])],1),(permit.childs.length)?_c('div',{staticClass:"card-body p-1"},[(permit.childs.filter(function (item) { return item.type_id == 87; }).length)?_c('h5',[_vm._v("Page")]):_vm._e(),(permit.childs.filter(function (item) { return item.type_id == 87; }).length)?_c('div',{staticClass:"row border-bottom pb-1 mb-1"},_vm._l((permit.childs.filter(function (item) { return item.type_id == 87; })),function(child_permit){return _c('div',{key:child_permit.id,staticClass:"col-md-3"},[_c('b-form-checkbox',{staticClass:"custom-control-primary",attrs:{"value":child_permit.id},model:{value:(_vm.form.role.permit_ids),callback:function ($$v) {_vm.$set(_vm.form.role, "permit_ids", $$v)},expression:"form.role.permit_ids"}},[_c('span',{domProps:{"innerHTML":_vm._s(child_permit.permit_title)}})])],1)}),0):_vm._e(),(permit.childs.filter(function (item) { return item.type_id == 86; }).length)?_c('h5',{class:permit.childs.filter(function (item) { return item.type_id == 87; }).length ? 'mt-1' : ''},[_vm._v("Operation")]):_vm._e(),(permit.childs.filter(function (item) { return item.type_id == 86; }).length)?_c('div',{staticClass:"row"},_vm._l((permit.childs.filter(function (item) { return item.type_id == 86; })),function(child_permit){return _c('div',{key:child_permit.id,staticClass:"col-md-3"},[_c('b-form-checkbox',{staticClass:"custom-control-primary",attrs:{"value":child_permit.id},model:{value:(_vm.form.role.permit_ids),callback:function ($$v) {_vm.$set(_vm.form.role, "permit_ids", $$v)},expression:"form.role.permit_ids"}},[_c('span',{domProps:{"innerHTML":_vm._s(child_permit.permit_title)}})])],1)}),0):_vm._e()]):_vm._e()])}),0),_c('div',{staticClass:"card mt-1"},[_c('div',{staticClass:"card-body"},[_c('div',{staticClass:"row"},[_c('div',{staticClass:"col text-right"},[(!_vm.form.role.id)?_c('button',{staticClass:"btn btn-primary",attrs:{"type":"submit"},on:{"click":function($event){$event.preventDefault();return _vm.save_role()}}},[_vm._v("Submit")]):_vm._e(),(_vm.form.role.id)?_c('button',{staticClass:"btn btn-primary",attrs:{"type":"submit"},on:{"click":function($event){$event.preventDefault();return _vm.save_role()}}},[_vm._v("Update")]):_vm._e()])])])])])])],1)}
var staticRenderFns = []


// CONCATENATED MODULE: ./components/SamsPayUclan/Settings/AddEditRole.vue?vue&type=template&id=ff759632&

// EXTERNAL MODULE: ./components/SamsPayUclan/MainLayout.vue + 9 modules
var MainLayout = __webpack_require__("a467");

// EXTERNAL MODULE: ./node_modules/feather-icons/dist/feather.js
var feather = __webpack_require__("77c6");
var feather_default = /*#__PURE__*/__webpack_require__.n(feather);

// EXTERNAL MODULE: ./node_modules/bootstrap-vue/esm/components/form-checkbox/form-checkbox.js + 1 modules
var form_checkbox = __webpack_require__("c3e6");

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Settings/AddEditRole.vue?vue&type=script&lang=js&
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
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
// import { XIcon } from 'vue-feather-icons'
// import swal from 'bootstrap-sweetalert';

//import Swal from 'sweetalert2'

/* harmony default export */ var AddEditRolevue_type_script_lang_js_ = ({
    name: 'AddRole',
    components:{
        MainLayout: MainLayout["a" /* default */],
        // Treeselect,
        BFormCheckbox: form_checkbox["a" /* BFormCheckbox */],
        //BFormCheckboxGroup
        // SidebarForm,
        // EditIcon,
        // Trash2Icon,
        // XIcon,
    },
    data:()=>{
        return {
            list:{
                permits:[]
            },
            form: {
                role: {
                    id: '',
                    role_name: '',
                    role_code: '',
                    user_type_id: null,
                    permit_ids: [],
                    checked_all: true,
                }
            },
            listData: [],
            roleList:[],
            permitList:[],
            parentPermitList:[],
            withoutParentPermitList:[],
            userTypes:[],
        };
    },
    computed: {},
    created: async function(){
        this.setup_urls();
        if (this.$route.params.id) {
            this.roleId = this.hash_id(this.$route.params.id, false)[0]
        //    this.getEditingData(this.roleId)
        }
    },
    methods:{
        getUserTypeList: async function () {
            var ref=this;
            var jq=ref.jq();
            try {
                const params = { group_code: 'role_user_types' }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_statuses_by_groups'), params);

                this.userTypes = res.data.statuses.map(item => {
                    return {
                        id: item.id,
                        label: item.name,
                    }
                })
                this.userTypes.shift()
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        get_permits: async function () {

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/university/ajax/get_permits_by_user_type');

            try {
                ref.wait_me('.permits-cards');
                var res = await jq.get(url);
                ref.list.permits=res.data.permits;

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.permits-cards', 'hide');
            }



        },
        // insertFormData: async function () {

        //     var ref=this;
        //     var jq=ref.jq();
        //     try {
        //         ref.wait_me('.wait_me_insert_form');
        //         var res = await jq.post(ref.url('api/v1/university/ajax/add_role'), ref.form.role);
        //         this.$router.push('/settings/role-permit-list')
        //         ref.alert(res.msg);
        //         this.update_reset()

        //     } catch (err) {
        //         ref.alert(ref.err_msg(err), 'error');
        //     }
        //     finally {
        //         ref.wait_me('.wait_me_insert_form', 'hide');
        //     }
        // },
        save_role: async function () {

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/uclan/ajax/add_edit_role');

            try{
                ref.wait_me('.form-section');
                var res = await jq.post(url, ref.form.role);
                this.$router.push('/settings/role-permissions')
                ref.alert(res.msg);
                //this.update_reset()

            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.form-section', 'hide');
            }

        },
        select_all_with_childs: function(permit){

            var ref=this;
            var permit_ids=[];

            permit_ids.push(permit.id);

            if(permit.childs.length){
                permit.childs.forEach(row=>{
                    permit_ids.push(row.id);
                });
            }

            if(permit.select_all){
                ref.form.role.permit_ids=ref.form.role.permit_ids.concat(permit_ids);
            }else{
                ref.form.role.permit_ids=ref.form.role.permit_ids.filter(value => !permit_ids.includes(value));
            }


        },
        check_for_edit: async function(){

            var ref=this;

            if(this.$route.params.id){
                var role_id=this.hash_id(this.$route.params.id, false)[0];
                
                var jq=ref.jq();
                var url=ref.url('api/v1/university/ajax/get_role_item_by_id');

                try {

                    var res = await jq.get(url, { role_id: role_id });

                    ref.form.role.id = res.data.role.id;
                    ref.form.role.role_name = res.data.role.role_name;
                    ref.form.role.role_code = res.data.role.role_code;
                    ref.form.role.user_type_id = res.data.role.user_type_id;
                    ref.form.role.permit_ids = res.data.permit_ids

                } catch (err) {
                    ref.alert(ref.err_msg(err), 'error');
                }

            }            

        }
    },
    mounted: function(){
        feather_default.a.replace();
        this.getUserTypeList();
        this.check_for_edit();
        this.get_permits()
        //this.getParentPermitList();
    }
});

// CONCATENATED MODULE: ./components/SamsPayUclan/Settings/AddEditRole.vue?vue&type=script&lang=js&
 /* harmony default export */ var Settings_AddEditRolevue_type_script_lang_js_ = (AddEditRolevue_type_script_lang_js_); 
// EXTERNAL MODULE: ./node_modules/vue-loader/lib/runtime/componentNormalizer.js
var componentNormalizer = __webpack_require__("2877");

// CONCATENATED MODULE: ./components/SamsPayUclan/Settings/AddEditRole.vue





/* normalize component */

var component = Object(componentNormalizer["a" /* default */])(
  Settings_AddEditRolevue_type_script_lang_js_,
  render,
  staticRenderFns,
  false,
  null,
  null,
  null
  
)

/* harmony default export */ var AddEditRole = __webpack_exports__["default"] = (component.exports);

/***/ })

}]);
//# sourceMappingURL=wc.common.7.js.map