<template>
<div>
<!-- Hero Start -->
<section class="bg-home d-flex align-items-center">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-6">
                <div class="me-lg-5">   
                    <img :src="url('vendor/landrick/images/user/login.svg')" class="img-fluid d-block mx-auto" alt="">
                </div>
            </div>

            <div v-show="flag.show_email_input" class="col-lg-5 col-md-6 animate__animated animate__slideInRight">
                <div class="card login-page bg-white shadow rounded border-0">
                    <div class="card-body">
                        <h4 class="card-title text-center">Login</h4>  
                        <div class="login-form mt-4">
                            <div class="row email-fields">
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <!-- <input type="email" class="form-control ps-5" placeholder="Email" name="email" required=""> -->
                                        <div class="form-icon position-relative">
                                            <i class="fa fa-user-o icon-sm icons"></i>
                                            <input type="email" class="form-control ps-5" placeholder="Email" name="email" v-model="form.login.email" v-on:keyup="enter_login_next"/>
                                        </div>
                                    </div>
                                </div><!--end col-->

                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Password <span class="text-danger">*</span></label>
                                        <!-- <input type="email" class="form-control ps-5" placeholder="Email" name="email" required=""> -->
                                        <div class="form-icon position-relative">
                                            <i class="fa fa-lock icon-sm icons"></i>
                                            <input type="password" class="form-control ps-5" placeholder="Password" name="password" v-model="form.login.password" v-on:keyup="enter_login"/>
                                        </div>
                                    </div>
                                </div>

                                <!-- <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Password <span class="text-danger">*</span></label>
                                        <div class="form-icon position-relative">
                                            <i data-feather="key" class="fea icon-sm icons"></i>
                                            <input type="password" class="form-control ps-5" placeholder="Password" required="">
                                        </div>
                                    </div>
                                </div> --><!--end col-->

                                <!-- <div class="col-lg-12">
                                    <div class="d-flex justify-content-between">
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                                <label class="form-check-label" for="flexCheckDefault">Remember me</label>
                                            </div>
                                        </div>
                                        <p class="forgot-pass mb-0"><a href="auth-re-password.html" class="text-dark fw-bold">Forgot password ?</a></p>
                                    </div>
                                </div> --><!--end col-->

                                <div class="col-lg-12 mb-4">
                                    <div class="d-grid">
                                        <!-- <button v-on:click="login_next()" type="button" class="btn btn-primary">Next</button> -->
                                        <button type="button" class="btn btn-primary" v-on:click="login()">Login</button>
                                    </div>
                                </div><!--end col-->
                            </div><!--end row-->
                        </div>
                    </div>
                </div><!---->
            </div> <!--end col-->

            <div v-show="flag.show_password_input" class="col-lg-5 col-md-6  animate__animated animate__slideInRight">
                <div class="card login-page bg-white shadow rounded border-0">
                    <div class="card-body">
                        <h5 class="card-title text-center">
                            <i class="fa fa-users fa-2x text-primary"></i>
                            <strong class="d-block" v-html="form.login.name"></strong>
                            <small>Please login by using your password.</small>
                        </h5>  
                        <div class="login-form mt-4">
                            <div class="row password-fields">
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Your Password <span class="text-danger">*</span></label>
                                        <!-- <input type="email" class="form-control ps-5" placeholder="Email" name="email" required=""> -->
                                        <div class="form-icon position-relative">
                                            <i class="fa fa-lock icon-sm icons"></i>
                                            <input type="password" class="form-control ps-5" placeholder="Password" name="password" v-model="form.login.password" v-on:keyup="enter_login"/>
                                        </div>
                                    </div>
                                </div><!--end col-->

                                <!-- <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Password <span class="text-danger">*</span></label>
                                        <div class="form-icon position-relative">
                                            <i data-feather="key" class="fea icon-sm icons"></i>
                                            <input type="password" class="form-control ps-5" placeholder="Password" required="">
                                        </div>
                                    </div>
                                </div> --><!--end col-->

                                <!-- <div class="col-lg-12">
                                    <div class="d-flex justify-content-between">
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                                <label class="form-check-label" for="flexCheckDefault">Remember me</label>
                                            </div>
                                        </div>
                                        <p class="forgot-pass mb-0"><a href="auth-re-password.html" class="text-dark fw-bold">Forgot password ?</a></p>
                                    </div>
                                </div> --><!--end col-->

                                <div class="col-lg-12 mb-4 text-end">
                                    <!-- <div class="d-grid"> -->
                                        <button type="button" class="btn me-2" v-on:click="login_go_back()">Go Back</button>
                                        <button type="button" class="btn btn-primary" v-on:click="login()">Login</button>
                                    <!-- </div> -->
                                </div><!--end col-->
                            </div><!--end row-->
                        </div>
                    </div>
                </div><!---->
            </div> <!--end col-->

        </div><!--end row-->
    </div> <!--end container-->
