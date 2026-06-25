import Swal from "sweetalert2";
window.Swal = Swal;

import Toastify from "toastify-js";

// Make Toastify available globally if needed, though we primarily use window.Toast
window.Toastify = Toastify;

// Sonner-like Mock Implementation
window.Toast = {
  fire: function (options) {
    let icon = "";
    let backgroundColor = "#fff";
    let textColor = "#1f2937"; // Gray-800
    let borderColor = "transparent";

    // Map icons to SVGs and Colors
    if (options.icon === "success") {
      icon = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="toast-icon success"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>`;
      // Optional: Colored border or accent
      borderColor = "#10b981";
    } else if (options.icon === "error") {
      icon = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="toast-icon error"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>`;
      borderColor = "#ef4444";
    } else if (options.icon === "warning") {
      icon = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="toast-icon warning"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>`;
      borderColor = "#f59e0b";
    } else {
      // Info or default
      icon = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="toast-icon info"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>`;
      borderColor = "#3b82f6";
    }

    Toastify({
      text: `
        <div class="sonner-toast-content">
            <div class="sonner-icon-wrapper ${options.icon || "info"}">
                ${icon}
            </div>
            <div class="sonner-text-wrapper">
                <span class="sonner-title">${options.title || ""}</span>
            </div>
        </div>
      `,
      duration: options.timer || 3000,
      close: false, // Sonner usually doesn't have a close button, auto-dismiss
      gravity: "bottom", // `top` or `bottom`
      position: "right", // `left`, `center` or `right`
      stopOnFocus: true, // Prevents dismissing of toast on hover
      escapeMarkup: false, // Allow HTML in text
      className: "sonner-toast",
      style: {
        background: "white", // Override in CSS primarily, but set safe default
        boxShadow: "0 4px 12px rgba(0, 0, 0, 0.1)",
      },
      onClick: function () {}, // Callback after click
    }).showToast();
  },
};

/**
 * Common Confirm Dialog (Untitled UI Style)
 *
 * @param {object} options
 * @param {string} options.title
 * @param {string} options.text
 * @param {string} options.icon - 'warning', 'error', 'success', 'info'
 * @param {string} options.confirmButtonText
 * @param {string} options.cancelButtonText
 * @param {function} options.onConfirm
 */
window.showConfirmDialog = function ({
  title = "Are you sure?",
  text = "This action cannot be undone.",
  icon = "warning",
  confirmButtonText = "Confirm",
  cancelButtonText = "Cancel",
  onConfirm = () => {},
}) {
  // Determine button style
  let btnClass = "btn btn-primary shadow-sm"; // Always use Primary for standard confirmations

  return Swal.fire({
    title: title,
    text: text,
    icon: icon,
    showCancelButton: true,
    confirmButtonText: confirmButtonText,
    cancelButtonText: cancelButtonText,
    customClass: {
      popup: "untitled-ui-modal",
      title: "untitled-ui-title",
      htmlContainer: "untitled-ui-text",
      confirmButton: btnClass,
      cancelButton: "btn btn-outline-danger shadow-sm", // Red outline for cancel
      actions: "untitled-ui-actions",
      icon: "untitled-ui-icon",
    },
    buttonsStyling: false,
    reverseButtons: true, // Cancel on left, Confirm on right
  }).then((result) => {
    if (result.isConfirmed) {
      onConfirm();
    }
  });
};
/**
 * Common Alert Dialog (Untitled UI Style)
 *
 * @param {object} options
 * @param {string} options.title
 * @param {string} options.text
 * @param {string} options.icon - 'success', 'error', 'warning', 'info'
 * @param {string} options.confirmButtonText
 */
window.showAlert = function ({
  title = "Notification",
  text = "",
  icon = "info",
  confirmButtonText = "OK",
}) {
  return Swal.fire({
    title: title,
    text: text,
    icon: icon,
    confirmButtonText: confirmButtonText,
    customClass: {
      popup: "untitled-ui-modal",
      title: "untitled-ui-title",
      htmlContainer: "untitled-ui-text",
      confirmButton: "btn btn-primary shadow-sm",
      actions: "untitled-ui-actions",
      icon: "untitled-ui-icon",
    },
    buttonsStyling: false,
  });
};

