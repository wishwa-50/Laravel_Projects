import { handleAjaxFormSubmission, Toast } from "./common";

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
    .not("#postal_province, #postal_city")
    .select2({
      placeholder: "Select",
      allowClear: true,
      width: "100%",
    });

  //enter key press event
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

        // Name with Initials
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
  });

  // Auto-generate DOB from NIC (Server-Side)
  $("#new_nic").on("input blur", function () {
    var nic = $(this).val().trim();

    if (nic.length >= 9) {
      // minimal check
      fetch(`/decode-nic?nic=${nic}`)
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            const dobInput = document.getElementById("dob");
            if (dobInput._flatpickr) {
              dobInput._flatpickr.setDate(data.data.birth_date);
            } else {
              $(dobInput).val(data.data.birth_date);
            }
            // Optionally handle Gender if the field exists
            // $("#gender").val(data.data.gender).trigger('change');
          } else {
            // Handle invalid NIC gracefully
            console.warn(data.message);
          }
        })
        .catch((error) => console.error("Error decoding NIC:", error));
    } else {
      const dobInput = document.getElementById("dob");
      if (dobInput && dobInput._flatpickr) {
        dobInput._flatpickr.clear();
      } else {
        $(dobInput).val("");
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
      // Success Callback: Chain other saves
      save_doc(response.id || 0, function () {
        save_bank(response.id || 0, function () {
          Toast.fire({
            icon: "success",
            title: "Successfully saved!",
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
  const errorMessage = document.getElementById("error-message");

  if (checkValue && checkValue.length !== 10 && checkValue.length !== 0) {
    // Basic check, element might not exist or ID changed logic
    if (errorMessage) {
      errorMessage.classList.add("error-visible");
      err++;
    }
  } else {
    if (errorMessage) errorMessage.classList.remove("error-visible");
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
    confirmButtonColor: "#3085d6",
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
      callback(); // Final callback to show success message
    },
    error: function () {
      console.error("Error saving bank details.");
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

  $('#documenttable input[type="file"]').each(function (index, element) {
    var file = element.files[0];
    var documentName = $(element).closest("tr").find("td:first").text().trim();

    if (file) {
      formData.append("documents[]", file);
      formData.append("documentNames[]", documentName);
    }
  });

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
      callback(); // Proceed to the next step (Bank Saving)
    },
    error: function () {
      console.error("Error saving documents.");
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
  $("#type").on("change", function () {
    var val = $(this).val();
    if (val === "Own Business") {
      $(".business-only").slideDown();
      // Set to Date to Present
      var toDate = document.getElementById("to_date");
      if (toDate && toDate._flatpickr) {
        toDate._flatpickr.clear();
        // Maybe destroy to allow text? Or just set input value and make readonly?
        // Flatpickr might override.
      }
      $(toDate).val("Present").prop("readonly", true).addClass("bg-light");
    } else {
      $(".business-only").slideUp();
      var toDate = document.getElementById("to_date");
      $(toDate).val("").prop("readonly", false).removeClass("bg-light");
    }
  });

  // Trigger on load for edit mode
  $("#type").trigger("change");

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

window.addDocumentToList = function () {
  var type = $("#document_type_select").val();
  var fileInput = document.getElementById("dynamic_doc_file");
  var file = fileInput.files[0];

  if (!type) {
    Swal.fire("Error", "Please select a document type", "error");
    return;
  }
  if (!file) {
    Swal.fire("Error", "Please select a file to upload", "error");
    return;
  }

  var tbody = $("#documenttable tbody");

  // Create thumbnail html if it's an image
  var thumbHtml = "";
  if (file.type.match("image.*")) {
    // Use the preview src
    var src = $("#dynamic_doc_preview").attr("src");
    thumbHtml = `<br><img src="${src}" class="img-thumbnail mt-1" style="height: 50px;">`;
  }

  var row = `<tr>
        <td>${type}<input type="hidden" name="documentNames[]" value="${type}"></td>
        <td>${file.name} ${thumbHtml}</td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="$(this).closest('tr').remove()"><i class="bi bi-trash"></i></button></td>
    </tr>`;

  // We MUST put a file input INSIDE the table row for save_doc to find it.

  var hiddenFileInput = $(fileInput).clone();
  hiddenFileInput.attr("name", "documents[]");
  hiddenFileInput.addClass("d-none");
  hiddenFileInput.removeAttr("id");

  var rowObj = $(row);
  // Append the file input to the second column (File Name) or anywhere in the row
  rowObj.find("td:eq(1)").append(hiddenFileInput);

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

    var row = $("<tr>");
    row.append($("<td>").text(bankName));
    row.append($("<td>").text(accountName));
    row.append($("<td>").text(accountNumber));
    row.append($("<td>").text(branchCode));
    row.append($("<td>").text(bankCode));
    row.append($("<td>").append(removeBtn));

    $("#bank_table tbody").append(row);

    // Clear inputs
    $("#bank_name").val(null).trigger("change");
    $("#account_name").val("");
    $("#account_number").val("");
    $("#branch").val(null).trigger("change");
    $("#bank_code").val("");
  });

  // Load Document Types if needed
  loadDocumentTypes();
});

function loadDocumentTypes() {
  $.ajax({
    type: "GET",
    url: "/get-document-types",
    success: function (data) {
      var options = '<option value="">Select Document Type</option>';
      $.each(data, function (index, value) {
        options +=
          '<option value="' +
          value.description +
          '">' +
          value.description +
          "</option>";
      });
      $("#otherDocDescription").html(options);
    },
    error: function () {
      // console.log('Error loading document types');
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

window.validateSubmitCustomer = function (e) {
  if (e) e.preventDefault();

  Swal.fire({
    title: "Are you sure?",
    text: "Do you want to save this customer details?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: window.CommonColors
      ? window.CommonColors.primary
      : "#144BB8",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes, Save Details",
  }).then((result) => {
    if (result.isConfirmed) {
      $("#customer-form").submit();
    }
  });
};
