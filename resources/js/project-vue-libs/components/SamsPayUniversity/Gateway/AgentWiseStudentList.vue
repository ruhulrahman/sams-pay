<template>
<section class="agency-list">
    <main-layout>

            <div class="content-body">
                <section class="app-user-list">
                <section class="modern-horizontal-wizard">
                    <div class="bs-stepper wizard-modern modern-wizard-example">
                        <div class="bs-stepper-header">

                             <div>
                                <router-link to="add-new-multiple-agent" class="step-trigger" style="text-decoration: none;">
                                    <span class="bs-stepper-box" style="width: 38px;height: 38px; color: #babfc7; background-color: rgba(186, 191, 199, 0.12); padding: 0.5em 0; border-radius: 0.35rem; font-weight: 500;">0</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">Bulk Verification 
                                        </span> 
                                    </span>
                                </router-link>
                            </div>

                            <div class="line">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right font-medium-2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </div>

                            <div class="step" :class="{ active: isActive('one') }" data-target="#international-office">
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
                            <div class="step" :class="{ active: isActive('two') }" data-target="#finance-office">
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
                            <div class="step" :class="{ active: isActive('three') }" data-target="#admin-step">
                                <button @click="setActive('three')" type="button" class="step-trigger" aria-selected="false">
                                    <span class="bs-stepper-box">3</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title"> Confirmed List <span class="badge badge-primary badge-pill">3 / 4</span></span> 
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content">
                            <div id="international-office" class="content" :class="{ active: isActive('one') }">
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
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-3.jpg" value="Phill Buffer" selected>
                                                        Phill Buffer
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-1.jpg" value="Chandler Bing">
                                                        Chandler Bing
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-4.jpg" value="Ross Geller">
                                                        Ross Geller
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-6.jpg" value="Monica Geller">
                                                        Monica Geller
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-2.jpg" value="Joey Tribbiani">
                                                        Joey Tribbiani
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-11.jpg" value="Rachel Green">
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
                                                 <span class="mr-1 font-medium-2" href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title=" Add a remarks">
                                                 <span style="height: 18px; width: 18px;" data-feather="message-square" data-toggle="modal" data-target="#write_a_message"></span> 
                                                 </span>
                                                 <span class="mr-1 font-medium-2"  data-toggle="tooltip" data-placement="top" title="Send an email" > 
                                                    <span style="height: 18px; width: 18px;" data-feather="mail" data-toggle="modal" data-target="#compose-mail"></span>
                                                 </span>
                                                 <span class="mr-1 font-medium-2" href="" data-toggle="tooltip" data-placement="top" title="Assign a task" > 
                                                    <span style="height: 18px; width: 18px;" data-feather="check-square" data-toggle="modal" data-target="#new-task-modal"></span> 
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
                                                    <th>Status</th> 
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody v-if="intternationalListData.length > 0">
                                                <tr v-for="(item, index) in intternationalListData" :key="index">
                                                    <td v-html="index + pagination.slOffset"></td>
                                                    <td>
                                                        <div class="d-flex justify-content-left align-items-center">
                                                            <div class="avatar-wrapper">
                                                                <div class="avatar  mr-1">
                                                                    <img :src="item.accepted_user_image" alt="Avatar" height="32" width="32">
                                                                </div>
                                                            </div>
                                                            <div class="d-flex flex-column">
                                                                <a href="app-user-list.html" class="user_name text-truncate">
                                                                    <span class="font-weight-bold" v-html="item.agent_name"></span>
                                                                </a>
                                                                <small class="emp_post text-muted">
                                                                    <span class="badge badge-pill badge-light-warning mr-1" style="font-size: 13px" v-html="item.agent_code"></span>
                                                                    <span class="badge badge-light-secondary mr-1" style="font-size: 13px" v-html="item.list_code"></span>
                                                                    <span style="font-size: 13px" title="Submitted date" v-html="dDate(item.submission_date)"></span>
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <small class="badge badge-light-secondary" v-html="item.student_total"></small><br>
                                                        <small class="text-success" v-html="item.student_total_confirmed + ' Confirmed'"></small>, 
                                                        <small class="text-info" v-html="item.student_total_partially_paid + ' Partially Paid'"></small>, 
                                                        <small class="text-danger" v-html="item.student_total_dispute + ' Dispute'"></small>
                                                    </td>
                                                    <td>
                                                        <span class="text-truncate align-middle float-right" v-html="'£ ' + item.student_fees"></span><br>
                                                        <small class="emp_post text-muted text-truncate align-middle float-right" v-html="'£ ' + item.student_commission"></small><br>
                                                    </td>
                                                    <td>
                                                        <span class="text-truncate align-middle">
                                                            <img :src="item.accepted_user_image" alt="Avatar" height="25" width="25" style="border-radius:50%; margin-right: 5px">
                                                            <span v-html="dDate(item.accepted_date)"></span>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="custom-control custom-checkbox">
                                                            <input class="custom-control-input" type="checkbox" :id="'invitation-checkbox-' + item.id" :value="item.id" v-model="form.send_invitation.agent_ids" v-on:change="check_all_invitaion()">
                                                            <label class="custom-control-label" :for="'invitation-checkbox-' + item.id"></label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span title="Write message"><message-square-icon size="3x" class="custom-class mr-1"></message-square-icon></span>
                                                        <span title="Send message"><send-icon size="3x" class="custom-class mr-1"></send-icon></span>
                                                        <span title="Send message"><check-square-icon size="3x" class="custom-class"></check-square-icon></span>
                                                        <span title="Activity log"><check-square-icon size="3x" class="custom-class ml-4"></check-square-icon></span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tbody v-else>
                                                <tr>
                                                    <th colspan="7" class="text-center">
                                                        <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                                        Found no agent data.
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

                                <div class="card" style="background: #fbf3f5;">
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
                            </div>

                            <div id="finance-office" class="content" :class="{ active: isActive('two') }"> 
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
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-3.jpg" value="Phill Buffer" selected>
                                                        Shah Rakibur Rahman
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-1.jpg" value="Chandler Bing">
                                                        Chandler Bing
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-4.jpg" value="Ross Geller">
                                                        Ross Geller
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-6.jpg" value="Monica Geller">
                                                        Monica Geller
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-2.jpg" value="Joey Tribbiani">
                                                        Joey Tribbiani
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-11.jpg" value="Rachel Green">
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
                                                 <button type="button" class="mr-1 btn btn-outline-primary waves-effect"  data-toggle="modal" data-target="#payment_upload"><i data-feather='upload' data-toggle="tooltip" data-placement="top" title=" Upload Payment Data"></i>
                                                
                                                 </button>
                                                 <span class="mr-1 font-medium-2" href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title=" Add a remarks">
                                                 <span style="height: 18px; width: 18px;" data-feather="message-square" data-toggle="modal" data-target="#write_a_message"></span> 
                                                 </span>
                                                 <span class="mr-1 font-medium-2"  data-toggle="tooltip" data-placement="top" title="Send an email" > 
                                                    <span style="height: 18px; width: 18px;" data-feather="mail" data-toggle="modal" data-target="#compose-mail"></span>
                                                 </span>
                                                 <span class="mr-1 font-medium-2" href="" data-toggle="tooltip" data-placement="top" title="Assign a task" > 
                                                    <span style="height: 18px; width: 18px;" data-feather="check-square" data-toggle="modal" data-target="#new-task-modal"></span> 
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
                            </div>

                            <div id="admin-step" class="content" :class="{ active: isActive('three') }"> 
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
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-3.jpg" value="Phill Buffer" selected>
                                                        Anisur Rahman
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-1.jpg" value="Chandler Bing">
                                                        Chandler Bing
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-4.jpg" value="Ross Geller">
                                                        Ross Geller
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-6.jpg" value="Monica Geller">
                                                        Monica Geller
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-2.jpg" value="Joey Tribbiani">
                                                        Joey Tribbiani
                                                    </option>
                                                    <option data-img="app-assets/images/portrait/small/avatar-s-11.jpg" value="Rachel Green">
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
                                                 <span class="mr-1 font-medium-2" href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title=" Add a remarks">
                                                 <span style="height: 18px; width: 18px;" data-feather="message-square" data-toggle="modal" data-target="#write_a_message"></span> 
                                                 </span>
                                                 <span class="mr-1 font-medium-2"  data-toggle="tooltip" data-placement="top" title="Send an email" > 
                                                    <span style="height: 18px; width: 18px;" data-feather="mail" data-toggle="modal" data-target="#compose-mail"></span>
                                                 </span>
                                                 <span class="mr-1 font-medium-2" href="" data-toggle="tooltip" data-placement="top" title="Assign a task" > 
                                                    <span style="height: 18px; width: 18px;" data-feather="check-square" data-toggle="modal" data-target="#new-task-modal"></span> 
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
                            </div>

                        </div>
                    </div>
                </section>
                </section>
            </div>
        <div class="card wait_me_list_data">
            <div class="card-header d-block">
                <div class="row">
                    <div class="col-6 col-md-6">
                        <h3>Agent Wise Student List</h3>
                    </div>
                </div>
            </div>
            
            <!-- content-body -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="2%">#</th>
                                <th width="26%">Agency</th>
                                <th width="20%">Students</th>
                                <th width="17%">Tution Fees/Commission</th>
                                <th width="6%">Accepted</th>
                                <th width="2%">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="check-all-invitation" v-model="form.send_invitation.checked_all" v-on:change="check_all_invitaion(true)">
                                        <label class="custom-control-label" for="check-all-invitation"></label>
                                    </div>
                                </th>
                                <th width="15%">Action</th>
                            </tr>
                        </thead>
                        <tbody v-if="listData.length > 0">
                            <tr v-for="(item, index) in listData" :key="index">
                                <td v-html="index + pagination.slOffset"></td>
                                <td>
                                    <div class="d-flex justify-content-left align-items-center">
                                        <div class="avatar-wrapper">
                                            <div class="avatar  mr-1">
                                                <img :src="item.accepted_user_image" alt="Avatar" height="32" width="32">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <a href="app-user-list.html" class="user_name text-truncate">
                                                <span class="font-weight-bold" v-html="item.agent_name"></span>
                                            </a>
                                            <small class="emp_post text-muted">
                                                <span class="badge badge-pill badge-light-warning mr-1" style="font-size: 13px" v-html="item.agent_code"></span>
                                                <span class="badge badge-light-secondary mr-1" style="font-size: 13px" v-html="item.list_code"></span>
                                                <span style="font-size: 13px" title="Submitted date" v-html="dDate(item.submission_date)"></span>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <small class="badge badge-light-secondary" v-html="item.student_total"></small><br>
                                    <small class="text-success" v-html="item.student_total_confirmed + ' Confirmed'"></small>, 
                                    <small class="text-info" v-html="item.student_total_partially_paid + ' Partially Paid'"></small>, 
                                    <small class="text-danger" v-html="item.student_total_dispute + ' Dispute'"></small>
                                </td>
                                <td>
                                    <span class="text-truncate align-middle float-right" v-html="'£ ' + item.student_fees"></span><br>
                                    <small class="emp_post text-muted text-truncate align-middle float-right" v-html="'£ ' + item.student_commission"></small><br>
                                </td>
                                <td>
                                    <span class="text-truncate align-middle">
                                        <img :src="item.accepted_user_image" alt="Avatar" height="25" width="25" style="border-radius:50%; margin-right: 5px">
                                        <span v-html="dDate(item.accepted_date)"></span>
                                    </span>
                                </td>
                                <td>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" :id="'invitation-checkbox-' + item.id" :value="item.id" v-model="form.send_invitation.agent_ids" v-on:change="check_all_invitaion()">
                                        <label class="custom-control-label" :for="'invitation-checkbox-' + item.id"></label>
                                    </div>
                                </td>
                                <td>
                                    <span title="Write message"><message-square-icon size="3x" class="custom-class mr-1"></message-square-icon></span>
                                    <span title="Send message"><send-icon size="3x" class="custom-class mr-1"></send-icon></span>
                                    <span title="Send message"><check-square-icon size="3x" class="custom-class"></check-square-icon></span>
                                    <span title="Activity log"><check-square-icon size="3x" class="custom-class ml-4"></check-square-icon></span>
                                </td>
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <th colspan="7" class="text-center">
                                    <i class="fa fa-exclamation-triangle text-danger" aria-hidden="true"></i>
                                    Found no agent data.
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
        </div>

        <!-- Compose Email Modal -->

    </main-layout>
