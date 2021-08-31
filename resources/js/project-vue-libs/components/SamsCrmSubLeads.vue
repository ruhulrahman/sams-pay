<template>
	<div class="page-content pr-0" style="padding-top: 90px !important;">
		<div class="container-fluid">

			<div class="lead-counter mb-3">
				<div class="form-row">                                                                                                                    
					<div class="col-lg-3 col-md-3">
						<div class="box-white m-0" style="height: 130px; font-size: 12px;">
							<strong>Sub Agent Leads</strong>
							<ul class="mt-2">
								<li>
									Today
									<strong class="pull-right">{{ sub_lead_header_counts.sub_agent_leads.today.source }}/{{ sub_lead_header_counts.sub_agent_leads.today.agent }}</strong>
								</li>
								<li>
									7 Days
									<strong class="pull-right">{{ sub_lead_header_counts.sub_agent_leads.seven_days.source }}/{{ sub_lead_header_counts.sub_agent_leads.seven_days.agent }}</strong>
								</li>
								<li>
									30 Days
									<strong class="pull-right">{{ sub_lead_header_counts.sub_agent_leads.thirty_days.source }}/{{ sub_lead_header_counts.sub_agent_leads.thirty_days.agent }}</strong>
								</li>
							</ul>
						</div>
					</div>

					<div class="col-lg-3 col-md-3">
						<div class="box-white m-0" style="height: 130px; font-size: 12px;">
							<strong>Top Destinations</strong>
							<ul class="mt-2">
								<li class="mt-1" v-for="(row, index) in sub_lead_header_counts.top_destinations">
									<img class="rounded-circle" v-bind:src="row.flag_img" style="height: 24px;">
									{{ row.name }}
									<strong class="pull-right" v-html="row.leads"></strong>
								</li>
							</ul>
						</div>
					</div>

					<div class="col-lg-3 col-md-3">
						<div class="box-white m-0" style="height: 130px; font-size: 12px;">
							<strong>Top Performing Sub-Agents</strong>
							<ul class="mt-2">
								<li class="mt-1" v-for="(row, index) in sub_lead_header_counts.top_subagents">
									<img class="rounded-circle" v-bind:src="row.img" style="height: 24px;">
									{{ limit_str(row.name, 20) }}
									<strong class="pull-right" v-html="row.leads"></strong>
								</li>
							</ul>
						</div>
					</div>

					<div class="col-lg-3 col-md-3">
						<div class="box-white m-0" style="height: 130px; font-size: 12px;">
							<strong>Status</strong>

							<div class="row">
								<div class="col-md-7"></div>
								<div class="col text-center px-0">
									<small>Today</small>
								</div>
								<div class="col text-center px-0">
									<small>30 Days</small>
								</div>
							</div>

							<div class="row">
								<div class="col-md-7">
									<span>New</span>
								</div>
								<div class="col text-center px-0">
									<strong v-html="sub_lead_header_counts.statuses.submitted.today"></strong>
								</div>
								<div class="col text-center px-0">
									<strong v-html="sub_lead_header_counts.statuses.submitted.thirty_days"></strong>
								</div>
							</div>

							<div class="row">
								<div class="col-md-7">
									<span>Approved</span>
								</div>
								<div class="col text-center px-0">
									<strong v-html="sub_lead_header_counts.statuses.approved.today"></strong>
								</div>
								<div class="col text-center px-0">
									<strong v-html="sub_lead_header_counts.statuses.approved.thirty_days"></strong>
								</div>
							</div>
							<div class="row">
								<div class="col-md-7">
									<span>On Hold</span>
								</div>
								<div class="col text-center px-0">
									<strong v-html="sub_lead_header_counts.statuses.on_hold.today"></strong>
								</div>
								<div class="col text-center px-0">
									<strong v-html="sub_lead_header_counts.statuses.on_hold.thirty_days"></strong>
								</div>
							</div>
							<div class="row">
								<div class="col-md-7">
									<span>Declined</span>
								</div>
								<div class="col text-center px-0">
									<strong v-html="sub_lead_header_counts.statuses.declined.today"></strong>
								</div>
								<div class="col text-center px-0">
									<strong v-html="sub_lead_header_counts.statuses.declined.thirty_days"></strong>
								</div>
							</div>

						</div>
					</div>

				</div>
			</div>

			<div class="box-white filter-section" style="margin-bottom: 4px; border-radius: 4px; padding: 0px;">

				<div class="filter_top_part">

				<div class="form-row">

					<div class="col-md-2 form-group">
						<label class="form-label">
							Given Name
						</label>
						<input type="text" class="form-control" placeholder="Write A Name Here" v-model="filters.given_name">
					</div>

					<div class="col-md-2 form-group">
						<label class="form-label">
							Family Name
						</label>
						<input type="text" class="form-control" placeholder="Write Name Here" v-model="filters.family_name">
					</div>

					<div class="col-md-2 form-group">
						<label class="form-label">
							Email
						</label>
						<input type="email" class="form-control" placeholder="Write an Email Address" v-model="filters.email">
						<span class="text-danger" id="email_exist"></span>
					</div>

					<div class="col-md-2 form-group">
						<label class="form-label">
							Phone
						</label>
						<input type="text" class="form-control" placeholder="Write a Phone Number" v-model="filters.phone">
					</div>

					<div class="col-md-4 form-group">
						<label class="form-label">
							Submission Date
						</label>
						<div class="input-group dateNicon">
							<flat-pickr
							v-model="filters.reg_date"
							:config="flatpickr_reg_date"                               
							class="form-control" 
							placeholder="Select Date Range"               
							name="date">
						</flat-pickr>
						<span class="input-group-addon">
							<span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
						</span>
					</div>
				</div>

			</div>

			<div class="form-row mt-2">

				<div class="col-lg-2 form-group">
					<label class="form-label semibold">
						Status
					</label>
					<select class="form-control" v-model="filters.sublead_status">
						<option value="">Select Status</option>
						<option v-for="(row, index) in lists.sublead_statuses" v-bind:key="index" v-bind:value="row.id" v-html="row.name"></option>
					</select>
				</div>

				<div class="col-lg-2 form-group">
					<label class="form-label semibold">
						Level
					</label>
					<select class="form-control" v-model="filters.course_level">
						<option value="">Select Level</option>
						<option v-for="(row, index) in lists.course_levels" v-bind:key="index" v-bind:value="row.id" v-html="row.name"></option>
					</select>
				</div>

				<div class="col-lg-2 form-group">
					<label class="form-label semibold">
						Destination
					</label>
					<select class="form-control" v-model="filters.destination">
						<option value="">Select Destination</option>
						<option v-for="(row, index) in lists.mkt_countries" v-bind:key="index" v-bind:value="row.id" v-html="row.name"></option>
					</select>
				</div>

				<div class="col-lg-2 form-group">
					<label class="form-label semibold">
						Office
					</label>
					<select class="form-control" v-model="filters.office">
						<option value="">Select Office</option>
						<option v-for="(row, index) in lists.offices" v-bind:key="index" v-bind:value="row.id" v-html="row.name"></option>
					</select>
				</div>

        <div class="col-lg-2">
          <div class="form-group">
            <label class="form-label">Sub-Agent Type</label>
              <div style="margin-top: 17px; display: flex;">
                <small class="pretty p-default p-curve" style="font-size: 12px !important;">
                    <input v-model="filters.subagent_type" type="radio" value="1"/>
                    <div class="state p-primary-o">
                        <label class="pretty-label">Sub-Agent</label>
                    </div>
                </small>

                <small class="pretty p-default p-curve" style="font-size: 12px !important;">
                    <input v-model="filters.subagent_type" type="radio" value="2"/>
                    <div class="state p-primary-o">
                        <label class="pretty-label">Referral</label>
                    </div>
                </small>
              </div>
          </div>
        </div>

				<div class="col-lg-2 form-group">
					<label class="form-label semibold">
						<span v-show="filters.subagent_type==2">Referral</span>
						<span v-show="filters.subagent_type!=2">Sub-Agent</span>
					</label>
					<select class="form-control" v-model="filters.sub_agent">
						<option value="">Select One</option>
						<option v-for="(row, index) in sub_agents" v-bind:key="index" v-bind:value="row.id" v-html="row.name"></option>
					</select>
				</div>

			</div> <!--End of row-->
		</div>

		<hr class="m-0 mb-2">

		<div class="counter_part my-1 px-2">
			<div class="left">
				<span class="mb-0"><span class="badge badge-primary" id="enroll_badge" style="background: none !important;font-size: 13px !important; font-weight: 500; padding: .5rem 0.2rem !important; color: #343434 !important;">Total Sub-Agent Leads <span class="badge badge-success ml-1" style="background: rgb(46, 17, 83); font-weight: 300; font-size: 10px !important; border-radius: 5px; padding: 3px 6px !important;letter-spacing: 0.5px;" v-html="sub_lead_header_counts.total_subleads"></span></span></span>
				<span class="mb-0"><span class="badge badge-primary" id="enroll_badge" style="background: none !important;font-size: 13px !important; font-weight: 500; padding: .5rem 0.2rem !important; color: #343434 !important;">Newly Applied <span class="badge badge-success ml-1" style="background: rgb(46, 17, 83); font-weight: 300; font-size: 10px !important; border-radius: 5px; padding: 3px 6px !important;letter-spacing: 0.5px;" v-html="sub_lead_header_counts.newly_applied"></span></span></span>
				<span class="mb-0"><span class="badge badge-primary" id="enroll_badge" style="background: none !important;font-size: 13px !important; font-weight: 500; padding: .5rem 0.2rem !important; color: #343434 !important;">Hold <span class="badge badge-success ml-1" style="background: rgb(46, 17, 83); font-weight: 300; font-size: 10px !important; border-radius: 5px; padding: 3px 6px !important;letter-spacing: 0.5px;" v-html="sub_lead_header_counts.on_hold"></span></span></span>
				<span class="mb-0"><span class="badge badge-primary" id="enroll_badge" style="background: none !important;font-size: 13px !important; font-weight: 500; padding: .5rem 0.2rem !important; color: #343434 !important;">Approved <span class="badge badge-success ml-1" style="background: rgb(46, 17, 83); font-weight: 300; font-size: 10px !important; border-radius: 5px; padding: 3px 6px !important;letter-spacing: 0.5px;" v-html="sub_lead_header_counts.approved"></span></span></span>
				<span class="mb-0"><span class="badge badge-primary" id="enroll_badge" style="background: none !important;font-size: 13px !important; font-weight: 500; padding: .5rem 0.2rem !important; color: #343434 !important;">Declined <span class="badge badge-success ml-1" style="background: rgb(46, 17, 83); font-weight: 300; font-size: 10px !important; border-radius: 5px; padding: 3px 6px !important;letter-spacing: 0.5px;" v-html="sub_lead_header_counts.declined"></span></span></span>
			</div>
			<div class="right text-right">
				<button type="submit" class="btn submit_button mr-1" v-on:click="fetch_sub_leads()">
					Search
				</button>
				<button class="btn cancel_button" v-on:click="reset_filter()">
					<i class="fa fa-refresh" aria-hidden="true"></i>
				</button>
			</div>
		</div>

	</div> <!--End of box white-->

	<div class="row">
		<div class="col-md-12 mt-3">
			<div class="table-responsive" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
				<table class="table table-bordered list_table" id="tbl_header">
					<thead>
						<tr style="width: 100%;">
							<th style="width: 3%;text-align: center;">SL</th>
							<th style="width: 7%;text-align: center;">Lead Ref</th>
							<th style="width: 8%;text-align: center;">Status</th>
							<th style="width: 24%;">Client Information</th>
							<th style="width: 13%;">Admission Preference</th>
							<th style="width: 11%;text-align: center;">Test Score</th>
							<th style="width: 5%;">Application</th>
              <th style="width: 5%;">Outstanding</th>
              <th style="width: 5%;text-align: center;">Status</th>
              <th style="width: 4%;text-align: center;">Action</th>
						</tr>
					</thead>
					<tbody>

						<template v-for="(row, index) in leads.data">
						<tr>
							<td class="text-center" v-html="row.sl"></td>

							<td class="text-center">

								<span v-html="row.query_number"></span>
								<br/>

								<a v-bind:href="url('agent/leads/full-profile/'+row.lead_id)" target="_blank" class="ref_no link_hover">
									<span v-html="row.file_number"></span>
								</a>

							</td>

							<td class="text-center potential_status_box">

								<div v-if="row.potential_status==1" class="potential_status fast_track"  v-tooltip="'Fast Track'">F</div>
								<div v-else-if="row.potential_status==2" class="potential_status regular" v-tooltip="'Regular'">R</div>
								<div v-else-if="row.potential_status==3" class="potential_status potential" v-tooltip="'Potential'">P</div>
								<div v-else-if="row.potential_status==6" class="potential_status not_prospective" v-tooltip="'Not Prospective'">N</div>
								<div v-else-if="row.potential_status==7" class="potential_status futute_lead" v-tooltip="'Future Lead'">F</div>
								<!-- <span v-else>N/A</span> -->

								<template v-for="(interest, interest_index) in row.lead_interest">
									<i v-if="interest==1" class="fa fa-star text-warning" style="color: rgb(241, 217, 90) !important"></i>
									<i v-else class="fa fa-star" style="color: #cccccc;"></i>
								</template>

							</td>


              <td>
                <strong style="color: #393b3e;font-size: 12px;" v-html="row.lead_name"></strong>
								<br>
								<span class="label_badge_radius" v-html="row.subagent_name"></span>
              </td>

							<td style="line-height: 20px;">

								<div class="img_box">
									<img v-for="flag in row.enroll_country_flags" v-bind:src="flag.url" class="circle_img" style="border: 1.5px solid #fff; margin-left: 0;" v-tooltip="flag.name">
									<!-- <span v-show="!row.enroll_country_flags.length">N/A</span> -->
								</div>

								<span v-for="edu_level in row.edu_levels" class="label_badge_radius" v-html="edu_level"></span>

								<!-- <span v-show="!row.edu_levels.length">N/A</span> -->

								<!-- <template v-if="row.start_date">
									&bull;
									<span class="start_date_label" v-html="row.start_date"></span>
								</template> -->

							</td>

							<td class="text-center">
								<template v-if="row.last_english_test">
									<span v-html="row.last_english_test.score"></span>
									<br>
									<span v-html="row.last_english_test.name"></span>
								</template>
							</td>

							<td class="text-center">
								<span v-html="row.enroll_pre_status"></span>
								&nbsp; |  &nbsp;
								<span v-html="row.all_enroll_count"></span>
							</td>

							<td class="text-center">
								<div class="round_wrapper">
									<div v-show="row.doc_req" class="round_box round_box_doc" v-tooltip="'Documents'">
										<i class="fa fa-file-text" aria-hidden="true"></i>
									</div>
									<div v-show="row.info_req" class="round_box round_box_info" v-tooltip="'Information'">
										<i class="fa fa-info" aria-hidden="true"></i>
									</div>
								</div>
							</td>

              <td class="text-center">
                <div class="btn-group">
                  <span class="btn btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 20px !important;padding: 1px 10px !important;font-size: 11px;font-weight: 400 !important;line-height: 1.3 !important;" id="status_btn">

	                   <span v-if="!row.sublead_status" class="text-info">New Query</span>
	                   <span v-else-if="row.sublead_status==1" class="text-success">New</span>
	                   <span  v-else-if="row.sublead_status==2" class="text-primary">Approved</span>
	                   <span v-else-if="row.sublead_status==3" class="text-warning" style="color: #a0b800 !important;">On Hold</span>
	                   <span v-else-if="row.sublead_status==4" class="text-danger">Decline</span>
	                   <span v-else-if="row.sublead_status==5" class="text-success">Re-Applied</span>

                  </span>

                  <div v-if="row.sublead_status!=2" class="dropdown-menu">
                    <button name="sublead_status" class="dropdown-item approved_status" v-on:click="open_sublead_status_from(row, 2)">
                    	Approved
                    </button>
                    <button name="sublead_status" class="dropdown-item" v-on:click="open_sublead_status_from(row, 3)">
                    	On Hold
                    </button>
                    <button name="sublead_status" class="dropdown-item"  v-on:click="open_sublead_status_from(row, 4)">
                    	Decline
                    </button>
                  </div>

                </div>
              </td>

							<td class="text-center">
								<a v-bind:href="url('agent/leads/full-profile/'+row.lead_id)" target="_blank" v-tooltip="'Full Profile'" style="border-bottom: none; font-size: large;">
									<span class="fa fa-search mr-1 action_button_hover"></span>
								</a>
							</td>

						</tr>
						<tr v-if="row.show_status_form">
							<td colspan="5"></td>
							<td colspan="7">
								<div class="form-row">
									<div class="col">
										<div class="alert alert-warning mb-0" role="alert">
										  <div class="text-center">
										  	<i class="fa fa-exclamation-triangle fa-2x text-warning" aria-hidden="true"></i><br>
										  	Press Yes to confirm No to cancel
										  </div>
										</div>
									</div>
								</div>
								<div v-if="row.new_sublead_status==3 || row.new_sublead_status==4" class="form-row mt-2">
									<div class="col">
										<label>Reason</label>
										<textarea rows="3" class="form-control" v-model="row.sublead_status_reason"></textarea>
									</div>
								</div>
								<div class="form-row mt-2">
									<div class="col text-right">
										<button type="button" class="btn btn-sm btn-primary mr-2" v-bind:disabled="row.sublead_status_updating" v-on:click="update_sublead_status(row)">
											<i v-show="row.sublead_status_updating" class="fa fa-refresh fa-spin" aria-hidden="true"></i>
											Yes
										</button>
										<button type="button" class="btn btn-sm btn-warning" v-on:click="close_sublead_status_form(row)">
											No
										</button>
									</div>
								</div>
							</td>
						</tr>
						</template>

						<tr v-show="!leads.data.length && !loading.leads">
							<td colspan="12" class="text-center">
								<span class="text-danger">No information available</span>
							</td>
						</tr>

						<tr v-show="loading.leads">
							<td colspan="12" class="text-center">
								<i class="fa fa-refresh fa-spin fa-3x" aria-hidden="true"></i>
							</td>
						</tr>

					</tbody>
				</table>

			<!-- <div class="text-center pagaination float-left">
				{{ $leads->appends(request()->all())->links() }}
			</div> -->

			<div class="text-center pagaination float-left mt-2">
				<nav class="vue-pagination-outer" aria-label="Page navigation">
					<paginate
					v-model="leads.current_page"
					:page-count="leads.last_page"
					:click-handler="change_page"
					:container-class="'vue-pagination'"
					:page-class="'page-item'"
					:page-link-class="'page-link'"
					:prev-class="'page-item'"
					:prev-link-class="'page-link'"
					:next-class="'page-item'"
					:next-link-class="'page-link'"
					:prev-text="'<<'"
    				:next-text="'>>'"
					>
				</paginate>
			</nav>
		</div>

	</div>

