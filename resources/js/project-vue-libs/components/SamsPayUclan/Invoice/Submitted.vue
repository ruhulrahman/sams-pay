<template>
    <section>
            <!-- BEGIN: Content-->

            <div class="content-body">
                <div class="card">
                    <div class="card-datatable table-responsive pt-0">
                        <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <div class="d-flex justify-content-between align-items-center header-actions mx-1 row mt-75">
                                <div class="col-lg-12 col-xl-6">
                                    <div class="dataTables_length" id="DataTables_Table_0_length">
                                        <label>
                                            Show
                                            <select name="DataTables_Table_0_length" aria-controls="DataTables_Table_0" class="custom-select form-control">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                            </select>
                                            entries
                                        </label>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-xl-6 pl-xl-75 pl-0">
                                    <div class="dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1">
                                        <div class="mr-1">
                                            <div id="DataTables_Table_0_filter" class="dataTables_filter">
                                                <label>Search:<input type="search" class="form-control" placeholder="" aria-controls="DataTables_Table_0" /></label>
                                            </div>
                                        </div>
                                        <div class="dt-buttons btn-group flex-wrap"></div>
                                    </div>
                                </div>
                            </div>
                            <table class="invoice-list table dataTable no-footer dtr-column" id="DataTables_Table_0" role="grid" aria-describedby="DataTables_Table_0_info" style="width: 1404px;">
                                <thead class="thead-light">
                                    <tr role="row">
                                        <th class="control sorting_disabled" rowspan="1" colspan="1" style="width: 0px; display: none;" aria-label=""></th>
                                        <th class="sorting sorting_asc" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 30px;" aria-label="No: activate to sort column descending" aria-sort="ascending">No</th>
                                        <th class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 96px;" aria-label="Invoice No: activate to sort column ascending">Invoice No</th>
                                        <th class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 104px;" aria-label="Agent: activate to sort column ascending">Agent</th>
                                        <th class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 120px;" aria-label="Created date: activate to sort column ascending">Created date</th>
                                        <th class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 94px;" aria-label="Submitted: activate to sort column ascending">Submitted</th>
                                        <th class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 110px;" aria-label="Submitted: activate to sort column ascending">Num. of Student</th>
                                        <th class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 73px;" aria-label="Amount: activate to sort column ascending">Amount</th>
                                        <th class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 105px;" aria-label="Status: activate to sort column ascending">Status</th>
                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 72px;" aria-label="Actions">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd">
                                        <td class="control" tabindex="0" style="display: none;"></td>
                                        <td class="sorting_1"><span class="text-truncate align-middle">1</span></td>
                                        <td>
                                            <span class="text-truncate align-middle"><a href="javascript:void(0)" @click="gotoInvoiceDetailsPage()">1590001</a></span>
                                        </td>
                                        <td><span class="text-truncate align-middle">Shah Rakibur</span></td>
                                        <td><span class="text-truncate align-middle">21 Mar 2021</span></td>
                                        <td><span class="text-truncate align-middle">4 week ago</span></td>
                                        <td class="text-center"><span class="text-truncate align-middle">5</span></td>
                                        <td><span class="text-truncate align-middle float-right">£ 3,200</span></td>
                                        <td>
                                            <select class="btn btn-sm" style="border:1px solid #dddddd; border-radius: 20px; padding:2px;background: #b3ffb3;  color: green;font-weight: 600;">
                                                <option hidden="">Paid</option>
                                                <option value="a" style="background: #d6d9db;  color:#6D757A;font-weight: 600;">Submitted</option>
                                                <option value="a" style="background: #ffdeb3;  color:#FFAC40;font-weight: 600;">Pending</option>
                                                <option value="a" style="background: #b3b3ff;  color: blue;font-weight: 600;">Ready</option>
                                                <option value="a" style="background: #b3ffb3;  color: green;font-weight: 600;">Paid </option>
                                            </select>
                                        </td>
                                        <td>
                                            <b-dropdown size="sm" variant="link" class="text-dark" toggle-class="text-decoration-none" no-caret>
                                                <template #button-content>
                                                    <span><i class="fa fa-ellipsis-v text-dark" aria-hidden="true"></i></span>
                                                </template>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('aggen_edit')" @click="editData()">
                                                    <i v-tooltip="'Edit Agent Details'" class="fa fa-pencil mr-50"></i> Edit
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_delete')" @click="deleteData()">
                                                    <i v-tooltip="'Delete Agent'" class="fa fa-trash-o text-danger mr-50"></i> Delete
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_profile')" @click="gotoInvoiceDetailsPage()">
                                                    <i class="fa fa-eye text-primary mr-50" v-tooltip="'Agent Profile'"></i> Details
                                                </b-dropdown-item>
                                            </b-dropdown>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class="control" tabindex="0" style="display: none;"></td>
                                        <td class="sorting_1"><span class="text-truncate align-middle">2</span></td>
                                        <td>
                                            <span class="text-truncate align-middle"><a href="javascript:void(0)" @click="gotoInvoiceDetailsPage()">2156002</a></span>
                                        </td>
                                        <td><span class="text-truncate align-middle">Shah Rakibur</span></td>
                                        <td><span class="text-truncate align-middle">21 Mar 2021</span></td>
                                        <td><span class="text-truncate align-middle">1 week ago</span></td>
                                        <td class="text-center"><span class="text-truncate align-middle">6</span></td>
                                        <td><span class="text-truncate align-middle float-right">£ 3,200</span></td>
                                        <td>
                                            <select class="btn btn-sm" style="border:1px solid #dddddd; border-radius: 20px; padding:2px;background: #d6d9db;  color:#6D757A;font-weight: 600;">
                                                <option hidden="">Submitted</option>
                                                <option value="a" style="background: #d6d9db;  color:#6D757A;font-weight: 600;">Submitted</option>
                                                <option value="a" style="background: #ffdeb3;  color:#FFAC40;font-weight: 600;">Pending</option>
                                                <option value="a" style="background: #b3b3ff;  color: blue;font-weight: 600;">Ready</option>
                                                <option value="a" style="background: #b3ffb3;  color: green;font-weight: 600;">Paid </option>
                                            </select>
                                        </td>
                                        <td>
                                            <b-dropdown size="sm" variant="link" class="text-dark" toggle-class="text-decoration-none" no-caret>
                                                <template #button-content>
                                                    <span><i class="fa fa-ellipsis-v text-dark" aria-hidden="true"></i></span>
                                                </template>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('aggen_edit')" @click="editData()">
                                                    <i v-tooltip="'Edit Agent Details'" class="fa fa-pencil mr-50"></i> Edit
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_delete')" @click="deleteData()">
                                                    <i v-tooltip="'Delete Agent'" class="fa fa-trash-o text-danger mr-50"></i> Delete
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_profile')" @click="gotoInvoiceDetailsPage()">
                                                    <i class="fa fa-eye text-primary mr-50" v-tooltip="'Agent Profile'"></i> Details
                                                </b-dropdown-item>
                                            </b-dropdown>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class="control" tabindex="0" style="display: none;"></td>
                                        <td class="sorting_1"><span class="text-truncate align-middle">3</span></td>
                                        <td>
                                            <span class="text-truncate align-middle"><a href="javascript:void(0)" @click="gotoInvoiceDetailsPage()">2156003</a></span>
                                        </td>
                                        <td><span class="text-truncate align-middle">Shah Rakibur</span></td>
                                        <td><span class="text-truncate align-middle">01 Jan 2021</span></td>
                                        <td><span class="text-truncate align-middle">2 week ago</span></td>
                                        <td class="text-center"><span class="text-truncate align-middle">10</span></td>
                                        <td><span class="text-truncate align-middle float-right">£ 3,200</span></td>
                                        <td>
                                            <select class="btn btn-sm" style="border:1px solid #dddddd; border-radius: 20px; padding:2px;background: #ffdeb3;  color:#FFAC40;font-weight: 600;">
                                                <option hidden="">Pending</option>
                                                <option value="a" style="background: #d6d9db;  color:#6D757A;font-weight: 600;">Submitted</option>
                                                <option value="a" style="background: #ffdeb3;  color:#FFAC40;font-weight: 600;">Pending</option>
                                                <option value="a" style="background: #b3b3ff;  color: blue;font-weight: 600;">Ready</option>
                                                <option value="a" style="background: #b3ffb3;  color: green;font-weight: 600;">Paid </option>
                                            </select>
                                        </td>
                                        <td>
                                            <b-dropdown size="sm" variant="link" class="text-dark" toggle-class="text-decoration-none" no-caret>
                                                <template #button-content>
                                                    <span><i class="fa fa-ellipsis-v text-dark" aria-hidden="true"></i></span>
                                                </template>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('aggen_edit')" @click="editData()">
                                                    <i v-tooltip="'Edit Agent Details'" class="fa fa-pencil mr-50"></i> Edit
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_delete')" @click="deleteData()">
                                                    <i v-tooltip="'Delete Agent'" class="fa fa-trash-o text-danger mr-50"></i> Delete
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_profile')" @click="gotoInvoiceDetailsPage()">
                                                    <i class="fa fa-eye text-primary mr-50" v-tooltip="'Agent Profile'"></i> Details
                                                </b-dropdown-item>
                                            </b-dropdown>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class="control" tabindex="0" style="display: none;"></td>
                                        <td class="sorting_1"><span class="text-truncate align-middle">4</span></td>
                                        <td>
                                            <span class="text-truncate align-middle"><a href="javascript:void(0)" @click="gotoInvoiceDetailsPage()">2156004</a></span>
                                        </td>
                                        <td><span class="text-truncate align-middle">Shah Rakibur</span></td>
                                        <td><span class="text-truncate align-middle">01 Jan 2021</span></td>
                                        <td><span class="text-truncate align-middle">4 week ago</span></td>
                                        <td class="text-center"><span class="text-truncate align-middle">6</span></td>
                                        <td><span class="text-truncate align-middle float-right">£ 3,200</span></td>
                                        <td>
                                            <select class="btn btn-sm" style="border:1px solid #dddddd; border-radius: 20px; padding:2px;background: #b3ffb3;  color: green;font-weight: 600;">
                                                <option hidden="">Paid</option>
                                                <option value="a" style="background: #d6d9db;  color:#6D757A;font-weight: 600;">Submitted</option>
                                                <option value="a" style="background: #ffdeb3;  color:#FFAC40;font-weight: 600;">Pending</option>
                                                <option value="a" style="background: #b3b3ff;  color: blue;font-weight: 600;">Ready</option>
                                                <option value="a" style="background: #b3ffb3;  color: green;font-weight: 600;">Paid </option>
                                            </select>
                                        </td>
                                        <td>
                                            <b-dropdown size="sm" variant="link" class="text-dark" toggle-class="text-decoration-none" no-caret>
                                                <template #button-content>
                                                    <span><i class="fa fa-ellipsis-v text-dark" aria-hidden="true"></i></span>
                                                </template>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('aggen_edit')" @click="editData()">
                                                    <i v-tooltip="'Edit Agent Details'" class="fa fa-pencil mr-50"></i> Edit
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_delete')" @click="deleteData()">
                                                    <i v-tooltip="'Delete Agent'" class="fa fa-trash-o text-danger mr-50"></i> Delete
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_profile')" @click="gotoInvoiceDetailsPage()">
                                                    <i class="fa fa-eye text-primary mr-50" v-tooltip="'Agent Profile'"></i> Details
                                                </b-dropdown-item>
                                            </b-dropdown>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class="control" tabindex="0" style="display: none;"></td>
                                        <td class="sorting_1"><span class="text-truncate align-middle">5</span></td>
                                        <td>
                                            <span class="text-truncate align-middle"><a href="javascript:void(0)" @click="gotoInvoiceDetailsPage()">2156005</a></span>
                                        </td>
                                        <td><span class="text-truncate align-middle">Shah Rakibur</span></td>
                                        <td><span class="text-truncate align-middle">20 Feb 2021</span></td>
                                        <td><span class="text-truncate align-middle">1 week ago</span></td>
                                        <td class="text-center"><span class="text-truncate align-middle">14</span></td>
                                        <td><span class="text-truncate align-middle float-right">£ 3,200</span></td>
                                        <td>
                                            <select class="btn btn-sm" style="border:1px solid #dddddd; border-radius: 20px; padding:2px;background: #d6d9db;  color:#6D757A;font-weight: 600;">
                                                <option hidden="">Submitted</option>
                                                <option value="a" style="background: #d6d9db;  color:#6D757A;font-weight: 600;">Submitted</option>
                                                <option value="a" style="background: #ffdeb3;  color:#FFAC40;font-weight: 600;">Pending</option>
                                                <option value="a" style="background: #b3b3ff;  color: blue;font-weight: 600;">Ready</option>
                                                <option value="a" style="background: #b3ffb3;  color: green;font-weight: 600;">Paid </option>
                                            </select>
                                        </td>
                                        <td>
                                            <b-dropdown size="sm" variant="link" class="text-dark" toggle-class="text-decoration-none" no-caret>
                                                <template #button-content>
                                                    <span><i class="fa fa-ellipsis-v text-dark" aria-hidden="true"></i></span>
                                                </template>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('aggen_edit')" @click="editData()">
                                                    <i v-tooltip="'Edit Agent Details'" class="fa fa-pencil mr-50"></i> Edit
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_delete')" @click="deleteData()">
                                                    <i v-tooltip="'Delete Agent'" class="fa fa-trash-o text-danger mr-50"></i> Delete
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_profile')" @click="gotoInvoiceDetailsPage()">
                                                    <i class="fa fa-eye text-primary mr-50" v-tooltip="'Agent Profile'"></i> Details
                                                </b-dropdown-item>
                                            </b-dropdown>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class="control" tabindex="0" style="display: none;"></td>
                                        <td class="sorting_1"><span class="text-truncate align-middle">6</span></td>
                                        <td>
                                            <span class="text-truncate align-middle"><a href="javascript:void(0)" @click="gotoInvoiceDetailsPage()">2156006</a></span>
                                        </td>
                                        <td><span class="text-truncate align-middle">Shah Rakibur</span></td>
                                        <td><span class="text-truncate align-middle">21 Mar 2021</span></td>
                                        <td><span class="text-truncate align-middle">2 week ago</span></td>
                                        <td class="text-center"><span class="text-truncate align-middle">13</span></td>
                                        <td><span class="text-truncate align-middle float-right">£ 3,200</span></td>
                                        <td>
                                            <select class="btn btn-sm" style="border:1px solid #dddddd; border-radius: 20px; padding:2px;background: #ffdeb3;  color:#FFAC40;font-weight: 600;">
                                                <option hidden="">Pending</option>
                                                <option value="a" style="background: #d6d9db;  color:#6D757A;font-weight: 600;">Submitted</option>
                                                <option value="a" style="background: #ffdeb3;  color:#FFAC40;font-weight: 600;">Pending</option>
                                                <option value="a" style="background: #b3b3ff;  color: blue;font-weight: 600;">Ready</option>
                                                <option value="a" style="background: #b3ffb3;  color: green;font-weight: 600;">Paid </option>
                                            </select>
                                        </td>
                                        <td>
                                            <b-dropdown size="sm" variant="link" class="text-dark" toggle-class="text-decoration-none" no-caret>
                                                <template #button-content>
                                                    <span><i class="fa fa-ellipsis-v text-dark" aria-hidden="true"></i></span>
                                                </template>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('aggen_edit')" @click="editData()">
                                                    <i v-tooltip="'Edit Agent Details'" class="fa fa-pencil mr-50"></i> Edit
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_delete')" @click="deleteData()">
                                                    <i v-tooltip="'Delete Agent'" class="fa fa-trash-o text-danger mr-50"></i> Delete
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_profile')" @click="gotoInvoiceDetailsPage()">
                                                    <i class="fa fa-eye text-primary mr-50" v-tooltip="'Agent Profile'"></i> Details
                                                </b-dropdown-item>
                                            </b-dropdown>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class="control" tabindex="0" style="display: none;"></td>
                                        <td class="sorting_1"><span class="text-truncate align-middle">7</span></td>
                                        <td>
                                            <span class="text-truncate align-middle"><a href="javascript:void(0)" @click="gotoInvoiceDetailsPage()">2156007</a></span>
                                        </td>
                                        <td><span class="text-truncate align-middle">Shah Rakibur</span></td>
                                        <td><span class="text-truncate align-middle">20 Feb 2021</span></td>
                                        <td><span class="text-truncate align-middle">1 week ago</span></td>
                                        <td class="text-center"><span class="text-truncate align-middle">15</span></td>
                                        <td><span class="text-truncate align-middle float-right">£ 3,200</span></td>
                                        <td>
                                            <select class="btn btn-sm" style="border:1px solid #dddddd; border-radius: 20px; padding:2px;background: #d6d9db;  color:#6D757A;font-weight: 600;">
                                                <option hidden="">Submitted</option>
                                                <option value="a" style="background: #d6d9db;  color:#6D757A;font-weight: 600;">Submitted</option>
                                                <option value="a" style="background: #ffdeb3;  color:#FFAC40;font-weight: 600;">Pending</option>
                                                <option value="a" style="background: #b3b3ff;  color: blue;font-weight: 600;">Ready</option>
                                                <option value="a" style="background: #b3ffb3;  color: green;font-weight: 600;">Paid </option>
                                            </select>
                                        </td>
                                        <td>
                                            <b-dropdown size="sm" variant="link" class="text-dark" toggle-class="text-decoration-none" no-caret>
                                                <template #button-content>
                                                    <span><i class="fa fa-ellipsis-v text-dark" aria-hidden="true"></i></span>
                                                </template>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('aggen_edit')" @click="editData()">
                                                    <i v-tooltip="'Edit Agent Details'" class="fa fa-pencil mr-50"></i> Edit
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_delete')" @click="deleteData()">
                                                    <i v-tooltip="'Delete Agent'" class="fa fa-trash-o text-danger mr-50"></i> Delete
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_profile')" @click="gotoInvoiceDetailsPage()">
                                                    <i class="fa fa-eye text-primary mr-50" v-tooltip="'Agent Profile'"></i> Details
                                                </b-dropdown-item>
                                            </b-dropdown>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class="control" tabindex="0" style="display: none;"></td>
                                        <td class="sorting_1"><span class="text-truncate align-middle">8</span></td>
                                        <td>
                                            <span class="text-truncate align-middle"><a href="javascript:void(0)" @click="gotoInvoiceDetailsPage()">2156008</a></span>
                                        </td>
                                        <td><span class="text-truncate align-middle">Shah Rakibur</span></td>
                                        <td><span class="text-truncate align-middle">21 Mar 2021</span></td>
                                        <td><span class="text-truncate align-middle">1 week ago</span></td>
                                        <td class="text-center"><span class="text-truncate align-middle">16</span></td>
                                        <td><span class="text-truncate align-middle float-right">£ 3,200</span></td>
                                        <td>
                                            <select class="btn btn-sm" style="border:1px solid #dddddd; border-radius: 20px; padding:2px;background: #d6d9db;  color:#6D757A;font-weight: 600;">
                                                <option hidden="">Submitted</option>
                                                <option value="a" style="background: #d6d9db;  color:#6D757A;font-weight: 600;">Submitted</option>
                                                <option value="a" style="background: #ffdeb3;  color:#FFAC40;font-weight: 600;">Pending</option>
                                                <option value="a" style="background: #b3b3ff;  color: blue;font-weight: 600;">Ready</option>
                                                <option value="a" style="background: #b3ffb3;  color: green;font-weight: 600;">Paid </option>
                                            </select>
                                        </td>
                                        <td>
                                            <b-dropdown size="sm" variant="link" class="text-dark" toggle-class="text-decoration-none" no-caret>
                                                <template #button-content>
                                                    <span><i class="fa fa-ellipsis-v text-dark" aria-hidden="true"></i></span>
                                                </template>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('aggen_edit')" @click="editData()">
                                                    <i v-tooltip="'Edit Agent Details'" class="fa fa-pencil mr-50"></i> Edit
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_delete')" @click="deleteData()">
                                                    <i v-tooltip="'Delete Agent'" class="fa fa-trash-o text-danger mr-50"></i> Delete
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_profile')" @click="gotoInvoiceDetailsPage()">
                                                    <i class="fa fa-eye text-primary mr-50" v-tooltip="'Agent Profile'"></i> Details
                                                </b-dropdown-item>
                                            </b-dropdown>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td class="control" tabindex="0" style="display: none;"></td>
                                        <td class="sorting_1"><span class="text-truncate align-middle">9</span></td>
                                        <td>
                                            <span class="text-truncate align-middle"><a href="javascript:void(0)" @click="gotoInvoiceDetailsPage()">2156009</a></span>
                                        </td>
                                        <td><span class="text-truncate align-middle">Shah Rakibur</span></td>
                                        <td><span class="text-truncate align-middle">20 Feb 2021</span></td>
                                        <td><span class="text-truncate align-middle">1 week ago</span></td>
                                        <td class="text-center"><span class="text-truncate align-middle">17</span></td>
                                        <td><span class="text-truncate align-middle float-right">£ 3,200</span></td>
                                        <td>
                                            <select class="btn btn-sm" style="border:1px solid #dddddd; border-radius: 20px; padding:2px;background: #d6d9db;  color:#6D757A;font-weight: 600;">
                                                <option hidden="">Submitted</option>
                                                <option value="a" style="background: #d6d9db;  color:#6D757A;font-weight: 600;">Submitted</option>
                                                <option value="a" style="background: #ffdeb3;  color:#FFAC40;font-weight: 600;">Pending</option>
                                                <option value="a" style="background: #b3b3ff;  color: blue;font-weight: 600;">Ready</option>
                                                <option value="a" style="background: #b3ffb3;  color: green;font-weight: 600;">Paid </option>
                                            </select>
                                        </td>
                                        <td>
                                            <b-dropdown size="sm" variant="link" class="text-dark" toggle-class="text-decoration-none" no-caret>
                                                <template #button-content>
                                                    <span><i class="fa fa-ellipsis-v text-dark" aria-hidden="true"></i></span>
                                                </template>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('aggen_edit')" @click="editData()">
                                                    <i v-tooltip="'Edit Agent Details'" class="fa fa-pencil mr-50"></i> Edit
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_delete')" @click="deleteData()">
                                                    <i v-tooltip="'Delete Agent'" class="fa fa-trash-o text-danger mr-50"></i> Delete
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_profile')" @click="gotoInvoiceDetailsPage()">
                                                    <i class="fa fa-eye text-primary mr-50" v-tooltip="'Agent Profile'"></i> Details
                                                </b-dropdown-item>
                                            </b-dropdown>
                                        </td>
                                    </tr>
                                    <tr class="even">
                                        <td class="control" tabindex="0" style="display: none;"></td>
                                        <td class="sorting_1"><span class="text-truncate align-middle">10</span></td>
                                        <td>
                                            <span class="text-truncate align-middle"><a href="javascript:void(0)" @click="gotoInvoiceDetailsPage()">15900010</a></span>
                                        </td>
                                        <td><span class="text-truncate align-middle">Shah Rakibur</span></td>
                                        <td><span class="text-truncate align-middle">01 Jan 2021</span></td>
                                        <td><span class="text-truncate align-middle">4 week ago</span></td>
                                        <td class="text-center"><span class="text-truncate align-middle">9</span></td>
                                        <td><span class="text-truncate align-middle float-right">£ 3,200</span></td>
                                        <td>
                                            <select class="btn btn-sm" style="border:1px solid #dddddd; border-radius: 20px; padding:2px;background: #b3ffb3;  color: green;font-weight: 600;">
                                                <option hidden="">Paid</option>
                                                <option value="a" style="background: #d6d9db;  color:#6D757A;font-weight: 600;">Submitted</option>
                                                <option value="a" style="background: #ffdeb3;  color:#FFAC40;font-weight: 600;">Pending</option>
                                                <option value="a" style="background: #b3b3ff;  color: blue;font-weight: 600;">Ready</option>
                                                <option value="a" style="background: #b3ffb3;  color: green;font-weight: 600;">Paid </option>
                                            </select>
                                        </td>
                                        <td>
                                            <b-dropdown size="sm" variant="link" class="text-dark" toggle-class="text-decoration-none" no-caret>
                                                <template #button-content>
                                                    <span><i class="fa fa-ellipsis-v text-dark" aria-hidden="true"></i></span>
                                                </template>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('aggen_edit')" @click="editData()">
                                                    <i v-tooltip="'Edit Agent Details'" class="fa fa-pencil mr-50"></i> Edit
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_delete')" @click="deleteData()">
                                                    <i v-tooltip="'Delete Agent'" class="fa fa-trash-o text-danger mr-50"></i> Delete
                                                </b-dropdown-item>
                                                <b-dropdown-item href="javascript:void(0)" v-if="permission_check('agent_profile')" @click="gotoInvoiceDetailsPage()">
                                                    <i class="fa fa-eye text-primary mr-50" v-tooltip="'Agent Profile'"></i> Details
                                                </b-dropdown-item>
                                            </b-dropdown>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-between mx-2 row mb-1">
                                <div class="col-sm-12 col-md-6"><div class="dataTables_info" id="DataTables_Table_0_info" role="status" aria-live="polite">Showing 1 to 10 of 12 entries</div></div>
                                <div class="col-sm-12 col-md-6">
                                    <div class="dataTables_paginate paging_simple_numbers" id="DataTables_Table_0_paginate pull-right">
                                        <ul class="pagination">
                                            <li class="paginate_button page-item previous disabled" id="DataTables_Table_0_previous"><a href="#" aria-controls="DataTables_Table_0" data-dt-idx="0" tabindex="0" class="page-link">&nbsp;</a></li>
                                            <li class="paginate_button page-item active"><a href="#" aria-controls="DataTables_Table_0" data-dt-idx="1" tabindex="0" class="page-link">1</a></li>
                                            <li class="paginate_button page-item"><a href="#" aria-controls="DataTables_Table_0" data-dt-idx="2" tabindex="0" class="page-link">2</a></li>
                                            <li class="paginate_button page-item next" id="DataTables_Table_0_next"><a href="#" aria-controls="DataTables_Table_0" data-dt-idx="3" tabindex="0" class="page-link">&nbsp;</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- END: Content-->
    </section>
</template>

<script>
import feather from "feather-icons";
import { BDropdown, BDropdownItem } from 'bootstrap-vue';
export default {
    name: "Submitted",
    metaInfo: {
        titleTemplate: "%s | Submitted"
    },
    components: {
        BDropdown, BDropdownItem
    },
    data: () => {
        return {};
    },
    methods: {
        gotoInvoiceDetailsPage: function () {
            this.$router.push('/invoices-details')
        }
    },
    mounted: function() {
        feather.replace();
    }
};
</script>