</section>
</template>

<script>

import MainLayout from '../MainLayout.vue';
import feather from 'feather-icons';
import { BPagination } from 'bootstrap-vue'

import { MessageSquareIcon, SendIcon, CheckSquareIcon } from 'vue-feather-icons'

export default{
    name: 'AgentWiseStudentList',
    components:{
        MainLayout,
        BPagination,
        MessageSquareIcon, SendIcon, CheckSquareIcon,
    },
    data:()=>{
        return {
            activeItem: 'one',
            pagination: {
                currentPage: 1,
                totalRows: 0,
                perPage: 2,
                slOffset: 1
            },
            intternationalListData: [],
            flag:{
                show_agent_form:false
            },
            form:{
                send_invitation:{
                    checked_all: false,
                    agent_ids:[]
                },
            }
        };
    },
    methods:{
        paginationData (data) {
            this.pagination.currentPage = data.current_page
            this.pagination.totalRows = data.total
            this.pagination.slOffset = data.per_page * this.pagination.currentPage - data.per_page + 1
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
        getInternationListData: async function(){

            var ref=this;
            var jq=ref.jq();

            var list_id = ref.$route.params.id;
            console.log('list_id', ref.$route.params.id)
            // if (!ref.$route.params.id) {
            //    this.$router.push({ name: 'IntakeWiseAgentList' })
            // } else {
            //     list_id = this.hash_id(this.$route.params.id, false)[0]
            //     if (!list_id) {
            //         this.$router.push({ name: 'IntakeWiseAgentList' })
            //     }
            // }

            try {
                console.log('list_id', list_id)
                const params = Object.assign({}, { page: this.pagination.currentPage, per_page: this.pagination.perPage, list_id: list_id })
                ref.wait_me('.wait_me_list_data');
                var res = await jq.get(ref.url('api/v1/university/ajax/gateway_agent_wise_student_list'), params);
                this.intternationalListData = res.data
                this.paginationData(res)
                // console.log('listData', this.listData)

            } catch (err) {
                ref.alert(ref.err_msg(err), 'error');
            }
            finally {
                ref.wait_me('.wait_me_list_data', 'hide');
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
        }
    },
    created: function(){
        this.setup_urls();
    },
    mounted: function(){
        feather.replace();
        this.getInternationListData()
    }
}
</script>
