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
                                        <!-- <span class="bs-stepper-title">Auto-Verification  <span class="badge badge-primary badge-pill"> {{ verifiedBulkStudentListData.length }} / {{ unverifiedBulkStudentListData.length }}</span></span> -->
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
                        <h3>Verified Student List</h3>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <!-- <th width="2%">#</th> -->
                                <th width="5%">Name</th>
                                <th>Uni Ref</th>
                                <th>DOB</th>
                                <th>Course Info</th>
                                <!-- <th>Start Date</th> -->
                                <!-- <th>Course Title</th> -->
                                <th>Tuition fee</th>
                                <th>Commission</th>
                                <th class="text-center">Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody v-if="verifiedBulkStudentListData.length > 0">
                            <tr v-for="(item, index) in verifiedBulkStudentListData" :key="index">
                                <!-- <td>
                                    <span v-html="index + pagination.slOffset"></span>
                                </td> -->
                                <td class="sorting_1">
                                    <div class="d-flex justify-content-left align-items-center">
                                        <!-- <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div> -->
                                        <div class="avatar-wrapper">
                                            <div class="avatar  mr-1">
                                                <img :src="item.flag_url" alt="Avatar" height="32" width="32">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <a href="#/student-list" class="user_name text-truncate" data-toggle="modal" data-target="#modals-show-student">
                                                <span class="font-weight-bold"><span v-html="item.first_name+' '+item.last_name"></span> 
                                                    <span title="Possible conflict with other agents">
                                                        <i data-feather="alert-triangle" style="color:#FF9F43;"></i>
                                                    </span>
                                                </span>
                                            </a>
                                        <small class="emp_post text-muted" v-html="item.country.name"></small></div>
                                    </div>
                                </td>
                                <td>
                                    <span v-if="item.dob" v-html="item.uni_ref_no"></span>
                                </td>                                <td>
                                    <span v-if="item.dob" v-html="dDate(item.dob)"></span>
                                </td>
                                <td>
                                    <span  class="text-truncate align-middle" v-html="item.subject"></span><br>
                                    <small class="emp_post text-muted">
                                            <span v-html="cn(item, 'course_level_data.name', 'N/A')" class="mr-1"></span>

                                            <span v-html="dMonth(item.start_date)"></span>
                                    </small>
                                </td>
<!--                                 <td>
                                    <span v-html="dMonth(item.start_date)"></span>
                                </td> -->
