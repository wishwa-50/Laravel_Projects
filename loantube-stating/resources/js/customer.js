// import { handleAjaxFormSubmission, Toast } from "./common";
// Assumes handleAjaxFormSubmission and Toast are global (window objects)

$(function () {
  $("#cus_number").focus().select();

  // Global Capitalization of First Letter
  $(document).on("input", 'input[type="text"], textarea', function () {
    if (!$(this).hasClass("no-capitalize")) {
      var val = $(this).val();
      if (val.length > 0) {
        var capitalized = val.charAt(0).toUpperCase() + val.slice(1);
        if (val !== capitalized) {
          var start = this.selectionStart;
          var end = this.selectionEnd;
          $(this).val(capitalized);
          this.setSelectionRange(start, end);
        }
      }
    }
  });

  // Remove Validation Styling on Input/Change
  $(document).on("input change", ".form-control, .form-select", function () {
    $(this).removeClass("is-invalid");
    var feedback = $(this).next(".invalid-feedback");
    if (feedback.length === 0)
      feedback = $(this).parent().find(".invalid-feedback");
    // Also handle fields inside .input-group (feedback is placed after the input-group wrapper)
    if (feedback.length === 0)
      feedback = $(this).closest(".input-group").next(".invalid-feedback");
    feedback.hide();
  });

  // Also for Select2
  $(document).on("select2:select", function (e) {
    var select = $(e.target);
    select.removeClass("is-invalid");
    var feedback = select.next(".invalid-feedback");
    if (feedback.length === 0)
      feedback = select.parent().find(".invalid-feedback");
    feedback.hide();
  });

  // Initialize standard Select2
  $("select.form-select, select.form-control")
    .not("#postal_province, #postal_city, #bus_province, #bus_city, #c_disbursement_charges_select")
    .select2({
      placeholder: "Select",
      allowClear: true,
      width: "100%",
    });

  //enter key press event
  function updateInitials(fullName) {
    if (!fullName) return;
    var parts = fullName.split(/\s+/);
    if (parts.length > 0) {
      if (parts.length > 1) {
        var initials = "";
        for (var i = 0; i < parts.length - 1; i++) {
          initials += parts[i].charAt(0).toUpperCase() + ". ";
        }
        initials += parts[parts.length - 1];
        $("#name_with_initials").val(initials);
      } else {
        $("#name_with_initials").val(parts[0]);
      }
    }
  }

  // Auto-generate name details from Full Name
  $("#full_name").on("input blur", function () {
    var fullName = $(this).val().trim();
    if (fullName) {
      var parts = fullName.split(/\s+/);

      if (parts.length > 0) {
        // First Name
        $("#first_name").val(parts[0]);

        // Last Name
        if (parts.length > 1) {
          $("#last_name").val(parts[parts.length - 1]);
        } else {
          $("#last_name").val("");
        }

        updateInitials(fullName);
      }
    }
  });

  // Auto-update Full Name from First/Last Name
  $("#first_name, #last_name").on("input blur", function () {
    var first = $("#first_name").val() ? $("#first_name").val().trim() : "";
    var last = $("#last_name").val() ? $("#last_name").val().trim() : "";
    var fullName = first + (last ? " " + last : "");

    $("#full_name").val(fullName);
    updateInitials(fullName);
  });

  // Auto-generate DOB from NIC (Server-Side)
  $("#new_nic").on("input blur", function () {
    var nic = $(this).val().trim();

    if (nic.length >= 9) {
      // minimal check
      $.ajax({
        url: `/decode-nic`,
        type: "GET",
        data: { nic: nic },
        success: function (data) {
          if (data.success) {
            const dobInput = $("#dob");
            if (dobInput[0]._flatpickr) {
              dobInput[0]._flatpickr.setDate(data.data.birth_date);
            } else {
              dobInput.val(data.data.birth_date);
            }
            // Optionally handle Gender if the field exists
            // $("#gender").val(data.data.gender).trigger('change');
          } else {
            // Handle invalid NIC gracefully
            console.warn(data.message);
          }
        },
        error: function (xhr, status, error) {
          console.error("Error decoding NIC:", error);
        },
      });
    } else {
      const dobInput = $("#dob");
      if (dobInput[0] && dobInput[0]._flatpickr) {
        dobInput[0]._flatpickr.clear();
      } else {
        dobInput.val("");
      }
    }
  });

  $(document).keypress(function (e) {
    if (e.which === 13) {
      e.preventDefault();

      if (e.target.id === "cus_number") {
        if (validateRequired("cus_number")) {
          $("#route").focus();
        }
      } else if (e.target.id === "route") {
        $("#title").focus();
      } else if (e.target.id === "title") {
        $("#full_name").focus().select();
      } else if (e.target.id === "full_name") {
        $("#name_with_initials").focus().select();
      } else if (e.target.id === "name_with_initials") {
        $("#first_name").focus().select();
      } else if (e.target.id === "first_name") {
        if (validateRequired("first_name")) {
          $("#last_name").focus().select();
        }
      } else if (e.target.id === "last_name") {
        if (validateRequired("last_name")) {
          $("#new_nic").focus().select();
        }
      } else if (e.target.id === "new_nic") {
        if (validateRequired("new_nic")) {
          $("#dob").focus().select();
        }
      } else if (e.target.id === "dob") {
        // Skip Gender/CivilStatus select2 for text flow speed?
        // Or just focus contact
        $("#contact_no_01").focus().select();
      } else if (e.target.id === "contact_no_01") {
        if (validateRequired("contact_no_01")) {
          $("#contact_no_02").focus().select();
        }
      } else if (e.target.id === "contact_no_02") {
        $("#lan_number").focus().select();
      } else if (e.target.id === "lan_number") {
        $("#email").focus().select();
      } else if (e.target.id === "email") {
        $("#per_address_line_1").focus().select();
      } else if (e.target.id === "per_address_line_1") {
        $("#per_address_line_2").focus().select();
      } else if (e.target.id === "per_address_line_2") {
        $("#per_address_line_3").focus().select();
      } else if (e.target.id === "per_address_line_3") {
        $("#postal_address_line_1").focus().select();
      } else if (e.target.id === "postal_address_line_1") {
        $("#postal_address_line_2").focus().select();
      } else if (e.target.id === "postal_address_line_2") {
        $("#postal_address_line_3").focus().select();
      } else if (e.target.id === "postal_address_line_3") {
        $("#postal_city").focus().select(); // Select2
      } else if (e.target.id === "postal_city") {
        // Jump to occupation
        $("#type").focus().select();
      } else if (e.target.id === "postal_province") {
        // usually select2
        $("#type").focus().select();
      } else if (e.target.id === "type") {
        $("#designation").focus().select();
      } else if (e.target.id === "designation") {
        $("#br_no").focus().select();
      } else if (e.target.id === "br_no") {
        $("#monthly_salary_income").focus().select();
      } else if (e.target.id === "monthly_salary_income") {
        $("#business_address_01").focus().select();
      } else if (e.target.id === "business_address_01") {
        $("#business_address_02").focus().select();
      } else if (e.target.id === "business_address_02") {
        $("#business_address_03").focus().select();
      } else if (e.target.id === "business_address_03") {
        $("#occupation_contact_no_01").focus().select();
      } else if (e.target.id === "occupation_contact_no_01") {
        $("#occupation_email").focus().select();
      } else if (e.target.id === "occupation_email") {
        // End of text inputs in occupation
        // Could go to from_date
        $("#from_date").focus().select();
      } else if (e.target.id === "from_date") {
        $("#to_date").focus().select();
      } else if (e.target.id === "to_date") {
        $("#occupation_longitude").focus().select();
      } else if (e.target.id === "occupation_longitude") {
        $("#occupation_latitude").focus().select();
      }
    }
  });

  // Initialize Generic Form Handler
  handleAjaxFormSubmission("#customer-form", function (response) {
    // Use lead_id from controller response (controller returns 'lead_id', not 'id')
    var leadId = response.lead_id || response.id || 0;

    if (
      response.requiresApproval ||
      (response.message && response.message.toLowerCase().includes("approval"))
    ) {
      Swal.fire({
        icon: "info",
        title: "Approval Required!",
        text: response.message,
        confirmButtonText: "OK",
        customClass: { confirmButton: "btn btn-primary shadow-sm" },
        buttonsStyling: false,
      }).then(function () {
        window.location.reload();
      });
    } else {
      // Success: chain doc and bank saves, then show final popup
      save_doc(leadId, function () {
        save_bank(leadId, function () {
          Swal.fire({
            icon: "success",
            title: "Lead Saved Successfully!",
            text: response.message || "The lead has been registered.",
            confirmButtonText: "OK",
            customClass: { confirmButton: "btn btn-success shadow-sm" },
            buttonsStyling: false,
          }).then(function () {
            window.location.reload();
          });
        });
      });
    }
  });
});

