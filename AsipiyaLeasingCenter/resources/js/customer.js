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
    .not("#postal_province, #postal_city, #c_disbursement_charges_select")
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

  // Initialize Required Documents Placeholders
  initializeRequiredDocuments();

  // Initialize Generic Form Handler
  handleAjaxFormSubmission("#customer-form", function (response) {
    if (
      response.requiresApproval ||
      (response.message && response.message.toLowerCase().includes("approval"))
    ) {
      Swal.fire({
        icon: "info",
        title: "Approval Required!",
        text: response.message,
        confirmButtonText: "OK",
      }).then(function () {
        window.location.reload();
      });
    } else {
      // Success Callback
      Toast.fire({
        icon: "success",
        title: "Successfully saved!",
      }).then(function () {
        if (response.redirect_url) {
          window.location.href = response.redirect_url;
        } else {
          window.location.reload();
        }
      });
    }
  });

  // Intercept Form Submit for Required Documents Validation
  $("#customer-form").on("submit", function (e) {
    var validation = validateRequiredDocuments();
    if (!validation.valid) {
      e.preventDefault();
      e.stopImmediatePropagation();
      Swal.fire({
        icon: "error",
        title: "Required Documents Missing",
        html: `Please upload the following required documents:<br><br><ul class="text-start">${validation.missing
          .map((doc) => `<li>${doc}</li>`)
          .join("")}</ul>`,
        confirmButtonColor: "#3085d6",
      });
      return false;
    }
  });

  // Click on Required Placeholder to select it
  $(document).on("click", ".required-doc-row", function () {
    var name = $(this).data("name");
    if (name) {
      $("#document_type_select").val(name).trigger("change");
      // Scroll to document section if needed
      // window.scrollToSection('section-documents');
    }
  });

  // Required Fields Only Toggle logic
  function applyRequiredFieldsFilter() {
    const showOnlyRequired = $("#toggleRequiredOnly").is(":checked");
    const $form = $("#customer-form");

    if (showOnlyRequired) {
      // Hide all containers initially, then show required ones
      // We look for common container classes like .col-*, .mb-3, .row
      // but we need to exclude core section structures
      $form.find(".row > div, .mb-3, .mb-4, .mb-5").each(function () {
        const $container = $(this);

        // Logic to determine if it's required:
        // 1. Has a label with a red asterisk (*)
        // 2. Has an input/select/textarea with the 'required' attribute (if any)
        const hasRequired =
          $container.find('label span.text-danger:contains("*"), [required]')
            .length > 0;

        // Don't hide:
        // 1. Hidden inputs or containers that only have hidden inputs
        // 2. Section headers/titles
        // 3. Elements with specific exceptions if any
        // 4. The container itself if it's a major section root (already handled by iterating children)
        const isHeader =
          $container.hasClass("section-header") ||
          $container.find(".section-header, .card-header").length > 0;
        const hasHiddenInputOnly =
          $container.find('input[type="hidden"]').length > 0 &&
          $container.find('input[type!="hidden"], select, textarea').length ===
          0;
        const isProfileAvatar = $container.hasClass("profile-hero-container");

        if (!hasRequired && !isHeader && !hasHiddenInputOnly && !isProfileAvatar) {
          $container.hide();
        } else {
          $container.show();
        }
      });

      // Special handling for address labels if they are separate
      $form.find("label.form-label-modern").each(function () {
        const $label = $(this);
        const hasAsterisk = $label.find('span.text-danger:contains("*")').length > 0;
        if (!hasAsterisk) {
          // If the label is in a container that's visible, keep it? 
          // Usually labels are inside the containers we already checked.
        }
      });

      // Hide empty sections (cards)
      $(".card-modern, .card").each(function () {
        const $card = $(this);
        // exclude specific cards like the action bar
        if ($card.closest(".sticky-action").length > 0) return;

        const visibleChildren = $card.find(".card-body").children().filter(function () {
          return $(this).is(":visible") && !$(this).hasClass("section-header");
        }).length;

        if (visibleChildren === 0) {
          $card.hide();
        } else {
          $card.show();
        }
      });
    } else {
      // Show everything
      $form.find(".row > div, .mb-3, .mb-4, .mb-5").show();
      $(".card-modern, .card").show();
    }
  }

  $("#toggleRequiredOnly").on("change", applyRequiredFieldsFilter);

  // --- Customer Draft Auto-load Logic ---
  const $nicInput = $("#new_nic");
  if ($nicInput.length) {
    $nicInput.on("change", function () {
      const nic = $(this).val();
      if (nic && nic.length >= 10 && window.DraftManager) {
        window.DraftManager.lookupByNic(nic, function (draft) {
          populateFormFromDraft(draft);
        });
      }
    });
  }

  function populateFormFromDraft(draft) {
    if (draft.name) $("#full_name").val(draft.name).trigger("input");
    if (draft.address) $("#per_address_line_1").val(draft.address).trigger("input");
    if (draft.contact_no) $("#contact_no_01").val(draft.contact_no).trigger("input");

    // Coordinates
    if (draft.longitude) {
      if ($("#longitude").length) $("#longitude").val(draft.longitude);
      else if ($("#customer-form").length) {
        $("#customer-form").append(`<input type="hidden" id="longitude" name="longitude" value="${draft.longitude}">`);
      }
    }
    if (draft.latitude) {
      if ($("#latitude").length) $("#latitude").val(draft.latitude);
      else if ($("#customer-form").length) {
        $("#customer-form").append(`<input type="hidden" id="latitude" name="latitude" value="${draft.latitude}">`);
      }
    }
  }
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
    var address_01 = $("#occu_address_01").val() || "";
    var address_02 = $("#occu_address_02").val() || "";
    var address_03 = $("#occu_address_03").val() || "";
    var income = $("#occu_income").val() || "0.00";
    var from = $("#occu_from").val() || "";
    var to = $("#occu_to").val() || "";
    var longitude = $("#occu_longitude").val() || "";
    var contact = $("#occu_contact_no").val() || "";
    var email = $("#occu_email").val() || "";

    // Validation with SweetAlert
    var errorMsg = "";
    if (type === "Job" && designation === "") {
      errorMsg = "Designation is required for Jobs.";
      $("#occu_designation").addClass("is-invalid");
    } else if (income === "" || parseFloat(income) <= 0) {
      errorMsg = "Please enter a valid Monthly Income.";
      $("#occu_income").addClass("is-invalid");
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

    $("#occu_designation, #occu_income, #occu_from").removeClass("is-invalid");

    var index = new Date().getTime(); // Unique ID
    var row = `
        <tr data-index="${index}">
            <td>
                ${type}
                <input type="hidden" name="occupations[${index}][type]" value="${type}">
                <input type="hidden" name="occupations[${index}][br_no]" value="${br_no}">
                <input type="hidden" name="occupations[${index}][business_address_01]" value="${address_01}">
                <input type="hidden" name="occupations[${index}][business_address_02]" value="${address_02}">
                <input type="hidden" name="occupations[${index}][business_address_03]" value="${address_03}">
                <input type="hidden" name="occupations[${index}][contact_no]" value="${contact}">
                <input type="hidden" name="occupations[${index}][email]" value="${email}">
                <input type="hidden" name="occupations[${index}][longitude]" value="${longitude}">
            </td>
            <td>
                ${designation}
                <input type="hidden" name="occupations[${index}][designation]" value="${designation}">
            </td>
            <td>
                ${income}
                 <input type="hidden" name="occupations[${index}][monthly_salary_income]" value="${income}">
            </td>
            <td>
                <span class="small text-muted">${from} - ${to}</span>
                <input type="hidden" name="occupations[${index}][from_date]" value="${from}">
                <input type="hidden" name="occupations[${index}][to_date]" value="${to}">
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-occu-btn"><i class="bi bi-trash"></i></button>
            </td>
        </tr>
      `;

    $("#occupation_table tbody").append(row);

    // Clear inputs
    $("#occu_designation").val("");
    $("#occu_br_no").val("");
    $("#occu_address_01").val("");
    $("#occu_address_02").val("");
    $("#occu_address_03").val("");
    $("#occu_income").val("");
    $("#occu_longitude").val("");
    $("#occu_contact_no").val("");
    $("#occu_email").val("");
    if ($("#occu_from")[0]._flatpickr) $("#occu_from")[0]._flatpickr.clear();
    if ($("#occu_to")[0]._flatpickr) $("#occu_to")[0]._flatpickr.clear();

    // If Own Business was selected, reset type or keep it?
    // Resetting to Job is safer to clear "Present" date logic
    $("#occu_type").val("Job").trigger("change");

    Toast.fire({
      icon: "success",
      title: "Occupation added to list",
    });
  });

  // Remove Occupation Logic
  $(document).on("click", ".remove-occu-btn", function () {
    $(this).closest("tr").remove();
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

  if (isDuplicate) {
    Swal.fire("Error", "This document type is already added.", "error");
    return;
  }

  // Compress if Image
  if (file.type.match("image.*")) {
    try {
      file = await compressImage(file);
      console.log(
        "Compressed document image size:",
        (file.size / 1024).toFixed(2) + " KB",
      );
    } catch (e) {
      console.error("Compression failed", e);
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

  // REMOVE Placeholder if it exists
  tbody.find(`.required-doc-row[data-name="${type}"]`).remove();

  tbody.append(rowObj);

  // Reset inputs
  $(fileInput).val("");
  $("#document_type_select").val("").trigger("change");
  $("#document_upload_container").hide();
  $("#preview_container").hide();
};

/**
 * Initialize Required Documents
 */
function initializeRequiredDocuments() {
  if (!window.requiredDocuments || !Array.isArray(window.requiredDocuments))
    return;

  var tbody = $("#documenttable tbody");
  var existingDocs = [];

  // Check existing documents in the table (added via @foreach in blade)
  tbody.find("tr").each(function () {
    var docName = $(this).find("td:first").text().trim();
    if (docName) existingDocs.push(docName);
  });

  window.requiredDocuments.forEach(function (reqDoc) {
    // Exact match for name
    var isPresent = existingDocs.some((d) => d.includes(reqDoc));

    if (!isPresent) {
      // Add a placeholder row for required document
      var row = `<tr class="required-doc-row" data-name="${reqDoc}">
                <td>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-file-earmark-medical-fill text-warning me-2 fs-5"></i>
                        <span class="small fw-semibold">${reqDoc} <span class="text-danger">*</span></span>
                    </div>
                </td>
                <td colspan="2" class="text-end">
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3">Pending Upload</span>
                </td>
            </tr>`;
      tbody.append(row);
    }
  });
}

/**
 * Validate Required Documents
 */
function validateRequiredDocuments() {
  if (!window.requiredDocuments || !Array.isArray(window.requiredDocuments))
    return { valid: true };

  var tbody = $("#documenttable tbody");
  var existingDocs = [];
  tbody.find("tr").each(function () {
    // In edit mode, existing documents have inputs with name="documents[...][name]"
    // and they don't have type="file" inputs always (unless being replaced).
    // In create mode or when adding new, they have input[type="file"]
    var docName = $(this).find("td:first").text().trim();
    // Check if there is an input (hidden or file) that represents this document
    var hasInputName =
      $(this).find('input[name*="documents"]').length > 0 ||
      $(this).find('input[name*="customerDocuments"]').length > 0;

    // Also consider existing documents that have been loaded from DB
    if (hasInputName) {
      existingDocs.push(docName);
    }
  });

  var missing = [];
  window.requiredDocuments.forEach(function (doc) {
    // Partial Match check just in case of formatting
    var isPresent = existingDocs.some((d) => d.includes(doc));
    if (!isPresent) {
      missing.push(doc);
    }
  });

  if (missing.length > 0) {
    return {
      valid: false,
      missing: missing,
    };
  }
  return { valid: true };
}

$(document).ready(function () {
  // Add Document row (Other Docs)
  $("#addDocBtn").on("click", function () {
    var description = $("#otherDocDescription").val();

    if (!description || description === "") {
      Swal.fire("Error!", "Please select a document type!", "error");
      return;
    }

    var index = new Date().getTime(); // Unique ID for array grouping

    var fileInput = $(
      `<input type="file" class="form-control" name="customerDocuments[${index}][file]" accept="application/pdf, image/*">`,
    );
    var removeBtn = $(
      '<button type="button" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>',
    );

    removeBtn.on("click", function () {
      $(this).closest("tr").remove();
    });

    var row = $("<tr>");
    row.append(
      $("<td>").html(
        `${description} <input type="hidden" name="customerDocuments[${index}][name]" value="${description}">`,
      ),
    );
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
    var bankName = $("#bank_name option:selected").text().split(' (')[0];
    if (!bankName) bankName = $("#bank_name").val();

    var accountName = $("#account_name").val();
    var accountNumber = $("#account_number").val();

    var branchName = $("#branch option:selected").text().split(' (')[0];
    var branchCode = $("#branch").val();
    var bankCode = $("#bank_code").val();

    if (!bankName || !accountName || !accountNumber) {
      Swal.fire("Error", "Please fill all bank details", "error");
      return;
    }

    var index = new Date().getTime(); // Unique ID

    var row = $("<tr>");
    row.append($('<td class="ps-3 fw-bold small text-dark">').text(bankName));
    row.append($('<td class="small">').text(accountName));
    row.append($('<td class="small text-muted">').text(accountNumber));
    row.append($('<td class="small">').text(bankCode || ""));
    row.append($('<td class="small">').text(branchName || ""));

    var hiddenInputs = `
        <input type="hidden" name="customerBankAccounts[${index}][bank_name]" value="${bankName}">
        <input type="hidden" name="customerBankAccounts[${index}][bank_code]" value="${bankCode || ""}">
        <input type="hidden" name="customerBankAccounts[${index}][account_name]" value="${accountName}">
        <input type="hidden" name="customerBankAccounts[${index}][account_no]" value="${accountNumber}">
        <input type="hidden" name="customerBankAccounts[${index}][branch]" value="${branchName || ""}">
        <input type="hidden" name="customerBankAccounts[${index}][branch_code]" value="${branchCode || ""}">
    `;

    var actionsCell = $('<td class="text-end pe-0">').append(hiddenInputs).append(
      $('<button type="button" class="btn btn-icon btn-sm btn-light-danger rounded-circle">')
        .html('<i class="bi bi-trash"></i>')
        .on("click", function () { $(this).closest("tr").remove(); })
    );
    row.append(actionsCell);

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
window.compressImage = function (file, quality = 0.7, maxWidth = 1600) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.readAsDataURL(file);
    reader.onload = function (event) {
      const img = new Image();
      img.src = event.target.result;
      img.onload = function () {
        const canvas = document.createElement("canvas");
        let width = img.width;
        let height = img.height;

        // Resize logic
        if (width > maxWidth) {
          height = Math.round((height * maxWidth) / width);
          width = maxWidth;
        }

        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext("2d");
        ctx.drawImage(img, 0, 0, width, height);

        canvas.toBlob(
          function (blob) {
            if (!blob) {
              reject(new Error("Canvas is empty"));
              return;
            }
            // Create new File object
            const compressedFile = new File([blob], file.name, {
              type: "image/jpeg",
              lastModified: Date.now(),
            });
            resolve(compressedFile);
          },
          "image/jpeg",
          quality,
        );
      };
      img.onerror = function (error) {
        reject(error);
      };
    };
    reader.onerror = function (error) {
      reject(error);
    };
  });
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
        const val = input.val();
        const isFilled = Array.isArray(val)
          ? val.length > 0
          : val && val.trim() !== "";
        if (isFilled) {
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

  $("#postal_province").on("change", function () {
    $("#postal_city").val(null).trigger("change");
  });
});

// --- Data Loading & Edit Mode Logic ---
$(document).ready(function () {
  // Global references to settings for internal functions (Consolidated)
  let globalAppSettings = {};
  let globalNextCustomerId = "001";
  let globalBranchCode = "00";
  let globalCenterCusCount = "001";
  let globalSeparator = "";
  let globalAutoStart = 0;
  let globalNextAutoNo = 0;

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
        globalSeparator =
          response.separator && response.separator !== "none"
            ? response.separator
            : "";
        globalAutoStart = response.auto_start || 0;
        globalNextAutoNo = response.next_auto_no || 0;

        const rootSelect = $("#route");
        if (response.routes && response.routes.length > 0) {
          const label = window.routes?.routeLabel || "Route";
          rootSelect.empty();
          rootSelect.append(new Option(`Select ${label}`, "", true, true));
          rootSelect.find("option:first").prop("disabled", true);
          response.routes.forEach((route) => {
            rootSelect.append(
              new Option(`${route.route_name} - ${route.root_code}`, route.id),
            );
          });
        }

        handleCustomerNumber(response);

        // After loading form data, fetch the preview number from server
        if (!customerId) {
          fetchPreviewNumber();
        }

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
    console.log('hi from customer number function', data);
    if (data) {
      globalAppSettings = data.settings || {};
      globalNextCustomerId = data.next_customer_id || "001";
      globalBranchCode = data.branch_code || "00";
      if (data.separator !== undefined) {
        globalSeparator = data.separator !== "none" ? data.separator : "";
      }
      if (data.auto_start !== undefined) {
        globalAutoStart = data.auto_start || 0;
      }
      if (data.next_auto_no !== undefined) {
        globalNextAutoNo = data.next_auto_no || 0;
      }
    }

    const cusType = globalAppSettings["customer_no_format_type"] || "auto";
    const input = $("#customer_code");

    // Skip if editing an existing customer with a valid code
    if (
      $("#customer_id").val() &&
      input.val() &&
      input.val() !== "Loading..." &&
      input.val() !== "Generating..."
    ) {
      return;
    }

    const hiddenLabel = $("#formatted_num_use");

    if (cusType === "Customize") {
      console.log("Enabling Customize mode for customer number.");
      input.prop("readonly", false).attr("placeholder", "Enter Number");
      if (input.val() === "Loading..." || input.val() === "Generating...") {
        input.val("");
      }
      input.off("keyup.customGen").on("keyup.customGen", function () {
        hiddenLabel.text($(this).val());
        const headerBadge = $("#header_customer_code");
        if ($(this).val()) {
          headerBadge.text($(this).val()).show();
        } else {
          headerBadge.hide();
        }
      });
    }
    // For Format/auto types, we now use fetchPreviewNumber() to get the number from the server
  }

  // Fetch the customer number from the server-side previewCustomerNumber endpoint
  function fetchPreviewNumber() {
    const cusType = globalAppSettings["customer_no_format_type"] || "auto";
    if (cusType === "Customize") return;

    // Skip if editing an existing customer
    if ($("#customer_id").val()) return;

    const input = $("#customer_code");
    const cusFmt = globalAppSettings["customer_no_format"] || "";
    const routeSelect = $("#route");

    // Extract route code from selected option
    let routeCode = "000";
    if (routeSelect.val()) {
      const text = routeSelect.find("option:selected").text();
      const parenMatch = text.match(/\(([^)]+)\)/);
      const dashParts = text.split(" - ");
      if (parenMatch) {
        routeCode = parenMatch[1].trim();
      } else if (dashParts.length > 1) {
        routeCode = dashParts[dashParts.length - 1].trim();
      }
    }

    // Check if Root_No is required but no route is selected
    if (cusFmt.includes("Root_No") && !routeSelect.val()) {
      const label = window.routes?.routeLabel || "Route";
      input.val("").attr("placeholder", `Select ${label} to generate Code`);
      input.prop("readonly", true);
      return;
    }

    const nicInput = $("#new_nic");
    const customerNic =
      nicInput.length && nicInput.val() ? nicInput.val() : "000000000000";

    input.val("Generating...").prop("readonly", true);

    $.ajax({
      url: "/customers/preview-number",
      type: "POST",
      data: {
        _token:
          $('meta[name="csrf-token"]').attr("content") ||
          $("input[name=_token]").val(),
        branch_code: globalBranchCode,
        route_code: routeCode,
        customer_nic: customerNic,
      },
      success: function (res) {
        if (res.formatted_number) {
          input.val(res.formatted_number).prop("readonly", true);
          $("#formatted_num_use").text(res.formatted_number);
          $("#formatted_num").hide();
          $("#header_customer_code").text(res.formatted_number).show();
          console.log("Customer number from server:", res.formatted_number);
        }
      },
      error: function (err) {
        console.error("Failed to fetch preview number:", err);
        input.val("").attr("placeholder", "Failed to generate");
      },
    });
  }

  // Listener for NIC Change to update Code (if Customer_NIC token is used)
  $(document).on("change input", "#new_nic", function () {
    if (!$("#customer_id").val()) {
      const cusFmt = globalAppSettings["customer_no_format"] || "";
      if (cusFmt.includes("Customer_NIC")) {
        fetchPreviewNumber();
      }
    }
  });

  // Listener for Route Change to update Code
  $(document).on("change", "#route", function () {
    // Only update if not editing an existing customer
    if (!$("#customer_id").val()) {
      fetchPreviewNumber();
    }
  });

  function populateCustomerData(customer) {
    $(".page-title").text("Edit Customer Details");
    $(".breadcrumb-item.active").text("Edit Customer");
    $("#customer_id").val(customer.id);

    // Populate Customer Number (Code)
    if (customer.customer_code) {
      $("#customer_code").val(customer.customer_code).prop("readonly", true);
      $("#header_customer_code").text(customer.customer_code).show();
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
      // Create a DOM Option and select it
      var newOption = new Option(
        customer.postal_city,
        customer.postal_city,
        true,
        true,
      );
      $("#postal_city").append(newOption).trigger("change");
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
                id: item.branch_code,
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

$(document).ready(function () {
  $("#toggleRequiredOnly").on("change", function () {
    const showOnlyRequired = $(this).is(":checked");
    const $form = $("#customer-form");

    if (showOnlyRequired) {
      // Target elements that are typically form field containers
      // We look for divs inside rows that represent column layouts
      $form.find(".row > div").each(function () {
        const $container = $(this);

        // Skip non-field containers or those that are clearly not form groups
        if ($container.closest(".section-header").length || $container.hasClass("section-header")) return;

        // A container is considered "required" if it or any of its children:
        // 1. Contains a red asterisk (*)
        // 2. Has an input/select/textarea with the 'required' attribute
        // 3. Is a vital action row (like the one containing the add button for bank/occupation)
        const hasRequiredMarker = $container.find("span.text-danger").filter(function () {
          return $(this).text().trim() === "*";
        }).length > 0;

        const hasRequiredInput = $container.find("input[required], select[required], textarea[required]").length > 0;

        // Always show headers, buttons, and profile photo container (for UX)
        const isVital = $container.find("button").length > 0 ||
          $container.find(".profile-hero-container").length > 0 ||
          $container.find(".section-header").length > 0;

        if (!hasRequiredMarker && !hasRequiredInput && !isVital) {
          $container.fadeOut(200);
        }
      });

      // Also check entire section cards - if a card has no visible fields, hide it?
      // Optional, but might look cleaner.
    } else {
      $form.find(".row > div").fadeIn(200);
    }
  });
});
