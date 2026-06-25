import Swal from "sweetalert2";
window.Swal = Swal;

export const Toast = Swal.mixin({
  toast: true,
  position: "bottom-start",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  customClass: {
    popup: "colored-toast",
  },
  didOpen: (toast) => {
    toast.onmouseenter = Swal.stopTimer;
    toast.onmouseleave = Swal.resumeTimer;
    // Add border accent class based on icon
    const icon = Swal.getPopup().querySelector(".swal2-icon");
    if (icon) {
      if (icon.classList.contains("swal2-success")) {
        toast.classList.add("toast-border-success");
      } else if (icon.classList.contains("swal2-error")) {
        toast.classList.add("toast-border-error");
      } else if (icon.classList.contains("swal2-warning")) {
        toast.classList.add("toast-border-warning");
      } else if (icon.classList.contains("swal2-info")) {
        toast.classList.add("toast-border-info");
      }
    }
  },
});

/**
 * Common AJAX Form Submission
 *
 * @param {string} formSelector - CSS selector for the form
 * @param {function} successCallback - Callback function on success (optional)
 * @param {function} errorCallback - Callback function on error (optional)
 */
export function handleAjaxFormSubmission(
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

    let originalBtnText = submitBtn.html(); // Use html to keep icons if any

    // Clear previous error messages
    $(".error-msg").remove();
    $(".is-invalid").removeClass("is-invalid");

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
          Toast.fire({
            icon: "success",
            title: response.message || "Operation successful.",
          });

          if (successCallback) {
            successCallback(response);
          } else if (response.redirect_url) {
            setTimeout(() => {
              window.location.href = response.redirect_url;
            }, 1000);
          } else {
            // Optional: reload after a short delay
            setTimeout(() => location.reload(), 1000);
          }
        } else {
          Toast.fire({
            icon: "error",
            title: response.message || "Something went wrong.",
          });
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
              inputField.addClass("is-invalid");

              var parent = inputField.parent();
              // Handle Select2 hidden input
              if (inputField.hasClass("select2-hidden-accessible")) {
                parent = inputField.parent();
              }

              // Handle input group
              if (parent.hasClass("input-group")) {
                parent = parent.parent();
              }

              let feedback = parent.find(".invalid-feedback");
              if (feedback.length === 0) {
                feedback = $('<div class="invalid-feedback"></div>');
                parent.append(feedback);
              }

              feedback.html(value[0]).css("display", "block");

              // Also add error-msg helper if strict bootstrap isn't working
              if (inputField.parent(".input-group").length > 0) {
                // Skip duplicating if invalid-feedback works, but keeping for safety as per original common.js logic
              }
            }
          });

          Toast.fire({
            icon: "warning",
            title: "Please check the form for errors.",
          });
        }

        if (errorCallback) {
          errorCallback(xhr);
        }
      },
    });
  });
}