window.validatePhoneNumber = function (err) {
  let checkValue = $("#contact_no_01").val();
  const errorMessage = $("#error-message");

  if (checkValue && checkValue.length !== 10 && checkValue.length !== 0) {
    // Basic check, element might not exist or ID changed logic
    if (errorMessage.length > 0) {
      errorMessage.addClass("error-visible");
      err++;
    }
  } else {
    if (errorMessage.length > 0) errorMessage.removeClass("error-visible");
  }
  return err;
};

window.saveDocument = function () {
  var customer = $("#customer").val();
  var description = $("#description").val();
  var file = $("#file")[0].files[0]; // Get the first selected file

  var formData = new FormData();
  formData.append("customer", customer);
  formData.append("description", description);
  formData.append("file", file);

  Swal.fire({
    title: "Are you sure?",
    text: "Do you want to save this Document ?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: window.CommonColors?.primary || "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes, Upload it!",
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: "/savecustomerdocument",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        headers: {
          "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (data, textStatus, xhr) {
          if (xhr.status === 200) {
            Toast.fire({
              icon: "success",
              title: "Successfully saved!",
            }).then(function () {
              window.location.reload();
            });
          } else {
            Toast.fire({
              icon: "error",
              title: "Failed to save data!",
            });
          }
        },
        error: function (xhr, status, error) {
          // Handle error response
          console.error("Error saving document:", error);
        },
      });
    }
  });
};

