<template>
    <div>
        <div class="col-md-12 d-flex content-header pt-2 pb-1">
            <div class="col-md-5 d-flex">
                <div class="col-md-5">
                    <div class="d-flex" v-if="agentListInfo.agent_company">
                        <div class="avatar-wrapper align-center"  v-if="agentListInfo.agent_company.account_manager">
                            <div class="avatar bg-light-primary mr-1">
                                <small class="avatar-content" v-html="avatarText(agentListInfo.agent_company.account_manager.given_name + ' ' + agentListInfo.agent_company.account_manager.family_name)" v-tooltip="agentListInfo.agent_company.account_manager.given_name + ' ' + agentListInfo.agent_company.account_manager.family_name"></small>
                            </div>
                        </div>
                        <router-link to="/settings/agent-account-managers" class="d-flex" v-else>
                            <div class="avatar-wrapper align-center">
                                <div class="avatar bg-light-warning mr-1">
                                    <small class="avatar-content">
                                        <user-plus-icon size="1.5x" class="custom-class"></user-plus-icon>
                                    </small>
                                </div>
                            </div>
                        </router-link>
                        <div>
                            <h5 v-html="agentListInfo.agent_company.name" class="d-flex"></h5>
                            <!-- <p><span v-html="agentListInfo.agent_company.agent_code"></span> / <span v-html="agentListInfo.list_code"></span></p> -->
                            <p>
                                Banner Code: <span v-html="agentListInfo.agent_company.agent_code"></span><br>
                                List Code: <span v-html="agentListInfo.list_code"></span>
                            </p>
                        </div>
                    </div>
                    <!-- <h5 class="float-left mb-0" style="display: block;">
                        Deadline: 
                        <span v-if="cn(info.intake, 'end_date', null)" v-html="dDate(info.intake.end_date)"></span>
                        <span v-else>Loading...</span>
                        Agent Name: SAMS Pay
                    </h5> -->
                </div>
                <!-- <span style="border-left: 1px solid rgba(0,0,0,.2); height: 25px;"></span>
                <div class="col-md-2">
                    <div class="d-flex">
                        <div class="avatar-wrapper align-center"  v-if="agentListInfo.io_supervisor">
                            <div class="avatar bg-light-primary mr-1">
                                <small class="avatar-content" v-html="avatarText(agentListInfo.io_supervisor.name)" v-tooltip="agentListInfo.io_supervisor.name"></small>
                            </div>
                        </div>
                        <div @click="addIoSupervisor(agentListInfo)" v-if="!agentListInfo.io_supervisor" class="avatar-wrapper align-center">
                            <div class="avatar bg-light-warning mr-1">
                                <small class="avatar-content">
                                    <user-plus-icon size="1.5x" class="custom-class"></user-plus-icon>
                                </small>
                            </div>
                        </div>
                    </div>
                    
                </div> -->
                <span style="border-left: 1px solid rgba(0,0,0,.2); height: 35px;"></span>
                <!-- <div class="col-md-6" style="margin-top: -24px;">
                    <span class="ml-1" v-if="agentListInfo.io_supervisor"> 
                        <treeselect v-model="agentListInfo.io_status" @select="io_status_updated(agentListInfo)" :options="student_io_statuses_treeselect" placeholder="Select Status" id="io_status" autocomplete="off"/>
                    </span>
                </div>   -->
                <!-- <div class="col-md-4">
                    <div>
                        <treeselect v-model="agentListInfo.io_supervisor_id" :options="userTreeselect" placeholder="Select supervisor" id="io_supervisor" autocomplete="off"/>
                    </div>
                </div>
                <div class="col-md-3">
                    <button @click="addIoSupervisor(agentListInfo)" type="button" class="btn btn-outline-success waves-effect">Assign List</button>
                </div> -->

                <h6 class="ml-1 mt-25">
                    <div class="avatar bg-light-primary mr-25">
                        <small class="avatar-content" v-html="avatarText('DU')" v-tooltip="'Dhaka University'"></small>
                    </div>
                    <div class="avatar bg-light-primary mr-25">
                        <small class="avatar-content" v-html="avatarText('AU')" v-tooltip="'Admin User'"></small>
                    </div>
                    <!-- <div class="multiple-avatars" v-for="country in row.countries" :key="country.id" v-tooltip="country.name">
                        <img class="rounded-circle" :src="country.flag_url" height="20"/>
                    </div> -->
                </h6>

            </div>
            <div class="col-md-7 d-flex">
                <div class="col-md-9">
                    <a download :href="info.download_url" class="btn btn-primary waves-effect" style="margin-left: 4%;"><i data-feather='download'></i> Download</a>
                    <button v-if="completeButtonShow && disabled != true" :class="disabled == true ? 'btn btn-success waves-effect waves-light ml-1' : 'btn btn-info waves-effect waves-light ml-1'" v-on:click="submit_to_finance_office()">
                        <i class="fa fa-paper-plane-o" aria-hidden="true"></i>
                        <!-- <span v-if="disabled == true"> Completed</span> -->
                        <span> Send List to Finance Office</span>
                    </button>
                    <span  v-if="disabled == true" class="badge badge-pill badge-light-success ml-1">
                        Completed
                        <i class="fa fa-check ml-1 text-success"></i>
                    </span>
                    <!-- <button @click="io_status_updated(agentListInfo)" type="button" class="btn btn-outline-success waves-effect" style="margin-left: 4%;">Save </button> -->
                    
                    <i v-if="info.review_reason" class="fa fa-info-circle text-warning fa-lg ml-50" aria-hidden="true" v-tooltip="'Review Reason: '+info.review_reason"></i>
                </div>
                <div class="col-md-3">
                    <button type="button" @click="toggle_filter()" class="btn btn-primary waves-effect waves-float waves-light"><i data-feather='filter'></i></button>
                </div>
            </div>
        </div>

        <div class="form-row mt-1 mb-2  pl-2 pr-2"  v-show="flag.show_filter">
            <div class="col-md-2">
                <input type="text" v-model="search.uni_ref_no" class="form-control" id="uni_ref_no" placeholder="Uni Ref No.">
            </div>
            <div class="col-md-2">
                <input type="text" v-model="search.first_name" class="form-control" id="first_name" placeholder="First Name">
            </div>
            <div class="col-md-2">
                <input type="text" v-model="search.last_name" class="form-control" id="last_name" placeholder="Last Name">
            </div>
            <div class="col-md-2">
                <treeselect v-model="search.course_level_id" :options="courseLevelList" id="course_level_id" placeholder="Select Course Level" autocomplete="off"/>
            </div>
            <div class="col-md-2">
                <treeselect v-model="search.country_id" :options="countryList" id="country_id" placeholder="Select Country" autocomplete="off"/>
            </div>
            <div class="col-md-2">
                <treeselect v-model="search.funding_source" :options="fundingSourceList" id="funding_source" placeholder="Funding Source" autocomplete="off"/>
            </div>
        </div>
        <div class="form-row mt-1 mb-2  pl-2 pr-2"  v-show="flag.show_filter">
            <div class="col-md-3"></div>
            <div class="col-md-3"></div>
            <div class="col-md-3"></div>
            <div class="col-md-3">
                <div class="form-row">
                    <div class="col">
                        <button class="btn btn-outline-danger btn-block" @click="ClearSearchData()"><i data-feather='x'></i> Clear</button>
                    </div>                            
                    <div class="col">
                        <!-- <button class="btn btn-primary btn-block" @click="searchData()"><i data-feather='search'></i> Search</button> -->
                        <button class="btn btn-primary btn-block" @click="searchData()">Search</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="card" v-if="$store.state.site.auth_user.id == agentListInfo.io_supervisor_id"> -->
        <div class="card">
            <div class="card-datatable table-responsive pt-0"> 
                <div class="d-flex align-items-center float-right mb-1" style="margin-top: 15px;">
                    <!-- <a download :href="info.download_url" class="btn btn-primary waves-effect mr-1"><i data-feather='download'></i> Download</a> -->
                    <!-- <button v-show="disabled" class="btn btn-info waves-effect waves-float waves-light mr-1" v-on:click="submit_to_finance_office()">
                        <i data-feather="send"></i>
                        Send to Finance Office
                    </button> -->
                    <span class="mr-1 font-medium-2 hand" v-tooltip="'Communicate with Agent'" v-on:click="open_list_requests(agentListInfo)">
                        <!-- <span style="height: 18px; width: 18px;" data-feather="message-square"></span> -->
                        <i class="fa fa-comments-o" style="font-size: 18px"></i>
                    </span>

                    <!-- <span class="mr-1 font-medium-2"  v-tooltip="'Send an email'" > 
                        <span style="height: 18px; width: 18px;" data-feather="mail"></span>
                    </span>

                    <span class="mr-1 font-medium-2" v-tooltip="'Assign a task'" > 
                        <span style="height: 18px; width: 18px;" data-feather="check-square"></span> 
                    </span> -->

                    <span class="mr-1 font-medium-2" v-tooltip="'Agent Student List Activity Log'"> 
                        <list-icon v-on:click="open_agent_student_list_activity_log()" ></list-icon>
                    </span>
                        
                </div>
                    
                <table class="user-list-table table"> 
                    <thead class="thead-light">
                        <tr>
                            <th class="px-1">#</th>
                            <th class="px-1" width="30%">Student Details</th>
                            <th class="px-1" width="30%">COURSE Details</th>
                            <th width="5%" class="text-right px-1">Fees/ Commissionable amount</th>  
                            <th width="5%" class="text-right px-1">Commission</th>
                            <th class="px-1" width="7%">Agent</th>
                            <th class="px-1" width="7%">Student</th> 
                            <!-- <th>V.Status</th>  -->
                            <th class="px-1" width="7%">IO.Status</th>
                            <!-- <th>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="check-all-bulk-student" v-model="form.student_approval_status.checked_all" v-on:change="check_all_student_approval_status(true)">
                                    <label class="custom-control-label" for="check-all-bulk-student"></label>
                                </div>
                                <input type="checkbox" v-model="selectAll">
                            </th> -->
                            <th class="px-1" width="6%">Actions</th>
                            <!-- <th class="px-1" width="1%"></th> -->
                        </tr>
                    </thead>
                    <tbody v-if="agentStudentListData &&agentStudentListData.length > 0">
                        <tr v-for="(item, index) in agentStudentListData" :key="index">

                            <td class="px-1">
                                <span class="d-inline" v-html="index + pagination.slOffset"></span>
                                <i v-if="item.verified_at" class="fa fa-check text-success ml-25 d-inline" v-tooltip="'Auto Verified'"></i>
                            </td>
                            <td class="px-1">
                                <div class="d-flex justify-content-left align-items-center cursor-pointer">
                                    <!-- <div class="avatar-wrapper">
                                        <div class="avatar mr-1">
                                            <b-avatar variant="primary" :text="avatarText(item.student_name)"></b-avatar>
                                        </div>
                                    </div> -->
                                    <div @click="editData(item)" class="avatar-wrapper">
                                        <div class="avatar  mr-1" v-tooltip="item.country.name">
                                            <img :src="item.flag_url" alt="Avatar" height="32" width="32">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <div @click="editData(item)" class="text-dark">
                                            <span class="font-weight-bold" style="font-size: 12px" v-html="item.student_name">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="14"
                                                height="14"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="feather feather-check"
                                            >
                                                <polyline points="20 6 9 17 4 12"></polyline></svg></span>
                                        </div>
                                        <small @click="editData(item)" class="emp_post text-muted" >
                                            <span v-html="dDate(item.student_dob)"></span> ★
                                          <span v-html="item.funding_source"></span>
                                        </small>
                                        <small class="text-truncate align-middle cursor-pointer">
                                            <span style="font-size: 100%" class="badge badge-pill badge-light-primary">
                                                <strong v-html="item.uni_ref_no"></strong>
                                                <i v-if="item.duplicate_exists && item.dispute_status > 0 && item.dispute_status < 11" @click="gotoDisputeListPage()" class="fa fa-exclamation-triangle ml-25 text-warning" aria-hidden="true" v-tooltip="'Dispute Case Exists'"></i>
                                            </span>
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td class="px-1">
                                <span class="text-truncate align-middle cursor-pointer" style="font-size: 13px">
                                    <span v-tooltip="item.subject" v-html="limit_str(item.subject, 15)"></span>
                                </span>
                                <br />

                                <small class="emp_post text-muted" v-html="cn(item, 'course_level.name', '-')"> ★

                                    <span class="badge badge-pill badge-light-primary mr-1">July 2022</span>
                                </small>
                            </td>
                            <td class="px-1"> 
                                <small class="text-truncate align-middle float-right" v-html="'£ ' + float2(item.tuition_fee)"></small><br>
                                <small class="emp_post text-muted text-truncate align-middle float-right" v-html="'£ ' + float2(item.scholarship)"></small><br>
                                <small class="text-truncate align-middle float-right" v-html="'£ ' + float2(item.commissionable_tuition_fee)"></small><br>
                            </td>
                            <td class="px-1">
                                <small class="text-truncate align-middle float-right" v-html="'£ ' + float2(item.commission)"></small><br>
                                <small class="emp_post text-muted text-truncate align-middle float-right" v-html="float2(item.commission_percentage)+'%'"></small><br>
                            </td>
                            <td class="px-1">
                                <div class="d-flex">
                                    <b-dropdown size="sm" style="min-width: 90px" :variant="'outline-' + agent_status_color(item)" :disabled="disabled">
                                        <template #button-content>
                                            <small style="font-size: 10px; font-weight: 700" v-html="agent_status_name(item)"></small>
                                        </template>
                                        <b-dropdown-item href="javascript:void(0)" v-for="dropdown in ioStatuses" v-on:click="agentStatusUpdate(item, dropdown)" :key="dropdown.id">
                                                <small :class="'text-' + dropdown.color" v-html="dropdown.name"></small>                                            
                                        </b-dropdown-item>
                                    </b-dropdown>
                                    <div v-if="item.agent_remarks">
                                        <i :class="'fa fa-info-circle ml-1 text-' + agent_status_color(item)" v-if="item.agent_remarks.remarks" v-tooltip="item.agent_remarks.remarks"></i>
                                        <i :class="'fa fa-info-circle ml-1 text-' + agent_status_color(item)" v-if="item.agent_remarks.remarks_date" v-tooltip="item.agent_remarks.remarks_date"></i>
                                    </div>
                                </div>
                            </td>
                            <td class="px-1">
                                <div class="d-flex">
                                    <b-dropdown size="sm" style="min-width: 90px" :variant="'outline-' + enroll_status_color(item)" :disabled="disabled">
                                        <template #button-content>
                                            <small style="font-size: 10px; font-weight: 700" v-html="enroll_name(item)"></small>
                                        </template>
                                        <b-dropdown-item href="javascript:void(0)" v-for="dropdown in enroll_statuses" v-on:click="enrollStatusUpdate(item, dropdown)" :key="dropdown.id">
                                                <small :class="'text-' + dropdown.color" v-html="dropdown.name"></small>
                                            </b-dropdown-item>
                                    </b-dropdown>
                                    <div v-if="item.student_remarks">
                                        <i :class="'fa fa-info-circle ml-1 text-' + enroll_status_color(item)" v-if="item.student_remarks.remarks" v-tooltip="item.student_remarks.remarks"></i>
                                        <i :class="'fa fa-info-circle ml-1 text-' + enroll_status_color(item)" v-if="item.student_remarks.remarks_date" v-tooltip="item.student_remarks.remarks_date"></i>
                                    </div>
                                </div>
                            </td>
                            <!-- <td>
                                <span class="badge badge-pill badge-light-success" v-if="item.verified_at !== null" v-html="'Verified'"></span>
                                <span class="badge badge-pill badge-light-warning" v-else v-html="'Unverified'"></span>
                            </td> -->
                            <td class="px-1">
                                <div class="d-flex">
                                    <b-dropdown size="sm" id="dropdown_button" style="min-width: 90px;" :variant="'outline-' + io_status_color(item)" :disabled="disabled">
                                        <template #button-content>
                                            <small style="font-size: 10px; font-weight: 700" v-html="io_status_name(item)"></small>
                                        </template>
                                        <b-dropdown-item href="javascript:void(0)" v-for="dropdown in student_io_statuses" v-on:click="ioStatusUpdate(item, dropdown)" :key="dropdown.id">
                                            <small :class="'text-' + dropdown.color" v-html="dropdown.name"></small>                                            
                                        </b-dropdown-item>
                                    </b-dropdown>
                                    <div v-if="item.io_status_remarks">
                                        <i :class="'fa fa-info-circle ml-1 text-' + io_status_color(item)" v-if="item.io_status_remarks.remarks" v-tooltip="item.io_status_remarks.remarks"></i>
                                        <i :class="'fa fa-info-circle ml-1 text-' + io_status_color(item)" v-if="item.io_status_remarks.remarks_date" v-tooltip="item.io_status_remarks.remarks_date"></i>
                                    </div>
                                </div>
                            </td>
                            <!-- <td>
                                <div class="custom-control custom-checkbox" v-if="item.verified_at !== null">
                                    <div v-if="item.approval_status">
                                        <span v-html="item.approval_status.name" :class="'badge badge-pill badge-light-' + item.approval_status.color"></span>
                                    </div>
                                    <div v-else>
                                        <input class="custom-control-input" type="checkbox" name="approval_student_ids" :id="'agent-student-checkbox-' + item.id" :value="item.id" v-model="form.student_approval_status.agent_student_ids" v-on:change="check_all_student_approval_status()">
                                        <label class="custom-control-label" :for="'agent-student-checkbox-' + item.id"></label>
                                    </div>
                                </div>
                                <input type="checkbox" v-model="selected" :value="item.id" number>
                            </td> -->
                            <td class="text-center px-1">
                                <i class="fa fa-comments-o hand mx-25" aria-hidden="true" v-on:click="open_list_req_with_student(item)"></i>
                                <list-icon v-on:click="open_agent_student_activity_log(item)" v-tooltip="'Activity log'"></list-icon>
                            </td>
                            <!-- <td>
                                <check-circle-icon size="2x" class="text-success" v-if="item.verified_at !== null" v-tooltip="'Verified'"></check-circle-icon>
                            </td> -->
                        </tr>
                    </tbody>
                    <tbody v-else>
                        <tr>
                            <th colspan="9" class="text-center">
                                <span v-if="agentStudentListData === null" >Processing...</span>
                                <span v-else >
                                    <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                    Found no agent data.
                                </span>
                            </th>
                        </tr>
                    </tbody>
                </table>

                <b-pagination
                    class="mt-1 mr-1"
                    align="right"
                    v-model="pagination.currentPage"
                    pills
                    :per-page="pagination.perPage"
                    :total-rows="pagination.totalRows"
                    @input="searchData"
                    >
                </b-pagination>
            </div>

        </div>


        <!-- <div class="card mt-2" v-if="$store.state.site.auth_user.id == agentListInfo.io_supervisor_id"> -->
        <div class="card wait_student_remarks mt-2">
            <!-- <div class="card-header">
                <h4 class="card-title">Blockquotes styling <small class="text-muted">Default</small></h4>
            </div> -->
            <div class="card-body">
                <b-tabs content-class="mt-3">
                    <b-tab title="Remarks" active>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <vue-editor :editor-toolbar="bodyContentCustomToolbar" v-model="form.student_remarks.remarks" placeholder="Enter remarks"></vue-editor>
                                    </div>
                                </div>
                                <div class="col-sm-12 p-0">
                                    <button class="btn btn-primary mr-1 waves-effect waves-float waves-light float-right" @click="saveRemarks()">Save</button>
                                    <button class="btn btn-outline-secondary waves-effect float-right mr-2"  @click="clearRemarks()">Clear</button>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group row">
                                    <div class="col-sm-12 student_remarks_list">
                                       <div class="media align-items-center" v-for="(item, index) in studentRemarksListData" :key="index">

                                            <div class="avatar bg-light-danger  mr-50" v-if="item.added_by">
                                                <div class="avatar-content" v-html="avatarText(item.added_by.name)" v-tooltip="item.added_by.name"></div>
                                            </div>
                                            <div class="media-body">
                                                <h6 class="mb-0">
                                                    <span v-if="item.university" v-html="item.university.name" class="mr-1"></span> 
                                                    <small>{{ dNow(item.created_at) }}</small>
                                                </h6>
                                                <p class="mb-0" v-html="item.remarks"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </b-tab>
                    <!-- <b-tab title="COMMS">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="selectDefault">Select a Channel</label>
                                            <select class="form-control mb-1">
                                                <option selected="">Choose One</option>
                                                <option value="1">Email</option>
                                                <option value="2">Facebook</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="selectDefault">Type</label>
                                            <select class="form-control mb-1">
                                                <option selected="">Choose One</option>
                                                <option value="1">Incoming</option>
                                                <option value="2">Outgoing</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="selectDefault">Purpose</label>
                                            <select class="form-control mb-1">
                                                <option selected="">Choose One</option>
                                                <option value="1">Acknowledge</option>
                                                <option value="2">Additional Documents</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="basicInput">Remarks</label>
                                            <textarea  class="form-control" id="basicInput" placeholder="Enter Remarks"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 p-0">
                                    <button type="reset" class="btn btn-primary mr-1 waves-effect waves-float waves-light float-right">Save</button>
                                    <button type="reset" class="btn btn-outline-secondary waves-effect float-right mr-2">Reset</button>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                       <div class="media align-items-center">

                                            <div class="avatar bg-light-danger  mr-50">
                                                <div class="avatar-content">DU</div>
                                            </div>
                                            <div class="media-body">
                                                <h6 class="mb-0">Demo University <small>01 Nov 2021 20:00:pm</small></h6>
                                                <p class="mb-0">Hi</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </b-tab> -->
                </b-tabs>
            </div>
        </div>

                <!--/ Blockquotes styling -->


        <div class="row student_edit_sidebar_form" v-if="this.editItem">
            <div class="col-md-6"></div>
            <div class="col-md-6">
                <sidebar-form 
                    :show_sidebar="flag.show_edit_modal_form"
                    v-on:toggle-sidebar="toggle_modal_form()"
                    title="Edit Student"
                    >
                    <div class="mb-1">
                        <h5 class="">
                            <span class="align-middle">Edit Student</span>
                        </h5>
                    </div>
                    <div class="flex-grow-1 wait_me_edit_form">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="edit_intake_name">First/Given Name <span class="text-danger">*</span></label>
                                    <input type="text" v-model="editItem.first_name" class="form-control" id="edit_intake_name" placeholder="Enter intake name">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="edit_intake_name">Last/Family Name <span class="text-danger">*</span></label>
                                    <input type="text" v-model="editItem.last_name" class="form-control" id="edit_intake_name" placeholder="Enter intake name">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="edit_end_date">Date of Birth <span class="text-danger">*</span></label>
                                        <flat-pickr
                                            id="edit_end_date"
                                            v-model="editItem.dob"
                                            :config="configs.flatpickr"
                                            class="form-control"
                                            placeholder="Select end date"/>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label for="course_level_id">Course Level <span class="text-danger">*</span></label>
                                    <treeselect v-model="editItem.course_level_id" :options="courseLevelList" placeholder="Select Course level" id="course_level_id" autocomplete="off"/>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="subject">Course Title <span class="text-danger">*</span></label>
                                    <input type="text" v-model="editItem.subject" class="form-control" id="subject" placeholder="Enter course title">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="tuition_fee">Tuition Fee <span class="text-danger">*</span></label>
                                    <input type="text" v-model="editItem.tuition_fee" class="form-control" id="tuition_fee" placeholder="Enter tuition fee">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="scholarship">Scholarship <span class="text-danger">*</span></label>
                                    <input type="text" v-model="editItem.scholarship" class="form-control" id="scholarship" placeholder="Enter scholarship">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="commissionable_tuition_fee">Commissionable Tuition Fee <span class="text-danger">*</span></label>
                                    <!-- <input type="text" v-model="editItem.commissionable_tuition_fee" class="form-control" id="commissionable_tuition_fee" placeholder="Enter commissionable tuition fee"> -->
                                    <input type="text" v-model="commissionable_tuition_fee_calculate" disabled class="form-control" id="commissionable_tuition_fee" placeholder="Enter commissionable tuition fee">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="commission_percentage">Commission Percentage (%) <span class="text-danger">*</span></label>
                                    <input type="text" v-model="editItem.commission_percentage" class="form-control" id="commission_percentage" placeholder="Enter commission percentage">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="commission">Commission <span class="text-danger">*</span></label>
                                    <input type="text" v-model="commission_calculate" disabled class="form-control" id="commission" placeholder="Enter commission">
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="button" class="btn btn-success mr-1" @click.prevent="updateFormData()">Update</button>
                            </div>
                        </div>
                    </div>
                </sidebar-form>
            </div>
        </div>

        <student-list-request ref="student_list_request"/>

        <activity-log :log_data="agentStudentActivitylog" ref="agent_student_activity_log_modal"></activity-log>

    </div>
