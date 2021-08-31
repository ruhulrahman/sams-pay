/*=========================================================================================
    File Name: app-user-list.js
    Description: User List page
    --------------------------------------------------------------------------------------
    Item Name: Vuexy  - Vuejs, HTML & Laravel Admin Dashboard Template
    Author: PIXINVENT
    Author URL: http://www.themeforest.net/user/pixinvent

==========================================================================================*/
$(function () {
  'use strict';

  var dtUserTable = $('.user-list-table'),
    newUserSidebar = $('.new-user-modal'),
    newUserForm = $('.add-new-user'),
    statusObj = {
      1: { title: 'Pending', class: 'badge-light-warning' },
      2: { title: 'Approved', class: 'badge-light-blue' },
      3: { title: 'Declined', class: 'badge-light-declined' },
      4: { title: 'Submitted', class: 'badge-light-secondary' },
      5: { title: 'Paid', class: 'badge-light-success' }
    };

  var assetPath = 'app-assets/',
    userView = 'app-user-missed-deadline-list.html',
    userEdit = 'app-user-edit.html';
  if ($('body').attr('data-framework') === 'laravel') {
    assetPath = $('body').attr('data-asset-path');
    userView = assetPath + 'app/user/view';
    userEdit = assetPath + 'app/user/edit';
  }

  // Users List datatable
  if (dtUserTable.length) {
    dtUserTable.DataTable({
      ajax: assetPath + 'data/missed-deadline-student.json', // JSON file to add data
      columns: [
        // columns according to JSON
        { data: 'responsive_id' },
        { data: 'full_name' },
        { data: 'role' },
        { data: 'tuition_fees' },
        { data: 'commission' },
        { data: 'submitted' },
        { data: 'disputes' },
        // { data: 'accepted' },  
        { data: '' }
      ],
      columnDefs: [
        {
          // For Responsive
          className: 'control',
          orderable: false,
          responsivePriority: 2,
          targets: 0
        },
        {
          // User full name and username
          targets: 1,
          responsivePriority: 4,
          render: function (data, type, full, meta) {
            var $name = full['full_name'],
              $uname = full['username'],
              $country = full['country'],
              $image = full['avatar'];


            if ($image) {
              // For Avatar image
              var $output =
                '<img src="' + assetPath + 'images/avatars/' + $image + '" alt="Avatar" height="32" width="32">';
            } else {
              // For Avatar badge
              var stateNum = Math.floor(Math.random() * 6) + 1;
              var states = ['success', 'danger', 'warning', 'info', 'dark', 'primary', 'secondary'];
              var $state = states[stateNum],
                $name = full['full_name'],
                $initials = $name.match(/\b\w/g) || [];
              $initials = (($initials.shift() || '') + ($initials.pop() || '')).toUpperCase();
              $output = '<span class="avatar-content">' + $initials + '</span>';
            }
            var colorClass = $image === '' ? ' bg-light-' + $state + ' ' : '';
            // Creates full output for row
            var $row_output =
              '<div class="d-flex justify-content-left align-items-center">' +
              '<div class="avatar-wrapper">' +
              '<div class="avatar ' +
              colorClass +
              ' mr-1">' +
              $output +
              '</div>' +
              '</div>' +
              '<div class="d-flex flex-column">' +
              '<a href="' +
              userView +
              '" class="user_name text-truncate"><span class="font-weight-bold">' +
              $name +
              '</span></a>' + 
              // '<small class="emp_post text-muted">#' +
              // $uname +
              // '</small>' +              
              '<small class="emp_post text-muted">'+ $country +'</small>' + 
              '</div>' + 
              // '<i data-feather="user-plus" style="color:#e96f6f;"></i>' + 
              // '<i data-feather="alert-triangle" style="color:#e96f6f; margin-left:2px; margin-top:-4px;"></i>' +  
              // '<i data-feather="flag" style="color:#e96f6f; margin-left:1px;"></i>' +  
              '</div>';
            return $row_output;
          }
        },
        {
          // User Role
          targets: 2,
          render: function (data, type, full, meta) {
            var $role = full['role']; 
            return "<span class='text-truncate align-middle float-right'>" + $role + '</span>';
          }
        },
        {
          // User Role
          targets: 3,
          render: function (data, type, full, meta) {
            return "<span class='text-truncate align-middle float-right'>£ "+ full['tuition_fees']+" </span>";
          }
        },        
        {
          // User Role
          targets: 4,
          render: function (data, type, full, meta) { 
           
            return "<span class='text-truncate align-middle float-right'>£ "+full['commission']+"</span>";
          }
        },        
        {
          // User Role
          targets: 5,
          render: function (data, type, full, meta) {

            return "<span class='text-truncate align-middle float-right'>"+ full['submitted'] +"</span>";
          }
        },         
        // {
        //   // User Role
        //   targets: 6,
        //   title:'Merge',
        //    render: function (data, type, full, meta) { 
        //     return (
        //       '<div class="custom-control custom-checkbox"> <input class="custom-control-input dt-checkboxes" type="checkbox" value="" id="checkbox' +
        //       data +
        //       '"/><label class="custom-control-label" data-toggle="modal" data-target="#accepted" for="checkbox' +
        //       data +
        //       '"></label></div>'
        //     );
        //   },
        //   checkboxes: {
        //     selectAllRender:
        //       '<div class="custom-control custom-checkbox"> <input class="custom-control-input" type="checkbox"  value="" id="checkboxSelectAll" /><label class="custom-control-label" data-toggle="modal" data-target="#accepted" for="checkboxSelectAll" style="font-size:0.857rem; margin-left:20px;letter-spacing: 0.5px;">Accepted</label></div>'
        //   }
        // },

                 
        {
          // User Role
          targets: 6,
          title:'Dispute',
          render: function (data, type, full, meta) {
            var $disputes =full['disputes'];
            return "<span class='text-truncate align-middle float-right'>" + $disputes + "</span>";
          }
        },        
        // {
        //   // User Role
        //   targets: 7,
        //   render: function (data, type, full, meta) {
        //     return "<span class='text-truncate align-middle float-right'>£ 1000</span>";
        //   }
        // },        
        // {
        //   // User Role
        //   targets: 5,
        //   render: function (data, type, full, meta) {
        //     return "<span class='text-truncate align-middle float-right'>£ 150</span>";
        //   }
        // },
        // {
        //   // User Role
        //   targets: 6,
        //   render: function (data, type, full, meta) {
        //     return "<span class='text-truncate align-middle float-right'>£ 3,200</span><br><small class='emp_post text-muted float-right'>@ 20%</small>";
        //   }
        // },     
        // {
        //   // User Role
        //   targets: 7,
        //   render: function (data, type, full, meta) {
        //     return "<span class='text-truncate align-middle float-right'>£ 150</span>";
        //   }
        // },
        // {
        //   // User Status
        //   targets: 8,
        //   render: function (data, type, full, meta) {
        //     var $status = full['status'];

        //   return (
        //       '<select>' +
        //           '<option hidden="">Status</option>' +
        //           '<option value="a" style="background: #d6d9db; color:#6D757A;font-weight: 600;">Submitted</option>' +
        //           '<option value="a" style="background: #ffdeb3; color:#FFAC40;font-weight: 600;">On hold</option>' +
        //           '<option value="a" style="background: #ffb3b3; color:red;font-weight: 600;">Declined </option>' +
        //           '<option value="a" style="background: #b3ffb3; color:green;font-weight: 600;">Approved </option>' +
        //           '<option value="a" style="background: #dabcf5; color:#8f37e1;font-weight: 600;">Dispute</option>' +
        //           '<option value="a" style="background: #b3b3ff; color:blue;font-weight: 600;">Claw back </option>' +
        //       '</select>'
        //     );
        //   }
        // },        
        // {
        //   // User Status
        //   targets: 5,
        //   render: function (data, type, full, meta) {
        //     var $status = full['status'];

        //     return (
        //       '<span class="badge badge-pill ' +
        //       statusObj[$status].class +
        //       '" text-capitalized>' +
        //       statusObj[$status].title +
        //       '</span>'
        //     );
        //   }
        // },
        {
          // Actions
          targets: -1,
          title: 'Actions',
          orderable: false,
          render: function (data, type, full, meta) {
            return (
              '<div class="btn-group">' +
              '<a class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown">' +
              feather.icons['more-vertical'].toSvg({ class: 'font-small-4' }) +
              '</a>' +
              '<div class="dropdown-menu dropdown-menu-right">' +
              '<a href="app-user-missed-deadline-list.html" class="dropdown-item">' +
              feather.icons['file-text'].toSvg({ class: 'font-small-4 mr-50' }) +
              'View</a>' +              
              '<a href="#"  data-toggle="modal" data-target="#modals-show-student" class="dropdown-item">' +
              feather.icons['file-text'].toSvg({ class: 'font-small-4 mr-50' }) +
              'Details</a>' +
              '<a href="#" class="dropdown-item" data-toggle="modal" data-target="#send-invoice-sidebar">' +
              feather.icons['archive'].toSvg({ class: 'font-small-4 mr-50' }) +
              'Edit</a>' +
              '<a href="javascript:;" class="dropdown-item delete-record" data-toggle="modal" data-target="#danger">' +
              feather.icons['trash-2'].toSvg({ class: 'font-small-4 mr-50' }) +
              'Delete</a></div>' +
              '</div>' +
              '</div>'
            );
          }
        }
      ],
      order: [[1, 'desc']],
      dom:
        '<"d-flex justify-content-between align-items-center header-actions mx-1 row mt-75"' +
        '<"col-lg-12 col-xl-6" l>' +
        '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1"<"mr-1"f>B>>' +
        '>t' +
        '<"d-flex justify-content-between mx-2 row mb-1"' +
        '<"col-sm-12 col-md-6"i>' +
        '<"col-sm-12 col-md-6"p>' +
        '>',
      language: {
        sLengthMenu: 'Show _MENU_',
        search: 'Search',
        searchPlaceholder: 'Search..'
      },
      // Buttons with Dropdown
      buttons: [
        // {
        //   text: 'Add New Agent',
        //   className: 'add-new btn btn-primary mt-50',
        //   attr: {
        //     'data-toggle': 'modal',
        //     'data-target': '#modals-slide-in'
        //   },
        //   init: function (api, node, config) {
        //     $(node).removeClass('btn-secondary');
        //   }
        // }
      ],
      // For responsive popup
      responsive: {
        details: {
          display: $.fn.dataTable.Responsive.display.modal({
            header: function (row) {
              var data = row.data();
              return 'Details of ' + data['full_name'];
            }
          }),
          type: 'column',
          renderer: $.fn.dataTable.Responsive.renderer.tableAll({
            tableClass: 'table',
            columnDefs: [
              {
                targets: 2,
                visible: false
              },
              {
                targets: 3,
                visible: false
              }
            ]
          })
        }
      },
      language: {
        paginate: {
          // remove previous & next text from pagination
          previous: '&nbsp;',
          next: '&nbsp;'
        }
      },
      initComplete: function () {
        // Adding role filter once table initialized
        this.api()
          .columns(3)
          .every(function () {
            var column = this;
            var select = $(
              '<select id="UserRole" class="form-control text-capitalize mb-md-0 mb-2"><option value=""> Select Role </option></select>'
            )
              .appendTo('.user_role')
              .on('change', function () {
                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                column.search(val ? '^' + val + '$' : '', true, false).draw();
              });

            column
              .data()
              .unique()
              .sort()
              .each(function (d, j) {
                select.append('<option value="' + d + '" class="text-capitalize">' + d + '</option>');
              });
          });
        // Adding plan filter once table initialized
        this.api()
          .columns(4)
          .every(function () {
            var column = this;
            var select = $(
              '<select id="UserPlan" class="form-control text-capitalize mb-md-0 mb-2"><option value="">Country </option></select>'
            )
              .appendTo('.user_plan')
              .on('change', function () {
                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                column.search(val ? '^' + val + '$' : '', true, false).draw();
              });

            column
              .data()
              .unique()
              .sort()
              .each(function (d, j) {
                select.append('<option value="' + d + '" class="text-capitalize">' + d + '</option>');
              });
          });
        // Adding status filter once table initialized
        this.api()
          .columns(5)
          .every(function () {
            var column = this;
            var select = $(
              '<select id="FilterTransaction" class="form-control text-capitalize mb-md-0 mb-2xx"><option value=""> Intake </option></select>'
            )
              .appendTo('.user_status')
              .on('change', function () {
                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                column.search(val ? '^' + val + '$' : '', true, false).draw();
              });

            column
              .data()
              .unique()
              .sort()
              .each(function (d, j) {
                select.append(
                  '<option value="' +
                    statusObj[d].title +
                    '" class="text-capitalize">' +
                    statusObj[d].title +
                    '</option>'
                );
              });
          });
      }
    });
  }

  // Check Validity
  function checkValidity(el) {
    if (el.validate().checkForm()) {
      submitBtn.attr('disabled', false);
    } else {
      submitBtn.attr('disabled', true);
    }
  }

  // Form Validation
  if (newUserForm.length) {
    newUserForm.validate({
      errorClass: 'error',
      rules: {
        'user-fullname': {
          required: true
        },
        'user-name': {
          required: true
        },
        'user-email': {
          required: true
        }
      }
    });

    newUserForm.on('submit', function (e) {
      var isValid = newUserForm.valid();
      e.preventDefault();
      if (isValid) {
        newUserSidebar.modal('hide');
      }
    });
  }

  // To initialize tooltip with body container
  $('body').tooltip({
    selector: '[data-toggle="tooltip"]',
    container: 'body'
  });
});