</div>
</div>

</div>
</div>
</template>

<script>

	import Paginate from 'vuejs-paginate'

	export default {
		name: 'sams-crm-sub-leads',
		props: ['base_url', 'api_token'],
		components: {
			'paginate': Paginate
		},
		data: function(){
			return {
				sub_lead_header_counts:{
					sub_agent_leads:{
						today: {
							agent: 0, source:0
						},
						seven_days: {
							agent: 0, source:0
						},
						thirty_days: {
							agent: 0,	source:0
						},
					},
					top_destinations:[],
					top_subagents:[],
					statuses:{
						submitted:{
							today: 0, thirty_days: 0
						},
						approved:{
							today: 0, thirty_days: 0
						},
						on_hold:{
							today: 0, thirty_days: 0
						},
						declined:{
							today: 0, thirty_days: 0
						},
					},
					total_subleads: 0,
					newly_applied: 0,
					on_hold: 0,
					approved: 0,
					declined: 0
				},
				lists:{
					mkt_countries:[],
					offices:[],
					sub_agents:[],
					course_levels:[],
					sublead_statuses:[],
					subagent_types:[]
				},
				filters:{
					given_name:'',
					family_name:'',
					email:'',
					phone:'',
					reg_date: '',
					sub_agent:'',
					date_of_birth:'',
					destination:'',
					course_level:'',
					office:'',
					sublead_status:'',
					subagent_type:''
				},
				flags:{
					show_advance_filter: false
				},
				flatpickr_reg_date:{
					mode: "range",
					maxDate : "today",
					dateFormat:"d M Y",
				},
				flatpickr_dob:{
					maxDate : "today",
					dateFormat:"d M Y",
				},
				leads:{
					data: [],
					last_page: 0,
					current_page: 0
				},
				loading:{
					leads: false
				}
			}
		},
		methods:{
			fetch_sub_leads_filter_data: function(){

				var ref=this;
				var url=ref.url('api/v1/agent/ajax/fetch_sub_leads_filter_data');
				var jq=ref.jq();

				jq.get(url, function(res){
					ref.lists=res.data;
				}).fail(function(err){
					ref.alert(ref.err_msg(err), 'error');
				});

			},
			reset_filter: function(){

				var f=this.filters;
				f.given_name='';
				f.family_name='';
				f.email='';
				f.phone='';
				f.reg_date='';
				f.sub_agent='';
				f.destination='';
				f.course_level='';
				f.office='';
				f.sublead_status='';
				f.subagent_type='';

				this.fetch_sub_leads();

			},
			fetch_sub_leads: function(){

				var ref=this;
				var url=ref.url('api/v1/agent/sub-agent-leads');
				var jq=ref.jq();

				ref.leads={
					data:[],
					last_page: 0,
					current_page: 0
				};

				var qstr={
					filter_data: ref.filters
				};

				ref.loading.leads=true;
				ref.wait_me('.filter-section');

				ref.fetch_sublead_header_counts();

				jq.get(url, qstr, function(res){
					ref.leads=res;
					
				}).fail(function(err){
					ref.alert(ref.err_msg(err), 'error');
				}).always(function(){
					ref.loading.leads=false;
					ref.wait_me('.filter-section', 'hide');
				});

			},
			fetch_sublead_header_counts: function(){

				var ref=this;
				var jq=ref.jq();
				var url=ref.url('api/v1/agent/ajax/fetch_sublead_header_counts');

				var qstr={
					filter_data: ref.filters
				};

				jq.get(url, qstr, function(res){
					ref.sub_lead_header_counts=res.data;
				}).fail(function(err){
					ref.alert(ref.err_msg(err), 'error');
				});

			},
			change_page: function(pageNum){

				//console.log(pageNum);

				var ref=this;
				var url=ref.url('api/v1/agent/sub-agent-leads');
				var jq=ref.jq();

				/*ref.leads={
					data:[],
					last_page: 0
				};*/

				var qstr={
					filter_data: ref.filters,
					page: pageNum
				};

				//ref.loading.leads=true;
				ref.wait_me('#tbl_header');

				jq.get(url, qstr, function(res){
					ref.leads=res;
				}).fail(function(err){
					ref.alert(ref.err_msg(err), 'error');
				}).always(function(){
					//ref.loading.leads=false;
					ref.wait_me('#tbl_header', 'hide');
				});

			},
			open_sublead_status_from: function(leads_row, status){

				leads_row.show_status_form=true;
				leads_row.new_sublead_status=status;

			},
			close_sublead_status_form: function(leads_row){

				leads_row.show_status_form=false;
				leads_row.new_sublead_status=null;
				leads_row.sublead_status_reason='';

			},
			update_sublead_status: function(leads_row){

				var ref=this;
				var jq=this.jq();
				var url=this.url('api/v1/agent/ajax/update_sublead_status');

				leads_row.sublead_status_updating=true;

				var form_data={
					status_id: leads_row.new_sublead_status,
					lead_id: leads_row.lead_id,
					reason: leads_row.sublead_status_reason
				};

				jq.post(url, form_data, function(res){

					ref.alert(res.msg);
					leads_row.sublead_status=res.data.sublead_status;
					leads_row.show_status_form=false;
					leads_row.new_sublead_status=null;
					leads_row.sublead_status_reason='';

				}).fail(function(err){
					ref.alert(ref.err_msg(err), 'error');					
				}).always(function(){
					leads_row.sublead_status_updating=false;
				});

			}

	}, //End of methods
	computed:{
		sub_agents: function(){

			var ref=this;
			ref.filters.sub_agent='';

			var result=[];

			if(ref.filters.subagent_type){
				result=ref.lists.sub_agents.filter(function(row){

					if(!ref.filters.office){
						return row.type==ref.filters.subagent_type;
					}else{
						return row.office_id==ref.filters.office && row.type==ref.filters.subagent_type;
					}
					
				});
			};

			return result;

		}
	},
	mounted:function(){

		var ref=this;

		ref.ajax_setup();

		ref.fetch_sub_leads_filter_data();
		ref.fetch_sublead_header_counts();
		ref.fetch_sub_leads();

	}
}
</script>