window.save_bank = function (id, callback) {
  var formData = new FormData();

  formData.append("bankName", $("#bank_name").val());
  formData.append("accountName", $("#account_name").val());
  formData.append("accountNumber", $("#account_number").val());
  formData.append("branch", $("#branch").val());
  formData.append("id", id);

  $("#bank_table tbody tr").each(function () {
    var row = $(this);
    formData.append("tableBankNames[]", row.find("td").eq(0).text().trim());
    formData.append("tableAccountNames[]", row.find("td").eq(1).text().trim());
    formData.append(
      "tableAccountNumbers[]",
      row.find("td").eq(2).text().trim(),
    );
    formData.append("tableBranches[]", row.find("td").eq(3).text().trim());
    formData.append("tableBankCodes[]", row.find("td").eq(4).text().trim());
  });

  $.ajax({
    url: "/save-bank-details",
    method: "POST",
    headers: {
      "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
    data: formData,
    contentType: false,
    processData: false,
    xhr: function () {
      var xhr = new window.XMLHttpRequest();
      xhr.upload.addEventListener(
        "progress",
        function (evt) {
          if (evt.lengthComputable) {
            var percentComplete = Math.round((evt.loaded / evt.total) * 100);
            $("#progress-bar").css("width", percentComplete + "%");
          }
        },
        false,
      );
      return xhr;
    },
    success: function (response) {
      console.log("Bank details saved successfully");
      if(callback) callback(); // Final callback to show success message
    },
    error: function () {
      console.error("Error saving bank details.");
      if(callback) callback(); // Ensure reload happens even on error
    },
  });
};

window.check_group = function (val) {
  $.ajax({
    type: "GET",
    url: "/getcustomergroup/" + val,
    headers: {
      "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
    success: function (data, textStatus, xhr) {
      // Clear the current options in the Select2 dropdown
      $("#group").empty();

      // Parse the response data if necessary
      var groups = data.item;
      $("#group").append(new Option("Select", 0));
      // Populate the Select2 dropdown with the groups
      $.each(groups, function (index, group) {
        $("#group").append(new Option(group.Name, group.idCustomer_Group));
      });

      // Refresh the Select2 dropdown
      $("#group").trigger("change");
    },
    error: function (xhr, textStatus, errorThrown) {
      console.log("Error:", errorThrown);
    },
  });
};

window.save_doc = function (id, callback) {
  var formData = new FormData();
  var hasFiles = false;

  $('#documenttable input[type="file"]').each(function (index, element) {
    var file = element.files[0];
    var documentName = $(element).closest("tr").find("td:first").text().trim();

    if (file) {
      formData.append("documents[]", file);
      formData.append("documentNames[]", documentName);
      hasFiles = true;
    }
  });

  if (!hasFiles) {
    console.log("No documents to save separately.");
    if (callback) callback();
    return;
  }

  formData.append("id", id);

  $.ajax({
    url: "/save-files-customer",
    method: "POST",
    headers: {
      "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
    data: formData,
    contentType: false,
    processData: false,
    xhr: function () {
      var xhr = new window.XMLHttpRequest();
      xhr.upload.addEventListener(
        "progress",
        function (evt) {
          if (evt.lengthComputable) {
            var percentComplete = Math.round((evt.loaded / evt.total) * 100);
            $("#progress-bar").css("width", percentComplete + "%");
          }
        },
        false,
      );
      return xhr;
    },
    success: function (response) {
      console.log("Documents saved successfully");
      if (callback) callback(); // Proceed to the next step (Bank Saving)
    },
    error: function () {
      console.error("Error saving documents.");
      if (callback) callback(); // Proceed anyway to avoid hanging
    },
  });
};

// Validation for NIC length
window.validateNIC = function (input) {
  var val = $(input).val();
  var feedback = $(input).next(".invalid-feedback");
  if (feedback.length === 0)
    feedback = $(input).parent().find(".invalid-feedback");

  // Standard: 10 (Old) or 12 (New)
  if (val.length > 0 && val.length !== 10 && val.length !== 12) {
    $(input).addClass("is-invalid");
    feedback.text("NIC must be 10 or 12 characters.").show();
  } else {
    $(input).removeClass("is-invalid");
    feedback.hide();
  }
};

// --- Dynamic Document Logic ---
$(document).ready(function () {
  $("#document_type_select").on("change", function () {
    var type = $(this).val();
    if (type) {
      $("#upload_label").text("Upload " + type);
      // Show container with flex
      $("#document_upload_container").removeClass("d-none").show();
    } else {
      $("#document_upload_container").hide();
    }
  });

  // Occupation Type Logic
  $("#occu_type").on("change", function () {
    var val = $(this).val();
    if (val === "Own Business") {
      $(".business-only").slideDown();
      // Set to Date to Present
      var toDate = $("#occu_to");
      if (toDate[0] && toDate[0]._flatpickr) {
        toDate[0]._flatpickr.clear();
      }
      toDate.val("Present").prop("readonly", true).addClass("bg-light");
    } else {
      $(".business-only").slideUp();
      var toDate = $("#occu_to");
      toDate.val("").prop("readonly", false).removeClass("bg-light");
    }
  });

  // Trigger on load for edit mode
  $("#occu_type").trigger("change");

  // Add Occupation Logic
  $("#addOccupationBtn").on("click", function () {
    var type = $("#occu_type").val();
    var designation = $("#occu_designation").val() || "";
    var br_no = $("#occu_br_no").val() || "";
    var longitude = $("#bus_longitude").val() || "";
    var latitude = $("#bus_latitude").val() || "";
    var city = $("#bus_city").val() || "";
    var province = $("#bus_province").val() || "";
    var address_01 = $("#bus_address_line_1").val() || "";
    var contact = $("#occu_contact_no").val() || "";
    var email = $("#occu_email").val() || "";
    var business_started_year = $("#occu_business_started_year").val() || "";
    var owns_bank_account = $("#occu_owns_bank_account").is(":checked") ? 1 : 0;

    // Captured for Business Display
    var categoryId = $("#business_category_id").val() || "";
    var categoryText = $("#business_category_id option:selected").text().replace("Select Category", "").trim();
    var provinceId = $("#bus_province").val() || "";
    var provinceText = $("#bus_province option:selected").text().replace("Select Province", "").trim();
    var cityId = $("#bus_city").val() || "";
    var cityText = $("#bus_city option:selected").text().replace("Select City / Town", "").trim();

    var income = $("#occu_income").val() || "0.00";
    var from = $("#occu_from").val() || "";
    var to = $("#occu_to").val() || "Present";

    // Validation with SweetAlert
    var errorMsg = "";
    if (type === "Job" && designation === "") {
      errorMsg = "Designation is required for Jobs.";
      $("#occu_designation").addClass("is-invalid");
    } else if (from === "") {
      errorMsg = "Start Date (From) is required.";
      $("#occu_from").addClass("is-invalid");
    }

    if (errorMsg !== "") {
      Swal.fire({
        icon: "warning",
        title: "Missing Information",
        text: errorMsg,
        confirmButtonColor: "#6c757d", // Secondary color or similar
      });
      return;
    }

    $("#occu_designation, #occu_income, #occu_from, #occu_business_started_year").removeClass("is-invalid");

    var index = new Date().getTime(); // Unique ID
    var ownsBankChecked = owns_bank_account == 1 ? 'checked' : '';
    var ownsBankCheckbox = `
        <div class="form-check mt-2">
            <input class="form-check-input owns-bank-checkbox" type="checkbox" name="occupations[${index}][owns_bank_account]" value="1" ${ownsBankChecked} id="bank_chk_${index}">
            <label class="form-check-label small text-muted" for="bank_chk_${index}">Owns Bank A/C</label>
        </div>
    `;

    var businessDetails = '';
    if (type === 'Own Business') {
      businessDetails = `
            <div class="bg-light p-2 rounded-3 mb-2">
                <div class="mb-1">
                    <small class="text-muted"><i class="bi bi-tag me-1"></i>Category:</small>
                    <span class="small fw-semibold">${categoryText || 'N/A'}</span>
                </div>
                <div class="mb-1">
                    <small class="text-muted"><i class="bi bi-hash me-1"></i>BR No:</small>
                    <span class="small fw-semibold">${br_no}</span>
                </div>
                ${address_01 ? `
                <div class="mb-1">
                    <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>Address:</small>
                    <span class="small d-block">${address_01}</span>
                </div>` : ''}
                <div class="row g-0 mt-1 pb-1 border-top pt-1">
                    <div class="col-6">
                        <small class="text-muted d-block" style="font-size: 0.65rem;">Province</small>
                        <span class="small">${provinceText || 'N/A'}</span>
                    </div>
                    <div class="col-6 text-end">
                        <small class="text-muted d-block" style="font-size: 0.65rem;">City</small>
                        <span class="small">${cityText || 'N/A'}</span>
                    </div>
                </div>
                ${contact || email || business_started_year ? `
                <div class="border-top pt-1 mt-1">
                    ${contact ? `<div class="small text-muted"><i class="bi bi-telephone me-1"></i>${contact}</div>` : ''}
                    ${email ? `<div class="small text-muted"><i class="bi bi-envelope me-1"></i>${email}</div>` : ''}
                    ${business_started_year ? `<div class="small text-muted"><i class="bi bi-calendar-check me-1"></i>Est. ${business_started_year}</div>` : ''}
                </div>` : ''}
                <div class="row g-0 pt-1">
                    <div class="col-6">
                        <small class="text-muted d-block" style="font-size: 0.65rem;">Latitude</small>
                        <span class="small text-secondary fw-semibold">${latitude || 'N/A'}</span>
                    </div>
                    <div class="col-6 text-end">
                        <small class="text-muted d-block" style="font-size: 0.65rem;">Longitude</small>
                        <span class="small text-secondary fw-semibold">${longitude || 'N/A'}</span>
                    </div>
                </div>
            </div>
        `;
    }

    var card = `
        <div class="col-md-6 occupation-card-wrapper" data-index="${index}">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary-subtle p-2 rounded-circle me-3 text-primary">
                                <i class="bi ${type == 'Own Business' ? 'bi-building' : 'bi-briefcase'}"></i>
                            </div>
                            <div>
                                <span class="badge bg-white shadow-sm text-primary border px-3 py-1 rounded-pill mb-1">${type}</span>
                                <h6 class="fw-bold mb-0 text-dark">${designation}</h6>
                            </div>
                        </div>
                        <button type="button" class="btn btn-icon btn-light-danger remove-occu-btn rounded-circle">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <small class="text-muted d-block">Monthly Income</small>
                            <span class="fw-bold text-primary">Rs. ${parseFloat(income).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Period</small>
                            <span class="small">${from} - ${to}</span>
                        </div>
                    </div>

                    ${businessDetails}
                    ${type === 'Own Business' ? ownsBankCheckbox : ''}

                    <input type="hidden" name="occupations[${index}][type]" value="${type}">
                    <input type="hidden" name="occupations[${index}][br_no]" value="${br_no}">
                    <input type="hidden" name="occupations[${index}][business_address_01]" value="${address_01}">
                    <input type="hidden" name="occupations[${index}][city]" value="${cityId}">
                    <input type="hidden" name="occupations[${index}][province]" value="${provinceId}">
                    <input type="hidden" name="occupations[${index}][business_category_id]" value="${categoryId}">
                    <input type="hidden" name="occupations[${index}][latitude]" value="${latitude}">
                    <input type="hidden" name="occupations[${index}][longitude]" value="${longitude}">
                    <input type="hidden" name="occupations[${index}][contact_no]" value="${contact}">
                    <input type="hidden" name="occupations[${index}][email]" value="${email}">
                    <input type="hidden" name="occupations[${index}][business_started_year]" value="${business_started_year}">
                    <input type="hidden" name="occupations[${index}][designation]" value="${designation}">
                    <input type="hidden" name="occupations[${index}][monthly_salary_income]" value="${income}">
                    <input type="hidden" name="occupations[${index}][from_date]" value="${from}">
                    <input type="hidden" name="occupations[${index}][to_date]" value="${to}">
                </div>
            </div>
        </div>
      `;

    $("#occupation_cards_container").append(card);

    // Clear inputs
    $("#occu_designation").val("");
    $("#occu_br_no").val("");
    $("#bus_address_line_1").val("");
    $("#bus_province").val("").trigger('change');
    $("#bus_city").val("").trigger('change');
    $("#bus_latitude").val("");
    $("#bus_longitude").val("");
    $("#occu_income").val("");
    $("#occu_longitude").val("");
    $("#occu_contact_no").val("");
    $("#occu_email").val("");
    $("#occu_business_started_year").val("");
    $("#occu_owns_bank_account").prop("checked", false);
    // Note: business_category_id is not cleared as it belongs to the Lead, not just this occupation.
    if ($("#occu_from")[0]._flatpickr) $("#occu_from")[0]._flatpickr.clear();
    if ($("#occu_to")[0]._flatpickr) $("#occu_to")[0]._flatpickr.clear();

    // If Own Business was selected, reset type or keep it?
    // Resetting to Business is now the requirement
    $("#occu_type").val("Own Business").trigger("change");

    Toast.fire({
      icon: "success",
      title: "Occupation added to list",
    });
  });

  // Remove Occupation Logic
  $(document).on("click", ".remove-occu-btn", function () {
    $(this).closest(".occupation-card-wrapper").remove();
  });

  // Address Sync Logic
  $("#same_as_permanent").on("change", function () {
    const isChecked = $(this).is(":checked");
    const fields = ["line_1", "line_2", "line_3"];

    if (isChecked) {
      fields.forEach((f) => {
        $(`#postal_address_${f}`)
          .val($(`#per_address_${f}`).val())
          .prop("readonly", true)
          .addClass("bg-light");
      });
      // Optionally sync province/city if they were part of it, but they are separate drop downs.
      // Assuming just address lines for now as per request "copy permenrt address".
    } else {
      fields.forEach((f) => {
        $(`#postal_address_${f}`)
          .val("")
          .prop("readonly", false)
          .removeClass("bg-light");
      });
    }
  });

  // Real-time sync if checked
  $("[id^='per_address_line_']").on("input", function () {
    if ($("#same_as_permanent").is(":checked")) {
      const id = $(this).attr("id"); // e.g. per_address_line_1
      const suffix = id.replace("per_address_", ""); // line_1
      $(`#postal_address_${suffix}`).val($(this).val());
    }
  });
});

// Mobile Validation
window.validateMobile = function (input) {
  var val = $(input).val();
  if (val.length > 0 && val.length !== 10) {
    $(input).addClass("is-invalid");
  } else {
    $(input).removeClass("is-invalid");
  }
};

function validateRequired(id) {
  let el = $("#" + id);
  if (el.length > 0) {
    if (!el.val()) {
      el.addClass("is-invalid");
      return false;
    } else {
      el.removeClass("is-invalid");
      return true;
    }
  }
  return true;
}

$(document).ready(function () {
  $("#dynamic_doc_file").on("change", function () {
    if (this.files && this.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        $("#dynamic_doc_preview").attr("src", e.target.result);
        $("#preview_container").show();
      };
      reader.readAsDataURL(this.files[0]);
    } else {
      $("#preview_container").hide();
    }
  });
});

window.addDocumentToList = async function () {
  var type = $("#document_type_select").val();
  var fileInput = $("#dynamic_doc_file")[0];
  var file = fileInput.files[0];

  if (!type) {
    Swal.fire("Error", "Please select a document type", "error");
    return;
  }
  if (!file) {
    Swal.fire("Error", "Please select a file to upload", "error");
    return;
  }

  // spinner or loading state could be nice here
  // Check for duplicate document type
  var tbody = $("#documenttable tbody");
  var isDuplicate = false;
  tbody.find("tr").each(function () {
    var existingType = $(this).find("td:first").text().trim();
    if (existingType === type) {
      isDuplicate = true;
      return false; // Break loop
    }
  });

  // if (isDuplicate) {
  //   Swal.fire("Error", "This document type is already added.", "error");
  //   return;
  // }

  // Compress if Image or Video
  if (file.type.match("image.*")) {
    try {
      file = await compressImage(file);
      console.log(
        "Compressed document image size:",
        (file.size / 1024).toFixed(2) + " KB",
      );
      Toast.fire({
        icon: "success",
        title: "Image compressed successfully",
      });
    } catch (e) {
      console.error("Image Compression failed", e);
    }
  } else if (file.type.match("video.*")) {
    try {
      file = await compressVideo(file);
      console.log(
        "Compressed document video size:",
        (file.size / 1024).toFixed(2) + " KB",
      );
      Toast.fire({
        icon: "success",
        title: "Video compressed successfully",
      });
    } catch (e) {
      console.error("Video Compression failed", e);
    }
  }

  // Create thumbnail html if it's an image
  var thumbHtml = "";
  if (file.type.match("image.*")) {
    var objectUrl = URL.createObjectURL(file);
    thumbHtml = `<br><img src="${objectUrl}" class="img-thumbnail mt-1" style="height: 50px;">`;
  }

  var index = new Date().getTime(); // Unique ID for array grouping

  var row = `<tr>
        <td>
            ${type}
            <input type="hidden" name="customerDocuments[${index}][name]" value="${type}">
             <!-- Legacy support if controller needs it, otherwise remove -->
            <input type="hidden" name="documentNames[]" value="${type}">
        </td>
        <td>${file.name} ${thumbHtml}</td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="$(this).closest('tr').remove()"><i class="bi bi-trash"></i></button></td>
    </tr>`;

  // Create NEW input with compressed file
  var newFileInput = $('<input type="file" class="d-none">');
  newFileInput.attr("name", `customerDocuments[${index}][file]`);

  // Use DataTransfer to set files
  const dataTransfer = new DataTransfer();
  dataTransfer.items.add(file);
  newFileInput[0].files = dataTransfer.files;

  var rowObj = $(row);
  // Append the file input to the second column (File Name)
  rowObj.find("td:eq(1)").append(newFileInput);

  tbody.append(rowObj);

  // Reset inputs
  $(fileInput).val("");
  $("#document_type_select").val("").trigger("change");
  $("#document_upload_container").hide();
  $("#preview_container").hide();
};

$(document).ready(function () {
  // Add Document row (Other Docs)
  $("#addDocBtn").on("click", function () {
    var description = $("#otherDocDescription").val();

    if (!description || description === "") {
      Swal.fire("Error!", "Please select a document type!", "error");
      return;
    }

    var fileInput = $(
      '<input type="file" class="form-control" name="documents[]" accept="application/pdf, image/*">',
    );
    var removeBtn = $(
      '<button type="button" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>',
    );

    removeBtn.on("click", function () {
      $(this).closest("tr").remove();
    });

    // Add hidden input for description
    // The controller expects documentNames[] and documents[] arrays.
    // We append description to documentNames[]
    // But here we need to make sure the structure matches what save_doc expects.
    // save_doc iterates #documenttable inputs[type=file].
    // It finds closest tr, finds duplicate name.

    var row = $("<tr>");
    row.append($("<td>").text(description)); // This matches `closest("tr").find("td:first")` in save_doc
    row.append($("<td>").append(fileInput));
    row.append($("<td>").append(removeBtn));

    $("#documenttable tbody").append(row);

    Toast.fire({
      icon: "success",
      title: "Document added to list",
    });
  });

  // Add Bank Row
  $("#addBankBtn").on("click", function () {
    var bankName = $("#bank_name option:selected").text();
    if (!bankName) bankName = $("#bank_name").val();

    var accountName = $("#account_name").val();
    var accountNumber = $("#account_number").val();

    var branchCode = $("#branch").val(); // numeric code
    var bankCode = $("#bank_code").val();

    if (!bankName || !accountName || !accountNumber) {
      Swal.fire("Error", "Please fill all bank details", "error");
      // Clear inputs
      $("#bank_name").val(null).trigger("change");
      $("#account_name").val("");
      $("#account_number").val("");
      $("#branch").val(null).trigger("change");
      $("#bank_code").val("");
      return;
    }

    var removeBtn = $(
      '<button type="button" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>',
    );
    removeBtn.on("click", function () {
      $(this).closest("tr").remove();
    });

    var index = new Date().getTime(); // Unique ID

    var row = $("<tr>");
    row.append(
      $("<td>").html(
        `${bankName} <input type="hidden" name="customerBankAccounts[${index}][bank_name]" value="${bankName}">`,
      ),
    );
    row.append(
      $("<td>").html(
        `${accountName} <input type="hidden" name="customerBankAccounts[${index}][account_name]" value="${accountName}">`,
      ),
    );
    row.append(
      $("<td>").html(
        `${accountNumber} <input type="hidden" name="customerBankAccounts[${index}][account_number]" value="${accountNumber}">`,
      ),
    );
    row.append(
      $("<td>").html(
        `${branchCode} <input type="hidden" name="customerBankAccounts[${index}][branch]" value="${branchCode}">`,
      ),
    );
    row.append(
      $("<td>").html(
        `${bankCode} <input type="hidden" name="customerBankAccounts[${index}][bank_code]" value="${bankCode}">`,
      ),
    );
    row.append($("<td>").append(removeBtn));

    $("#bank_table tbody").append(row);

    // Clear inputs
    $("#bank_name").val(null).trigger("change");
    $("#account_name").val("");
    $("#account_number").val("");
    $("#branch").val(null).trigger("change");
    $("#bank_code").val("");

    Toast.fire({
      icon: "success",
      title: "Bank Account added to list",
    });
  });

  // Load Document Types if needed
  loadDocumentTypes();
});

function loadDocumentTypes() {
  // Fetch Document Types
  $.ajax({
    url: window.routes?.getDocumentTypes || "/customers/get-document-types", // Use route from blade or fallback
    method: "GET",
    success: function (data) {
      let options = '<option value="">Select Document Type</option>';
      data.forEach((type) => {
        options += `<option value="${type.id}">${type.name}</option>`;
      });
      $("#documentType").html(options);
    },
    error: function (xhr) {
      console.error("Failed to load document types:", xhr);
      // Fallback to static options if API fails
      var staticOptions = `
                <option value="">Select Document Type</option>
                <option value="NIC Copy">NIC Copy</option>
                <option value="Billing Proof">Billing Proof</option>
                <option value="Gramasewaka Certificate">Gramasewaka Certificate</option>
                <option value="Other">Other</option>
            `;
      $("#otherDocDescription").html(staticOptions);
    },
  });
}

// --- Image Selection Modal Logic ---
window.openImageSelectionModal = function () {
  const modalEl = document.getElementById("imageSelectionModal");
  if (modalEl) {
    bootstrap.Modal.getOrCreateInstance(modalEl).show();
  }
};

window.triggerFileUpload = function () {
  const modalEl = document.getElementById("imageSelectionModal");
  if (modalEl) {
    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
  }
  $("#hidden_file_upload").click();
};

window.triggerCameraUpload = function () {
  const modalEl = document.getElementById("imageSelectionModal");
  if (modalEl) {
    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
  }
  // Try global camera first if available, else fallback to standard capture input
  if (typeof window.openGlobalCamera === "function") {
    window.openGlobalCamera("#hidden_camera_upload");
  } else {
    $("#hidden_camera_upload").click();
  }
};

// --- Image Compression Utility ---
window.compressImage = async function (file) {
  if (!file || !file.type.match('image.*')) return file;

  if (typeof browserImageCompression === 'undefined') {
    console.warn("browserImageCompression is not loaded, returning original file");
    return file;
  }

  const options = {
    maxSizeMB: 1,          // Maximum size 1MB
    maxWidthOrHeight: 1280, // Maximum dimensions
    useWebWorker: true,    // Prevent UI blocking
    initialQuality: 0.8    // Good quality vs size ratio
  };

  try {
    return await browserImageCompression(file, options);
  } catch (error) {
    console.error("Compression failed:", error);
    return file; // Return original on failure
  }
};

// --- Video Compression Utility ---
let ffmpegInstance = null;

window.compressVideo = async function (file) {
  console.log('video comperession logic was loaded');
  if (!file || !file.type.match('video.*')) return file;

  if (typeof FFmpegWASM === 'undefined') {
    console.warn("FFmpegWASM is not loaded, returning original file");
    return file;
  }

  const { FFmpeg } = FFmpegWASM;
  const { fetchFile, toBlobURL } = FFmpegUtil;

  const overlay = document.getElementById('video-compression-overlay');
  const progBar = document.getElementById('video-progress-bar');
  const progText = document.getElementById('video-progress-text');

  if (overlay) overlay.style.display = 'flex';
  if (progBar) { progBar.style.width = '0%'; progBar.innerText = '0%'; }

  try {
    if (!ffmpegInstance) {
      ffmpegInstance = new FFmpeg();

      if (progText) progText.innerText = 'Loading compression engine (25MB)... This may take a moment.';

      ffmpegInstance.on('progress', ({ progress, time }) => {
        const percent = Math.round(progress * 100);
        if (progBar) {
          progBar.style.width = percent + '%';
          progBar.innerText = percent + '%';
        }
        if (progText) progText.innerText = 'Compressing video...';
      });

      await ffmpegInstance.load({
        coreURL: await toBlobURL("https://cdnjs.cloudflare.com/ajax/libs/ffmpeg-core/0.12.6/esm/ffmpeg-core.js", "text/javascript"),
        wasmURL: await toBlobURL("https://unpkg.com/@ffmpeg/core@0.12.6/dist/umd/ffmpeg-core.wasm", "application/wasm"),
        classWorkerURL: await toBlobURL("https://cdn.jsdelivr.net/npm/@ffmpeg/ffmpeg@0.12.10/dist/umd/814.ffmpeg.js", "text/javascript")
      });
    } else {
      if (progText) progText.innerText = 'Preparing video...';
    }

    const inputName = 'input' + file.name.substring(file.name.lastIndexOf('.'));
    const outputName = 'output.mp4';

    await ffmpegInstance.writeFile(inputName, await fetchFile(file));

    // Fast compression preset for 720p 
    await ffmpegInstance.exec([
      '-i', inputName,
      '-vcodec', 'libx264',
      '-crf', '28',
      '-preset', 'ultrafast',
      '-vf', 'scale=-2:720',
      '-y',
      outputName
    ]);

    if (progText) progText.innerText = 'Finalizing...';
    const data = await ffmpegInstance.readFile(outputName);

    if (overlay) overlay.style.display = 'none';

    return new File([data.buffer], file.name.replace(/\.[^/.]+$/, "") + ".mp4", {
      type: 'video/mp4'
    });
  } catch (error) {
    console.error("Video compression failed:", error);
    if (overlay) overlay.style.display = 'none';
    return file; // Return original on failure
  }
};

window.previewProfileImage = async function (input) {
  if (input.files && input.files[0]) {
    let file = input.files[0];

    // Compress if image
    if (file.type.match("image.*")) {
      try {
        console.log("Original size:", (file.size / 1024).toFixed(2) + " KB");
        file = await compressImage(file);
        console.log("Compressed size:", (file.size / 1024).toFixed(2) + " KB");
        Toast.fire({
          icon: "success",
          title: "Profile photo compressed",
        });
      } catch (e) {
        console.error("Profile compression failed", e);
      }
    }

    var reader = new FileReader();
    reader.onload = function (e) {
      $("#profile-preview").attr("src", e.target.result);
    };
    reader.readAsDataURL(file);

    // Also update the original form input if it exists
    const mainInput = $("#customer_photo");
    if (mainInput.length > 0) {
      const dataTransfer = new DataTransfer();
      dataTransfer.items.add(file);
      mainInput[0].files = dataTransfer.files;
    }
  }
};

// --- ScrollSpy & Progress Logic ---
$(document).ready(function () {
  // --- ScrollSpy Logic ---
  const sections = [
    "section-basic",
    "section-address",
    "section-occupation",
    "section-documents",
    "section-bank",
  ];
  const navLinks = $(".nav-pills-custom .nav-link");

  $(window).on("scroll", () => {
    let current = "";
    sections.forEach((section) => {
      const sectionEl = $("#" + section);
      if (sectionEl.length > 0) {
        // Check if element exists
        const sectionTop = sectionEl.offset().top;
        // Offset for sticky header
        if (window.scrollY >= sectionTop - 150) {
          current = "#" + section;
        }
      }
    });

    navLinks.each(function () {
      $(this).removeClass("active");
      if ($(this).attr("href") === current) {
        $(this).addClass("active");
      }
    });

    // Default to first if at top
    if (window.scrollY < 200 && navLinks.length > 0) {
      navLinks.first().addClass("active");
    }
  });

  // --- Simple Completion Progress (Visual Only for now) ---
  // This calculates based on filled inputs in the form
  function updateProgress() {
    const inputs = $(".form-control, .form-select");
    let total = 0;
    let filled = 0;

    // Filter only visible inputs
    inputs.each(function () {
      const input = $(this);
      if (input.is(":visible") && input.attr("type") !== "hidden") {
        total++;
        if (input.val() && input.val().trim() !== "") {
          filled++;
        }
      }
    });

    const percent = total === 0 ? 0 : Math.round((filled / total) * 100);

    // Update Ring
    const circle = $(".progress-ring__circle");
    if (circle.length > 0) {
      const radius = circle[0].r.baseVal.value;
      const circumference = radius * 2 * Math.PI;
      circle.css("stroke-dasharray", `${circumference} ${circumference}`);
      const offset = circumference - (percent / 100) * circumference;
      circle.css("stroke-dashoffset", offset);
    }

    const text = $("#completion-percentage");
    if (text.length > 0) text.text(percent + "%");
  }

  // Run on load and input change
  updateProgress();
  $("input, select, textarea").on("change input", updateProgress);
});

// --- Province & City Logic ---
$(document).ready(function () {
  // --- Home Address ---
  $("#postal_province").select2({
    placeholder: "Select Province",
    allowClear: true,
    width: "100%",
  });

  $("#postal_city").select2({
    placeholder: "Select City / Town",
    allowClear: true,
    ajax: {
      url: "/sl-locations/cities",
      dataType: "json",
      delay: 200,
      data: function (params) {
        return {
          province_id: $("#postal_province").val(),
          q: params.term || "",
        };
      },
      processResults: function (data) {
        return {
          results: data.cities || [],
        };
      },
    },
    width: "100%",
  });

  $("#postal_province").on("select2:select select2:clear", function () {
    $("#postal_city").val(null).trigger("change");
  });

  // --- Business Address ---
  $("#bus_province").select2({
    placeholder: "Select Province",
    allowClear: true,
    width: "100%",
  });

  $("#bus_city").select2({
    placeholder: "Select City / Town",
    allowClear: true,
    ajax: {
      url: "/sl-locations/cities",
      dataType: "json",
      delay: 200,
      data: function (params) {
        return {
          province_id: $("#bus_province").val(),
          q: params.term || "",
        };
      },
      processResults: function (data) {
        return {
          results: data.cities || [],
        };
      },
    },
    width: "100%",
  });

  $("#bus_province").on("select2:select select2:clear", function () {
    $("#bus_city").val(null).trigger("change");
  });
});

// --- Data Loading & Edit Mode Logic ---
$(document).ready(function () {
  // Global references to settings for internal functions (Consolidated)
  let globalAppSettings = {};
  let globalNextCustomerId = "001";
  let globalBranchCode = "00";
  let globalCenterCusCount = "001";

  const pathSegments = window.location.pathname.split("/");
  let customerId = null;
  if (pathSegments.includes("edit")) {
    customerId = pathSegments[pathSegments.indexOf("edit") - 1];
  } else if (
    pathSegments.length > 2 &&
    !isNaN(pathSegments[pathSegments.length - 1])
  ) {
    // Only if it looks like an ID
    customerId = pathSegments[pathSegments.length - 1];
  }

  // Only fetch if formData route is defined in window.routes
  if (window.routes && window.routes.customerFormData) {
    $.ajax({
      url: window.routes.customerFormData,
      type: "GET",
      data: customerId ? { id: customerId } : {},
      success: function (response) {
        console.log("Customer Form Data Loaded:", response);
        globalAppSettings = response.settings || {};
        globalNextCustomerId = response.next_customer_id || "001";
        globalBranchCode = response.branch_code || "00";

        const rootSelect = $("#route");
        if (response.routes && response.routes.length > 0) {
          rootSelect.empty();
          rootSelect.append(new Option("Select Route", "", true, true));
          rootSelect.find("option:first").prop("disabled", true);
          response.routes.forEach((route) => {
            rootSelect.append(
              new Option(`${route.name} - ${route.root_code}`, route.id_route),
            );
          });
        }
        console.log('response data before calling funcction', response);

        handleCustomerNumber(response);

        if (response.customer) {
          populateCustomerData(response.customer);
        }
      },
      error: function (err) {
        console.error("Error loading form data", err);
      },
    });
  }

  // handleCustomerNumber and other functions now use the consolidated variables in this scope

  function handleCustomerNumber(data = null) {
    if (data) {
      console.log('handleCustomerNumber: Loading new customer data', data);
      globalAppSettings = data.settings || {};
      globalNextCustomerId = data.next_customer_id || "001";
      globalBranchCode = data.branch_code || "00";
    } else {
      console.log('handleCustomerNumber: Using existing settings (Refreshing ID)');
    }

    const cusType = globalAppSettings["customer_no_format_type"];
    const cusFmt = globalAppSettings["customer_no_format"];
    const input = $("#customer_code");

    console.log("handleCustomerNumber called. Type:", cusType, "Fmt:", cusFmt);

    if (
      $("#customer_id").val() &&
      input.val() &&
      input.val() !== "Loading..."
    ) {
      console.log("handleCustomerNumber: Skipping generation for existing customer");
      return;
    }

    if (!cusType) {
      console.warn("handleCustomerNumber: customer_no_format_type is not defined in settings.");
      return;
    }

    const hiddenLabel = $("#formatted_num_use");
    const displayLabel = $("#formatted_num");

    if (cusType === "Customize") {
      console.log("handleCustomerNumber: Enabling Customize mode.");
      input.prop("readonly", false).attr("placeholder", "Enter Number");

      if (input.val() === "Loading...") {
        input.val("");
      }

      input.off("keyup.customGen").on("keyup.customGen", function () {
        hiddenLabel.text($(this).val());
      });
    } else if (cusType === "Format") {
      if (!cusFmt) {
        console.warn("handleCustomerNumber: Format type selected but no format string found.");
        return;
      }
      const routeSelect = $("#route");

      if (cusFmt.includes("@Root@") && !routeSelect.val()) {
        input.val("").attr("placeholder", "Select Route to generate Code");
        input.prop("readonly", true);
        return;
      }

      let routeCode = "000";
      if (routeSelect.val()) {
        const text = routeSelect.find("option:selected").text();
        const parts = text.split(" - ");
        if (parts.length > 1) {
          routeCode = parts[parts.length - 1].trim();
        }
      }

      // Use case-insensitive regex for all protected placeholders
      let newNum = cusFmt;
      newNum = newNum.replace(/@Auto_Id@/gi, globalNextCustomerId);
      newNum = newNum.replace(/@Branch_No@/gi, globalBranchCode);
      newNum = newNum.replace(/@Root@/gi, routeCode);
      newNum = newNum.replace(/@Center_No@/gi, "C000");
      newNum = newNum.replace(/@Center_Cus_Count@/gi, globalCenterCusCount);
      newNum = newNum.replace(/@Group_No@/gi, "G000");

      console.log("handleCustomerNumber: Generated ID:", newNum);

      if (cusFmt.includes("@Customize_No@")) {
        input.prop("readonly", false);
        displayLabel
          .text("Format: " + newNum.replace("@Customize_No@", "YourNum"))
          .show();
      } else {
        input.val(newNum).prop("readonly", true);
        hiddenLabel.text(newNum);
        displayLabel.hide();
      }
    }
  }

  // Listener for Route Change to update Code
  $(document).on("change", "#route", function () {
    // Only update if not editing an existing customer (or if we want to allow re-gen)
    // For create mode (no ID):
    if (!$("#customer_id").val()) {
      const routeId = $(this).val();
      if (routeId) {
        console.log('this is where handle customer number fcuntion on route change')
        $.ajax({
          url: "/get-route-count",
          type: "GET",
          data: { route_id: routeId },
          success: function (res) {
            console.log('response from route cpunt', res);
            if (res.count) {
              globalCenterCusCount = res.count;
            }
            handleCustomerNumber();
          },
          error: function () {
            console.log('error from route count');
            handleCustomerNumber();
          },
        });
      } else {
        handleCustomerNumber();
      }
    }
  });

  function populateCustomerData(customer) {
    $(".page-title").text("Edit Customer Details");
    $(".breadcrumb-item.active").text("Edit Customer");
    $("#customer_id").val(customer.id);

    // Populate Customer Number (Code)
    if (customer.customer_code) {
      $("#customer_code").val(customer.customer_code).prop("readonly", true);
    }

    $("#route").val(customer.route_id).trigger("change");
    $("#title").val(customer.title).trigger("change");
    $("#civil_status").val(customer.civil_status).trigger("change");
    $("#first_name").val(customer.first_name);
    $("#last_name").val(customer.last_name);
    $("#full_name").val(customer.full_name);
    $("#name_with_initials").val(customer.name_with_initials);
    $("#email").val(customer.email);
    // Handle legacy contact_no vs new contact_no_01
    $("#contact_no_01").val(customer.contact_no_01 || customer.contact_no);
    $("#contact_no_02").val(customer.contact_no_02 || "");

    // Correctly target new_nic
    if ($("#new_nic").length) {
      $("#new_nic")
        .val(customer.new_nic || customer.nic)
        .trigger("input");
    } else {
      $("#nic")
        .val(customer.new_nic || customer.nic)
        .trigger("input");
    }

    $("#gender").val(customer.gender).trigger("change");
    // Flatpickr needs specific handling if init, usually val() works if input is text
    const dob = $("#dob");
    if (dob[0] && dob[0]._flatpickr) {
      dob[0]._flatpickr.setDate(customer.dob);
    } else {
      dob.val(customer.dob);
    }

    $("#lan_number").val(customer.lan_number || customer.landline || "");

    $("#per_address_line_1").val(
      customer.per_address_line_1 || customer.permanent_address_1,
    );
    $("#per_address_line_2").val(
      customer.per_address_line_2 || customer.permanent_address_2,
    );
    $("#per_address_line_3").val(
      customer.per_address_line_3 || customer.permanent_address_3,
    );

    $("#postal_address_line_1").val(
      customer.postal_address_line_1 || customer.address_1,
    );
    $("#postal_address_line_2").val(
      customer.postal_address_line_2 || customer.address_2,
    );
    $("#postal_address_line_3").val(
      customer.postal_address_line_3 || customer.address_3,
    );

    // Province (Standard Select2)
    $("#postal_province").val(customer.postal_province).trigger("change");

    // City (AJAX Select2) - Needs special handling to show text
    if (customer.postal_city) {
      if (customer.postal_province) {
        $.ajax({
          url: "/sl-locations/cities",
          data: { province_id: customer.postal_province },
          success: function (res) {
            let cityText = customer.postal_city;
            if (res.cities) {
              const matched = res.cities.find(c => c.id == customer.postal_city);
              if (matched) cityText = matched.text;
            }
            var newOption = new Option(cityText, customer.postal_city, true, true);
            $("#postal_city").append(newOption).trigger("change");
          }
        });
      } else {
        var newOption = new Option(customer.postal_city, customer.postal_city, true, true);
        $("#postal_city").append(newOption).trigger("change");
      }
    }

    // Occupation
    $("#type")
      .val(customer.type || "Job")
      .trigger("change");
    $("#designation").val(customer.designation || customer.job_position);
    $("#monthly_salary_income").val(
      customer.monthly_salary_income || customer.monthly_salary,
    );
    $("#br_no").val(customer.br_no);
    $("#occupation_contact_no_01").val(
      customer.occupation_contact_no_01 || customer.work_contact_no,
    );
    $("#occupation_email").val(customer.occupation_email);
    $("#occupation_longitude").val(
      customer.occupation_longitude || customer.work_longitude,
    );
    $("#occupation_latitude").val(
      customer.occupation_latitude || customer.work_latitude,
    );
    $("#business_address_01").val(customer.business_address_01);
    $("#business_address_02").val(customer.business_address_02);
    $("#business_address_03").val(customer.business_address_03);

    const fromDate = $("#from_date");
    if (fromDate[0] && fromDate[0]._flatpickr) {
      fromDate[0]._flatpickr.setDate(customer.from_date);
    } else {
      fromDate.val(customer.from_date);
    }

    const toDate = $("#to_date");
    if (toDate[0] && toDate[0]._flatpickr) {
      toDate[0]._flatpickr.setDate(customer.to_date);
    } else {
      toDate.val(customer.to_date);
    }

    $("#note").val(customer.note || customer.description || "");
  }
});

// --- Live Bank Selectors ---
$(function () {
  $("#bank_name")
    .select2({
      placeholder: "Select Bank",
      allowClear: true,
      width: "100%",
    })
    .on("select2:select", function (e) {
      const data = e.params.data;
      const code = data.id || data.text.match(/\(([^)]+)\)$/)?.[1] || "";
      $("#bank_code").val(code);

      $("#branch")
        .prop("disabled", false)
        .val(null)
        .trigger("change")
        .select2({
          placeholder: "Select Branch",
          allowClear: true,
          ajax: {
            url: `/lk-live/banks/${code}/branches`,
            dataType: "json",
            delay: 200,
            data: (params) => ({ q: params.term || "" }),
            processResults: (data) => ({
              results: (data.results || []).map((item) => ({
                id: item.branch_name, // Changed from branch_code to branch_name so that it saves the name in the DB
                text: `${item.branch_name} (${item.branch_code})`,
                branch_name: item.branch_name,
                branch_code: item.branch_code,
              })),
            }),
          },
          width: "100%",
        })
        .off("select2:select")
        .on("select2:select", function (ev) {
          const item = ev.params.data;
          $("#branch").val(item.id);
        });
    })
    .on("select2:clear", function () {
      $("#bank_code").val("");
      $("#branch").val(null).trigger("change").prop("disabled", true).empty();
    });

  $("#branch").prop("disabled", true);
});

// --- Geolocation ---
// --- Geolocation ---
window.getlocation = function () {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (p) => {
        $("#latitude").val(p.coords.latitude);
        $("#longitude").val(p.coords.longitude);
      },
      (e) => Swal.fire("Error", "Geolocation error: " + e.message, "error"),
    );
  } else {
    Swal.fire("Error", "Geolocation is not supported.", "error");
  }
};
window.getlocation_occu = function () {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (p) => {
        $("#occupation_latitude").val(p.coords.latitude);
        $("#occupation_longitude").val(p.coords.longitude);
      },
      (e) => Swal.fire("Error", "Geolocation error: " + e.message, "error"),
    );
  } else {
    Swal.fire("Error", "Geolocation is not supported.", "error");
  }
};
// --- NIC Calculation & Conversion Logic ---
// --- NIC Calculation & Conversion Logic ---
$(document).ready(function () {
  $("#new_nic").on("input", function () {
    const val = $(this).val().trim().toUpperCase();
    if (val.length === 12 && !isNaN(val)) {
      fetchNicDetails(val, "new");
    }
  });

  $("#old_nic").on("input", function () {
    const val = $(this).val().trim().toUpperCase();
    if (val.length === 10) {
      fetchNicDetails(val, "old");
    }
  });

  function fetchNicDetails(nicVal, sourceField) {
    $.ajax({
      url: "/decode-nic",
      method: "GET",
      data: { nic: nicVal },
      success: function (res) {
        if (res.success && res.data) {
          const d = res.data;

          // Update DoB
          const dobInput = $("#dob");
          if (dobInput.length) {
            if (dobInput[0]._flatpickr) {
              dobInput[0]._flatpickr.setDate(d.birth_date);
            } else {
              dobInput.val(d.birth_date);
            }
          }

          // Update Gender
          if (d.gender) {
            $("#gender").val(d.gender).trigger("change");
          }

          // Handle Conversions
          if (sourceField === "old") {
            // Old -> New (Backend provides formatted 12-digit)
            $("#new_nic").val(d.formatted_nic);
          } else if (sourceField === "new") {
            // New -> Old (Client-side logic)
            // Only valid if born in 1900s (starts with 19)
            if (
              d.formatted_nic.length === 12 &&
              d.formatted_nic.startsWith("19")
            ) {
              const f = d.formatted_nic;
              const yy = f.substring(2, 4);
              const ddd = f.substring(4, 7);
              const xxxx = f.substring(8, 12); // Skip the '0' at index 7
              const old = yy + ddd + xxxx + "V";
              $("#old_nic").val(old);
            }
          }
        }
      },
      error: function (err) {
        console.error("Failed to decode NIC", err);
        // Optional: clear fields or show error
      },
    });
  }
});
