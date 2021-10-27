<template>
<section class="agency-list">
    <main-layout>

        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Gateway</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><router-link to="/">Dashboard</router-link></li>
                                <li class="breadcrumb-item active"><router-link to="/gateway/all-application">All Applications</router-link></li>
                                
                                <li class="breadcrumb-item active"><router-link :to="`/gateway/intake-wise-agent-list/${$route.params.id}`">{{ agentStudentListItem.list_code }}</router-link></li>
                                <li class="breadcrumb-item active">Agent wise students</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

            <div class="content-body">
                <section class="app-user-list">
                <section class="modern-horizontal-wizard">
                    <div class="bs-stepper wizard-modern modern-wizard-example">
                        <div class="bs-stepper-header">

                             <!-- <div>
                                <button v-on:click="goto_agent_wise_bulk_students()" class="step-trigger" style="text-decoration: none;">
                                    <span class="bs-stepper-box" style="width: 38px;height: 38px; color: #babfc7; background-color: rgba(186, 191, 199, 0.12); padding: 0.5em 0; border-radius: 0.35rem; font-weight: 500;">0</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">Bulk Verification 
                                        </span> 
                                    </span>
                                </button>
                            </div>

                            <div class="line">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right font-medium-2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </div> -->

                            <div class="step" :class="{ active: isActive('zero') }">
                                <button  @click="setActive('zero')" type="button" class="step-trigger" aria-selected="true">
                                    <span class="bs-stepper-box">0</span>
                                    <span class="bs-stepper-label">
                                        <!-- <span class="bs-stepper-title">Auto-Verification  <span class="badge badge-primary badge-pill"> {{ bulkStudentListData.length }} / {{ unbulkStudentListData.length }}</span></span> -->
                                        <span class="bs-stepper-title">Enrolled List by Uni</span>
                                    </span>
                                </button>
                            </div>
                            <div class="line">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right font-medium-2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </div>
                            <div class="step" :class="{ active: isActive('one') }">
                                <button  @click="setActive('one')" type="button" class="step-trigger" aria-selected="true">
                                    <span class="bs-stepper-box">1</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">International Office <span class="badge badge-primary badge-pill">8 / 16</span></span>
                                    </span>
                                </button>
                            </div>
                            <div class="line">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right font-medium-2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </div>
                            <div class="step" :class="{ active: isActive('two') }">
                                <button  @click="setActive('two')" type="button" class="step-trigger" aria-selected="false">
                                    <span class="bs-stepper-box">2</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">Finance Office <span class="badge badge-primary badge-pill">4 / 8</span></span> 
                                    </span>
                                </button>
                            </div>
                            <div class="line">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right font-medium-2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </div>
                            <div class="step" :class="{ active: isActive('three') }">
                                <button @click="setActive('three')" type="button" class="step-trigger" aria-selected="false">
                                    <span class="bs-stepper-box">3</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title"> Confirmed List <span class="badge badge-primary badge-pill">3 / 4</span></span> 
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content">
                            <div id="bulk-student" class="content wait_me_list_data" :class="{ active: isActive('zero') }">

                                <div class="card wait_me_verified_list_data">
                                    <div class="card-header d-block">
                                        <div class="row">
                                            <div class="col-6 col-md-6">
                                                <h3>Enrolled List by Uni List</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th width="75px">#</th>
                                                        <th>Agent Ref.</th>
                                                        <th>Student Name</th>
                                                        <th>Intake</th>
                                                        <!-- <th>University</th> -->
                                                        <th>University Ref.</th>
                                                        <th>Start Date</th>
                                                        <th>Added By</th>
                                                    </tr>
                                                </thead>
                                                <tbody v-if="bulkStudentListData.length > 0">
                                                    <tr v-for="(item, index) in bulkStudentListData" :key="index">
                                                        <td v-html="index + pagination.slOffset"></td>
                                                        <td v-html="item.agent_ref_no"></td>
                                                        <td v-html="item.first_name + ' ' + item.last_name"></td>
                                                        <td>
                                                            <span v-if="item.intake"  v-html="item.intake.name"></span>
                                                            <!-- <span  @click="gotoIntakeWiseAgentListPage(item)" class="badge badge-pill badge-light-primary" v-html="item.intake_name"></span> -->
                                                        </td>
                                                        <!-- <td>
                                                            <span v-if="item.university"  v-html="item.university.name"></span>
                                                        </td> -->
                                                        <td v-html="item.uni_ref_no"></td>
                                                        <td v-html="dDate(item.start_date)"></td>
                                                        <td>
                                                            <span v-if="item.added_by"  v-html="item.added_by.name"></span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <tbody v-else>
                                                    <tr>
                                                        <th colspan="7" class="text-center">
                                                            <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                                            Found no student data.
                                                        </th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <b-pagination
                                                class="mt-1 mr-1"
                                                align="right"
                                                v-model="paginationVerified.currentPage"
                                                pills
                                                :per-page="paginationVerified.perPage"
                                                :total-rows="paginationVerified.totalRows"
                                                @input="searcVerifiedBulkStudenthData"
                                                >
                                            </b-pagination>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div id="international-office" class="content wait_me_list_data" :class="{ active: isActive('one') }">
                                <div class="col-md-12 d-flex content-header pt-2 pb-1">
                                    <div class="col-md-6 d-flex">
                                        <div class="col-md-5">
                                            <h5 class="float-left mb-0" style="display: block;">
                                                <!-- Deadline: 
                                                <span v-if="cn(info.intake, 'end_date', null)" v-html="dDate(info.intake.end_date)"></span>
                                                <span v-else>Loading...</span> -->
                                                Agent Name: SAMS Pay
                                            </h5>
                                        </div>
                                        <span style="border-left: 1px solid rgba(0,0,0,.2); height: 25px;"></span>
                                        <div class="col-md-2">
                                            <span class="badge badge-pill badge-light-secondary" style="color: #615a5a; font-size: 15px;"> {{ agentStudentListItem.list_code }} </span>
                                          
                                        </div>
                                         <span class="ml-2" style="border-left: 1px solid rgba(0,0,0,.2); height: 25px;"></span>
                                        <div class="col-md-6" style="margin-top: -24px;">
                                          <span class="ml-1"> 
                                             <select class="select2 form-control task-assigned" id="task-assigned12" name="task-assigned">
                                                    <option value="Phill Buffer" selected>
                                                        Phill Buffer
                                                    </option>
                                                    <option value="Chandler Bing">
                                                        Chandler Bing
                                                    </option>
                                                    <option value="Ross Geller">
                                                        Ross Geller
                                                    </option>
                                                    <option value="Monica Geller">
                                                        Monica Geller
                                                    </option>
                                                    <option value="Joey Tribbiani">
                                                        Joey Tribbiani
                                                    </option>
                                                    <option value="Rachel Green">
                                                        Rachel Green
                                                    </option>
                                                </select>
                                             </span>
                                        </div>  
                                    </div>
                                    <div class="col-md-6 d-flex">
                                        <div class="col-md-2">
                                              
                                        </div>
                                        <div class="col-md-10" style="">
                                           <button type="button" class="btn btn-primary waves-effect" style="margin-left: 4%;"><i data-feather='download'></i> Download</button>
                                            
                                            <button type="button" class="btn btn-outline-success waves-effect" style="margin-left: 4%;">Save </button>
                                            
                                            <button type="button" class="btn btn-success float-right waves-effect confirm-approved" style="margin-right: -42px;"> Send list to finance office</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-datatable table-responsive pt-0"> 
                                        <div class="d-flex align-items-center col-actions float-right mb-1" style="margin-top: 15px;">
                                            <button v-show="sendStudentButtonShow" class="btn btn-info waves-effect waves-float waves-light mr-1" v-on:click="submit_to_finance_office()">
                                                <i data-feather="send"></i>
                                                Send to Finance Office
                                            </button>

                                                 <span class="mr-1 font-medium-2 hand" title=" Add a remarks" v-on:click="open_list_comment_for_agent()">
                                                    <span style="height: 18px; width: 18px;" data-feather="message-square"></span> 
                                                 </span>

                                                 <span class="mr-1 font-medium-2"  title="Send an email" > 
                                                    <span style="height: 18px; width: 18px;" data-feather="mail"></span>
                                                 </span>

                                                 <span class="mr-1 font-medium-2" href="" title="Assign a task" > 
                                                    <span style="height: 18px; width: 18px;" data-feather="check-square"></span> 
                                                 </span>

                                        </div>
                                          
                                        <table class="user-list-table table"> 
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Student Details</th>
                                                    <th style="width: 5px;">COURSE Details</th>
                                                    
                                                    <th class="text-right">Fees/Comm</th>  
                                                    <th>Agent</th>
                                                    <th>Student</th> 
                                                    <!-- <th>V.Status</th>  -->
                                                    <th>IO.Status</th>
                                                    <th>
                                                        <div class="custom-control custom-checkbox">
                                                            <input class="custom-control-input" type="checkbox" id="check-all-bulk-student" v-model="form.student_approval_status.checked_all" v-on:change="check_all_student_approval_status(true)">
                                                            <label class="custom-control-label" for="check-all-bulk-student"></label>
                                                        </div>
                                                        <!-- <input type="checkbox" v-model="selectAll"> -->
                                                    </th>
                                                    <th>Actions</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody v-if="agentStudentListData.length > 0">
                                                <tr v-for="(item, index) in agentStudentListData" :key="index">
                                                    <td v-html="index + pagination.slOffset"></td>
                                                    <td>
                                                          <div class="d-flex justify-content-left align-items-center">
                                                            <div class="avatar-wrapper">
                                                            <div class="avatar mr-1">
                                                                <!-- <img src="" alt="Avatar" height="20" width="20"/> -->
                                                                <b-avatar variant="primary" :text="avatarText(item.student_name)"></b-avatar>
                                                            </div>
                                                            </div>
                                                            <div class="d-flex flex-column">
                                                                <a href="" class="user_name text-truncate">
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
                                                                </a>
                                                                <small class="emp_post text-info" v-html="dDate(item.student_dob)"></small>
                                                                <span class="text-truncate align-middle cursor-pointer">
                                                                    <small class="emp_post text-muted">
                                                                    <span class="badge badge-pill badge-light-success" style="font-size: 10px">{{ agentStudentListItem.list_code }}</span>
                                                                    </small>★
                                                                    <small class="emp_post text-muted" style="font-size: 11px">
                                                                        <span class="">Sponsored</span>
                                                                    </small>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="text-truncate align-middle cursor-pointer" style="font-size: 13px">
                                                            <span v-tooltip="item.subject" v-html="item.subject"></span>
                                                        </span>
                                                        <br />

                                                        <small class="emp_post text-muted" v-html="cn(item, 'course_level.name', '-')"> ★

                                                            <span class="badge badge-pill badge-light-primary mr-1">July 2022</span>
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <small class="text-truncate align-middle float-right" v-html="'£ ' + item.tuition_fee"></small><br>
                                                        <small class="emp_post text-muted text-truncate align-middle float-right" v-html="'£ ' + random_number(1000)+' &#9733; ' + random_number()"></small><br>
                                                    </td>
                                                    <td>

                                                        <!-- <span  v-if="item.agent_company" v-html="item.agent_company.name"></span> -->
                                                        <b-dropdown size="sm" text="Confirmed" variant="outline-success">
                                                            <b-dropdown-item href="javascript:void(0)">
                                                                <span>Confirmed</span>                                                                                     
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                          
                                                                <span>Dispute</span>                                                                                    
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                         
                                                                <span>Not Tagged</span>                                                                                      
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                           
                                                                <span>Visa Only</span>                                            
                                                            </b-dropdown-item>
                                                        </b-dropdown>
                                                    </td>
                                                    <td>
                                                        <b-dropdown size="sm" text="Enrolled" variant="outline-warning">
                                                            <b-dropdown-item href="javascript:void(0)">
                                                                <span>Enrolled</span>                                                                                     
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                          
                                                                <span>Started Online</span>                                                                                    
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                         
                                                                <span>Withdrawn</span>                                                                                      
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                           
                                                                <span>Not Arrived</span>                                            
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                           
                                                                <span>Visa refused</span>                                            
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                           
                                                                <span>Not Attending</span>                                            
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                           
                                                                <span>Waiting for Visa</span>                                            
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                           
                                                                <span>Others</span>                                            
                                                            </b-dropdown-item>
                                                        </b-dropdown>
                                                    </td>
                                                    <!-- <td>
                                                        <span class="badge badge-pill badge-light-success" v-if="item.verified_at !== null" v-html="'Verified'"></span>
                                                        <span class="badge badge-pill badge-light-warning" v-else v-html="'Unverified'"></span>
                                                    </td> -->
                                                    <td>
                                                        <b-dropdown size="sm" text="New" variant="outline-secondary ">
                                                            <b-dropdown-item href="javascript:void(0)">
                                                                <span>New</span>                                                                                     
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                          
                                                                <span>On Hold</span>                                                                                    
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                         
                                                                <span>Completed</span>                                                                                      
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                           
                                                                <span>Working</span>                                            
                                                            </b-dropdown-item>
                                                        </b-dropdown>
                                                    </td>
                                                    <td>
                                                        <div class="custom-control custom-checkbox" v-if="item.verified_at !== null">
                                                            <div v-if="item.approval_status">
                                                                <span v-html="item.approval_status.name" :class="'badge badge-pill badge-light-' + item.approval_status.color"></span>
                                                            </div>
                                                            <div v-else>
                                                                <input class="custom-control-input" type="checkbox" name="approval_student_ids" :id="'agent-student-checkbox-' + item.id" :value="item.id" v-model="form.student_approval_status.agent_student_ids" v-on:change="check_all_student_approval_status()">
                                                                <label class="custom-control-label" :for="'agent-student-checkbox-' + item.id"></label>
                                                            </div>
                                                        </div>
                                                        <!-- <input type="checkbox" v-model="selected" :value="item.id" number> -->
                                                    </td>
                                                    <td>
                                                        <!-- <span title="Write message" style="margin-right: 5px;"><message-square-icon size="3x" class="custom-class"></message-square-icon></span>

                                                        <span title="Send message" style="margin-right: 5px;"><send-icon size="3x" class="custom-class"></send-icon></span>

                                                        <span title="Send message" style="margin-right: 5px;"><check-square-icon size="3x" class="custom-class"></check-square-icon></span>

                                                        <span title="Activity log" style="margin-right: 5px;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text font-medium-2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg></span> -->
                                                    </td>
                                                    <td>
                                                        <check-circle-icon size="2x" class="text-success" v-if="item.verified_at !== null" v-tooltip="'Verified'"></check-circle-icon>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tbody v-else>
                                                <tr>
                                                    <th colspan="9" class="text-center">
                                                        <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                                        Found no student data.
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

                                <!-- <div class="card" style="background: #fbf3f5;">
                                <h5>Late Submission</h5>
                                <div class="card-datatable table-responsive pt-0">
                                          
                                        <table class="missed-user-list-table table"> 
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>#</th> 
                                                    <th>Student Details</th>
                                                    <th>COURSE Details</th> 
                                                    <th class="text-right">Fees/Commission</th>  
                                                    <th>Action</th>  
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div> -->
                            </div>

                            <div id="finance-office" class="content wait_me_list_data" :class="{ active: isActive('two') }"> 
                                <div class="col-md-12 d-flex content-header  pt-2 pb-1">  
                                    <div class="col-md-6 d-flex">
                                        <div class="col-md-5">
                                            <h5 class="float-left mb-0" style="display: block;">
                                                <!-- Deadline: 
                                                <span v-if="cn(info.intake, 'end_date', null)" v-html="dDate(info.intake.end_date)"></span>
                                                <span v-else>Loading...</span> -->
                                                Agent Name: SAMS Pay
                                            </h5>  
                                        </div>
                                        <span style="border-left: 1px solid rgba(0,0,0,.2); height: 25px;"></span>
                                        <div class="col-md-2">
                                            <span class="badge badge-pill badge-light-secondary" style="color: #615a5a; font-size: 15px;"> {{ agentStudentListItem.list_code }} </span>
                                         
                                        </div>
                                         <span class="ml-2" style="border-left: 1px solid rgba(0,0,0,.2); height: 25px;"></span>
                                        <div class="col-md-6" style="margin-top: -24px;">
                                          <span class="ml-1"> 
                                             <select class="select2 form-control task-assigned" id="task-assigned2" name="task-assigned">
                                                    <option value="Phill Buffer" selected>
                                                        Shah Rakibur Rahman
                                                    </option>
                                                    <option value="Chandler Bing">
                                                        Chandler Bing
                                                    </option>
                                                    <option value="Ross Geller">
                                                        Ross Geller
                                                    </option>
                                                    <option value="Monica Geller">
                                                        Monica Geller
                                                    </option>
                                                    <option value="Joey Tribbiani">
                                                        Joey Tribbiani
                                                    </option>
                                                    <option value="Rachel Green">
                                                        Rachel Green
                                                    </option>
                                                </select>
                                             </span>
                                        </div>  
                                    </div>
                                     <div class="col-md-6 d-flex">
                                        <div class="col-md-2">
                                             
                                        </div>
                                        <div class="col-md-10">
                                            <button type="button" class="btn btn-primary waves-effect" style="margin-left: 4%;"><i data-feather='download'></i> Download</button>
                                            <button type="button" class="btn btn-outline-success waves-effect"  style="margin-left: 2%;"> Save</button>
                                            <button type="button" class="btn btn-success float-right waves-effect confirm-approved"  style="margin-right: 15px;"> Send list for Review</button>
                                        </div> 
                                    </div> 
                                </div>
                                <div class="card">
                                    <div class="card-datatable table-responsive pt-0"> 
                                        <div class="d-flex align-items-center col-actions float-right  mb-1" style="margin-top: 15px;">
                                                 <button type="button" class="mr-1 btn btn-outline-primary waves-effect"><i data-feather='upload' title=" Upload Payment Data"></i>
                                                
                                                 </button>
                                                 <span class="mr-1 font-medium-2" title=" Add a remarks">
                                                 <span style="height: 18px; width: 18px;" data-feather="message-square"></span> 
                                                 </span>
                                                 <span class="mr-1 font-medium-2"  title="Send an email" > 
                                                    <span style="height: 18px; width: 18px;" data-feather="mail"></span>
                                                 </span>
                                                 <span class="mr-1 font-medium-2" href="" title="Assign a task" > 
                                                    <span style="height: 18px; width: 18px;" data-feather="check-square"></span> 
                                                 </span>  
                                        </div>
                                    
                                        <!-- <table class="finance-ofice-list-table table">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>#</th> 
                                                    <th>Student Details</th>
                                                    <th>COURSE Details</th>
                                                    <th>Fund</th>
                                                    <th> Paid/Fees  </th>
                                                    <th>Payment</th>  
                                                    <th>IO. Status</th>
                                                    <th>Actions</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                        </table> -->
                                        <table class="user-list-table table"> 
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>#</th> 
                                                    <th>Student Details</th>
                                                    <th>COURSE Details</th>
                                                    <th>Paid/Fees  </th>
                                                    <th>Payment</th>  
                                                    <th>IO. Status</th>
                                                    <th>Actions</th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody v-if="agentStudentListData.length > 0">
                                                <tr v-for="(item, index) in agentStudentListData" :key="index">
                                                    <td v-html="index + pagination.slOffset"></td>
                                                    <td>
                                                          <div class="d-flex justify-content-left align-items-center">
                                                            <div class="avatar-wrapper">
                                                            <div class="avatar mr-1">
                                                                <!-- <img src="" alt="Avatar" height="20" width="20"/> -->
                                                                <b-avatar variant="primary" :text="avatarText(item.student_name)"></b-avatar>
                                                            </div>
                                                            </div>
                                                            <div class="d-flex flex-column">
                                                                <a href="" class="user_name text-truncate">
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
                                                                </a>
                                                                <small class="emp_post text-info" v-html="dDate(item.student_dob)"></small>
                                                                <span class="text-truncate align-middle cursor-pointer">
                                                                    <small class="emp_post text-muted">
                                                                    <span class="badge badge-pill badge-light-success" style="font-size: 10px">{{ agentStudentListItem.list_code }}</span>
                                                                    </small>★
                                                                    <small class="emp_post text-muted" style="font-size: 11px">
                                                                        <span class="">Sponsored</span>
                                                                    </small>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="text-truncate align-middle cursor-pointer" style="font-size: 13px">
                                                            <span v-tooltip="item.subject" v-html="item.subject"></span>
                                                        </span>
                                                        <br />
                                                        <small class="emp_post text-muted" v-if="item.course_level" v-html="item.course_level.name"> ★
                                                            <span class="badge badge-pill badge-light-primary mr-1">July 2022</span>
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <small class="text-truncate align-middle float-right" v-html="'£ ' + item.tuition_fee"></small><br>
                                                        <small class="emp_post text-muted text-truncate align-middle float-right" v-html="'£ ' + random_number(1000)+' &#9733; ' + random_number()"></small><br>
                                                    </td>
                                                    <td>
                                                        <!-- <span  v-if="item.agent_company" v-html="item.agent_company.name"></span> -->
                                                        <b-dropdown size="sm" text="Partially Paid" variant="outline-info">
                                                            <b-dropdown-item href="javascript:void(0)">
                                                                <span>Partially Paid</span>                                                                                     
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                          
                                                                <span>Waiting for payment</span>                                                                                    
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                         
                                                                <span>Full Paid</span>                                                                                      
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                           
                                                                <span>Due</span>                                            
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                           
                                                                <span>Waiting for confirmation</span>                                            
                                                            </b-dropdown-item>
                                                        </b-dropdown>
                                                    </td>
                                                    <td>
                                                        <b-dropdown size="sm" text="New" variant="outline-secondary">
                                                            <b-dropdown-item href="javascript:void(0)">
                                                                <span>New</span>                                                                                     
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                          
                                                                <span>On Hold</span>                                                                                    
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                         
                                                                <span>Completed</span>                                                                                      
                                                            </b-dropdown-item>
                                                            <b-dropdown-item href="javascript:void(0)">                                           
                                                                <span>Working</span>                                            
                                                            </b-dropdown-item>
                                                        </b-dropdown>
                                                    </td>
                                                    <!-- <td>
                                                        <span class="badge badge-pill badge-light-success" v-if="item.verified_at !== null" v-html="'Verified'"></span>
                                                        <span class="badge badge-pill badge-light-warning" v-else v-html="'Unverified'"></span>
                                                    </td> -->
                                                    <td>
                                                        <span class="text-truncate align-middle"><span class="badge badge-light-success" style="font-size:11px;">Approved</span></span>
                                                    </td>
                                                    <td>
                                                        <div class="custom-control custom-checkbox" v-if="item.verified_at !== null">
                                                            <div v-if="item.approval_status">
                                                                <span v-html="item.approval_status.name" :class="'badge badge-pill badge-light-' + item.approval_status.color"></span>
                                                            </div>
                                                            <div v-else>
                                                                <input class="custom-control-input" type="checkbox" name="approval_student_ids" :id="'agent-student-checkbox-' + item.id" :value="item.id" v-model="form.student_approval_status.agent_student_ids" v-on:change="check_all_student_approval_status()">
                                                                <label class="custom-control-label" :for="'agent-student-checkbox-' + item.id"></label>
                                                            </div>
                                                        </div>
                                                        <!-- <input type="checkbox" v-model="selected" :value="item.id" number> -->
                                                    </td>
                                                    <td>
                                                        <!-- <span title="Write message" style="margin-right: 5px;"><message-square-icon size="3x" class="custom-class"></message-square-icon></span>

                                                        <span title="Send message" style="margin-right: 5px;"><send-icon size="3x" class="custom-class"></send-icon></span>

                                                        <span title="Send message" style="margin-right: 5px;"><check-square-icon size="3x" class="custom-class"></check-square-icon></span>

                                                        <span title="Activity log" style="margin-right: 5px;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text font-medium-2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg></span> -->
                                                    </td>
                                                    <td>
                                                        <check-circle-icon size="2x" class="text-success" v-if="item.verified_at !== null" v-tooltip="'Verified'"></check-circle-icon>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tbody v-else>
                                                <tr>
                                                    <th colspan="9" class="text-center">
                                                        <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                                        Found no student data.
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
                                        <!-- <b-pagination
                                            class="mt-1 mr-1"
                                            align="right"
                                            v-model="pagination.currentPage"
                                            pills
                                            :per-page="pagination.perPage"
                                            :total-rows="pagination.totalRows"
                                            @input="searchData"
                                            >
                                        </b-pagination> -->
                                   </div>
                                </div>
                            </div>

                            <div id="admin-step" class="content wait_me_list_data" :class="{ active: isActive('three') }"> 
                                <div class="col-md-12 d-flex content-header  pt-2 pb-1">   
                                    <div class="col-md-6 d-flex">
                                        <div class="col-md-5">
                                            <h5 class="float-left mb-0" style="display: block;">
                                                <!-- Deadline: 
                                                <span v-if="cn(info.intake, 'end_date', null)" v-html="dDate(info.intake.end_date)"></span>
                                                <span v-else>Loading...</span> -->
                                                Agent Name: SAMS Pay
                                            </h5>  
                                        </div>
                                        <span style="border-left: 1px solid rgba(0,0,0,.2); height: 25px;"></span>
                                        <div class="col-md-2">
                                            <span class="badge badge-pill badge-light-secondary" style="color: #615a5a; font-size: 15px;"> {{ agentStudentListItem.list_code }} </span>
                                         
                                        </div>
                                         <span class="ml-2" style="border-left: 1px solid rgba(0,0,0,.2); height: 25px;"></span>
                                        <div class="col-md-6" style="margin-top: -24px;">
                                          <span class="ml-1"> 
                                             <select class="select2 form-control task-assigned" id="task-assigned3" name="task-assigned">
                                                    <option value="Phill Buffer" selected>
                                                        Anisur Rahman
                                                    </option>
                                                    <option value="Chandler Bing">
                                                        Chandler Bing
                                                    </option>
                                                    <option value="Ross Geller">
                                                        Ross Geller
                                                    </option>
                                                    <option value="Monica Geller">
                                                        Monica Geller
                                                    </option>
                                                    <option value="Joey Tribbiani">
                                                        Joey Tribbiani
                                                    </option>
                                                    <option value="Rachel Green">
                                                        Rachel Green
                                                    </option>
                                                </select>
                                             </span>
                                        </div>  
                                    </div>
                                    <div class="col-md-6 d-flex">
                                        <div class="col-md-2">
                                             
                                        </div>
                                        <div class="col-md-10">
                                            <button type="button" class="btn btn-primary waves-effect" style="margin-left: 4%;"><i data-feather='download'></i> Download</button>
                                            <button type="button"  class="btn btn-outline-success waves-effect" style="margin-left: 3%;">Save </button> 
                                            <a href="#" class="btn btn-success float-right waves-effect" style="margin-right: -21px;"> Send confirmed list to Agent</a>
                                        </div> 
                                    </div> 
                                </div>
                                <div class="card">
                                    <div class="card-datatable table-responsive pt-0"> 
                                        <div class="d-flex align-items-center col-actions float-right  mb-1" style="margin-top: 15px;">
                                                 <span class="mr-1 font-medium-2" title=" Add a remarks">
                                                 <span style="height: 18px; width: 18px;" data-feather="message-square"></span> 
                                                 </span>
                                                 <span class="mr-1 font-medium-2"  title="Send an email" > 
                                                    <span style="height: 18px; width: 18px;" data-feather="mail"></span>
                                                 </span>
                                                 <span class="mr-1 font-medium-2" href="" title="Assign a task" > 
                                                    <span style="height: 18px; width: 18px;" data-feather="check-square"></span> 
                                                 </span> 
                                        </div>
                                        <!-- <table class="approved-review-list-table table">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Student Details</th>
                                                    <th>COURSE Details</th>
                                                    <th>Status</th>
                                                    <th>Fees/Comm </th> 
                                                    <th>Approved</th>  
                                                    <th></th>
                                                </tr>
                                            </thead>
                                        </table> -->
                                        <table class="user-list-table table"> 
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Student Details</th>
                                                    <th>COURSE Details</th>
                                                    <th>Status</th>
                                                    <th>Fees/Comm </th> 
                                                    <th><div class="custom-control custom-checkbox"> <input class="custom-control-input" type="checkbox" value="" id="checkboxSelectAll"><label class="custom-control-label" for="checkboxSelectAll"></label></div></th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody v-if="agentStudentListData.length > 0">
                                                <tr v-for="(item, index) in agentStudentListData" :key="index">
                                                    <td v-html="index + pagination.slOffset"></td>
                                                    <td>
                                                          <div class="d-flex justify-content-left align-items-center">
                                                            <div class="avatar-wrapper">
                                                            <div class="avatar mr-1">
                                                                <!-- <img src="" alt="Avatar" height="20" width="20"/> -->
                                                                <b-avatar variant="primary" :text="avatarText(item.student_name)"></b-avatar>
                                                            </div>
                                                            </div>
                                                            <div class="d-flex flex-column">
                                                                <a href="" class="user_name text-truncate">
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
                                                                </a>
                                                                <small class="emp_post text-info" v-html="dDate(item.student_dob)"></small>
                                                                <span class="text-truncate align-middle cursor-pointer">
                                                                    <small class="emp_post text-muted">
                                                                    <span class="badge badge-pill badge-light-success" style="font-size: 10px">{{ agentStudentListItem.list_code }}</span>
                                                                    </small>★
                                                                    <small class="emp_post text-muted" style="font-size: 11px">
                                                                        <span class="">Sponsored</span>
                                                                    </small>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="text-truncate align-middle cursor-pointer" style="font-size: 13px">
                                                            <span v-tooltip="item.subject" v-html="item.subject"></span>
                                                        </span>
                                                        <br />
                                                        <small class="emp_post text-muted" v-if="item.course_level" v-html="item.course_level.name"> ★
                                                            <span class="badge badge-pill badge-light-primary mr-1">July 2022</span>
                                                        </small>
                                                    </td>


                                                    <td>
                                                       <div class="d-flex justify-content-left align-items-center"><span data-toggle="tooltip" data-html="true" class="badge badge-light-success" title="" data-original-title="<span>Confirmed<br> <span class='font-weight-bold'>Mizanur Rahman</span> <br> <span class='font-weight-bold text-danger'>36 minutes ago</span></span>">Confirmed</span><span data-toggle="tooltip" data-html="true" class="badge  badge-light-warning ml-1" title="" data-original-title="<span>Not Arrived<br> <span class='font-weight-bold'>Mizanur Rahman</span> <br> <span class='font-weight-bold text-danger'>36 minutes ago</span></span>">Not Arrived</span><span data-toggle="tooltip" data-html="true" class="badge badge-light-success ml-1" title="" data-original-title="<span>Full Paid<br> <span class='font-weight-bold'>Mizanur Rahman</span> <br> <span class='font-weight-bold text-danger'>36 minutes ago</span></span>">Full Paid</span></div>
                                                    </td>
                                                    <td>
                                                        <small class="text-truncate align-middle float-right" v-html="'£ ' + item.tuition_fee"></small><br>
                                                        <small class="emp_post text-muted text-truncate align-middle float-right" v-html="'£ ' + random_number(1000)+' &#9733; ' + random_number()"></small><br>
                                                    </td>
                                                    <td>
                                                        <div class="custom-control custom-checkbox"> <input class="custom-control-input" type="checkbox" value="" id="checkboxSelectAll"><label class="custom-control-label" for="checkboxSelectAll"></label></div>
                                                    </td>
                                                    <td>
                                                        <span title="Activity log" style="margin-right: 5px;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text font-medium-2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg></span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tbody v-else>
                                                <tr>
                                                    <th colspan="7" class="text-center">
                                                        <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                                        Found no student data.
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
                                        <!-- <b-pagination
                                            class="mt-1 mr-1"
                                            align="right"
                                            v-model="pagination.currentPage"
                                            pills
                                            :per-page="pagination.perPage"
                                            :total-rows="pagination.totalRows"
                                            @input="searchData"
                                            >
                                        </b-pagination> -->
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>
                </section>
            </div>

        <sidebar-form 
            :show_sidebar="flag.show_list_comment_form"
            v-on:toggle-sidebar="toggle_list_comment_form()"
        >
            <div class="mb-1">
                <h5>
                    <span class="align-middle">Add a Comment</span>
                </h5>
            </div>

            <div class="row">
                <div class="col form-group">
                    <label class="form-label">Comment For</label>
                    <div class="row">
                        <div class="col" v-for="row in list.user_types" :key="row.id">
                            <b-form-radio name="comment_for" :value="row.id" v-model="form.list_comment.visible_type_id">
                                <span v-html="row.name"></span>
                            </b-form-radio>
                        </div>
                        <!-- <div class="col">
                            <b-form-radio name="comment_for">Agent</b-form-radio>
                        </div> -->
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col form-group">
                    <textarea class="form-control" rows="4" placeholder="Enter your message" v-model="form.list_comment.message"></textarea>
                </div>
            </div>

            <div class="row">
                <div class="col form-group">
                    <button class="btn btn-primary waves-effect waves-float waves-light" v-on:click="save_list_comment()">
                        Save
                    </button>
                </div>
            </div>

        </sidebar-form>

    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
