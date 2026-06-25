$(document).ready(function () {
  // Initialize Plugins
  $(".select2").select2({
    width: "100%",
    minimumResultsForSearch: 10,
  });

  $(".datepicker").flatpickr({
    dateFormat: "Y-m-d",
    allowInput: true,
  });

  // Toggle Logic Buttons
  $(".logic-btn").on("click", function () {
    $(".logic-btn").removeClass("active");
    $(this).addClass("active");
    $("#skip_logic_input").val($(this).data("value"));
  });

  // Form logic for scope toggle and dynamic target loading
  $("#skip_scope").on("change", function () {
    let val = $(this).val();
    let targetSelection = $("#target_selection");

    if (val === "all" || val === "") {
      $("#target_selection_wrapper").addClass("d-none");
      targetSelection.removeAttr("required");
      targetSelection.val(null).trigger("change");
    } else {
      $("#target_selection_wrapper").removeClass("d-none");
      targetSelection.attr("required", "required");

      // Clear current options
      targetSelection.empty().append('<option value=""></option>');

      // Fetch dynamic targets
      $.ajax({
        url: "/holiday-skip/targets",
        type: "GET",
        data: { scope: val },
        success: function (data) {
          data.forEach(function (item) {
            targetSelection.append(
              new Option(item.text, item.id, false, false),
            );
          });
          targetSelection.trigger("change");
        },
        error: function () {
          if (window.Toast) {
            window.Toast.fire({
              icon: "error",
              title: "Failed to load targets.",
            });
          }
        },
      });
    }
  });

  // Handle Delete Global Holiday
  $(document).on("click", ".delete-global-holiday", function (e) {
    e.preventDefault();
    let id = $(this).data("id");

    Swal.fire({
      title: "Delete Global Holiday?",
      text: "Are you sure you want to delete this global holiday?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonColor: "#3085d6",
      confirmButtonText: "Yes, delete it!",
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: `/holiday-skip/global/${id}`,
          type: "DELETE",
          headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
          },
          success: function (response) {
            if (response.success) {
              if (window.Toast) {
                window.Toast.fire({ icon: "success", title: response.message });
              }
              globalHolidayTable.ajax.reload(null, false);
              loadStatusData(); // Refresh upcoming holiday if needed
            }
          },
          error: function (xhr) {
            if (window.Toast) {
              window.Toast.fire({
                icon: "error",
                title: "Failed to delete holiday.",
              });
            }
          },
        });
      }
    });
  });

  // Handle View Skip Report
  $(document).on("click", ".view-skip-report", function (e) {
    e.preventDefault();
    let id = $(this).data("id");
    let modal = $("#skipReportModal");

    // Show loading state if needed, or just fetch
    $.ajax({
      url: `/holiday-skip/report/${id}`,
      type: "GET",
      success: function (data) {
        $("#report_id_badge").text("SKP-" + data.id);
        $("#report_status").text(data.status);
        $("#report_loans").text(data.affected_loans);
        $("#report_skips").text(data.total_skips);
        $("#report_method").text(data.method);

        let tbody = $("#report-details-table tbody");
        tbody.empty();

        if (data.details && data.details.length > 0) {
          data.details.forEach(function (item) {
            tbody.append(`
                            <tr>
                                <td class="px-3 fw-bold text-dark">${item.loan_no}</td>
                                <td class="px-3 small">${item.customer}</td>
                                <td class="px-3"><span class="badge bg-light text-muted">${item.old_date}</span></td>
                                <td class="px-3"><span class="badge bg-soft-primary text-primary">${item.new_date}</span></td>
                            </tr>
                        `);
          });
        } else {
          tbody.append(
            '<tr><td colspan="4" class="text-center py-4 text-muted">No details found for this execution.</td></tr>',
          );
        }

        modal.modal("show");
      },
      error: function () {
        if (window.Toast) {
          window.Toast.fire({
            icon: "error",
            title: "Failed to load report data.",
          });
        }
      },
    });
  });

  // Load Status Widget Data
  function loadStatusData() {
    $.ajax({
      url: "/holiday-skip/status",
      type: "GET",
      success: function (response) {
        $("#upcoming_holiday").text(response.upcoming_holiday);
        // Add more status updates here if needed
      },
      error: function () {
        console.error("Failed to load status data.");
      },
    });
  }

  loadStatusData();

  // Initialize Custom Dates Table
  let customDatesTable = $("#custom-dates-table").DataTable({
    processing: true,
    serverSide: true,
    ajax: "/holiday-skip/custom-dates/data",
    columns: [
      { data: "skip_date", name: "skip_date" },
      { data: "reason", name: "reason" },
      { data: "action", name: "action", orderable: false, searchable: false },
    ],
    responsive: true,
    pageLength: 5,
    lengthMenu: [
      [5, 10, 25, 50],
      [5, 10, 25, 50],
    ],
    language: {
      emptyTable: "No custom dates added yet.",
      search: "",
      searchPlaceholder: "Search dates...",
    },
    dom: '<"row align-items-center"<"col-md-6"l><"col-md-6 text-md-end"f>>rt<"row align-items-center"<"col-md-6"i><"col-md-6 text-md-end"p>>',
  });

  // Handle Delete Custom Date
  $(document).on("click", ".delete-custom-date", function (e) {
    e.preventDefault();
    let id = $(this).data("id");

    Swal.fire({
      title: "Remove Custom Date?",
      text: "Are you sure you want to remove this customized date?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonColor: "#3085d6",
      confirmButtonText: "Yes, remove it!",
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: `/holiday-skip/custom-dates/delete/${id}`,
          type: "DELETE",
          headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
          },
          success: function (response) {
            if (response.success) {
              if (window.Toast) {
                window.Toast.fire({ icon: "success", title: response.message });
              }
              customDatesTable.ajax.reload(null, false);
            }
          },
          error: function (xhr) {
            if (window.Toast) {
              window.Toast.fire({
                icon: "error",
                title: "Failed to delete item.",
              });
            }
          },
        });
      }
    });
  });

  // Handle Global Holiday Form Submission
  $("#global-holiday-form").on("submit", function (e) {
    e.preventDefault();
    let form = $(this);
    let url = form.attr("action");
    let method = form.attr("method");
    let formData = form.serialize();
    let btn = $("#btn-add-global");
    let originalText = btn.html();

    btn
      .prop("disabled", true)
      .html('<i class="bi bi-hourglass-split me-1"></i> Processing...');

    $.ajax({
      url: url,
      type: method,
      data: formData,
      headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
      },
      success: function (response) {
        if (response.success) {
          if (window.Toast) {
            window.Toast.fire({ icon: "success", title: response.message });
          }
          globalHolidayTable.ajax.reload(null, false);
          loadStatusData();
          form[0].reset();
          $("#rule_type").val("poya").trigger("change");
        } else {
          if (window.Toast) {
            window.Toast.fire({
              icon: "error",
              title: response.message || "An error occurred.",
            });
          }
        }
      },
      error: function (xhr) {
        let msg = "Failed to submit form.";
        if (xhr.responseJSON && xhr.responseJSON.message) {
          msg = xhr.responseJSON.message;
        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
          msg = Object.values(xhr.responseJSON.errors)[0][0];
        }
        if (window.Toast) {
          window.Toast.fire({
            icon: "error",
            title: msg,
          });
        }
      },
      complete: function () {
        btn.prop("disabled", false).html(originalText);
      },
    });
  });

  // Handle Targeted Skip Form Submission
  $("#targeted-skip-form").on("submit", function (e) {
    e.preventDefault();
    let form = $(this);

    let confirmTitle = form.data("confirm-title") || "Are you sure?";
    let confirmText = form.data("confirm-text") || "Do you want to proceed?";
    let confirmIcon = form.data("confirm-icon") || "warning";

    Swal.fire({
      title: confirmTitle,
      text: confirmText,
      icon: confirmIcon,
      showCancelButton: true,
      confirmButtonColor: "#144bb8",
      cancelButtonColor: "#6c757d",
      confirmButtonText: "Yes, execute",
    }).then((result) => {
      if (result.isConfirmed) {
        let url = form.attr("action");
        let method = form.attr("method");
        let formData = form.serialize();
        let btn = $("#btn-execute-skip");
        let originalText = btn.html();

        btn.prop("disabled", true).html("Processing...");

        $.ajax({
          url: url,
          type: method,
          data: formData,
          headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
          },
          success: function (response) {
            if (response.success) {
              if (window.Toast) {
                window.Toast.fire({ icon: "success", title: response.message });
              }
              skipLogsTable.ajax.reload(null, false);
              customDatesTable.ajax.reload(null, false);
              $("#target_skip_date").val(""); // clear input date for next entry
              form[0].reset();
              $("#skip_scope").val("").trigger("change");
              $(".logic-btn").removeClass("active");
              $(".logic-btn[data-value='installment']").addClass("active");
              $("#skip_logic_input").val("installment");
            } else {
              if (window.Toast) {
                window.Toast.fire({
                  icon: "error",
                  title: response.message || "An error occurred.",
                });
              }
            }
          },
          error: function (xhr) {
            let msg = "Failed to submit form.";
            if (xhr.responseJSON && xhr.responseJSON.message) {
              msg = xhr.responseJSON.message;
            } else if (xhr.responseJSON && xhr.responseJSON.errors) {
              msg = Object.values(xhr.responseJSON.errors)[0][0];
            }
            if (window.Toast) {
              window.Toast.fire({
                icon: "error",
                title: msg,
              });
            }
          },
          complete: function () {
            btn.prop("disabled", false).html(originalText);
          },
        });
      }
    });
  });

  // Initialize Global Holiday Table
  let globalHolidayTable = $("#global-holiday-table").DataTable({
    processing: true,
    serverSide: true,
    ajax: "/holiday-skip/global/data",
    columns: [
      { data: "date", name: "date" },
      { data: "reason", name: "reason" },
      { data: "created_at", name: "created_at" },
      { data: "status", name: "status" },
      { data: "action", name: "action", orderable: false, searchable: false },
    ],
    responsive: true,
    pageLength: 5,
    lengthMenu: [
      [5, 10, 25, 50],
      [5, 10, 25, 50],
    ],
    dom: '<"top"f>rt<"bottom"lip><"clear">',
  });

  // Initialize Skip Logs Table
  let skipLogsTable = $("#skip-logs-table").DataTable({
    processing: true,
    serverSide: true,
    ajax: "/holiday-skip/data",
    columns: [
      { data: "timestamp", name: "created_at" },
      { data: "id_badge", name: "id", orderable: false, searchable: false },
      { data: "reason", name: "reason" },
      { data: "skip_type", name: "skip_type" },
      { data: "skip_type_value", name: "skip_type_value" },
      { data: "type", name: "skip_method" },
      {
        data: "authorized_by",
        name: "requested_by",
        orderable: false,
        searchable: false,
      },
      { data: "actions", name: "actions", orderable: false, searchable: false },
    ],
    responsive: true,
    pageLength: 10,
    dom: '<"top"f>rt<"bottom"lip><"clear">',
  });
});
