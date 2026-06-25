/**
 * Holiday & Due Skip Management
 *
 * Handles frontend interactions, initialization of Select2, Flatpickr,
 * DataTables, and mock action submissions.
 */

// Define tables globally within this module's scope
let globalHolidayTable, customDatesTable, skipLogsTable;

$(document).ready(function () {
  // 1. Initialize Plugins
  initSelect2();
  initFlatpickr();
  initDataTables();

  // 2. Setup AJAX Forms
  setupAjaxForms();

  // 3. Event Listeners
  setupEventListeners();

  // 4. Initial Load
  loadStatusData();
});

/**
 * Initialize Select2 on all .select2 elements
 */
function initSelect2() {
  $(".select2").each(function () {
    $(this).select2({
      placeholder: $(this).data("placeholder"),
      allowClear: true,
      width: "100%",
      dropdownParent: $(this).parent(),
    });
  });
}

/**
 * Initialize Flatpickr on date inputs
 */
function initFlatpickr() {
  flatpickr(".datepicker", {
    dateFormat: "Y-m-d",
    allowInput: true,
    disableMobile: "true",
    minDate: "today",
  });
}

function initDataTables() {
  // Global Holiday Table
  globalHolidayTable = $("#global-holiday-table").DataTable({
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

  // Custom Dates Table
  customDatesTable = $("#custom-dates-table").DataTable({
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

  // Skip Logs Table
  skipLogsTable = $("#skip-logs-table").DataTable({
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
}

function setupAjaxForms() {
  if (typeof window.handleAjaxFormSubmission === "function") {
    // Global Holiday Form
    window.handleAjaxFormSubmission(
      "#global-holiday-form",
      function (response) {
        if (globalHolidayTable) globalHolidayTable.ajax.reload(null, false);
        loadStatusData();
        $("#rule_type").val("poya").trigger("change");
      },
    );

    // Targeted Skip Form
    window.handleAjaxFormSubmission("#targeted-skip-form", function (response) {
      if (skipLogsTable) skipLogsTable.ajax.reload(null, false);
      if (customDatesTable) customDatesTable.ajax.reload(null, false);
      $("#skip_scope").val("").trigger("change");
      $(".logic-btn").removeClass("active");
      $(".logic-btn[data-value='installment']").addClass("active");
      $("#skip_logic_input").val("installment");
    });
  }
}

/**
 * Setup UI Event Listeners
 */
function setupEventListeners() {
  // Custom Radio Group Logic (Skip Logic)
  $(".logic-btn").on("click", function () {
    $(this).siblings(".logic-btn").removeClass("active");
    $(this).addClass("active");
    $("#skip_logic_input").val($(this).data("value"));
  });

  // Toggle Logic for Scope and Targets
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

      targetSelection.empty().append('<option value=""></option>');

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

  // Handle View Skip Report
  $(document).on("click", ".view-skip-report", function (e) {
    e.preventDefault();
    let id = $(this).data("id");
    let modal = $("#skipReportModal");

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

  // Handle Delete Global Holiday
  $(document).on("click", ".delete-global-holiday", function (e) {
    e.preventDefault();
    let id = $(this).data("id");

    if (window.showConfirmDialog) {
      window.showConfirmDialog({
        title: "Delete Global Holiday?",
        text: "Are you sure you want to delete this global holiday?",
        onConfirm: function () {
          $.ajax({
            url: `/holiday-skip/global/${id}`,
            type: "DELETE",
            headers: {
              "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
              if (response.success) {
                if (window.Toast) {
                  window.Toast.fire({
                    icon: "success",
                    title: response.message,
                  });
                }
                if (globalHolidayTable)
                  globalHolidayTable.ajax.reload(null, false);
                loadStatusData();
              }
            },
          });
        },
      });
    }
  });

  // Handle Delete Custom Date
  $(document).on("click", ".delete-custom-date", function (e) {
    e.preventDefault();
    let id = $(this).data("id");

    if (window.showConfirmDialog) {
      window.showConfirmDialog({
        title: "Remove Custom Date?",
        text: "Are you sure you want to remove this customized date?",
        onConfirm: function () {
          $.ajax({
            url: `/holiday-skip/custom-dates/delete/${id}`,
            type: "DELETE",
            headers: {
              "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
              if (response.success) {
                if (window.Toast) {
                  window.Toast.fire({
                    icon: "success",
                    title: response.message,
                  });
                }
                if (customDatesTable) customDatesTable.ajax.reload(null, false);
              }
            },
          });
        },
      });
    }
  });
}

function loadStatusData() {
  $.ajax({
    url: "/holiday-skip/status",
    type: "GET",
    success: function (response) {
      $("#upcoming_holiday").text(response.upcoming_holiday);
    },
    error: function () {
      console.error("Failed to load status data.");
    },
  });
}
