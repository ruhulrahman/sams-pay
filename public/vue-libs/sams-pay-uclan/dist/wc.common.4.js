((typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] = (typeof self !== 'undefined' ? self : this)["webpackJsonpwc"] || []).push([[4],{

/***/ "6500":
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
// ESM COMPAT FLAG
__webpack_require__.r(__webpack_exports__);

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js?{"cacheDirectory":"node_modules/.cache/vue-loader","cacheIdentifier":"a437c44c-vue-loader-template"}!./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Logout.vue?vue&type=template&id=3d1feff2&
var render = function () {var _vm=this;var _h=_vm.$createElement;var _c=_vm._self._c||_h;return _c('section',{staticClass:"logout"},[_c('main-layout',[_c('div',{staticClass:"container"},[_c('div',{staticClass:"row"},[_c('div',{staticClass:"col"},[_c('h3',{staticClass:"text-center text-primary"},[_vm._v(" Logging Out... ")])])])])])],1)}
var staticRenderFns = []


// CONCATENATED MODULE: ./components/SamsPayUclan/Logout.vue?vue&type=template&id=3d1feff2&

// EXTERNAL MODULE: ./components/SamsPayUclan/MainLayout.vue + 9 modules
var MainLayout = __webpack_require__("a467");

// EXTERNAL MODULE: ./node_modules/feather-icons/dist/feather.js
var feather = __webpack_require__("77c6");
var feather_default = /*#__PURE__*/__webpack_require__.n(feather);

// CONCATENATED MODULE: ./node_modules/cache-loader/dist/cjs.js??ref--0-0!./node_modules/vue-loader/lib??vue-loader-options!./components/SamsPayUclan/Logout.vue?vue&type=script&lang=js&
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//




/* harmony default export */ var Logoutvue_type_script_lang_js_ = ({
	name: 'Logout',
	components:{
		MainLayout: MainLayout["a" /* default */]
	},
	data:()=>{
		return {};
	},
	methods:{
		logout: async function(){

      var ref=this;
      var jq=ref.jq();
      var url=ref.url('api/v1/university/auth/logout');

      try{
          await jq.post(url);
      }catch(err){
          console.log(err);
      }

      localStorage.removeItem('uni_api_token');
			ref.$router.push('/');

		}
	},
	mounted: function(){
		feather_default.a.replace();
    this.logout();
	}
});

// CONCATENATED MODULE: ./components/SamsPayUclan/Logout.vue?vue&type=script&lang=js&
 /* harmony default export */ var SamsPayUclan_Logoutvue_type_script_lang_js_ = (Logoutvue_type_script_lang_js_); 
// EXTERNAL MODULE: ./node_modules/vue-loader/lib/runtime/componentNormalizer.js
var componentNormalizer = __webpack_require__("2877");

// CONCATENATED MODULE: ./components/SamsPayUclan/Logout.vue





/* normalize component */

var component = Object(componentNormalizer["a" /* default */])(
  SamsPayUclan_Logoutvue_type_script_lang_js_,
  render,
  staticRenderFns,
  false,
  null,
  null,
  null
  
)

/* harmony default export */ var Logout = __webpack_exports__["default"] = (component.exports);

/***/ })

}]);
//# sourceMappingURL=wc.common.4.js.map