<!--                                 <td>
                                    <span v-html="item.subject"></span>
                                </td> -->
                                <td>
                                    <span class="d-block" v-html="'£ '+item.tuition_fee"></span>
                                </td>
                                <!-- <td>
                                    <span class="d-block">£ 00</span>
                                </td>
                                <td class="text-center">£ 00</td> -->
                                <td>
                                    <span class="text-truncate align-middle float-right">£ 3,200</span><br>
                                    <small class="emp_post text-muted float-right">@ 20%</small>
                                </td>
                                <td class="text-center">
                                    <span :class="'badge badge-pill badge-light-' + item.submission_status.color" v-html="item.submission_status.name"></span>
                                </td>
                                <td>
                                    <!-- <div class="btn-group">
                                        <a class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-expanded="false"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical font-small-4"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg></a>

                                        <div class="dropdown-menu dropdown-menu-right" style="">
                                            <a href="#" data-toggle="modal" data-target="#modals-show-student" class="dropdown-item"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text font-small-4 mr-50"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>Details</a>
                                            <a href="#" class="dropdown-item" data-toggle="modal" data-target="#send-invoice-sidebar"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-archive font-small-4 mr-50"><polyline points="21 8 21 21 3 21 3 8"></polyline><rect x="1" y="3" width="22" height="5"></rect><line x1="10" y1="12" x2="14" y2="12"></line></svg>Edit</a>
                                            <a href="javascript:;" class="dropdown-item delete-record" data-toggle="modal" data-target="#danger"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 font-small-4 mr-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>Delete</a>
                                        </div>
                                    </div> -->

                                    <b-dropdown class="edit_dropdown" variant="'outline-primary'">
                                        <template #button-content class="hide-arrow">
                                            <!-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical font-small-4"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg> -->
                                             <more-vertical-icon size="1.5x" class="custom-class"></more-vertical-icon>
                                        </template>
                                        <!-- <li class="list-group-item">
                                            <button @click="editData(item)" class="btn btn-outline-primary btn-block" v-if="item.submission_status.color !== 'success'">Edit</button>
                                        </li> -->
                                        <b-dropdown-item style="" @click="editData(item)" v-if="item.submission_status.color !== 'success'">
                                            Edit
                                        </b-dropdown-item>
                                    </b-dropdown>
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

        <div class="card wait_me_unverified_list_data">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>Unverified Student List</h3>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <!-- <th width="2%">#</th> -->
                                <th width="5%">Name</th>
                                <th>Uni Ref</th>
                                <th>DOB</th>
                                <th>Course Info</th>
                                <!-- <th>Start Date</th> -->
                                <!-- <th>Course Title</th> -->
                                <th>Tuition fee</th>
                                <th>Commission</th>
                                <th class="text-center">Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody v-if="unverifiedBulkStudentListData.length > 0">
                            <tr v-for="(item, index) in unverifiedBulkStudentListData" :key="index">
                                <!-- <td>
                                    <span v-html="index + pagination.slOffset"></span>
                                </td> -->
                                <td class="sorting_1">
                                    <div class="d-flex justify-content-left align-items-center">
                                        <!-- <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="form-check-input" value="">
                                        </div> -->
                                        <div class="avatar-wrapper">
                                            <div class="avatar  mr-1">
                                                <img :src="item.flag_url" alt="Avatar" height="32" width="32">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <a href="#/student-list" class="user_name text-truncate" data-toggle="modal" data-target="#modals-show-student">
                                                <span class="font-weight-bold"><span v-html="item.first_name+' '+item.last_name"></span> 
                                                    <span title="Possible conflict with other agents">
                                                        <i data-feather="alert-triangle" style="color:#FF9F43;"></i>
                                                    </span>
                                                </span>
                                            </a>
                                        <small class="emp_post text-muted" v-html="item.country.name"></small></div>
                                    </div>
                                </td>
                                <td>
                                    <span v-if="item.dob" v-html="item.uni_ref_no"></span>
                                </td>                                <td>
                                    <span v-if="item.dob" v-html="dDate(item.dob)"></span>
                                </td>
                                <td>
                                    <span  class="text-truncate align-middle" v-html="item.subject"></span><br>
                                    <small class="emp_post text-muted">
                                            <span v-html="cn(item, 'course_level_data.name', 'N/A')" class="mr-1"></span>

                                            <span v-html="dMonth(item.start_date)"></span>
                                    </small>
                                </td>
<!--                                 <td>
                                    <span v-html="dMonth(item.start_date)"></span>
                                </td> -->