// import { BPagination, BAvatar, BDropdown, BDropdownItem } from 'bootstrap-vue'
import { BPagination, BAvatar, BDropdown, BDropdownItem, BFormRadio } from 'bootstrap-vue'

// import { MessageSquareIcon, SendIcon, CheckSquareIcon, MoreVerticalIcon, CheckCircleIcon } from 'vue-feather-icons'
//import { MessageSquareIcon, SendIcon, CheckSquareIcon, CheckCircleIcon } from 'vue-feather-icons'
import Swal from 'sweetalert2';
import SidebarForm from '../../SidebarForm';

export default{
    name: 'AgentWiseStudentList',
    components:{
        MainLayout,
        // BPagination, BAvatar, BDropdown, BDropdownItem,
        BPagination, BAvatar,
        //MessageSquareIcon, SendIcon, CheckSquareIcon, CheckCircleIcon,
        BDropdown,
        BDropdownItem,
        SidebarForm,
        BFormRadio
    },
    data:()=>{
        return {
            list:{
                user_types:[]
            },
            list_id: null,
            intake_id: null,
            bulkStudentListData: [],
            activeItem: 'zero',
            pagination: {
                currentPage: 1,
                totalRows: 0,
                perPage: 2,
                slOffset: 1
            },
            agentStudentListData: [],
            agentStudentListItem: {},
            flag: {
                show_agent_form:false,
                show_list_comment_form: false
            },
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
                }
            },
            selected: [],
            editItem: {},
            approvalStudentIds: [],
            info:{
                intake:{
                    name: ''
                }
            }
        };
    },
    methods:{
        init_data: async function(){
            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/university/ajax/intake_agent_list_init_data');

            try{
                var res=await jq.get(url);
                ref.list.user_types=res.data.user_types;
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }
        },
        editData: function (item) {
            this.editItem = item
            // console.log('edit data', item)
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
                title: 'Student Submit',
                html: "Do you want to submit to Finance Office?",
                icon: 'info',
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

                var res = await jq.post(ref.url('api/v1/university/ajax/agent_student_submit_to_finance_office'), ref.form.student_approval_status);

                ref.form.student_approval_status.checked_all = false;
                ref.form.student_approval_status.agent_student_ids = [];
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
                        console.log(err);
                    }

                }
            }

            try {
                // console.log('list_id', list_id)
                const params = Object.assign({}, { page: this.pagination.currentPage, per_page: this.pagination.perPage, list_id: this.list_id })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/gateway_agent_wise_student_list'), params);
                this.agentStudentListData = res.data.map(item => {
                    item.approval_status = item.approval_status ? Object.assign({}, item.approval_status, JSON.parse(item.approval_status.data)) : ''
                    return Object.assign({}, item)
                });
                // console.log('this.agentStudentListData', this.agentStudentListData)
                this.paginationData(res)
                // console.log('listData', this.listData)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
            }
        },
        getAgentStudentListCodeByListId: async function(){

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
                }
            }

            try {
                const params = Object.assign({}, { list_id: this.list_id })
                var res = await jq.get(ref.url('api/v1/university/ajax/ger_agent_wise_student_list_code'), params);
                this.agentStudentListItem = res.data.item

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
        },        
        async searcVerifiedBulkStudenthData () {
            this.getbulkStudentListData()
        },
        getbulkStudentListData: async function(){

            var ref=this;
            var jq=ref.jq();

            if (!ref.$route.params.id) {
               this.$router.push({ name: 'AgentWiseStudentList' })
            } else {
                this.list_id = this.hash_id(ref.$route.params.id, false)[0]
                if (!this.list_id) {
                    this.$router.push({ name: 'AgentWiseStudentList', params: { id: this.list_id } })
                }
            }

            try {
                const params = Object.assign({}, { list_id: this.list_id, page: this.paginationVerified.currentPage, per_page: this.paginationVerified.perPage })
                ref.wait_me('.wait_me_verified_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_bulk_agent_student_list'), params);
                // console.log('this.bulkStudentListData', res.data)
                this.bulkStudentListData = res.data
                this.paginationVerifiedData(res)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_verified_list_data', 'hide');
            }
        },
        bulkAgentStudentVerify: async function(item){

            var ref=this;
            var jq=ref.jq();

            ref.wait_me('.wait_me_unverified_list_data');

            try {
                var res = await jq.post(ref.url('api/v1/university/ajax/verify_unverified_agent_student'), item);
                ref.alert(res.msg)
                this.getbulkStudentListData();
                this.getUnbulkStudentListData();

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
                //item.mapped_with_uni = !item.mapped_with_uni
            }finally{
                ref.wait_me('.wait_me_unverified_list_data', 'hide');
            }
        },
        toggle_list_comment_form: async function(){

            var ref=this;
            var form=ref.form.list_comment;
            ref.flag.show_list_comment_form=!ref.flag.show_list_comment_form;

            if(!ref.flag.show_list_comment_form){
                form.visible_type_id='';
                form.message='';
                form.list_id='';
                form.student_id='';
            }

        },
        open_list_comment_for_agent: function(){

            var ref=this;
            var form=ref.form.list_comment;
            form.list_id=ref.agentStudentListItem.id;
            this.toggle_list_comment_form();

        },
        save_list_comment: async function(){

            var ref=this;
            var jq=ref.jq();
            var url=ref.url('api/v1/university/ajax/save_student_list_comment');

            try{
                ref.wait_me('.sidebar-form');
                var res=await jq.post(url, ref.form.list_comment);
                ref.toggle_list_comment_form();
                ref.alert(res.msg);
            }catch(err){
                ref.alert(ref.err_msg(err), 'error');
            }finally{
                ref.wait_me('.sidebar-form', 'hide');
            }

        }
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
        }
    },
    created: function(){
        this.setup_urls();
    },
    mounted: function(){
        feather.replace();
        this.init_data();
        this.getbulkStudentListData()
        this.getAgentStudentListCodeByListId()
        this.getInternationListData()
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
</style>