/**
 * Common AJAX Form Submission
 *
 * @param {string} formSelector - CSS selector for the form
 * @param {function} successCallback - Callback function on success (optional)
 * @param {function} errorCallback - Callback function on error (optional)
 */
window.handleAjaxFormSubmission = function (
  formSelector,
  successCallback = null,
  errorCallback = null,
) {
  // Use event delegation for dynamic forms
  $(document).on("submit", formSelector, function (e) {
    e.preventDefault();

    let form = $(this);
    let formData = new FormData(this);
    let submitBtn = $('button[form="' + form.attr("id") + '"]');

    // Fallback if button is inside the form
    if (submitBtn.length === 0) {
      submitBtn = form.find('button[type="submit"]');
    }

    // Check if confirmation is required (Default: Yes for POST/PUT/DELETE/PATCH, unless data-no-confirm present)
    let method = form.attr("method").toUpperCase();
    let isMutation = ["POST", "PUT", "PATCH", "DELETE"].includes(method);
    let noConfirm =
      form.data("no-confirm") !== undefined ||
      submitBtn.data("no-confirm") !== undefined;

    if (isMutation && !noConfirm) {
      window.showConfirmDialog({
        title:
          submitBtn.data("confirm-title") ||
          form.data("confirm-title") ||
          "Are you sure?",
        text:
          submitBtn.data("confirm-text") ||
          form.data("confirm-text") ||
          "Do you want to proceed with this action?",
        icon:
          submitBtn.data("confirm-icon") ||
          form.data("confirm-icon") ||
          "warning",
        confirmButtonText:
          submitBtn.data("confirm-btn-text") ||
          form.data("confirm-btn-text") ||
          "Yes, proceed",
        onConfirm: function () {
          // Check for second confirmation (Replacement Warning)
          let oldOfficer = form.data('old-officer-name') || submitBtn.data('old-officer-name');
          let newOfficer = form.find('select[name="officer_id"] option:selected').text();

          if (oldOfficer && oldOfficer !== '-' && oldOfficer !== 'Unassigned') {
            window.showConfirmDialog({
              title: "Warning!",
              text: `Warning! ${oldOfficer} is already assigned. Are you sure you want to replace them with ${newOfficer}?`,
              icon: "warning",
              confirmButtonText: "Yes, proceed",
              onConfirm: function() {
                processSubmission();
              }
            });
          } else {
            processSubmission();
          }
        },
      });
    } else {
      processSubmission();
    }

    function processSubmission() {
      // Clear previous error messages
      $(".error-msg").remove();
      $(".is-invalid").removeClass("is-invalid");

      // Capture original text
      let originalBtnText = submitBtn.html();

      // Disable button to prevent double submission
      submitBtn
        .prop("disabled", true)
        .html(
          '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...',
        );

      $.ajax({
        url: form.attr("action"),
        method: form.attr("method"),
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
          submitBtn.prop("disabled", false).html(originalBtnText);

          if (response.status === "success" || response.success) {
            // ... (Handle Approval Required logic)
            // Handle Approval Required specifically
            if (response.requiresApproval) {
              window.Swal.fire({
                icon: "info",
                title: "Approval Required",
                text: response.message || "Your request is pending approval.",
                confirmButtonText: "OK",
                customClass: {
                  confirmButton: "btn btn-primary shadow-sm",
                },
              }).then(() => {
                if (response.redirect_url) {
                  window.location.href = response.redirect_url;
                } else {
                  window.location.reload();
                }
              });
              return;
            }

            window.Toast.fire({
              icon: "success",
              title: response.message || "Operation successful.",
            });

            // Reset Form and Page
            let noReset =
              form.data("no-reset") === true ||
              form.data("no-reset") === "true";
            if (!noReset) {
              form[0].reset();
              form.find(".select2").val(null).trigger("change"); // Clear Select2 dropdowns only within the form
            }
            $(".is-invalid").removeClass("is-invalid");
            $(".invalid-feedback").hide();

            if (successCallback) {
              successCallback(response);
              // Only redirect/reload if explicitly requested when there's a callback
              if (response.redirect_url) {
                setTimeout(
                  () => (window.location.href = response.redirect_url),
                  1500,
                );
              }
            } else {
              setTimeout(() => {
                if (response.redirect_url) {
                  window.location.href = response.redirect_url;
                } else if (
                  form.data("ajax") !== true &&
                  form.data("ajax") !== "true"
                ) {
                  window.location.reload();
                }
              }, 1500); // Slightly longer delay to ensure user sees toast
            }
          } else {
            // --- Error Handling Polish ---
            if (response.alert) {
              window.showAlert({
                icon: "error",
                title: response.title || "Request Failed",
                text: response.message || "Something went wrong.",
              });
            } else {
              window.Toast.fire({
                icon: "error",
                title: response.message || "Something went wrong.",
              });
            }
          }
        },
        error: function (xhr) {
          submitBtn.prop("disabled", false).html(originalBtnText);

          if (xhr.status === 422) {
            let errors = xhr.responseJSON.errors;

            // Display validation errors
            $.each(errors, function (key, value) {
              // Handle dot notation for arrays (e.g., charges.0.amount -> charges[0][amount])
              let inputName = key;
              if (key.includes(".")) {
                let parts = key.split(".");
                inputName = parts.shift();
                $.each(parts, function (index, part) {
                  inputName += "[" + part + "]";
                });
              }

              let inputField = form.find('[name="' + inputName + '"]');
              if (inputField.length > 0) {
                // Add valid/invalid class
                inputField.addClass("is-invalid");

                // Determine the visual target to place the error after
                let targetElement = inputField;

                // Handle Select2
                if (inputField.hasClass("select2-hidden-accessible")) {
                  // Select2 container is usually immediately after the hidden select
                  let s2container = inputField.next(".select2-container");
                  if (s2container.length > 0) {
                    targetElement = s2container;
                    // Also maintain invalid state on container if needed (usually handled by CSS on + sibling)
                  }
                }

                // Handle Input Group
                if (
                  targetElement.parent().hasClass("input-group") ||
                  targetElement.parent().hasClass("position-relative")
                ) {
                  targetElement = targetElement.parent();
                }

                // Find or Create Feedback Element
                let feedback = targetElement.next(".invalid-feedback");

                // If not found as immediate sibling, check if it's already in parent but misplaced?
                // Actually, for "bottom of input" strictly, we should ensure it is next.
                // But let's check parent just in case we are duplicating.
                if (feedback.length === 0) {
                  // Fallback: Check parent for existing feedback to reuse
                  let parentFeedback = targetElement
                    .parent()
                    .children(".invalid-feedback");
                  if (parentFeedback.length > 0) {
                    feedback = parentFeedback; // Use existing
                  } else {
                    // Create new
                    feedback = $('<div class="invalid-feedback"></div>');
                    targetElement.after(feedback);
                  }
                }

                feedback.html(value[0]).css("display", "block");
              }
            });

            window.Toast.fire({
              icon: "warning",
              title: "Please check the form for errors.",
            });
          } else {
            // Handle 500 and other errors
            let msg = "An unexpected error occurred.";
            if (xhr.responseJSON && xhr.responseJSON.message) {
              msg = xhr.responseJSON.message;
            } else if (xhr.statusText) {
              msg = xhr.statusText;
            }

            window.Toast.fire({
              icon: "error",
              title: `Error ${xhr.status}: ${msg}`,
            });
          }

          if (errorCallback) {
            errorCallback(xhr);
          }
        },
      });
    }
  });
};

/**
 * Get KYC URL for a customer.
 */
window.getKycUrl = function (customerId) {
  if (!window.config || !window.config.accountCenterUrl) {
    console.error("Account Center URL not configured.");
    return "#";
  }
  let baseUrl = window.config.accountCenterUrl.replace(/\/$/, "");
  const token = window.config.authToken || "";
  const refresh = window.config.refreshToken || "";

  return `${baseUrl}/kyc?customerId=${customerId}&token=${token}&refresh=${refresh}`;
};

/**
 * Open KYC Page for a customer in a new tab.
 */
window.openKycPage = function (customerId) {
  const url = window.getKycUrl(customerId);
  if (url !== "#") {
    window.open(url, "_blank");
  } else {
    window.showAlert({
      title: "Configuration Error",
      text: "Account Center URL is not configured in the system.",
      icon: "error",
    });
  }
};