<!--                                 <td>
                                    <span v-html="item.subject"></span>
                                </td> -->
                                <td>
                                    <span class="d-block" v-html="'£ '+item.tuition_fee"></span>
                                </td>
                                <!-- <td>
                                    <span class="d-block">£ 00</span>
                                </td>
                                <td class="text-center">£ 00</td> -->
                                <td>
                                    <span class="text-truncate align-middle float-right">£ 3,200</span><br>
                                    <small class="emp_post text-muted float-right">@ 20%</small>
                                </td>
                                <td class="text-center">
                                    <span :class="'badge badge-pill badge-light-' + item.submission_status.color" v-html="item.submission_status.name"></span>
                                </td>
                                <td>
                                    <!-- <div class="btn-group">
                                        <a class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-expanded="false"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical font-small-4"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg></a>

                                        <div class="dropdown-menu dropdown-menu-right" style="">
                                            <a href="#" data-toggle="modal" data-target="#modals-show-student" class="dropdown-item"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text font-small-4 mr-50"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>Details</a>
                                            <a href="#" class="dropdown-item" data-toggle="modal" data-target="#send-invoice-sidebar"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-archive font-small-4 mr-50"><polyline points="21 8 21 21 3 21 3 8"></polyline><rect x="1" y="3" width="22" height="5"></rect><line x1="10" y1="12" x2="14" y2="12"></line></svg>Edit</a>
                                            <a href="javascript:;" class="dropdown-item delete-record" data-toggle="modal" data-target="#danger"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 font-small-4 mr-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>Delete</a>
                                        </div>
                                    </div> -->

                                    <b-dropdown class="edit_dropdown" variant="'outline-primary'">
                                        <template #button-content class="hide-arrow">
                                            <!-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical font-small-4"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg> -->
                                             <more-vertical-icon size="1.5x" class="custom-class"></more-vertical-icon>
                                        </template>
                                        <!-- <li class="list-group-item">
                                            <button @click="editData(item)" class="btn btn-outline-primary btn-block" v-if="item.submission_status.color !== 'success'">Edit</button>
                                        </li> -->
                                        <b-dropdown-item style="" @click="editData(item)" v-if="item.submission_status.color !== 'success'">
                                            Edit
                                        </b-dropdown-item>
                                    </b-dropdown>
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
                        v-model="paginationUnverified.currentPage"
                        pills
                        :per-page="paginationUnverified.perPage"
                        :total-rows="paginationUnverified.totalRows"
                        @input="searchUnverifiedBulkStudentData"
                        >
                    </b-pagination>
                </div>
            </div>
        </div>
                            </div>
                            <div id="international-office" class="content wait_me_list_data" :class="{ active: isActive('one') }">
                                <div class="col-md-12 d-flex content-header">
                                    <div class="col-md-6 d-flex">
                                        <div class="col-md-5">
                                            <h6 class="float-left mb-0" style="display: block;">International Education Counseling Center </h6>  
                                        </div>
                                        <span style="border-left: 1px solid rgba(0,0,0,.2); height: 25px;"></span>
                                        <div class="col-md-2">
                                            <span class="badge badge-pill badge-light-secondary" style="color: #615a5a; font-size: 15px;"> L1234A78 </span>
                                          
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
                                        <div class="d-flex align-items-center col-actions float-right" style="margin-top: 35px;">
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
                                                                    <span class="badge badge-pill badge-light-success" style="font-size: 10px">S23448</span>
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
                                                            <span title="Human Resource Management" v-html="item.course_name"></span>
                                                        </span>
                                                        <br />
                                                        <small class="emp_post text-muted" v-html="item.course_level"> ★
                                                            <span class="badge badge-pill badge-light-primary mr-1">July 2022</span>
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <small class="text-truncate align-middle float-right" v-html="'£ ' + item.student_fees"></small><br>
                                                        <small class="emp_post text-muted text-truncate align-middle float-right" v-html="'£ ' + item.student_commission"></small><br>
                                                    </td>
                                                    <td>
                                                        <!-- <b-dropdown size="sm" :text="agent_status(item).label" :variant="agent_status(item).btn_color">
                                                            <b-dropdown-item href="javascript:void(0)" v-for="dropdown in dropdownList.agent_statuses" :key="dropdown.id" v-on:click="agent_status_update_confirmation(item.id, dropdown.id)" :disabled="item.status==dropdown.id">
                                                                <span :class="dropdown.text_color" v-html="dropdown.label"></span>                                            
                                                            </b-dropdown-item>
                                                        </b-dropdown> -->
                                                    </td>
                                                    <td>
                                                        
                                                    </td>
                                                    <!-- <td>
                                                        <span class="badge badge-pill badge-light-success" v-if="item.verified_at !== null" v-html="'Verified'"></span>
                                                        <span class="badge badge-pill badge-light-warning" v-else v-html="'Unverified'"></span>
                                                    </td> -->
                                                    <td>
                                                        
                                                    </td>
                                                    <td>
                                                        <span title="Write message" style="margin-right: 5px;"><message-square-icon size="3x" class="custom-class"></message-square-icon></span>

                                                        <span title="Send message" style="margin-right: 5px;"><send-icon size="3x" class="custom-class"></send-icon></span>

                                                        <span title="Send message" style="margin-right: 5px;"><check-square-icon size="3x" class="custom-class"></check-square-icon></span>

                                                        <span title="Activity log" style="margin-right: 5px;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text font-medium-2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg></span>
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
                                <div class="col-md-12 d-flex content-header">  
                                    <div class="col-md-6 d-flex">
                                        <div class="col-md-5">
                                            <h6 class="float-left mb-0" style="display: block;">International Education Counseling Center </h6>  
                                        </div>
                                        <span style="border-left: 1px solid rgba(0,0,0,.2); height: 25px;"></span>
                                        <div class="col-md-2">
                                            <span class="badge badge-pill badge-light-secondary" style="color: #615a5a; font-size: 15px;"> L1234A78 </span>
                                         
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
                                        <div class="d-flex align-items-center col-actions float-right" style="margin-top: 35px;">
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
                                    
                                        <table class="finance-ofice-list-table table">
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
                                        </table>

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
                                <div class="col-md-12 d-flex content-header">   
                                    <div class="col-md-6 d-flex">
                                        <div class="col-md-5">
                                            <h6 class="float-left mb-0" style="display: block;">International Education Counseling Center </h6>  
                                        </div>
                                        <span style="border-left: 1px solid rgba(0,0,0,.2); height: 25px;"></span>
                                        <div class="col-md-2">
                                            <span class="badge badge-pill badge-light-secondary" style="color: #615a5a; font-size: 15px;"> L1234A78 </span>
                                         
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
                                            <a href="#" class="btn btn-success float-right waves-effect" style="margin-right: -58px;"> Send confirmed list to Agent</a>
                                        </div> 
                                    </div> 
                                </div>
                                <div class="card">
                                    <div class="card-datatable table-responsive pt-0"> 
                                        <div class="d-flex align-items-center col-actions float-right" style="margin-top: 35px;">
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
                                        <table class="approved-review-list-table table">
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
                                        </table>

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

    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
