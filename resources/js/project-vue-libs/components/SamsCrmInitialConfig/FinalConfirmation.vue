<template>
<div>
	<div class="row">
		<div class="col">
			<div class="card">
				<div class="card-body text-center">
					<h1>
						<i class="fa fa-calendar-check-o" aria-hidden="true"></i>
					</h1>
					<h4>All step is completed successfully!.</h4>
					<h5>To confirm inital setup submission please press CONFIRMED button.</h5>
					<button class="btn btn-lg btn-soft-primary btn-pills" v-on:click="initial_setup_confirmed()">CONFIRMED</button>
				</div>
			</div>
		</div>
	</div>
</div>
</template>

<script>
	
	export default {
		props:[
			'base_url', 'api_token'
		],
		methods:{

			initial_setup_confirmed: function(){

				var ref=this;
				var jq=ref.jq();
				var url=ref.url('api/v1/agent/ajax/initial_setup_confirmed');

        ref.wait_me('.form-section');

				jq.post(url, function(res){

					ref.alert(res.msg, 'success', function(){
						window.location.href=ref.url('agent/dashboard');
					})

				}).fail(function(err){
					ref.alert(ref.err_msg(err), 'error');
				}).always(function(){
					ref.wait_me('.form-section', 'hide');
				});

			}

		}
	}

</script>