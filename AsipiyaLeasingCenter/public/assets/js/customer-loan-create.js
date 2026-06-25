/**
 * Customer Loan Create Page Scripts
 */

$(document).ready(function () {
  // -------------------------------------------------------------------------
  // DATE PICKER (Flatpickr) - Init First
  // -------------------------------------------------------------------------
  if (typeof flatpickr !== "undefined") {
    $("#first_collection_date").flatpickr({
      dateFormat: "Y-m-d",
      minDate: "today",
      allowInput: true,
    });
  }

  // Initialize Select2 globally for this page (excluding marked elements)
  $(".select2:not([data-no-select2='true'])").select2({
    width: "100%",
    allowClear: true,
    placeholder: "Select an option",
  });

  /**
   * Clears all fields related to the selected product and its calculations
   */
  function clearProductRelatedData() {
    // Clear Product Details Card
    $("#prod-code").text("-");
    $("#prod-method").text("-");

    // Clear Inputs (Tier-specific values)
    $(
      "#input_loan_amount, #input_interest_rate, #input_loan_period, #input_collection_period",
    ).val("");

    // Clear Summary Display
    const summaryIds = [
      "#c_loan_interest",
      "#c_sub_total",
      "#c_net_total",
      "#c_installment_amount",
      "#c_disbursement_charges_val",
      "#c_disbursement_net",
      "#c_installment_charges",
      "#c_saving_total",
      "#oc_disbursement_total",
      "#oc_first_inst_total",
      "#oc_installment_total",
    ];
    summaryIds.forEach((id) => $(id).text("0.00 LKR"));

    // Clear Schedule
    $("#schedule_tbody").empty();
    $("#section-schedule .table-responsive").slideUp();
  }

  // Basic Select2 without search (for small utility dropdowns)
  $(".select2-basic").select2({
    width: "100%",
    minimumResultsForSearch: Infinity,
  });

  // ... (Rest of the code)

  // -------------------------------------------------------------------------
  // SCHEDULE GENERATION
  // -------------------------------------------------------------------------
  // Initially hide the table
  $("#section-schedule .table-responsive").hide();

  // -------------------------------------------------------------------------
  // CUSTOMER SEARCH (AJAX)
  // -------------------------------------------------------------------------
  // -------------------------------------------------------------------------
  // CUSTOMER SELECTION (Standard Select2)
  // -------------------------------------------------------------------------
  // Note: The select is now pre-populated by Blade, so we just listen for change
  $("#customer_id").on("select2:select change", function (e) {
    var $selected = $(this).find("option:selected");

    if (!$selected.val()) {
      // Clear if nothing selected (or 'Select Customer' placeholder)
      updateCustomerDetailsCard({}, 0);
      populateBankAccounts([]);
      return;
    }

    var customer = {
      full_name: $selected.data("name"),
      new_nic: $selected.data("nic"),
      contact_no: $selected.data("contact"),
    };

    var loansCount = $selected.data("loans");
    var savingsData = $selected.data("savings");

    // Handle potential string vs object (jquery .data() tries to parse json automatically if it looks like json, but let's be safe)
    var savingAccounts = savingsData;
    if (typeof savingAccounts === "string") {
      try {
        savingAccounts = JSON.parse(savingAccounts);
      } catch (err) {
        savingAccounts = [];
      }
    }

    updateCustomerDetailsCard(customer, loansCount);
    populateBankAccounts(savingAccounts);
  });

  // -------------------------------------------------------------------------
  // UI UPDATES
  // -------------------------------------------------------------------------
  function updateCustomerDetailsCard(customer, loanCount) {
    $("#cust-name").text(customer.full_name);
    $("#cust-nic").text(customer.new_nic || customer.old_nic || "-");
    $("#cust-contact").text(customer.contact_no || "-");
    $("#cust-loans").text(loanCount || "0");

    // Simple Eligibility Check (Visual)
    // You might want to implement real logic here based on loan count or arrears
    var isEligible = true;
    if (isEligible) {
      console.log("Eligible logic pending");
    }
  }

  function populateBankAccounts(accounts) {
    var $bankSelect = $('select[name="bank_account_id"]');
    $bankSelect.empty().append('<option value="">Select Account</option>');

    if (accounts && accounts.length > 0) {
        $.each(accounts, function (index, account) {
            $bankSelect.append(
                new Option(
                    // FIX: Use bank_name and account_no as defined in your Blade @php
                    account.bank_name + " - " + account.account_no, 
                    account.id, // Use the 'id' key you created
                    false,
                    false
                )
            );
        });
    }
    $bankSelect.trigger("change");
}

  // -------------------------------------------------------------------------
  // LOAN TYPE TOGGLE
  // -------------------------------------------------------------------------
  function toggleLoanTypeFields() {
    const loanType = $('input[name="loan_type"]:checked').val();
    if (loanType === "individual") {
      $("#row-route, #row-center, #row-group").hide();
    } else {
      $("#row-route, #row-center, #row-group").show();
    }
  }

  toggleLoanTypeFields();
  $('input[name="loan_type"]').change(toggleLoanTypeFields);

  // -------------------------------------------------------------------------
  // PRODUCT & ITEM DYNAMIC LOADING
  // -------------------------------------------------------------------------
  $('select[name="product_id"]').on("select2:select change", function () {
    var productId = $(this).val();
    var $itemSelect = $('select[name="product_item_id"]');

    // Clear existing items
    $itemSelect.empty().append('<option value="">Select Item</option>');

    if (!productId || !window.productsData) {
      clearProductRelatedData();
      $itemSelect.trigger("change");
      return;
    }

    // Find the selected product in the global data
    // Ensure accurate type comparison (string from val vs number in id)
    var product = window.productsData.find((p) => p.id == productId);

    if (product) {
      // Logic for collection date strategy
      if (product.collection_date_type === "according_to_route") {
        const customerId = $("#customer_id").val();
        const routeId = $("#route_id").val();

        if (!customerId || !routeId) {
          window.showAlert({
            icon: "info",
            title: "Action Required",
            text: "Please select a Customer and Route first to proceed with this product.",
          });
          $(this).val("").trigger("change");
          clearProductRelatedData();
          return;
        }
      }
      // Update Product Details Card
      $("#prod-code").text(product.product_code || "-");
      // Update Product Details Card
      const interestMethod = (product.interest_method || "-")
        .replace(/_/g, " ")
        .replace(/\b\w/g, (c) => c.toUpperCase());
      $("#prod-code").text(product.product_code || "-");
      $("#prod-method").text(interestMethod);

      if (product.product_has_items && product.product_has_items.length > 0) {
        $.each(product.product_has_items, function (index, item) {
          $itemSelect.append(
            new Option(
              item.product_item_name, // Text
              item.id, // Value
              false,
              false,
            ),
          );
        });
      }
    } else {
      $("#prod-code").text("-");
      $("#prod-method").text("-");
    }

    // Reset input fields when product changes
    $('input[name="loan_amount"]')
      .val("")
      .removeAttr("min")
      .removeAttr("max")
      .prop("readonly", false)
      .removeClass("bg-light");
    $('input[name="interest_rate"]')
      .val("")
      .removeAttr("min")
      .removeAttr("max")
      .prop("readonly", false)
      .removeClass("bg-light");
    $('input[name="loan_period"]')
      .val("")
      .removeAttr("min")
      .removeAttr("max")
      .prop("readonly", false)
      .removeClass("bg-light");
    $('input[name="collection_period"]')
      .val("")
      .removeAttr("min")
      .removeAttr("max")
      .prop("readonly", false)
      .removeClass("bg-light");
    // Also clear calculated outputs
    $("#c_loan_interest").text("0.00 LKR");
    $("#c_total_payable").text("0.00 LKR");
    $("#c_installment_amount").text("0.00 LKR");
    $("#c_loan_capital").text("0.00 LKR");
    $("#c_disbursement_charges_val").text("0.00");
    $("#c_disbursement_net").text("0.00");
    $("#schedule_tbody").empty();

    // Clear Charges Table
    $("#other_charges_tbody").empty();
    $("#other_charges_tbody").append(
      '<tr class="bg-light bg-opacity-25" style="height: 40px;"><td colspan="3" class="text-center small text-muted">No additional charges configured</td></tr>',
    );

    // Clear Footer Totals
    $("#oc_disbursement_total").text("0.00");
    $("#oc_first_inst_total").text("0.00");
    $("#oc_installment_total").text("0.00");
    $("#c_saving_total").text("0.00");

    $itemSelect.trigger("change");
  });

  // -------------------------------------------------------------------------
  // PRODUCT ITEM SELECTION LISTENER
  // -------------------------------------------------------------------------
  $('select[name="product_item_id"]').on("select2:select change", function () {
    var itemId = $(this).val();
    var productId = $('select[name="product_id"]').val();

    // Reset Item Displays if no item selected
    if (!itemId) {
      $("#help_loan_amount").text("Min: - | Max: -");
      $("#help_interest_rate").text("Min: - | Max: -");
      $("#help_loan_period").text("Min: - | Max: -");
      $("#help_collection_period").text("Min: - | Max: -");

      $("#info-min-amt").text("-");
      $("#info-max-amt").text("-");
      $("#info-int-rate").text("-");
      $("#info-max-term").text("-");

      $("#conf_penalty_method").text("-");
      $("#conf_penalty_rate").text("-");
      $("#conf_saving_status").text("-");
      $("#conf_saving_amount").text("-");
      $("#conf_saving_collection").text("-");
      $("#conf_saving_interest").text("-");
      $("#conf_saving_int_calc").text("-");
      $("#conf_recovery_status").text("-");

      // Reset Collection Period Visibility
      $("#input_collection_period").closest(".mb-3").show();
      return;
    }

    // Find product and item
    var product = window.productsData.find((p) => p.id == productId);
    var item = product
      ? product.product_has_items.find((i) => i.id == itemId)
      : null;

    if (item) {
      // Helper to set input state
      function setInputState($input, min, max) {
        $input.val(min).attr("min", min).attr("max", max);
        if (parseFloat(min) === parseFloat(max)) {
          $input.prop("readonly", true).addClass("bg-light");
        } else {
          $input.prop("readonly", false).removeClass("bg-light");
        }
      }

      // Ranges & Info
      $("#help_loan_amount").text(
        `Min: ${Number(item.minimum_loan_amount).toLocaleString()} | Max: ${Number(item.maximum_loan_amount).toLocaleString()}`,
      );
      $("#info-min-amt").text(
        Number(item.minimum_loan_amount).toLocaleString(),
      );
      $("#info-max-amt").text(
        Number(item.maximum_loan_amount).toLocaleString(),
      );

      // Pre-fill Loan Amount
      setInputState(
        $('input[name="loan_amount"]'),
        item.minimum_loan_amount,
        item.maximum_loan_amount,
      );

      $("#help_interest_rate").text(
        `Min: ${item.minimum_interest} | Max: ${item.maximum_interest}`,
      );
      $("#info-int-rate").text(item.minimum_interest + "%");

      // Pre-fill Interest Rate
      setInputState(
        $('input[name="interest_rate"]'),
        item.minimum_interest,
        item.maximum_interest,
      );

      // Update Interest Unit Label
      if (product.interest_calculation_type) {
        const intCalcType = product.interest_calculation_type
          .replace(/_/g, " ")
          .replace(/\b\w/g, (c) => c.toUpperCase());
        $("#lbl_interest_rate_unit").text(`% / ${intCalcType}`);
      } else {
        $("#lbl_interest_rate_unit").text(`% / month`);
      }

      $("#help_loan_period").text(
        `${item.minimum_loan_period} - ${item.maximum_loan_period} ${product.loan_period_type || "Months"}`,
      );
      $("#info-max-term").text(
        item.maximum_loan_period + " " + (product.loan_period_type || "Months"),
      );

      // Pre-fill Loan Period
      setInputState(
        $('input[name="loan_period"]'),
        item.minimum_loan_period,
        item.maximum_loan_period,
      );

      // Update Loan Period Unit Label
      $("#lbl_loan_period_unit").text(product.loan_period_type || "Months");

      $("#help_collection_period").text(
        `${item.minimum_collection_period || "-"} - ${item.maximum_collection_period || "-"} ${product.collection_period_type || "Weeks"}`,
      );

      // Pre-fill Collection Period
      // Check is_different_collection_period
      // If false, hide the entire input group. If true, show it.
      const $colPeriodContainer = $("#input_collection_period").closest(
        ".mb-3",
      );

      // Note: item.is_different_collection_period might be 0/1 or true/false depending on DB driver
      // Handle potential boolean or 0/1 values
      const isDiff =
        item.is_different_collection_period == 1 ||
        item.is_different_collection_period === true ||
        item.is_different_collection_period === "true";

      if (isDiff) {
        $colPeriodContainer.show();
        if (item.minimum_collection_period) {
          setInputState(
            $('input[name="collection_period"]'),
            item.minimum_collection_period,
            item.maximum_collection_period,
          );
        } else {
          $('input[name="collection_period"]')
            .removeAttr("min")
            .removeAttr("max")
            .prop("readonly", false)
            .removeClass("bg-light");
        }
      } else {
        $colPeriodContainer.hide();
        // Set Default Collection Period to match Loan Period if hidden?
        // Or specific logic? For now, we leave value as is or set to Loan Period.
        // If hidden, the user can't change it.
        // We should likely sync it with Loan Period if it's not different.
        // But `item.minimum_loan_period` might be in Months and Collection in Weeks if type differs.
        // Assuming "Not Different" means they are linked or same.
        // Let's just hide it for now as requested.
      }
      // Update Collection Period Unit Label
      $("#lbl_collection_period_unit").text(
        product.collection_period_type || "Weeks",
      );

      // Trigger summary calculation to update UI with these new defaults
      calculateSummary();

      // Config Grid
      $("#conf_penalty_method").text(
        item.penalty_method === "every_installment"
          ? "Every Installment"
          : "Loan Maturity",
      );

      // Format Penalty Text
      let penaltyText = `${item.penalty_percentage}%`;
      if (item.penalty_apply_type)
        penaltyText += ` per ${item.penalty_apply_type}`;
      if (item.penalty_start_after_days)
        penaltyText += ` after ${item.penalty_start_after_days} days`;
      $("#conf_penalty_rate").text(penaltyText);

      // Savings
      $("#conf_saving_status").text(
        product.saving_account_status === "active" ? "Enabled" : "Disabled",
      );
      $("#conf_saving_amount").text(
        item.saving_amount ? Number(item.saving_amount).toFixed(2) : "0.00",
      );
      $("#conf_saving_collection").text(product.saving_collection_type || "-");
      $("#conf_saving_interest").text((item.saving_interest_rate || "0") + "%");
      const savingIntCalcMap = {
        flat_rate: "Flat Rate",
        reducing_balance: "Reducing Balance",
      };
      const rawSavingIntCalc = product.saving_interest_cal_type;
      $("#conf_saving_int_calc").text(
        savingIntCalcMap[rawSavingIntCalc] ||
          (rawSavingIntCalc || "-")
            .replace(/_/g, " ")
            .replace(/\b\w/g, (c) => c.toUpperCase()),
      );

      $("#conf_recovery_status").text(
        product.recovery_account_status === "active" ? "Enabled" : "Disabled",
      );

      // -----------------------------------------------------------------------
      // OTHER CHARGES & TABLE
      // -----------------------------------------------------------------------
      updateCharges();
    }
  });

  // Function to calculate and update charges
  function updateCharges() {
    const productId = $("#product_id").val();
    const itemId = $("#product_item_id").val();

    if (!productId || !window.productsData) return;

    const product = window.productsData.find((p) => p.id == productId);
    // We might not need item for general charges, but if item specific logic exists...
    // Current logic uses product.additional_charges.

    if (!product) return;

    const $chargesTableBody = $("#other_charges_tbody");
    $chargesTableBody.empty();

    const loanAmount = parseFloat($("#input_loan_amount").val()) || 0;

    // We only iterate to DISPLAY the list in the table.
    // The actual SUM is done by backend in calculateSummary()

    if (product.additional_charges && product.additional_charges.length > 0) {
      $.each(product.additional_charges, function (index, charge) {
        // charge: description, value_type (Percentage/Fixed), value, deduction_type

        let amountDisplay = "";
        let calculatedAmount = 0;

        if (charge.value_type && charge.value_type.toLowerCase() === "fixed") {
          calculatedAmount = parseFloat(charge.value) || 0;
          amountDisplay =
            calculatedAmount.toLocaleString("en-US", {
              minimumFractionDigits: 2,
            }) + " LKR";
        } else {
          // Percentage
          const pct = parseFloat(charge.value) || 0;
          calculatedAmount = loanAmount * (pct / 100);
          amountDisplay =
            calculatedAmount.toLocaleString("en-US", {
              minimumFractionDigits: 2,
            }) +
            " LKR (" +
            pct +
            "%)";
        }

        // Deduction Types
        const rawDeductionType = charge.deduction_type || "-";
        const deductionType = rawDeductionType
          .replace(/_/g, " ")
          .replace(/\b\w/g, (c) => c.toUpperCase());

        $chargesTableBody.append(`
            <tr class="border-bottom">
                <td class="ps-3 py-2">${charge.description}</td>
                <td class="py-2 text-muted">${deductionType}</td>
                <td class="text-end pe-3 py-2">${amountDisplay}</td>
            </tr>
           `);
      });
    } else {
      $chargesTableBody.append(
        '<tr class="bg-light bg-opacity-25" style="height: 40px;"><td colspan="3" class="text-center small text-muted">No additional charges configured</td></tr>',
      );
    }

    // Trigger Summary Recalc (Backend will return totals for footer and summary card)
    calculateSummary();
  }

  // Listen for Dropdown Change - Trigger backend calc
  $(document).on("change", "#c_disbursement_charges_select", function () {
    calculateSummary();
  });

  // -------------------------------------------------------------------------
  // VALIDATION: Enforce Max on Inputs
  // -------------------------------------------------------------------------
  $(
    "#input_loan_amount, #input_interest_rate, #input_loan_period, #input_collection_period",
  ).on("input blur", function () {
    var $this = $(this);
    var val = parseFloat($this.val());
    var max = parseFloat($this.attr("max"));

    // If a max is defined and value exceeds it, reset to max
    if (!isNaN(val) && !isNaN(max) && val > max) {
      $this.val(max);
    }

    // Trigger Summary Calculation
    if (
      $this.attr("id") === "input_loan_amount" ||
      $this.attr("id") === "input_collection_period"
    ) {
      // updateCharges redraws the table (which relies on loan amount for % calculations)
      updateCharges();
    } else {
      calculateSummary();
    }
  });

  // -------------------------------------------------------------------------
  // LOAN SUMMARY CALCULATION
  // -------------------------------------------------------------------------
  // Debounce function to limit ajax calls
  function debounce(func, wait) {
    let timeout;
    return function (...args) {
      const context = this;
      clearTimeout(timeout);
      timeout = setTimeout(() => func.apply(context, args), wait);
    };
  }

  const calculateSummary = debounce(function () {
    // Get values
    const loanAmount = parseFloat($("#input_loan_amount").val()) || 0;
    const interestRate = parseFloat($("#input_interest_rate").val()) || 0;
    const loanPeriod = parseFloat($("#input_loan_period").val()) || 0;
    const collectionPeriod =
      parseFloat($("#input_collection_period").val()) || 0;

    // Extra fields for backend calculation
    const productId = $("#product_id").val() || "";
    const itemId = $("#product_item_id").val() || "";
    const disbursementMode =
      $("#c_disbursement_charges_select").val() || "deduct_from_disbursement";

    // Immediate UI update for Capital
    $("#c_loan_capital").text(
      loanAmount.toLocaleString("en-US", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      }),
    );

    // API Call
    $.ajax({
      url: "/customer-loans/calculate-summary",
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
      },
      data: {
        loan_amount: loanAmount,
        interest_rate: interestRate,
        loan_period: loanPeriod,
        collection_period: collectionPeriod,
        product_id: productId,
        product_item_id: itemId,
        disbursement_charge_mode: disbursementMode,
      },
      success: function (response) {
        // Update Summary Card
        $("#c_loan_interest").text(response.interest + " LKR");
        $("#c_sub_total").text(response.base_payable + " LKR");
        $("#c_net_total").text(response.total_payable + " LKR");
        $("#c_installment_amount").text(response.installment + " LKR");
        $("#c_disbursement_charges_val").text(
          response.disbursement_charges + " LKR",
        );
        $("#c_disbursement_net").text(response.net_disbursement + " LKR");
        $("#c_installment_charges").text(response.installment_charges + " LKR"); // Per Inst
        $("#c_saving_total").text(response.saving_total + " LKR"); // Total Saving

        // Update Footer Totals (Charges Table Footer)
        $("#oc_disbursement_total").text(
          response.disbursement_charges + " LKR",
        );
        $("#oc_first_inst_total").text(response.first_inst_charges + " LKR");
        $("#oc_installment_total").text(response.installment_charges + " LKR");
      },
      error: function (xhr) {
        console.error("Calculation failed", xhr);
      },
    });
  }, 500); // 500ms delay

  // -------------------------------------------------------------------------
  // DATE PICKER (Flatpickr) - Init First
  // -------------------------------------------------------------------------
  var $dateInput = $("#first_collection_date");
  if ($dateInput.length) {
    if (typeof flatpickr !== "undefined") {
      $dateInput.flatpickr({
        dateFormat: "Y-m-d",
        minDate: "today",
        allowInput: true,
      });
    } else {
      console.error("Flatpickr library not loaded! Date picker will not work.");
      // Fallback: make it a date input type if flatpickr fails?
      // $dateInput.attr('type', 'date');
    }
  }

  // -------------------------------------------------------------------------
  // SCHEDULE GENERATION
  // -------------------------------------------------------------------------
  // Initially hide the table
  $("#section-schedule .table-responsive").hide();

  // Reusable function for generating schedule
  const generateSchedule = debounce(function () {
    const loanAmount = parseFloat($("#input_loan_amount").val()) || 0;
    const interestRate = parseFloat($("#input_interest_rate").val()) || 0;
    const loanPeriod = parseFloat($("#input_loan_period").val()) || 0;
    const collectionPeriod =
      parseFloat($("#input_collection_period").val()) || 0;
    const firstCollectionDate = $("#first_collection_date").val();
    const productId = $("#product_id").val() || "";
    const itemId = $("#product_item_id").val() || "";

    // Check if critical fields are visible (e.g. if product not selected, these might be hidden/empty)
    // But specific validation request: "cant generate schedule wotout select date show valia=dation messge"

    // Only validate if we are potentially ready (e.g. loan amount is entered)
    // Or if this was triggered MANUALLY by the button.
    // The issue is this function is called by auto-triggers too.
    // We shouldn't alert on *every* keystroke if data is incomplete.

    // BUT we must differentiate between Auto-trigger and Manual Click.
    // Let's rely on the fact that for auto-trigger, we just hide table if incomplete.
    // For manual click, we should alert.
    // However, this shared function makes it hard.

    // Let's check `event`? No, debounce wraps it.

    // FIX: Split logic or pass a flag?
    // Easier: Just alert if `firstCollectionDate` is missing BUT other fields are present.
    // OR: Check if the button was clicked?

    // We will just do the silent check for now, but I will mod the CLICK handler to do explicit check.

    if (
      !loanAmount ||
      !interestRate ||
      !loanPeriod ||
      !collectionPeriod ||
      !firstCollectionDate ||
      !productId
    ) {
      $("#section-schedule .table-responsive").slideUp();
      return;
    }

    // Visual feedback (optional since it's auto-updating, but good for UX)
    const $btn = $("#btn_generate_schedule");
    const originalBtnText =
      '<i class="bi bi-arrow-repeat me-1"></i> Generate Schedule'; // Hardcoded default
    $btn
      .prop("disabled", true)
      .html(
        '<i class="spinner-border spinner-border-sm me-1"></i> Generating...',
      );

    $.ajax({
      url: "/customer-loans/generate-schedule",
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
      },
      data: {
        loan_amount: loanAmount,
        interest_rate: interestRate,
        loan_period: loanPeriod,
        collection_period: collectionPeriod,
        first_collection_date: firstCollectionDate,
        product_id: productId,
        product_item_id: itemId,
      },
      success: function (response) {
        if (response.error) {
          console.warn("Schedule gen error:", response.error);
          return;
        }

        const $tbody = $("#schedule_tbody");
        $tbody.empty();

        if (response.length > 0) {
          $.each(response, function (index, row) {
            $tbody.append(`
              <tr>
                <td>${row.no}</td>
                <td>${row.due_date}</td>
                <td>${row.collection_date}</td>
                <td>${row.capital}</td>
                <td>${row.interest}</td>
                <td>${row.saving}</td>
                <td>${row.charges}</td>
                <td>${row.total_due}</td>
              </tr>
            `);
          });
          $("#section-schedule .table-responsive").slideDown(); // Show the table
        } else {
          $tbody.html(
            '<tr><td colspan="8" class="text-center text-muted">No schedule generated</td></tr>',
          );
          $("#section-schedule .table-responsive").slideDown();
        }
      },
      error: function (xhr) {
        console.error("Schedule generation failed", xhr);
      },
      complete: function () {
        $btn.prop("disabled", false).html(originalBtnText);
      },
    });
  }, 600); // 600ms debounce

  // Manual Trigger
  $("#btn_generate_schedule").click(function () {
    const $dateInput = $("#first_collection_date");
    const firstCollectionDate = $dateInput.val();

    if (!firstCollectionDate) {
      $dateInput.addClass("is-invalid");
      return;
    }

    $dateInput.removeClass("is-invalid");
    generateSchedule();
  });

  // Clear validation state on change
  $("#first_collection_date").on("change", function () {
    if ($(this).val()) {
      $(this).removeClass("is-invalid");
    }
  });

  // Auto Trigger on Inputs Change
  $(
    "#input_loan_amount, #input_interest_rate, #input_loan_period, #input_collection_period, #first_collection_date",
  ).on("input change", function () {
    generateSchedule();
  });

  // Auto Trigger on Product Change
  $('select[name="product_id"]').on("select2:select change", function () {
    // Delay slightly to allow product details (like interest rate bounds) to populate first if needed
    // But since `generateSchedule` is debounced, it should be fine.
    generateSchedule();
  });
});