// import { BPagination, BDropdownItem } from 'bootstrap-vue'
import { BPagination, BAvatar, BDropdown, BDropdownItem } from 'bootstrap-vue'

import { MessageSquareIcon, SendIcon, CheckSquareIcon, MoreVerticalIcon, CheckCircleIcon } from 'vue-feather-icons'

export default{
    name: 'AgentWiseStudentList',
    components:{
        MainLayout,
        // BPagination, BDropdownItem,
        BPagination, BAvatar, BDropdown, BDropdownItem,
        MessageSquareIcon, SendIcon, CheckSquareIcon, MoreVerticalIcon, CheckCircleIcon
    },
    data:()=>{
        return {
            list_id: null,
            intake_id: null,
            verifiedBulkStudentListData: [],
            unverifiedBulkStudentListData: [],
            activeItem: 'zero',
            pagination: {
                currentPage: 1,
                totalRows: 0,
                perPage: 2,
                slOffset: 1
            },
            agentStudentListData: [],
            agentStudentListItem: {},
            flag:{
                show_agent_form:false
            },
            form:{
                send_invitation:{
                    checked_all: false,
                    agent_ids:[]
                },
            },
            dropdownList:{
                agent_statuses:[{
                    id: 1,
                    label: 'Confirmed',
                    btn_color: 'outline-danger',
                    text_color: 'text-danger'
                }, {
                    id: 2,
                    label: 'Disput',
                    btn_color: 'outline-warning',
                    text_color: 'text-warning'
                },{
                    id: 3,
                    label: 'Not Tagged',
                    btn_color: 'outline-success',
                    text_color: 'text-success'
                },{
                    id: 4,
                    label: 'Visa Only',
                    btn_color: 'outline-success',
                    text_color: 'text-success'
                }],
                student_statuses:[{
                    id: 1,
                    label: 'Enrolled',
                    btn_color: 'outline-danger',
                    text_color: 'text-danger'
                }, {
                    id: 2,
                    label: 'Started Online',
                    btn_color: 'outline-warning',
                    text_color: 'text-warning'
                },{
                    id: 3,
                    label: 'Withdrawn',
                    btn_color: 'outline-success',
                    text_color: 'text-success'
                },{
                    id: 4,
                    label: 'Not Arrived',
                    btn_color: 'outline-success',
                    text_color: 'text-success'
                },{
                    id: 5,
                    label: 'Visa Refused',
                    btn_color: 'outline-success',
                    text_color: 'text-success'
                },{
                    id: 6,
                    label: 'Not Attending',
                    btn_color: 'outline-success',
                    text_color: 'text-success'
                },{
                    id: 7,
                    label: 'Waiting for Visa',
                    btn_color: 'outline-success',
                    text_color: 'text-success'
                },{
                    id: 8,
                    label: 'Others',
                    btn_color: 'outline-success',
                    text_color: 'text-success'
                }],
                 io_statuses:[{
                    id: 1,
                    label: 'New',
                    btn_color: 'outline-danger',
                    text_color: 'text-danger'
                }, {
                    id: 2,
                    label: 'On Hold',
                    btn_color: 'outline-warning',
                    text_color: 'text-warning'
                },{
                    id: 3,
                    label: 'Completed',
                    btn_color: 'outline-success',
                    text_color: 'text-success'
                },{
                    id: 4,
                    label: 'Working',
                    btn_color: 'outline-success',
                    text_color: 'text-success'
                }]
            },
            editItem: {}
        };
    },
    methods:{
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
                // reverseButtons: true,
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
                        var invitation_from=ref.form.send_invitation;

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
                }
            }

            try {
                // console.log('list_id', list_id)
                const params = Object.assign({}, { page: this.pagination.currentPage, per_page: this.pagination.perPage, list_id: this.list_id })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/gateway_agent_wise_student_list'), params);
                this.agentStudentListData = res.data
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
        uni_course_level_email: async function(){

            this.$refs.invitation_confirmation.hide();

            var ref=this;
            var jq=this.jq();
            var url=ref.url('api/v1/university/ajax/uni_course_level_emails');

            try{

                ref.wait_me('.wait_me_list_data');
                var res=await jq.post(url, ref.form.uni_course_level);

                ref.form.uni_course_level.checked_all=false;
                ref.form.uni_course_level.agent_ids=[];
                ref.alert(res.msg);

            }catch(err){
                ref.alert(ref.err_msg(err), 'error')
            }finally{
                ref.wait_me('.wait_me_list_data', 'hide');
            }

        },
        
        async searcVerifiedBulkStudenthData () {
            this.getVerifiedBulkStudentListData()
        },
        async searchUnverifiedBulkStudentData () {
            this.getUnverifiedBulkStudentListData()
        },
        getVerifiedBulkStudentListData: async function(){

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
                var res = await jq.get(ref.url('api/v1/university/ajax/get_verified_bulk_agent_student_list'), params);
                this.verifiedBulkStudentListData = res.data.map(item => {
                    const StatusData = Object.assign({}, item.submission_status, JSON.parse(item.submission_status.data))
                    return Object.assign({}, item, { submission_status: StatusData })
                });
                this.paginationVerifiedData(res)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_verified_list_data', 'hide');
            }
        },
        getUnverifiedBulkStudentListData: async function(){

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
                const params = Object.assign({}, { list_id: this.list_id, page: this.paginationUnverified.currentPage, per_page: this.paginationUnverified.perPage })
                ref.wait_me('.wait_me_unverified_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/get_unverified_bulk_agent_student_list'), params);
                this.unverifiedBulkStudentListData = res.data.map(item => {
                    const StatusData = Object.assign({}, item.submission_status, JSON.parse(item.submission_status.data))
                    return Object.assign({}, item, { submission_status: StatusData })
                });
                this.paginationUnverifiedData(res)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_unverified_list_data', 'hide');
            }
        },
        bulkAgentStudentVerify: async function(item){

            var ref=this;
            var jq=ref.jq();

            ref.wait_me('.wait_me_unverified_list_data');

            try {
                var res = await jq.post(ref.url('api/v1/university/ajax/verify_unverified_agent_student'), item);
                ref.alert(res.msg)
                this.getVerifiedBulkStudentListData();
                this.getUnverifiedBulkStudentListData();

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
                //item.mapped_with_uni = !item.mapped_with_uni
            }finally{
                ref.wait_me('.wait_me_unverified_list_data', 'hide');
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
        }
    },
    created: function(){
        this.setup_urls();
    },
    mounted: function(){
        feather.replace();
        this.getVerifiedBulkStudentListData()
        this.getUnverifiedBulkStudentListData()
        this.getAgentStudentListCodeByListId()
        this.getInternationListData()
    }
}
</script>
