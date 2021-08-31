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

  var dtUserTable = $('.invoice-list'),
    newUserSidebar = $('.new-user-modal'),
    newUserForm = $('.add-new-user'),
    statusObj = {
      1: { title: 'Processing', class: 'badge-light-warning' },
      2: { title: 'Approved', class: 'badge-light-blue' },
      3: { title: 'Declined', class: 'badge-light-declined' },
      4: { title: 'Submitted', class: 'badge-light-secondary' },
      5: { title: 'Paid', class: 'badge-light-success' }
    };

  var assetPath = 'app-assets/',
    userView = 'invoice-preview.html',
    userEdit = 'invoice-edit.html';
  if ($('body').attr('data-framework') === 'laravel') {
    assetPath = $('body').attr('data-asset-path');
    userView = assetPath + 'app/user/view';
    userEdit = assetPath + 'app/user/edit';
  }

  // Users List datatable
  if (dtUserTable.length) {
    dtUserTable.DataTable({
      ajax: assetPath + 'data/invoice.json', // JSON file to add data
      columns: [
        // columns according to JSON
        { data: 'responsive_id' },
        { data: 'id' },
        { data: 'username' },
        // { data: 'full_name' },
        // { data: 'email' },
        { data: 'role' },
        { data: 'creation_date' },
        { data: 'payment_date' },
        { data: 'current_plan' },
        { data: 'commission' },
        { data: 'status' },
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
          render: function (data, type, full, meta) {
              return "<span class='text-truncate align-middle'>" + full['id'] + "</span>";
          }
        },{
          // User full name and username
          targets: 2,
          render: function (data, type, full, meta) {
              return "<span class='text-truncate align-middle'>" + full['username'] + "</span>";
          }
        },        
        // {
        //   // User full name and username
        //   targets: 3,
        //   render: function (data, type, full, meta) {
        //       return "<span class='text-truncate align-middle'>" + full['full_name'] + "</span>";
        //   }
        // },
        // {
        //   // User Role
        //   targets: 4,
        //   render: function (data, type, full, meta) {
        //     return "<span class='text-truncate align-middle'>" + full['email'] + '</span>';
        //   }
        // },
        {
          // User Role
          targets: 3,
          render: function (data, type, full, meta) {
            return "<span class='text-truncate align-middle'>" + full['role'] + '</span>';
          }
        },
        {
          // User Role
          targets: 4,
          render: function (data, type, full, meta) {
            return "<span class='text-truncate align-middle'>" + full['creation_date'] + '</span>';
          }
        },{
          // User Role
          targets: 5,
          render: function (data, type, full, meta) {
            return "<span class='text-truncate align-middle'>" + full['payment_date'] + '</span>';
          }
        },
        {
          // User Role
          targets: 6,
          render: function (data, type, full, meta) {
            var $status = full['status'];
            return "<span class='text-truncate align-middle'>"+$status+" week ago</span>";
          }
        },        
        {
          // User Role
          targets: 7,
          render: function (data, type, full, meta) {
            return "<span class='text-truncate align-middle float-right'>£ 3,200</span>";
          }
        },
        {
          // User Status
          targets: 8,
          render: function (data, type, full, meta) {
          return (
              '<select class="btn btn-sm" style="border:1px solid #dddddd; border-radius: 20px;background-color: #daddde; padding:2px;">' +
                '<option hidden="">Status</option>' +
                '<option value="a" style="background: #d6d9db;  color:#6D757A;font-weight: 600;">Draft</option>' +
                '<option value="a" style="background: #ffdeb3;  color:#FFAC40;font-weight: 600;">Pending</option>' +
                '<option value="a" style="background: #b3b3ff;  color: blue;font-weight: 600;">Ready</option>' +
                '<option value="a" style="background: #b3ffb3;  color: green;font-weight: 600;">Paid </option>' +
              '</select>'
            );
          }
        }, 
        // {
        //   // User Status
        //   targets: 9,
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
              '<a href="' +
              userView +
              '" class="dropdown-item">' +
              feather.icons['file-text'].toSvg({ class: 'font-small-4 mr-50' }) +
              'Details</a>' +
              '<a href="' +
              userEdit +
              '" class="dropdown-item">' +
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
      order: [[1, 'asc']],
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
        //   text: 'Add New Invoice',
        //   className: 'add-new btn btn-primary mt-50 new-invoice',
        //   attr: {
        //     'onClick': 'addinvoice()',
        //   },          
        //   // attr: {
        //   //   'data-toggle': 'modal',
        //   //   'data-target': '#modals-slide-in',
        //   // },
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
              '<select id="UserPlan" class="form-control text-capitalize mb-md-0 mb-2"><option value=""> Select Plan </option></select>'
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
              '<select id="FilterTransaction" class="form-control text-capitalize mb-md-0 mb-2xx"><option value=""> Select Status </option></select>'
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
                // select.append(
                //   '<option value="' +
                //     statusObj[d].title +
                //     '" class="text-capitalize">' +
                //     statusObj[d].title +
                //     '</option>'
                // );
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