</template>

<script>

import feather from 'feather-icons';
// import { BPagination, BAvatar, BDropdown, BDropdownItem } from 'bootstrap-vue'
import { BPagination, BDropdown, BDropdownItem } from 'bootstrap-vue'
import SidebarForm from '../../SidebarForm';
import swal from 'bootstrap-sweetalert';
import moment from 'moment';
import Swal from 'sweetalert2'
import flatPickr from 'vue-flatpickr-component';
import Treeselect from '@riophae/vue-treeselect';
import { UserPlusIcon, ListIcon} from 'vue-feather-icons';
import StudentListRequest from '../Partials/StudentListRequest.vue';
import Hashids from 'hashids';
import { BTabs, BTab} from 'bootstrap-vue';
import { VueEditor } from "vue2-editor";
import ActivityLog from '../Partials/ActivityLog.vue';

export default{
    name: 'InternationalOfficeStudentList',
    props: ['userTreeselect'],
    components:{
        BPagination,
        BDropdown,
        BDropdownItem,
        SidebarForm,
        flatPickr,
        Treeselect,
        UserPlusIcon,
        ListIcon,
        StudentListRequest,
        BTabs,
        BTab,
        VueEditor,
        ActivityLog
    },
    data:()=>{
        return {
            list:{
                user_types:[]
            },
            list_id: null,
            intake_id: null,
            activeItem: 'zero',
            pagination: {
                currentPage: 1,
                totalRows: 0,
                perPage: 2,
                slOffset: 1
            },
            agentListInfo: [],
            agentStudentListActivitylog: [],
            agentStudentActivitylog: [],
            agentStudentListData: null,
            agentStudentListItem: {},
            flag: {
                show_agent_form:false,
                show_list_comment_form: false,
                show_edit_modal_form: false,
                show_modal_agent_student_list_activity_log: false,
                show_modal_agent_student_activity_log: false,
                show_filter: false,
            },
            disabled: false,
            completeButtonShow: false,
            sendStudentButtonShow: false,
            form: {
                student_approval_status: {
                    checked_all: false,
                    agent_student_ids: []
                },
                list_comment:{
                    visible_type_id:'',
                    message:'',
                    list_id:'',
                    student_id:''
                },
                student_remarks: {
                    agent_compnay_id: '',
                    as_list_id: '',
                    as_id: '',
                    remarks: '',
                    remarks_type: 'university',
                }
            },
            selected: [],
            editItem: {},
            courseLevelList: [],
            approvalStudentIds: [],
            info:{
                intake:{
                    name: ''
                },
                download_url:'#',
                review_reason:''
            },
            ioStatuses:[],
            enroll_statuses:[],
            student_io_statuses:[],
            student_io_statuses_treeselect:[],
            configs: {
                flatpickr: {
                    dateFormat: 'd M Y',
                    maxDate: new Date()
                },        
                flatpickr2: {
                    dateFormat: 'd M Y',
                    mode: "range"
                }        
            },
            countryList: [],
            studentRemarksListData: [],
            search: {
                course_level_id: null,
                country_id: null,
                uni_ref_no: '',
                first_name: '',
                last_name: '',
                start_date: '',
                submission_status_id: null,
                funding_source: null,
                intake_id: null,
                list_id: null,
            },
            bodyContentCustomToolbar: [
                ["bold", "italic", "underline", "link"],
                [{ list: "ordered" }, { list: "bullet" }],
            ],
        };
    },
    methods:{
        ClearSearchData () {
            this.search.course_level_id = null
            this.search.country_id = null
            this.search.uni_ref_no = ''
            this.search.first_name = ''
            this.search.last_name = ''
            this.search.start_date = ''
            this.search.submission_status_id = null
            this.search.funding_source = null
            this.search.intake_id = null
        },
        toggle_filter : function(){
            this.flag.show_filter=!this.flag.show_filter;
        },
        gotoDisputeListPage: function () {
            this.$router.push('/gateway/dispute-list')
        },
        open_agent_student_list_activity_log: async function () {
            var ref=this;
            var jq=ref.jq();
            this.agentStudentActivitylog = []
            this.$refs.agent_student_activity_log_modal.show_modal()

            try {
                const params = { list_id: this.list_id }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_student_list_activity_log'), params);
                if (res.data.data.length) {
                    this.agentStudentActivitylog = res.data.data
                } else {
                    this.agentStudentActivitylog = null
                }

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        open_agent_student_activity_log: async function (item) {
            var ref=this;
            var jq=ref.jq();
            this.agentStudentActivitylog = []
            this.$refs.agent_student_activity_log_modal.show_modal()

            try {
                const params = Object.assign({}, item)
                var res = await jq.get(ref.url('api/v1/university/ajax/get_student_activity_log_by_model_id'), params);
                 if (res.data.data.length) {
                    this.agentStudentActivitylog = res.data.data
                } else {
                    this.agentStudentActivitylog = null
                }

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        editData: function (item) {
            if (!this.disabled) {
                // console.log(item);
                this.editItem = JSON.parse(JSON.stringify(item))
                this.editItem.dob = moment(this.editItem.dob).format("DD MMM YYYY");
                this.flag.show_edit_modal_form = !this.flag.show_edit_modal_form;
            }
        },
        toggle_modal_form: function(){
            this.flag.show_edit_modal_form = !this.flag.show_edit_modal_form;
        },
        async searchData () {
            this.getInternationListData()
        },
        setActive: function (menuItem) {
            this.activeItem = menuItem // no need for Vue.set()
        },
        isActive: function (menuItem) {
            return this.activeItem === menuItem
        },
        check_all_student_approval_status: function(check_all=false) {

            var ref=this;
            var send_form = ref.form.student_approval_status;

            // ref.sendStudentButtonShow = !ref.sendStudentButtonShow
            // console.log('check_all', check_all)

            if (check_all) {
                if (send_form.checked_all) {
                   ref.agentStudentListData.forEach(row => {
                        if (row.verified_at != null) {
                            send_form.agent_student_ids.push(row.id);
                        }
                   });
                } else send_form.agent_student_ids = [];

                send_form.agent_student_ids.length == this.agentStudentListData

            } else {
                var data = ref.agentStudentListData.filter(item => { item.verified_at != null })

                if (send_form.agent_student_ids.length == data.length) {
                    send_form.checked_all = true;
                } else send_form.checked_all = false;
            }
            
            if (send_form.agent_student_ids.length) {
                ref.sendStudentButtonShow = true
            } else {
                ref.sendStudentButtonShow = false
                send_form.checked_all = false
            }
            // console.log('send_form.agent_student_ids', send_form.agent_student_ids)
        },
        submit_to_finance_office: function(){

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Send List to Finance Office?',
                html: "Do you want to submit this list to Finance Office?<br/><br/><p style='text-align:left'>Remember, once you submit the list to the Finance Office, International Office will not be able to do further changes on this list.</p>",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit_to_finance_office_confirm()
                }
            })
        },
        submit_to_finance_office_confirm: async function(){

            var ref=this;
            var jq=this.jq();

            try{
                // console.log('ref.form.student_approval_status', ref.form.student_approval_status)
                const params = { list_id: this.list_id }
                var res = await jq.post(ref.url('api/v1/university/ajax/agent_student_submit_to_finance_office'), params);
                this.getInternationListData();
                // ref.alert(res.msg);
                Swal.fire({
                    position: 'top-center',
                    icon: 'success',
                    title: res.msg,
                    showConfirmButton: false,
                    timer: 1500
                })

            }catch(err){
                ref.alert(ref.err_msg(err), 'error')
            }finally{
                ref.wait_me('.agency-list-card', 'hide');
            }

        },
        agent_status: function(row){

            var ref=this;
            return ref.dropdownList.agent_statuses.find(each=>{
                return each.id==row.status;
            });

        },
        agent_status_update_confirmation: function(agent_id, new_status){
            this.form.agent_status_update.agent_id=agent_id;
            this.form.agent_status_update.new_status=new_status;
            this.$refs.agent_status_confirmation.show();
        },
        update_agent_status: async function(){

            this.$refs.agent_status_confirmation.hide();

            var ref=this;
            var jq=this.jq();
            var url=ref.url('api/v1/university/ajax/update_agent_status');

            try{

                ref.wait_me('.agency-list-card');
                var res=await jq.post(url, ref.form.agent_status_update);

                ref.form.agent_status_update.agent_id='';
                ref.form.agent_status_update.new_status='';
                ref.alert(res.msg);
                ref.getListData();

            }catch(err){
                ref.alert(ref.err_msg(err), 'error')
            }finally{
                ref.wait_me('.agency-list-card', 'hide');
            }

        },
        check_all_invitaion: function(check_all=false){
            this.$swal.fire({
                title: 'Are you sure?',
                text: "Do you want to accept this list from International Education Counseling Center?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger'
                    },
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.$swal.fire(
                        'Approved!',
                        'You have been accepted.',
                        'success'
                        )

                        var ref=this;
                        var invitation_from=ref.form.student_approval_status;

                        if(check_all){

                            if(invitation_from.checked_all){
                            ref.listData.forEach(row=>{
                                invitation_from.agent_ids.push(row.id);
                            });
                            }else  invitation_from.agent_ids=[];

                        }else{
                            
                            if(invitation_from.agent_ids.length==ref.listData.length){
                                invitation_from.checked_all=true;
                            }else invitation_from.checked_all=false;
                        }
                    } else if (
                        /* Read more about handling dismissals below */
                        result.dismiss === this.$swal.DismissReason.cancel
                    ) {
                        this.$swal.fire(
                        'Cancelled',
                        'Your imaginary file is safe :)',
                        'error'
                        )
                    }
                })
        },
        uni_course_level_insert_or_delete: async function(item){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.post(ref.url('api/v1/university/ajax/uni_course_level_insert_or_delete'));
                ref.alert(res.msg)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
                item.mapped_with_uni = !item.mapped_with_uni
            }
        },
        gotoBulkVerficationUploadPage: function () {
            this.$router.push({ name: 'BulkVerficationUpload', params: { id: this.$route.params.intake_id } })
        },
        goto_agent_wise_bulk_students: function () {
            this.$router.push({ name: 'AgencyWiseBulkStudent', params: { hash: this.hash_id(this.list_id) } })
        },
        getInternationListData: async function(){

            var ref=this;
            var jq=ref.jq();

            if (!ref.$route.params.id) {
               this.$router.push({ name: 'IntakeWiseAgentList' })
            } else {
                this.list_id = this.hash_id(this.$route.params.id, false)[0]
                if (!this.list_id) {
                    this.$router.push({ name: 'IntakeWiseAgentList', params: { id: this.list_id } })
                }
                this.intake_id = this.hash_id(this.$route.params.intake_id, false)[0]
                if (!this.intake_id) {
                    this.$router.push({ name: 'IntakeWiseAgentList', params: { id: this.list_id } })
                }else{

                    var url=ref.url('api/v1/university/ajax/get_uni_intake_info');

                    try{
                        var intake_res= await jq.get(url, {intake_id: this.intake_id});
                        ref.info.intake=intake_res.data.intake;
                    }catch(err){
                        // console.log(err);
                    }

                    try {
                        const params = Object.assign({}, { list_id: this.list_id })
                        var response = await jq.get(ref.url('api/v1/university/ajax/get_agent_info_by_list_id'), params);
                        this.agentListInfo = response.data.data
                        if (this.agentListInfo.io_status) {
                            this.disabled = true
                        }
                        // console.log('agentListInfo', this.agentListInfo)

                    } catch (err) {
                        ref.alert(ref.err_msg(err), 'error');
                    }

                    try {
                        const params = Object.assign({}, { list_id: this.list_id })
                        var com_response = await jq.get(ref.url('api/v1/university/ajax/get_io_agent_all_student_io_status_completed'), params);
                        this.completeButtonShow = com_response.data.data

                    } catch (err) {
                        ref.alert(ref.err_msg(err), 'error');
                    }

                }
            }

            try {
                // console.log('list_id', list_id)
                const params = Object.assign({}, this.search, { page: this.pagination.currentPage, per_page: this.pagination.perPage, list_id: this.list_id })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/gat_international_office_agent_student_list'), params);
                this.agentStudentListData = res.data.map(item => {
                    item.approval_status = item.approval_status ? Object.assign({}, item.approval_status, JSON.parse(item.approval_status.data)) : ''
                    return Object.assign({}, item)
                });
                // this.completeButtonShow = this.agentStudentListData.every(item => item.io_status_code == 'student_io_status_completed' || item.io_status_code == 'student_io_status_declined')
                // console.log('this.agentStudentListData', this.agentStudentListData)
                this.paginationData(res);
                this.gen_download_url();
                // console.log('listData', this.listData)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        getEnrollStatuses: async function(){
            var ref=this;
            var jq=ref.jq();
            try {
                const params = { group_code: 'student_enroll_statuses' }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_statuses_by_groups'), params);
                this.enroll_statuses = res.data.statuses.map(item => {
                    return Object.assign({}, item, JSON.parse(item.data))
                })

                this.treeselectStatusList = res.data.statuses.map(item => {
                    return {
                        id: item.id,
                        label: item.name
                    }
                })

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getIOStatuses: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                const params = { group_code: 'agent_tagged_statuses' }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_statuses_by_groups'), params);
                this.ioStatuses = res.data.statuses.map(item => {
                    return Object.assign({}, item, JSON.parse(item.data))
                })

                this.treeselectStatusList = res.data.statuses.map(item => {
                    return {
                        id: item.id,
                        label: item.name
                    }
                })
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getCourseLevelList: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.get(ref.url('api/v1/university/ajax/get_university_course_level_list'));
                this.courseLevelList = res.data.list.map(item => {
                    return {
                        id: item.course_level.id,
                        label: item.course_level.name
                    }
                });
                // console.log('this.courseLevelList', res.data.list)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        getStudentIOstatuses: async function(){

            var ref=this;
            var jq=ref.jq();
            try {
                const params = { group_code: 'student_international_office_statuses' }
                var res = await jq.get(ref.url('api/v1/university/ajax/get_statuses_by_groups'), params);
                this.student_io_statuses = res.data.statuses.map(item => {
                    return Object.assign({}, item, JSON.parse(item.data))
                })
                
                const filterData = res.data.statuses.filter(item => item.code != 'student_io_status_on_hold')
                this.student_io_statuses_treeselect = filterData.map(item => {
                    return {
                        id: item.id,
                        label: item.name
                    }
                })

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        agent_status_name: function(row){

            var ref=this;
            const status =  ref.ioStatuses.find(item=>{
                if (item.id == row.agent_tagged_status) {
                    return item
                }
            });
            // console.log('row', row)

            if (!status) {
                return '-'
            } else {
                return status.name
            }

        },
        agent_status_color: function(row){

            var ref=this;
            const status =  ref.ioStatuses.find(item=>{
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
        enroll_name: function(row){

            var ref=this;
            const status =  ref.enroll_statuses.find(item=>{
                if (item.id == row.student_enrollment_status) {
                    return item
                }
            });
            // console.log('row', row)

            if (!status) {
                return '-'
            } else {
                return status.name
            }

        },
        enroll_status_color: function(row){

            var ref=this;
            const status =  ref.enroll_statuses.find(item=>{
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
        io_status_name: function(row){

            var ref=this;
            const status =  ref.student_io_statuses.find(item=>{
                if (item.id == row.io_status) {
                    return item
                }
            });
            // console.log('row', row)

            if (!status) {
                return '-'
            } else {
                return status.name
            }

        },
        io_status_color: function(row){

            var ref=this;
            const status =  ref.student_io_statuses.find(item=>{
                if (item.id == row.io_status) {
                    return item
                }
            });

            if (!status) {
                return 'secondary'
            } else {
                return status.color
            }

        },
        agentStatusUpdate: function(item, dropdown){

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            let level = 'Put Remarks';
            let placeholder = 'This is an optional field';
            let html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="text" class="form-control" placeholder="'+placeholder+'"></div>';

            swalWithBootstrapButtons.fire({
                title: 'Agent Status Update?',
                html: html_input,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                preConfirm: () => {
                    return [
                        document.getElementById('swal_input').value
                    ]
                }
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
     
                    this.agentStatusUpdateConfirm(item, dropdown, result.value[0])

                }
            })
        },
        agentStatusUpdateConfirm: async function(item, dropdown, swal_input){
            var ref=this;
            var jq=ref.jq();

            try {
                const params = Object.assign({}, item, { swal_input: swal_input, agent_tagged_status: dropdown.id, code: dropdown.code})
                var res = await jq.post(ref.url('api/v1/university/ajax/io_student_agent_update'), params);
                this.getInternationListData();
                swal("Status Update", res.msg, "success")

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        enrollStatusUpdate: function(item, dropdown){

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            var level ='';
            var placeholder ='';
            var html_input ='';
            if(dropdown.code == 'student_enroll_status_enrolled'){
                level = 'Please specify Enrollment date';
                placeholder = 'Enter your Enrollment date';
                html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="date" class="form-control" placeholder="'+placeholder+'"></div>';
            }else if(dropdown.code == 'student_enroll_status_started_online'){
                level = 'Please specify Started Online date';
                placeholder = 'Enter your Started Online date';
                html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="date" class="form-control" placeholder="'+placeholder+'"></div>';
            }else if(dropdown.code == 'student_enroll_status_withdrawn'){
                level = 'Please specify withdrawal reason';
                placeholder = 'Enter your withdrawal reason';
                html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="text" class="form-control" placeholder="'+placeholder+'"></div>';
            }else{
                level = 'Put Remarks';
                placeholder = 'This is an optional field';
                html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="text" class="form-control" placeholder="'+placeholder+'"></div>';
            }

            swalWithBootstrapButtons.fire({
                // title: 'Agent Status Update?',
                // html: "Are you sure to change status?",
                title: 'Student Status Update!',
                html: html_input,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // input: 'text',
                // inputLabel: level,
                // inputPlaceholder: placeholder
                // reverseButtons: true
                preConfirm: () => {
                    return [
                    // document.getElementById('enrollment_date').value,
                    document.getElementById('swal_input').value
                    ]
                }
            }).then((result) => {
                if (result.isConfirmed) {
 
                    this.enrollStatusUpdateConfirm(item, dropdown, result.value[0])

                }
            })
        },
        enrollStatusUpdateConfirm: async function(item, dropdown, swal_input){
            var ref=this;
            var jq=ref.jq();

            try {
                
                const params = Object.assign({}, item, {student_enrollment_status: dropdown.id, code: dropdown.code, swal_input: swal_input})
                var res = await jq.post(ref.url('api/v1/university/ajax/enroll_student_status_update'), params);
                this.getInternationListData();
                swal("Status Update", res.msg, "success")

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        ioStatusUpdate: function(item, dropdown){

            if (dropdown.code == 'student_io_status_completed') {
                if (item.agent_tagged_status_code == 'agent_tagged_status_dispute') {
                    // this.alert('You can\'t approve this student', 'error')
                    this.alert('An agent\'s status cannot be approved if there is a dispute case', 'error')
                    return;
                } else if (item.agent_tagged_status_code == 'agent_tagged_status_not_tagged') {
                    this.alert('An agent\'s status cannot be approved if not tagged properly', 'error')
                    return;
                }

                if (item.student_enrollment_status_code != 'student_enroll_status_enrolled' && item.student_enrollment_status_code != 'student_enroll_status_started_online') {
                    this.alert('Student status should be enrolled or started online for approved', 'error')
                    return;
                }
            }

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            let level = 'Put Remarks';
            let placeholder = 'This is an optional field';
            let html_input = '<div class="form-group"><label for="usr">'+ level +':</label><input id="swal_input" type="text" class="form-control" placeholder="'+placeholder+'"></div>';

            swalWithBootstrapButtons.fire({
                title: 'IO Status Update!',
                html: html_input,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                preConfirm: () => {
                    return [
                    // document.getElementById('enrollment_date').value,
                    document.getElementById('swal_input').value
                    ]
                }
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
     
                    this.ioStatusUpdateConfirm(item, dropdown, result.value[0])

                }
            })
        },
        ioStatusUpdateConfirm: async function(item, dropdown, swal_input){
            var ref=this;
            var jq=ref.jq();
            console.log('item', item)

            try {
                const params = Object.assign({}, item, { swal_input: swal_input, io_status: dropdown.id, code: dropdown.code})
                var res = await jq.post(ref.url('api/v1/university/ajax/io_student_status_update'), params);
                this.getInternationListData();
                ref.$store.commit('siteInfo', {
                    key: 'io_status',
                    val: dropdown.code
                });
                swal("Status Update", res.msg, "success")

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        updateFormData: async function () {

            var ref=this;
            var jq=ref.jq();
            try{
                ref.wait_me('.wait_me_edit_form');
                const calculated_data = {
                    commissionable_tuition_fee: this.commissionable_tuition_fee_calculate,
                    commission: this.commission_calculate,
                }
                const params = Object.assign({}, ref.editItem, calculated_data )
                var res = await jq.post(ref.url('api/v1/university/ajax/update_agent_student_info'), params);
                this.getInternationListData()
                this.toggle_modal_form()
                // ref.alert(res.msg);
                Swal.fire({
                    position: 'top-center',
                    icon: 'success',
                    title: res.msg,
                    showConfirmButton: false,
                    timer: 1500
                })
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_edit_form', 'hide');
            }
        },
        addIoSupervisor: function(agentListInfo){
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })
            
            const supervisor = this.userTreeselect.find(item => item.id == agentListInfo.io_supervisor_id)

            swalWithBootstrapButtons.fire({
                title: 'Do you want to assign this list on '+ supervisor.label + '?',
                // html: "Do you want to accept this list?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
     
                    this.addIoSupervisorConfirm(agentListInfo)

                }
            })
        },
        addIoSupervisorConfirm: async function(agentListInfo){
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.post(ref.url('api/v1/university/ajax/add_io_supervisor'), agentListInfo);
                this.getInternationListData()
                ref.alert(res.msg)
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        io_status_updated: async function(agentListInfo){

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger ml-2'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Update IO status',
                html: "Do you want to change io status of the list?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
     
                    this.io_status_updated_confirm(agentListInfo)

                }
            })
        },
        io_status_updated_confirm: async function(agentListInfo){
            var ref=this;
            var jq=ref.jq();
            try {
                var res = await jq.post(ref.url('api/v1/university/ajax/update_io_status_in_agent_student_list'), agentListInfo);
                this.getInternationListData()
                ref.alert(res.msg)
            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        open_list_requests: function(agent_student_list){
            this.$refs.student_list_request.open_list_request_form(agent_student_list);
        },
        open_list_req_with_student: function(agent_student){
            this.$refs.student_list_request.open_list_req_with_student(agent_student);
        },
        toggle_modal_agent_student_list_activity_log: function(){
            this.flag.show_modal_agent_student_list_activity_log = !this.flag.show_modal_agent_student_list_activity_log;
        },
        toggle_modal_agent_student_activity_log: function(){
            this.flag.show_modal_agent_student_activity_log = !this.flag.show_modal_agent_student_activity_log;
        },
        gen_download_url: function () {
            var ref=this;
            var hash_ids  = new Hashids('sams_pay_export_hash_salt', 30);
            var institute_id = ref.store_auth_user.institute_id;
            ref.info.download_url = ref.url('download/international_office_student_list/'+hash_ids.encode(this.list_id, institute_id));

        },
        get_fo_review_reason: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/university/ajax/io_get_fo_review_reason')

            try {

                var res = await jq.get(url, {
                    list_id: ref.list_id
                });

                ref.info.review_reason=res.data.review_reason;

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }

        },
        clearRemarks: function () {
            this.form.student_remarks.agent_compnay_id = ''
            this.form.student_remarks.as_list_id = ''
            this.form.student_remarks.as_id = ''
            this.form.student_remarks.remarks = ''
            this.form.student_remarks.remarks_type = 'university'
        },
        saveRemarks: async function(){

            var ref=this;
            var jq=this.jq();

            try{
                const params = Object.assign({}, this.form.student_remarks, { list_id: this.list_id }) 
                var res = await jq.post(ref.url('api/v1/university/ajax/store_student_remarks'), params);
                this.clearRemarks()
                this.getStudentRemarksListData();
                ref.alert(res.msg);

            }catch(err){
                ref.alert(ref.err_msg(err), 'error')
            }

        },
        getStudentRemarksListData: async function(){

            var ref=this;
            var jq=ref.jq();

            try {
                const params = Object.assign({}, { list_id: this.list_id })
                ref.wait_me('.wait_student_remarks');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_student_remarks_list_id_wise_data'), params);
                this.studentRemarksListData = res.data.list

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_student_remarks', 'hide');
            }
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
        selectAll: {
            get: function () {
                return this.agentStudentListData ? this.selected.length == this.agentStudentListData.length : false;
            },
            set: function (value) {
                var selected = [];

                if (value) {
                    this.agentStudentListData.forEach(function (item) {
                        selected.push(item.id);
                    });
                }

                this.selected = selected;
            }
        },
        commissionable_tuition_fee_calculate: function () {
            return parseFloat(this.editItem.tuition_fee) - parseFloat(this.editItem.scholarship)
        },
        commission_calculate: function () {
            return this.commissionable_tuition_fee_calculate * (parseFloat(this.editItem.commission_percentage) / 100)
        },
        store_auth_user:function(){
            return this.cn(this.$store.state, 'site.auth_user', null);
        }
    },
    created: function(){
        this.setup_urls();
        this.getIOStatuses();
        this.getEnrollStatuses();
        this.getStudentIOstatuses();
        this.gen_download_url();
    },
    mounted: async function() {
        feather.replace();
        this.getInternationListData()
        this.getCourseLevelList()
        const countries = await this.countries()
        this.countryList = countries.map(item => {
            return {
                id: item.id,
                label: item.name
            }
        });

        this.get_fo_review_reason();
        this.getStudentRemarksListData()
        // this.showAgentStudentActiviyLog()
    }
}
</script>
<style>
.bs-stepper .bs-stepper-content {
    padding: 0rem 0rem !important;
}
.card {
    margin-bottom: 0rem!important;
}
#dropdown_button{
    font-size: 10px !important;
}

.multiple-avatars{
    display: inline;
    margin-right: -4px;
    /* border: 1px solid #777; */
    border-radius: 50%;
    padding: 2px;
    padding-bottom: 4px;
    background-color: #ddd;
}

.student_remarks_list {
    width: 100% !important;
    height: 258px !important;
    overflow-y: scroll !important;
    /* overflow-x: hidden; */
}

.student_remarks_list::-webkit-scrollbar-track
{
    -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
    background-color: #F5F5F5;
    border-radius: 10px;
}

.student_remarks_list::-webkit-scrollbar
{
    width: 10px;
    background-color: #F5F5F5;
}

.student_remarks_list::-webkit-scrollbar-thumb
{
    background-color: #047EAF;
    border-radius: 10px;
    background-image: -webkit-linear-gradient(0deg,rgba(255, 255, 255, 0.5) 25%, transparent 25%, transparent 50%,rgba(255, 255, 255, 0.5) 50%,rgba(255, 255, 255, 0.5) 75%, transparent 75%,transparent)
}
</style>