<template>
	<div class="page-content pr-0" style="padding-top: 90px !important;">
		<div class="container-fluid">

			<div class="box-white filter-section" style="margin-bottom: 4px;background: #fbfbfb !important; border-radius: 5px;padding-top: 5px; padding-left: 10px; padding-right: 10px; padding-bottom: 10px;">

				<div class="form-row mt-2">

					<div class="col-md-3 form-group">
						<label class="form-label">
							Registration Date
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

				<div class="col-md-3 form-group">
					<label class="form-label">
						Converted Date
					</label>
					<div class="input-group dateNicon">
						<flat-pickr
						v-model="filters.conversion_date"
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

			<div class="col-lg-2 form-group">
				<label class="form-label semibold" for="start_date">
					Start Date
				</label>

				<div class="input-group">

					<select class="form-control" v-model="filters.start_month">
						<option value="">Month</option>
						<option v-for="(value, index) in lists.start_months" v-bind:key="index" v-bind:value="index" v-html="value"></option>
					</select>

					<select class="form-control" v-model="filters.start_year">
						<option value="">Year</option>
						<option v-for="(value, index) in lists.start_years" v-bind:key="index" v-bind:value="value" v-html="value"></option>
					</select>

				</div>
			</div>

			<div class="col-md-4 form-group mt-3 text-right">

				<button type="button" class="btn btn-inline btn-info btn-sm ladda-button vue-search mr-1" style="height: 30px;" v-on:click="fetch_direct_leads()">
					Search
				</button>

				<button type="button" class="btn btn-rounded btn-inline btn-warning btn-sm mr-1" v-on:click="reset_filter()">
					Clear
				</button>

				<button type="button" class="btn btn-rounded btn-inline btn-info btn-sm mr-1" v-on:click="toggle_advance_filter()">
					Advanced Search
					<i class="fa fa-filter ml-1"></i>
				</button>

			</div>

		</div> <!--End of row-->

		<div id="advance-filter" v-show="flags.show_advance_filter">

			<hr class="m-0 mb-2">

			<div class="form-row">

				<div class="col-md-4 form-group">
					<label for="supervisor" class="form-label semibold">
						Counsellor
					</label>
					<select v-model="filters.counsellor_id" class="form-control" style="color: #8e9faf!important;">
						<option value="">Choose one..</option>
						<option v-for="(row, index) in lists.counsellors" v-bind:key="row.id" v-bind:value="row.id" v-html="row.name"></option>
					</select>
				</div>

				<div class="col-md-4 form-group">
					<label class="form-label semibold">
						Sub Agent
					</label>
					<select v-model="filters.sub_agent" class="form-control" style="color: #8e9faf!important;">
						<option value="">Choose one..</option>
						<option v-for="(row, index) in lists.sub_agents" v-bind:key="row.id" v-bind:value="row.id" v-html="row.name"></option>
					</select>
				</div>

				<div class="col-md-4">
					<label class="form-label semibold">
						Date Of Birth
					</label>
					<div class="input-group dateNicon">
						<flat-pickr
						v-model="filters.date_of_birth"
						:config="flatpickr_dob"                                                    
						class="form-control" 
						placeholder="Select Date"               
						name="date">
					</flat-pickr>
					<span class="input-group-addon">
						<span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
					</span>
				</div>
			</div>

		</div> <!--Advanced filter first row-->

		<div class="form-row">

			<div class="col-md-3 form-group">
				<label class="form-label">
					Given Name
				</label>
				<input type="text" class="form-control" placeholder="Write A Name Here" v-model="filters.given_name">
			</div>

			<div class="col-md-3 form-group">
				<label class="form-label">
					Family Name
				</label>
				<input type="text" class="form-control" placeholder="Write Name Here" v-model="filters.family_name">
			</div>

			<div class="col-md-3 form-group">
				<label class="form-label">
					Email
				</label>
				<input type="email" class="form-control" placeholder="Write an Email Address" v-model="filters.email">
				<span class="text-danger" id="email_exist"></span>
			</div>

			<div class="col-md-3 form-group">
				<label class="form-label">
					Phone
				</label>
				<input type="text" class="form-control" placeholder="Write a Phone Number" v-model="filters.phone">
			</div>
			
		</div>

		<div class="form-row mb-3">

			<div class="col-md-2">
				<label class="form-label semibold">
					Destination
				</label>
				<input type="text" class="form-control" placeholder="Type Country Name/Select Below" v-model="finds.destination">
				<section class="check_overflow_div mt-2">
					<div class="row">
						<div class="col-md-12 col-sm-12">
							<div class="scrollDesign" style="overflow-y: auto;max-height: 130px;">

								<small style="font-size: 12px !important;" v-for="(row, index) in mkt_countries" v-bind:key="index" class="pretty p-default p-curve d-block mt-2">
									<input type="checkbox" v-model="filters.destination" v-bind:value="row.id"/>
									<div class="state p-primary">
										<label class="pretty-label" v-html="limit_str(row.name, 25)"></label>
									</div>
								</small>

							</div>
						</div>
					</div>
					<!--.row-->
				</section>
			</div>

			<div class="col-md-3">
				<label class="form-label semibold">
					Nationality
				</label>
				<input type="text" class="form-control" placeholder="Type Country Name/Select Below" v-model="finds.nationality">
				<section class="check_overflow_div mt-2">
					<div class="row">
						<div class="col-md-12 col-sm-12">
							<div class="scrollDesign" style="overflow-y: auto;max-height: 130px;">

								<small style="font-size: 12px !important;" v-for="(row, index) in nationalities" v-bind:key="index" class="pretty p-default p-curve d-block mt-2">
									<input type="checkbox" v-model="filters.nationality" v-bind:value="row.id"/>
									<div class="state p-primary">
										<label class="pretty-label" v-html="limit_str(row.name, 25)"></label>
									</div>
								</small>

							</div>
						</div>
					</div>
					<!--.row-->
				</section>
			</div>

			<div class="col-md-2">
				<label class="form-label semibold">
					Office
				</label>
				<input type="text" class="form-control" placeholder="Select From Below" v-model="finds.office">
				<section class="check_overflow_div mt-2">
					<div class="row">
						<div class="col-md-12 col-sm-12">
							<div class="scrollDesign" style="overflow-y: auto;max-height: 130px;">

								<small style="font-size: 12px !important;" v-for="(row, index) in offices" v-bind:key="index" class="pretty p-default p-curve d-block mt-2">
									<input type="checkbox" v-model="filters.office" v-bind:value="row.id"/>
									<div class="state p-primary">
										<label class="pretty-label" v-html="limit_str(row.name, 25)"></label>
									</div>
								</small>

							</div>
						</div>
					</div>
					<!--.row-->
				</section>
			</div>

			<div class="col-md-3">
				<label class="form-label semibold">
					Course Level
				</label>
				<input type="text" class="form-control" placeholder="Select From Below" v-model="finds.course_level">
				<section class="check_overflow_div mt-2">
					<div class="row">
						<div class="col-md-12 col-sm-12">
							<div class="scrollDesign" style="overflow-y: auto;max-height: 130px;">

								<small style="font-size: 12px !important;" v-for="(row, index) in course_levels" v-bind:key="index" class="pretty p-default p-curve d-block mt-2">
									<input type="checkbox" v-model="filters.course_level" v-bind:value="row.id"/>
									<div class="state p-primary">
										<label class="pretty-label" v-html="limit_str(row.name, 25)"></label>
									</div>
								</small>

							</div>
						</div>
					</div>
					<!--.row-->
				</section>
			</div>

			<div class="col-md-2">
				<label class="form-label semibold">
					Channel
				</label>
				<input type="text" class="form-control" placeholder="Select From Below" v-model="finds.channel">
				<section class="check_overflow_div mt-2">
					<div class="row">
						<div class="col-md-12 col-sm-12">
							<div class="scrollDesign" style="overflow-y: auto;max-height: 130px;">

								<small style="font-size: 12px !important;" v-for="(row, index) in channels" v-bind:key="index" class="pretty p-default p-curve d-block mt-2">
									<input type="checkbox" v-model="filters.channel" v-bind:value="row.id"/>
									<div class="state p-primary">
										<label class="pretty-label" v-html="limit_str(row.name, 25)"></label>
									</div>
								</small>

							</div>
						</div>
					</div>
					<!--.row-->
				</section>
			</div>

		</div> <!--Advanced filter second row-->

		<div class="form-row mb-3">

			<div class="col-md-2">
				<label class="form-label semibold border_heading">
					Funding Status
				</label>
				<section class="check_overflow_div mt-2">
					<div class="row">
						<div class="col-md-12 col-sm-12">
							<small style="font-size: 12px !important;" v-for="(row, index) in lists.funding_statuses" v-bind:key="index" class="pretty p-default p-curve d-block mt-2">
								<input type="checkbox" v-model="filters.funding_status" v-bind:value="row.id"/>
								<div class="state p-primary">
									<label class="pretty-label" v-html="limit_str(row.name, 30)"></label>
								</div>
							</small>
						</div>
					</div>
					<!--.row-->
				</section>
			</div>

			<div class="col-md-2">
				<label class="form-label semibold border_heading">
					Status
				</label>
				<section class="check_overflow_div mt-2">
					<div class="row">
						<div class="col-md-12 col-sm-12">
							<small style="font-size: 12px !important;" v-for="(row, index) in lists.potential_statuses" v-bind:key="index" class="pretty p-default p-curve d-block mt-2">
								<input type="checkbox" v-model="filters.potential_status" v-bind:value="row.id"/>
								<div class="state p-primary">
									<label class="pretty-label" v-html="limit_str(row.name, 30)"></label>
								</div>
							</small>
						</div>
					</div>
					<!--.row-->
				</section>
			</div>

			<div class="col-md-2">
				<label class="form-label semibold border_heading">
					Ratings
				</label>
				<section class="check_overflow_div mt-2">
					<div class="row">
						<div class="col-md-12 col-sm-12">
							<small style="font-size: 12px !important;" v-for="(row, index) in lists.ratings" v-bind:key="index" class="pretty p-default p-curve d-block mt-2">
								<input type="checkbox" v-model="filters.rating" v-bind:value="row.id"/>
								<div class="state p-primary">
									<label class="pretty-label">
										<template v-for="star in row.stars" v-bind:key="star">
											<i v-if="star==1" class="fa fa-star" style="display: inline; margin-right: 2px"></i>
											<i v-else class="fa fa-star-o" style="display: inline; margin-right: 2px"></i>
										</template>
									</label>
								</div>
							</small>
						</div>
					</div>
					<!--.row-->
				</section>
			</div>

			<div class="col-md-2">
				<label class="form-label semibold border_heading">
					Payment Status
				</label>
				<section class="check_overflow_div mt-2">
					<div class="row">
						<div class="col-md-12 col-sm-12">
							<small style="font-size: 12px !important;" v-for="(row, index) in lists.payment_statuses" v-bind:key="index" class="pretty p-default p-curve d-block mt-2">
								<input type="checkbox" v-model="filters.payment_status" v-bind:value="row.id"/>
								<div class="state p-primary">
									<label class="pretty-label" v-html="limit_str(row.name, 30)"></label>
								</div>
							</small>
						</div>
					</div>
					<!--.row-->
				</section>
			</div>

			<div class="col-md-2">
				<!-- <div class="form-row">
					<div class="col">
						<label class="form-label semibold border_heading">
							Conversion Status
						</label>
						<small style="font-size: 12px !important;" v-for="(row, index) in lists.conversion_statuses" v-bind:key="index" class="pretty p-default p-curve">
							<input type="checkbox" v-model="filters.conversion_status" v-bind:value="row.id"/>
							<div class="state p-primary">
								<label class="pretty-label" v-html="limit_str(row.name, 30)"></label>
							</div>
						</small>
					</div>
				</div> -->
				<div class="form-row mt-2">
					<div class="col">
						<label class="form-label semibold border_heading">
							Outstanding
						</label>
						<small style="font-size: 12px !important;" v-for="(row, index) in lists.outstanding" v-bind:key="index" class="pretty p-default p-curve">
							<input type="checkbox" v-model="filters.outstanding" v-bind:value="row.id"/>
							<div class="state p-primary">
								<label class="pretty-label" v-html="limit_str(row.name, 30)"></label>
							</div>
						</small>
					</div>
				</div>
				<div class="form-row mt-2">
					<div class="col">
						<label class="form-label semibold border_heading">
							Visa
						</label>
						<small style="font-size: 12px !important;" v-for="(row, index) in lists.visa" v-bind:key="index" class="pretty p-default p-curve">
							<input type="checkbox" v-model="filters.visa" v-bind:value="row.id"/>
							<div class="state p-primary">
								<label class="pretty-label" v-html="limit_str(row.name, 30)"></label>
							</div>
						</small>
					</div>
				</div>
			</div>

			<div class="col-md-2">
				<label class="form-label semibold border_heading">
					Others
				</label>

				<div class="form-row">
					<div class="col-6">
						<span style="font-size: 12px;color: #8e9faf;font-weight: 400;text-indent: 1.5em;">
							Dependent
						</span>
					</div>
					<div class="col-6">
						<small style="font-size: 12px !important;" class="pretty p-switch p-fill">
							<input type="checkbox" v-model="filters.dependent"/>
							<div class="state p-primary">
								<label class="pretty-label">Yes</label>
							</div>
						</small>
					</div>
				</div>

				<div class="form-row">
					<div class="col-6">
						<span style="font-size: 12px;color: #8e9faf;font-weight: 400;text-indent: 1.5em;">
							Walk-In
						</span>
					</div>
					<div class="col-6">
						<small style="font-size: 12px !important;" class="pretty p-switch p-fill">
							<input type="checkbox" v-model="filters.walk_in"/>
							<div class="state p-primary">
								<label class="pretty-label">Yes</label>
							</div>
						</small>
					</div>
				</div>

				<div class="form-row">
					<div class="col-6">
						<span style="font-size: 12px;color: #8e9faf;font-weight: 400;text-indent: 1.5em;">
							Test Score
						</span>
					</div>
					<div class="col-6">
						<small style="font-size: 12px !important;" class="pretty p-switch p-fill">
							<input type="checkbox" v-model="filters.english_test"/>
							<div class="state p-primary">
								<label class="pretty-label">Yes</label>
							</div>
						</small>
					</div>
				</div>

			</div>

		</div> <!--Advanced filter third row-->

	</div> <!--End of advanced filter-->

	<hr class="m-0 mb-2">

	<div class="form-row mt-2">
		<div class="col-md-6 mt-1">

			<!-- <span class="mb-0"><span class="badge badge-primary" id="enroll_badge" style="background: none !important;font-size: 11px !important; font-weight: 700; padding: .5rem 0.2rem !important; color: rgb(253 137 22) !important;">Total Leads <span class="badge badge-success ml-1" style="background: #2e58a6; font-weight: 200; font-size: 10px !important; border-radius: 5px; padding: 3px 6px !important;" v-html="count_leads.total"></span></span></span> -->

			<span class="mb-0"><span class="badge badge-primary" id="enroll_badge" style="background: none !important;font-size: 11px !important; font-weight: 700; padding: .5rem 0.2rem !important; color: rgb(253 137 22) !important;">Converted Leads<span class="badge badge-success ml-1" style="background: #2e58a6; font-weight: 200; font-size: 10px !important; border-radius: 5px; padding: 3px 6px !important;" v-html="count_leads.converted"></span></span></span>

			<!-- <span class="mb-0"><span class="badge badge-primary" id="enroll_badge" style="background: none !important;font-size: 11px !important; font-weight: 700; padding: .5rem 0.2rem !important; color: rgb(253 137 22) !important;">Highly Perspective <span class="badge badge-success ml-1" style="background: #2e58a6; font-weight: 200; font-size: 10px !important; border-radius: 5px; padding: 3px 6px !important;" v-html="count_leads.highly_prospective"></span></span></span> -->

		</div>
		<div id="selected_filter" class="col-md-6 mt-1 text-right">

			<div class="checkbox-detailed" v-for="(row, index) in lists.last_months">
				<input type="radio" name="last_month" v-bind:checked="filters.last_month==row.id"/>
				<label v-on:click="select_last_month(row.id)">
					<span class="checkbox-detailed-tbl">
						<span class="checkbox-detailed-cell">
							<span class="checkbox-detailed-title" v-html="row.name"></span>
						</span>
					</span>
				</label>
			</div>

				<!-- <div class="checkbox-detailed">
					<input type="radio" name="last_month" id="last_3_months" value="last_three_months"/>
					<label for="last_3_months">
						<span class="checkbox-detailed-tbl">
							<span class="checkbox-detailed-cell">
								<span class="checkbox-detailed-title"><a v-bind:href="url('agent/notperspective-leads')" class="anchor_filter"><i class="fa fa-ban" aria-hidden="true"></i></a></span>
							</span>
						</span>
					</label>
				</div>
				<div class="checkbox-detailed">
					<input type="radio" name="last_month" id="last_3_months" value="last_three_months"/>
					<label for="last_3_months">
						<span class="checkbox-detailed-tbl">
							<span class="checkbox-detailed-cell">
								<span class="checkbox-detailed-title"><a v-bind:href="url('agent/report/requirement_report')" class="anchor_filter"><i class="fa fa-list-ul" aria-hidden="true" style="color: #FFC107;"></i></a></span>
							</span>
						</span>
					</label>
				</div>
				<div class="checkbox-detailed">
					<input type="radio" name="last_month" id="last_3_months" value="last_three_months"/>
					<label for="last_3_months">
						<span class="checkbox-detailed-tbl">
							<span class="checkbox-detailed-cell">
								<span class="checkbox-detailed-title"><a v-bind:href="url('agent/leads-crm-report')" class="anchor_filter"><i class="glyphicon glyphicon-transfer" title="" data-toggle="tooltip" style="font-size: 12px;" data-original-title="COMMS"></i></a></span>
							</span>
						</span>
					</label>
				</div> -->

			</div>
		</div> <!--End of row-->

	</div> <!--End of box white-->

	<div class="row">
		<div class="col-md-12 mt-3">
			<div class="table-responsive">
				<table class="table table-bordered list_table" id="tbl_header">
					<thead>
						<tr style="width: 100%;">
							<th style="width: 3%;text-align: center;">SL</th>
							<th style="width: 7%;text-align: center;">Counsellor</th>
							<th style="width: 7%;text-align: center;">Lead Ref</th>
							<th style="width: 8%;text-align: center;">Status</th>
							<th style="width: 24%;">Client Information</th>
							<th style="width: 13%;">Admission Pref</th>
							<th style="width: 11%;text-align: center;">Test Score</th>
							<th style="width: 15%;">CRM Activity</th>
							<!-- <th style="width: 5%;text-align: center;">Outstanding</th> -->
	            <th style="width: 11%;text-align: center;">
	                Enrollment
	                <div class="dropdown d-inline" title="Colour Hint" id="colour_hint_dropdown">
	                    <button class="btn btn-white dropdown-toggle" type="button" data-toggle="dropdown" id="enroll_info">
	                    <i class="fa fa-info-circle"></i>
	                    </button>
	                    <ul class="dropdown-menu" style="padding: 20px;">
	                        <li><span><div class="status_1"></div>Need To Apply</span></li>
	                        <li><span><div class="status_2"></div>Application Ready</span></li>
	                        <li><span><div class="status_3"></div>App Sent, Dec Pending</span></li>
	                        <li><span><div class="status_7"></div>Deffer Request Sent</span></li>
	                        <li><span><div class="status_4"></div>Conditional</span></li>
	                        <li><span><div class="status_12"></div>Unconditional</span></li>
	                        <li><span><div class="status_13"></div>Visa Request Sent</span></li>
	                        <li><span><div class="status_14"></div>Visa Received</span></li>
	                        <li><span><div class="status_6"></div>Application Terminated</span></li>
	                        <li><span><div class="status_8"></div>Application Withdrawn</span></li>
	                        <li><span><div class="status_6"></div>Rejected</span></li>
	                    </ul>
	                </div>
	            </th>
							<th style="width: 4%;text-align: center;">Action</th>
						</tr>
					</thead>
					<tbody>
						<tr v-for="(row, index) in leads.data">
							<td class="text-center" v-html="row.sl"></td>
							<td class="text-center">
								<div class="img_box2">

									<img v-if="row.counsellor_exists" class="circle_img" v-bind:src="row.counsellor_img" v-tooltip="row.counsellor_name" style="width: 25px; height: 25px;">

									<i v-else class="fa fa-warning fa-lg" style="color: #FFC107 !important" v-tooltip="'No Counsellor Available'"></i>

								</div>
							</td>

							<td class="text-center">
								<span v-html="row.query_number"></span>
								<br/>

								<a v-if="row.steps_completed!=12 && row.file_number" v-bind:href="url('agent/leads/full-profile/'+row.lead_id)" target="_blank" class="ref_no link_hover">
									<span v-html="row.file_number"></span>
								</a>
							</td>

							<td class="text-center potential_status_box">

								<div v-if="row.potential_status==1" class="potential_status fast_track"  v-tooltip="'Fast Track'">F</div>
								<div v-else-if="row.potential_status==2" class="potential_status regular" v-tooltip="'Regular'">R</div>
								<div v-else-if="row.potential_status==3" class="potential_status potential" v-tooltip="'Potential'">P</div>
								<div v-else-if="row.potential_status==6" class="potential_status not_prospective" v-tooltip="'Not Prospective'">N</div>
								<div v-else-if="row.potential_status==7" class="potential_status futute_lead" v-tooltip="'Future Lead'">F</div>
								<span v-else>N/A</span>

								<template v-for="interest in row.lead_interest">
									<i v-if="interest==1" class="fa fa-star text-warning"></i>
									<i v-else class="fa fa-star" style="color: #cccccc;"></i>
								</template>

							</td>

							<td>
								<strong style="color: #393b3e;font-size: 12px;" v-html="row.lead_name"></strong>
								<br>
								<i class="fa fa-phone mr-1" style="color: #c3c3c3;"></i>
								<span style="color: gray;" v-html="row.lead_mobile"></span>
								&bull;
								<i class="fa fa-envelope-o mr-1" style="color: #c3c3c3;"></i> 
								<span style="color: gray;" v-html="row.lead_email"></span>
								<br>

								<template v-if="row.channel_name">
									<label class="label channel_label" v-html="row.channel_name"></label> &bull;
								</template>

								<span v-if="lists.offices.length > 1" class="office_label" v-html="row.office_name"></span>

								<template v-else-if="!row.file_number">
									&bull;
									<span style="color: slategray;">
										{{ row.steps_completed }}/12
									</span> 
								</template>

								<template v-show="row.lead_other_connections">
									&bull;
									<i class="fa fa-user-plus mx-1" style="color: #808f9dba;"></i>
								</template>

								<!-- <template v-show="row.selfsponsorstatus=='Dependent'">
									&bull;
									<span class="label label-primary mx-1">D</span>
								</template> -->
							</td>

							<td style="line-height: 20px;">

								<div class="img_box">
									<img v-for="flag in row.enroll_country_flags" v-bind:src="flag" class="circle_img" style="border: 1.5px solid #fff; margin-left: 0;">
									<span v-show="!row.enroll_country_flags.length">N/A</span>
								</div>

								<span v-for="edu_level in row.edu_levels" class="edu_level_label" v-html="edu_level"></span>

								<span v-show="!row.edu_levels.length">N/A</span>

								<template v-if="row.start_date">
									&bull;
									<span class="start_date_label" v-html="row.start_date"></span>
								</template>

							</td>

							<td class="text-center">
								<template v-if="row.last_english_test">
									<span v-html="row.last_english_test.score"></span>
									<br>
									<span v-html="row.last_english_test.name"></span>
								</template>
							</td>

							<td>
								<template v-if="row.last_crm">
									<label v-if="row.last_crm.type=='Incoming'" class="label label-success mr-1" v-tooltip="'Incoming'" style="padding: 3px 8px; border-radius: 50px;" v-html="row.last_crm.name"></label>
									<label v-else class="label label-primary mr-1" v-tooltip="'Outgoing'" style="padding: 3px 8px; border-radius: 50px;" v-html="row.last_crm.name"></label>
									<span v-html="row.last_crm.cerated_at"></span>
								</template>

								<i v-show="row.web_portal_active_status" class="fa fa-globe" aria-hidden="true" v-tooltip="'Student Protal Activated'" style="color: #808f9dba;"></i>
							</td>

							<!-- <td class="text-center">
								<div class="round_wrapper">
									<div v-show="row.doc_req" class="round_box round_box_doc" v-tooltip="'Documents'">
										<i class="fa fa-file-text" aria-hidden="true"></i>
									</div>
									<div v-show="row.info_req" class="round_box round_box_info" v-tooltip="'Information'">
										<i class="fa fa-info" aria-hidden="true"></i>
									</div>
								</div>
							</td> -->

            <td class="text-center">
                <ul class="list-inline status_dots">
                   <li style="margin-right: .16rem!important;" v-for="(inner_row, index) in row.enrolls" v-bind:key="index">
                   		<div v-bind:class="get_app_status(inner_row.app_status).class" v-tooltip="get_app_status(inner_row.app_status).title"></div>
                   	</li>                                   	
                </ul>
            </td>

							<td class="text-center">
								<a v-bind:href="url('agent/leads/full-profile/'+row.lead_id)" target="_blank" v-tooltip="'Full Profile'" style="border-bottom: none; font-size: large;">
									<span class="fa fa-search mr-1 action_button_hover"></span>
								</a>
							</td>

						</tr>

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
		name: 'sams-crm-converted-leads',
		props: ['base_url', 'api_token'],
		components: {
			'paginate': Paginate
		},
		data: function(){
			return {
				lists:{
					counsellors:[],
					start_years:[],
					start_months:[],
					mkt_countries:[],
					nationalities:[],
					channels:[],
					funding_statuses:[],
					offices:[],
					potential_statuses:[],
					ratings:[],
					payment_statuses:[],
					conversion_statuses:[],
					outstanding:[],
					visa:[],
					last_months:[],
					sub_agents:[]
				},
				filters:{
					given_name:'',
					family_name:'',
					email:'',
					phone:'',
					reg_date: '',
					conversion_date:'',
					counsellor_id:'',
					sub_agent:'',
					start_year:'',
					start_month:'',
					date_of_birth:'',
					destination:[],
					nationality:[],
					course_level:[],
					channel:[],
					funding_status:[],
					office:[],
					potential_status:[],
					rating:[],
					payment_status:[],
					conversion_status:[],
					outstanding:[],
					visa:[],
					dependent: false,
					walk_in: false,
					english_test: false,
					last_month:'',
					converted: true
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
				finds:{
					destination:'',
					nationality:'',
					course_level:'',
					office:''
				},
				leads:{
					data: [],
					last_page: 0,
					current_page: 0
				},
				loading:{
					leads: false
				},
				count_leads:{
					total: 0,
					converted: 0,
					highly_prospective: 0
				},
				app_statuses: [
					{id: 1, class: 'status_1', 'title': 'Need To Apply'},
					{id: 2, class: 'status_2', 'title': 'Application Ready'},
					{id: 3, class: 'status_3', 'title': 'Application Sent'},
					{id: 4, class: 'status_7', 'title': 'Deffer Request Sent'},
					{id: 5, class: 'status_5', 'title': 'Decision Received'},
					{id: 6, class: 'status_4', 'title': 'Offer Letter Received'},
					{id: 7, class: 'status_6', 'title': 'Application Terminated'},
					{id: 8, class: 'status_8', 'title': 'Application Withdrawn'},
					{id: 9, class: 'status_6', 'title': 'None'},
					{id: 11, class: 'status_11', 'title': 'Conditional'},
					{id: 12, class: 'status_12', 'title': 'Unconditional'},
					{id: 13, class: 'status_13', 'title': 'Visa Request Sent'},
					{id: 14, class: 'status_14', 'title': 'Visa Received'},
					{id: 21, class: 'status_6', 'title': 'Rejected'}
				]
			}
		},
		methods:{
			toggle_advance_filter: function(){
				this.flags.show_advance_filter=!this.flags.show_advance_filter;
			},
			fetch_leads_filter_data: function(){

				var ref=this;
				var url=ref.url('api/v1/agent/ajax/fetch_leads_filter_data');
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
				f.conversion_date='';
				f.counsellor_id='';
				f.sub_agent='';
				f.start_year='';
				f.start_month='';
				f.date_of_birth='';
				f.destination=[];
				f.nationality=[];
				f.course_level=[];
				f.channel=[];
				f.funding_status=[];
				f.office=[];
				f.potential_status=[];
				f.rating=[];
				f.payment_status=[];
				f.conversion_status=[];
				f.outstanding=[];
				f.visa=[];
				f.dependent=false;
				f.walk_in=false;
				f.english_test=false;
				f.last_month='';
				f.converted=true;

				this.fetch_direct_leads();

			},
			select_last_month: function(id){
				this.filters.last_month=id;
				this.fetch_direct_leads();
			},
			fetch_direct_leads: function(){

				var ref=this;
				var url=ref.url('api/v1/agent/direct-leads');
				var jq=ref.jq();

				ref.leads={
					data:[],
					last_page: 0,
					current_page: 0
				};

				if(ref.filters.reg_date && ref.filters.last_month){
					ref.filters.reg_date='';
				}

				var qstr={
					filter_data: ref.filters
				};

				ref.loading.leads=true;
				ref.wait_me('.filter-section');

				ref.fetch_count_leads();

				jq.get(url, qstr, function(res){
					ref.leads=res;
				}).fail(function(err){
					ref.alert(ref.err_msg(err), 'error');
				}).always(function(){
					ref.loading.leads=false;
					ref.wait_me('.filter-section', 'hide');
				});

			},
			fetch_count_leads: function(){

				var ref=this;
				var url=ref.url('api/v1/agent/ajax/fetch_direct_lead_counts');
				var jq=ref.jq();

				var qstr={
					filter_data: ref.filters
				};

				jq.get(url, qstr, function(res){
					ref.count_leads=res.data;
				}).fail(function(err){
					ref.alert(ref.err_msg(err), 'error');
				});

			},
			change_page: function(pageNum){

				//console.log(pageNum);

				var ref=this;
				var url=ref.url('api/v1/agent/direct-leads');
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
			get_app_status: function(app_status){

				var result=this.app_statuses.find(function(row){
					return row.id==app_status;
				});

				if(!result){
					result={
						id: 0,
						class: '',
						title: ''
					}
				}

				return result;

			}

	}, //End of methods
	computed:{
		mkt_countries: function(){

			var ref=this;

			var result=[];

			if(ref.finds.destination){
				result=ref.lists.mkt_countries.filter(function(row){
					return row.name.toLowerCase().includes(
						ref.finds.destination.toLowerCase()
						);
				});
			}else result=ref.lists.mkt_countries;

			return result;

		},
		nationalities: function(){

			var ref=this;

			if(ref.finds.nationality){
				return ref.lists.nationalities.filter(function(row){
					return row.name.toLowerCase().includes(
						ref.finds.nationality.toLowerCase()
						);
				});
			}else return ref.lists.nationalities;

		},
		course_levels: function(){

			var ref=this;

			if(ref.finds.course_level){
				return ref.lists.course_levels.filter(function(row){
					return row.name.toLowerCase().includes(
						ref.finds.course_level.toLowerCase()
						);
				});
			}else return ref.lists.course_levels;

		},
		channels: function(){

			var ref=this;

			if(ref.finds.channel){
				return ref.lists.channels.filter(function(row){
					return row.name.toLowerCase().includes(
						ref.finds.channel.toLowerCase()
						);
				});
			}else return ref.lists.channels;

		},
		offices: function(){

			var ref=this;

			if(ref.finds.office){
				return ref.lists.offices.filter(function(row){
					return row.name.toLowerCase().includes(
						ref.finds.office.toLowerCase()
						);
				});
			}else return ref.lists.offices;

		}
	},
	mounted:function(){

		var ref=this;

		//ref.jq()('.tooltips').tooltip();

		ref.ajax_setup();
		ref.fetch_leads_filter_data();
		ref.fetch_direct_leads();

	}
}
</script>