</section><!--end section-->
<!-- Hero End -->
</div>
</template>

<script>

export default{
	name: 'Login',
	data: function(){
		return {
			form:{
				login:{
					email:'',
					password:'',
                    auth_type: 'agent',
                    name:''
				}
			},
			flag:{
				show_email_input: true,
				show_password_input: false
			}
		}
	},
	methods:{
        reset_forms: function(){

            var form=this.form;
            form.login.email='';
            form.login.password='';

        },
		login_next: function(){
			var ref=this;

			var jq=ref.jq();
			//var url=ref.apiUrl('api/v1/agent/check-email');
            var url=ref.url('api/v1/home/ajax/crm_config_check_agent_email')
			var form_data={
				email: ref.form.login.email
			}

			ref.wait_me('.email-fields');

			jq.post(url, form_data, function(res){

                ref.alert(res.msg, 'info');

                ref.form.login.name=res.data.agent_name;

				ref.flag.show_email_input=false;
				ref.flag.show_password_input=true;

			}).fail(function(err){

				ref.alert(ref.err_msg(err), 'error');

			}).always(function(){
				ref.wait_me('.email-fields', 'hide');
			});
		},
        enter_login_next: function(e){
            if(e.key==='Enter' || e.keyCode===13) this.login_next();
        },
		login_go_back: function(){

            var ref=this;
            ref.flag.show_email_input=true;
            ref.flag.show_password_input=false;

		},
        login: function(){

            var ref=this;
            var jq=ref.jq();
            //var url=ref.apiUrl('api/v1/auth/login');
            var url=ref.url('api/v1/home/ajax/crm_config_agent_login');

            ref.wait_me('.email-fields');

            jq.post(url, ref.form.login, function(res){
                
                ref.alert(res.msg, 'success', ()=>{
                    ref.reset_forms();
                });

                //localStorage.setItem('jwt_token', res.data.jwt_token);
                //console.log(res);
                
                localStorage.setItem('api_token', res.data.api_token);
                ref.$store.commit('setApiToken', res.data.api_token);
                ref.ajax_setup();

                jq.get(ref.url('api/v1/agent/ajax/configs_site_info'), res=>{                    

                    ref.$store.commit('siteInfo', {
                        key: 'auth_user',
                        val: res.data.auth_user
                    });

                    ref.$store.commit('siteInfo', {
                        key: 'company',
                        val: res.data.company
                    });

                    ref.$router.push('/company');

                });
                

            }).fail(err=>{
                ref.alert(ref.err_msg(err), 'error');
            }).always(()=>{
                ref.wait_me('.email-fields', 'hide');
            });

        },
        enter_login: function(e){
            if(e.key==='Enter' || e.keyCode===13) this.login();            
        }
	},
	created: function(){

        this.setup_urls();
        localStorage.clear();
        this.ajax_setup();

	}
}

</script>