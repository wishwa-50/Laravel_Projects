/**
 * Customer Loan Create Page Scripts
 */

$(document).ready(function () {
  // Ensure dropdown is hidden on load
  $("#day_select_wrapper").hide();
  // -------------------------------------------------------------------------
  // DATE PICKER (Flatpickr) - Init First
  // -------------------------------------------------------------------------
  if (typeof flatpickr !== "undefined") {
    const fpElement = document.getElementById("first_collection_date");
    if (fpElement) {
      window.fpInstance = flatpickr(fpElement, {
        dateFormat: "Y-m-d",
        minDate: "today",
        allowInput: true,
        disableMobile: "true",
        disable: [
          function (date) {
            // Block dates whose day-of-week is not enabled in AppSettings
            if (window.collectionDays) {
              const dayNames = [
                "sunday",
                "monday",
                "tuesday",
                "wednesday",
                "thursday",
                "friday",
                "saturday",
              ];
              const dayName = dayNames[date.getDay()];
              return !window.collectionDays[dayName];
            }
            return false;
          },
        ],
      });
    }
  }

  // Initialize Select2 globally for this page (excluding marked elements)
  $(".select2:not([data-no-select2='true'])").select2({
    width: "100%",
    allowClear: true,
    placeholder: "Select an option",
  });

  // Initial Load
  fetchLoanNumber();

  /**
   * Extracts customer details like photo and full address from a customer object,
   * handling potential nesting in external_data.
   */
  function extractCustomerDetails(customer) {
    if (!customer) return { photo: "", address: "" };

    const ext = customer.external_data || {};
    const extCust = (ext.customer && ext.customer[0]) || {};

    const photo =
      customer.photo ||
      extCust.Customer_Photo ||
      ext.Customer_Photo ||
      ext.Photo ||
      ext.photo ||
      "";

    const address =
      [
        customer.per_address_line_1,
        customer.per_address_line_2,
        customer.per_address_line_3,
      ]
        .filter(Boolean)
        .join(", ") ||
      [
        extCust.Per_Address_Line_1,
        extCust.Per_Address_Line_2,
        extCust.Per_Address_Line_3,
      ]
        .filter(Boolean)
        .join(", ") ||
      "";

    return { photo, address };
  }

  /**
   * Fetches the generated loan number from the server
   */
  function fetchLoanNumber() {
    $.ajax({
      url: "/customer-loans/preview-number",
      method: "GET",
      success: function (response) {
        if (response.success && response.loanCode) {
          $("#loan_no_badge").text(response.loanCode);
        }
      },
      error: function (xhr) {
        console.error("Failed to fetch loan number", xhr);
      },
    });
  }

  /**
   * Clears all fields related to the selected product and its calculations
   */
  function clearProductRelatedData() {
    // Clear Product Details Card
    $("#prod-code").text("-");
    $("#prod-method").text("-");

    resetProductInputs();

    // Reset Date Picker Constraints & Hide Dropdown
    if (typeof updateDateConstraints === "function") {
      updateDateConstraints("");
    } else {
      $("#day_select_wrapper").hide();
      $("#collection_day_select").val("").trigger("change");
    }
  }

  /**
   * Resets all loan parameter inputs and calculated results
   */
  function resetProductInputs() {
    // Clear Inputs (Tier-specific values)
    $(
      "#input_loan_amount, #input_interest_rate, #input_loan_period, #input_collection_period",
    )
      .val("")
      .removeAttr("min")
      .removeAttr("max")
      .prop("readonly", false)
      .removeClass("bg-light");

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

    // Clear Charges Table
    $("#other_charges_tbody").empty();
    $("#other_charges_tbody").append(
      '<tr class="bg-light bg-opacity-25" style="height: 40px;"><td colspan="3" class="text-center small text-muted">No additional charges configured</td></tr>',
    );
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
  $("#customer_id").on("change", function (e) {
    var $selected = $(this).find("option:selected");
    var customerId = $(this).val();

    if (!customerId) {
      // Clear if nothing selected (or 'Select Customer' placeholder)
      updateCustomerDetailsCard({}, 0);
      populateBankAccounts([]);
      $("#btn-view-kyc").addClass("disabled").attr("data-acc-center-id", "");
      return;
    }

    var customer = {
      full_name: $selected.data("name"),
      new_nic: $selected.data("nic"),
      contact_no: $selected.data("contact"),
    };

    var loansCount = parseInt($selected.data("loans") || 0, 10);

    // Check against maximum loans setting
    if (loansCount >= window.maximumLoansForCustomer) {
      Swal.fire({
        title: "Limit Reached",
        text: `Customer ${customer.full_name || "N/A"} already has ${loansCount} active loan(s), which reaches or exceeds the system maximum limit of ${window.maximumLoansForCustomer}. Cannot create a new loan.`,
        icon: "warning",
        confirmButtonColor: "#144bb8",
        confirmButtonText: "OK",
      });

      // Reset selection
      $(this).val("").trigger("change.select2");
      updateCustomerDetailsCard({}, 0);
      populateBankAccounts([]);
      $("#btn-view-kyc").addClass("disabled").attr("data-acc-center-id", "");
      return;
    }
    var savingsData = $selected.data("savings");
    var accCenterId = $selected.data("acc-center-id");
    var photo = $selected.data("photo");
    var address = $selected.data("address");

    // Store the accurate center ID on the button for the view logic
    $("#btn-view-kyc").attr("data-acc-center-id", accCenterId);

    if (accCenterId && accCenterId !== "undefined" && accCenterId !== "null") {
      $("#btn-view-kyc").removeClass("disabled");
    } else {
      $("#btn-view-kyc").addClass("disabled");
    }

    // Update Photo
    const $photoImg = $("#cust-photo-img");
    const $photoIcon = $("#cust-photo-icon");

    if (photo && photo !== "") {
      $photoImg.attr("src", photo).removeClass("d-none");
      $photoIcon.addClass("d-none");
    } else {
      $photoImg.addClass("d-none").attr("src", "");
      $photoIcon.removeClass("d-none");
    }

    // If savingsData is missing or empty, try fetching from server
    if (
      !savingsData ||
      (Array.isArray(savingsData) && savingsData.length === 0)
    ) {
      $.ajax({
        url: `/get-customer-data-by-customer-id/${customerId}`,
        method: "GET",
        success: function (response) {
          if (response.success) {
            const { photo, address } = extractCustomerDetails(
              response.customer,
            );
            const freshCust = {
              full_name: response.customer.full_name,
              new_nic: response.customer.new_nic,
              contact_no: response.customer.contact_no,
              photo: photo,
              address: address,
            };
            const bankAccounts = response.bank_details.map((b) => ({
              id: b.id,
              bank_name: b.bank_name || "N/A",
              account_no: b.account_no || b.account_number,
              balance: parseFloat(b.balance || 0),
            }));

            const totalSavings = bankAccounts.reduce(
              (acc, curr) => acc + curr.balance,
              0,
            );

            updateCustomerDetailsCard(
              freshCust,
              response.customer.active_loans_count || loansCount,
              totalSavings,
              freshCust.photo,
              freshCust.address,
            );

            populateBankAccounts(bankAccounts);

            // Store it back to the option so we don't fetch again
            $selected.data("savings", bankAccounts);
            $selected.data("photo", freshCust.photo);
            $selected.data("address", freshCust.address);
            $selected.data(
              "loans",
              response.customer.active_loans_count || loansCount,
            );
          }
        },
        error: function (xhr) {
          console.error("Failed to fetch detailed customer data", xhr);
          updateCustomerDetailsCard(customer, loansCount, 0, photo);
          populateBankAccounts([]);
        },
      });
    } else {
      // Use existing data
      var savingAccounts = savingsData;
      if (typeof savingAccounts === "string") {
        try {
          savingAccounts = JSON.parse(savingAccounts);
        } catch (err) {
          savingAccounts = [];
        }
      }

      const totalSavings = (
        Array.isArray(savingAccounts) ? savingAccounts : []
      ).reduce((acc, curr) => {
        return acc + parseFloat(curr.balance || 0);
      }, 0);

      updateCustomerDetailsCard(
        customer,
        loansCount,
        totalSavings,
        photo,
        address,
      );
      populateBankAccounts(savingAccounts);
    }

    // Trigger Guarantor Dropdowns Update (to exclude this customer or reset)
    updateGuarantorDropdowns();
  });

  // KYC Profile View
  $("#btn-view-kyc").on("click", function (e) {
    if ($(this).hasClass("disabled")) {
      e.preventDefault();
      return;
    }
    const accCenterId = $(this).attr("data-acc-center-id");
    if (accCenterId && accCenterId !== "undefined" && accCenterId !== "null") {
      window.openKycPage(accCenterId);
    } else {
      window.showAlert({
        title: "No Customer Selected",
        text: "Please select a customer first to view their KYC profile.",
        icon: "warning",
      });
    }
  });

  // -------------------------------------------------------------------------
  // UI UPDATES
  // -------------------------------------------------------------------------
  function updateCustomerDetailsCard(
    customer,
    loanCount,
    savingsTotal = 0,
    photo = "",
    address = "",
  ) {
    const name = customer.full_name || "No Profile Selected";
    const nic = customer.new_nic || customer.old_nic || "-";
    const contact = customer.contact_no || "-";
    const displayAddress = customer.address || address || "-";

    $("#cust-name").text(customer.full_name || "-");
    $("#cust-name-display").text(name);
    $("#cust-nic").text(nic);
    $("#cust-contact").text(contact);
    $("#cust-address").text(displayAddress);
    $("#cust-loans").text(loanCount || "0");
    $("#cust-savings").text(
      new Intl.NumberFormat("en-US", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      }).format(savingsTotal),
    );

    // Update Photo
    const $photoImg = $("#cust-photo-img");
    const $photoIcon = $("#cust-photo-icon");

    const displayPhoto = customer.photo || photo;

    if (displayPhoto && displayPhoto !== "") {
      $photoImg.attr("src", displayPhoto).removeClass("d-none");
      $photoIcon.addClass("d-none");
    } else {
      $photoImg.addClass("d-none").attr("src", "");
      $photoIcon.removeClass("d-none");
    }
  }

  function populateBankAccounts(accounts) {
    var $bankSelect = $('select[name="bank_account_id"]');
    $bankSelect.empty().append('<option value="">Select Account</option>');

    if (accounts && accounts.length > 0) {
      $.each(accounts, function (index, account) {
        let label = account.account_no;
        if (account.bank_name && account.bank_name !== "N/A") {
          label = account.bank_name + " - " + account.account_no;
        }
        $bankSelect.append(new Option(label, account.id, false, false));
      });
    }
    $bankSelect.trigger("change");
  }

  // -------------------------------------------------------------------------
  // LOAN TYPE TOGGLE
  // -------------------------------------------------------------------------
  function toggleLoanTypeFields() {
    const loanType = $('input[name="loan_type"]:checked').val();

    // Clear All Dropdowns
    const dropdownsToClear = [
      "#route_id",
      "#center_id",
      "#group_id",
      "#customer_id",
      "#product_id",
      "#product_item_id",
      'select[name="bank_account_id"]',
      'select[name="lending_officer_id"]',
      'select[name="collecting_officer_id"]',
    ];

    dropdownsToClear.forEach((selector) => {
      $(selector).val("").trigger("change");
    });

    // Clear Guarantor Dropdowns
    $(".select2-guarantor").val("").trigger("change");

    // Clear Customer Details Card
    updateCustomerDetailsCard({}, 0);

    // Clear Product Related Data
    clearProductRelatedData();

    // Toggle Field Visibility
    if (loanType === "individual") {
      $("#row-center, #row-group").hide();
      $("#row-route").show();
    } else {
      $("#row-route, #row-center, #row-group").show();
    }
  }

  toggleLoanTypeFields();
  $('input[name="loan_type"]').change(toggleLoanTypeFields);

  // -------------------------------------------------------------------------
  // CASCADING DROPDOWNS (Route -> Center -> Group -> Customer)
  // -------------------------------------------------------------------------

  // 1. Route -> Centers
  $("#route_id").on("change", function () {
    const routeId = $(this).val();
    const $centerSelect = $("#center_id");
    const $groupSelect = $("#group_id");
    const $customerSelect = $("#customer_id");

    // Clear dependents
    $centerSelect.empty().append('<option value="">Select Center</option>');
    $groupSelect.empty().append('<option value="">Select Group</option>');
    if ($('input[name="loan_type"]:checked').val() === "group") {
      $customerSelect
        .empty()
        .append('<option value="">Select Customer</option>');
    }

    if (!routeId) {
      $centerSelect.trigger("change");
      return;
    }

    $.ajax({
      url: `/field-structure/route-details/${routeId}`,
      method: "GET",
      success: function (response) {
        if (response.success && response.route && response.route.centers) {
          $.each(response.route.centers, function (i, center) {
            $centerSelect.append(
              new Option(center.center_name, center.id, false, false),
            );
          });
        }
        $centerSelect.trigger("change");
      },
      error: function () {
        console.error("Failed to load centers");
        $centerSelect.trigger("change");
      },
    });

    // 1.1 Individual Loan - Load Customers by Route
    if ($('input[name="loan_type"]:checked').val() === "individual") {
      $customerSelect
        .empty()
        .append('<option value="">Loading Customers...</option>')
        .trigger("change.select2");

      if (!routeId) {
        $customerSelect
          .empty()
          .append('<option value="">Select Route First</option>')
          .trigger("change.select2");
        return;
      }

      $.ajax({
        url: `/load_customers_by_route/${routeId}`,
        method: "GET",
        success: function (response) {
          $customerSelect
            .empty()
            .append('<option value="">Select Customer</option>');

          if (response.success && response.customers) {
            response.customers.forEach((cus) => {
              const name = `${cus.Name || ""}`.trim();
              const option = $("<option></option>")
                .val(cus.idCustomer)
                .text(
                  `${cus.Name} | ${cus.Nic} | ${cus.Contact_No} | ${cus.customer_code}`,
                )
                .attr("data-name", name)
                .attr("data-nic", cus.Nic || "")
                .attr("data-contact", cus.Contact_No || "")
                .attr("data-photo", cus.photo || "")
                .attr("data-loans", cus.active_loans_count || 0)
                .attr("data-acc-center-id", cus.acc_center_cus_id || "")
                .attr("data-address", cus.address || "")
                .attr("data-savings", cus.savings || "");
              $customerSelect.append(option);
            });
          } else if (response.item) {
            // Fallback for different response structure
            response.item.forEach((cus) => {
              const name =
                `${cus.First_Name || ""} ${cus.Last_Name || ""}`.trim();
              const option = $("<option></option>")
                .val(cus.idCustomer)
                .text(`${name} (${cus.Nic || "N/A"})`)
                .attr("data-name", name)
                .attr("data-nic", cus.Nic || "")
                .attr("data-contact", cus.Contact_No || "")
                .attr("data-photo", cus.photo || "")
                .attr("data-loans", cus.active_loans_count || 0)
                .attr("data-acc-center-id", cus.acc_center_cus_id || "")
                .attr("data-address", cus.address || "");
              $customerSelect.append(option);
            });
          }
          $customerSelect.trigger("change.select2");
          updateGuarantorDropdowns();
        },
        error: function () {
          console.error("Failed to load individual customers");
          $customerSelect
            .empty()
            .append('<option value="">Error loading</option>');
          $customerSelect.trigger("change.select2");
        },
      });
    }
  });

  // 2. Center -> Groups
  $("#center_id").on("change", function () {
    const centerId = $(this).val();
    const $groupSelect = $("#group_id");
    const $customerSelect = $("#customer_id");

    // Clear dependents
    $groupSelect.empty().append('<option value="">Select Group</option>');
    if ($('input[name="loan_type"]:checked').val() === "group") {
      $customerSelect
        .empty()
        .append('<option value="">Select Customer</option>');
    }

    if (!centerId) {
      $groupSelect.trigger("change");
      return;
    }

    $.ajax({
      url: `/load_group/${centerId}`,
      method: "GET",
      success: function (response) {
        if (response.item && response.item.length > 0) {
          $.each(response.item, function (i, group) {
            $groupSelect.append(
              new Option(
                group?.group_code + " - " + group?.contact_no,
                group?.id,
                false,
                false,
              ),
            );
          });
        }
        $groupSelect.trigger("change");
      },
      error: function () {
        console.error("Failed to load groups");
        $groupSelect.trigger("change");
      },
    });
  });

  // 3. Group -> Customers
  $("#group_id").on("change", function () {
    const groupId = $(this).val();
    const $customerSelect = $("#customer_id");

    if ($('input[name="loan_type"]:checked').val() !== "group") return;

    // Clear customer
    $customerSelect.empty().append('<option value="">Select Customer</option>');

    if (!groupId) {
      $customerSelect.trigger("change");
      updateGuarantorDropdowns();
      return;
    }

    $.ajax({
      url: `/load_group_members/${groupId}`,
      method: "GET",
      success: function (response) {
        console.log(response);

        if (response.item && response.item.length > 0) {
          $.each(response.item, function (i, customer) {
            const option = new Option(
              customer.name +
                " | " +
                customer.contact_no +
                " | " +
                customer.customer_code +
                " | " +
                customer.nic,
              customer.id,
              false,
              false,
            );
            $(option).val(customer.id);
            $(option).data("name", customer.name);
            $(option).data("nic", customer.nic);
            $(option).data("contact", customer.contact_no);
            $(option).data("loans", customer.active_loans_count || 0);
            $(option).data("savings", customer.savings || "");
            $(option).data("photo", customer.photo || "");
            $(option).data("acc-center-id", customer.acc_center_cus_id || "");
            $(option).data("address", customer.address || "");
            $customerSelect.append(option);
          });
        }
        $customerSelect.trigger("change");
        updateGuarantorDropdowns();
      },
      error: function () {
        console.error("Failed to load group members");
        $customerSelect.trigger("change");
        updateGuarantorDropdowns();
      },
    });
  });

  /**
   * Updates all guarantor dropdowns with current customer list from #customer_id
   */
  function updateGuarantorDropdowns() {
    const $templateSelect = $("#customer_id");
    const currentCustomerId = $templateSelect.val();

    const optionsHtml = $templateSelect
      .find("option:not([value=''])")
      .filter(function () {
        // Exclude current customer
        return $(this).val() !== currentCustomerId;
      })
      .map(function () {
        const $opt = $(this);
        return `<option value="${$opt.val()}" 
                  data-code="${$opt.data("code") || ""}" 
                  data-nic="${$opt.data("nic") || ""}" 
                  data-contact="${$opt.data("contact") || ""}" 
                  data-name="${$opt.data("name") || ""}"
                  data-photo="${$opt.data("photo") || ""}"
                  data-acc-center-id="${$opt.data("acc-center-id") || ""}">
                  ${$opt.text()}
                </option>`;
      })
      .get()
      .join("");

    $(".select2-guarantor").each(function () {
      const $this = $(this);
      const index = $this.data("index");
      const $typeSelect = $(`select[name="guarantors[${index}][type]"]`);
      const type = $typeSelect.val() || "separate";

      // IMPORTANT: Only auto-populate if type is 'separate'
      // Other types (Guardian, Cross Customer) handle their own dynamic loading
      if (type !== "separate") return;

      const currentVal = $this.val();
      $this
        .empty()
        .append('<option value="">Select Guarantor</option>')
        .append(optionsHtml);
      if (
        currentVal &&
        $this.find(`option[value="${currentVal}"]`).length > 0
      ) {
        $this.val(currentVal).trigger("change.select2");
      } else {
        $this.val("").trigger("change.select2");
      }
    });

    // Run duplicate prevention since options might have changed
    disableSelectedGuarantors();
  }

  // -------------------------------------------------------------------------
  // HELPER: Check if a date falls on an enabled collection day
  // -------------------------------------------------------------------------
  function isCollectionDayEnabled(date) {
    if (!window.collectionDays) return true;
    const dayNames = [
      "sunday",
      "monday",
      "tuesday",
      "wednesday",
      "thursday",
      "friday",
      "saturday",
    ];
    const dayName = dayNames[date.getDay()];
    return !!window.collectionDays[dayName];
  }

  // -------------------------------------------------------------------------
  // HELPER: DATE CONSTRAINTS
  // -------------------------------------------------------------------------
  function updateDateConstraints(periodType, collectionDateType = "") {
    // Normalize
    periodType = (periodType || "").toLowerCase();
    collectionDateType = (collectionDateType || "").toLowerCase();

    // Default: Reset constraints (Enable only collection-enabled future dates)
    if (window.fpInstance) {
      window.fpInstance.set("enable", [
        function (date) {
          return isCollectionDayEnabled(date);
        },
      ]);
      window.fpInstance.set("minDate", "today");

      // Apply max limit based on AppSettings
      let maxDays = null;
      if (window.maxInstalmentDays) {
        if (periodType.includes("daily")) {
          maxDays = window.maxInstalmentDays.daily;
        } else if (periodType.includes("weekly")) {
          maxDays = window.maxInstalmentDays.weekly;
        } else if (
          periodType.includes("monthly") ||
          periodType === "first_of_month" ||
          periodType.includes("end_of_month") ||
          periodType.includes("last_of_month")
        ) {
          maxDays = window.maxInstalmentDays.monthly;
        }
      }

      if (maxDays !== null && !isNaN(maxDays) && parseInt(maxDays) > 0) {
        let maxDate = new Date();
        maxDate.setDate(maxDate.getDate() + parseInt(maxDays));
        window.fpInstance.set("maxDate", maxDate);
      } else {
        window.fpInstance.set("maxDate", null); // Remove maxDate restriction if not set
      }
    }

    // Logic Branching: Show weekday selector ONLY for weekly products AND if NOT according_to_route
    if (
      periodType.includes("weekly") &&
      collectionDateType !== "according_to_route"
    ) {
      // Show the wrapper div
      $("#day_select_wrapper").show();
      $("#first_collection_date").val(""); // Force re-selection
    } else {
      $("#day_select_wrapper").hide();
      $("#collection_day_select").val("").trigger("change"); // Reset dropdown value

      if (window.fpInstance) {
        switch (periodType) {
          case "first_of_month":
            // Enable ONLY the 1st day of any month that is also an enabled collection day
            window.fpInstance.set("enable", [
              function (date) {
                return (
                  date.getDate() === 1 &&
                  date >= new Date().setHours(0, 0, 0, 0) &&
                  isCollectionDayEnabled(date)
                );
              },
            ]);
            break;
          case "last_of_month":
          case "end_of_month":
            // Enable ONLY the last day of any month that is also an enabled collection day
            window.fpInstance.set("enable", [
              function (date) {
                const d = new Date(date);
                d.setDate(d.getDate() + 1);
                return (
                  d.getDate() === 1 &&
                  date >= new Date().setHours(0, 0, 0, 0) &&
                  isCollectionDayEnabled(date)
                );
              },
            ]);
            break;
          case "on_selected_date":
            // Allow all dates that are enabled collection days
            window.fpInstance.set("enable", [
              function (date) {
                return isCollectionDayEnabled(date);
              },
            ]);
            break;
          // daily, monthly, etc -> default (any date) handled by top reset
        }
      }
    }
  }

  // -------------------------------------------------------------------------
  // PRODUCT & ITEM DYNAMIC LOADING
  // -------------------------------------------------------------------------
  $('select[name="product_id"]').on("change", function () {
    var productId = $(this).val();
    var $itemSelect = $('select[name="product_item_id"]');

    // Clear existing items
    $itemSelect.empty().append('<option value="">Select Item</option>');

    if (!productId || !window.productsData) {
      clearProductRelatedData();
      updateProductDocuments(null);
      $itemSelect.trigger("change");
      return;
    }

    // Find the selected product in the global data
    var product = window.productsData.find((p) => p.id == productId);

    if (product) {
      // Update UI Components
      updateProductDocuments(product);
      updateProductCard(product);
      populateProductItems(product, $itemSelect);

      // Handle specific collection strategy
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
        handleRouteCollectionStrategy(product, routeId);
      }

      // Update Date Constraints
      updateDateConstraints(
        product.collection_period_type,
        product.collection_date_type,
      );
    } else {
      updateProductCard(null);
    }

    resetProductInputs();
    $itemSelect.trigger("change");
  });

  /**
   * Updates the Product Details Card UI
   */
  function updateProductCard(product) {
    if (!product) {
      $("#prod-code").text("-");
      $("#prod-method").text("-");
      return;
    }

    const interestMethod = (product.interest_method || "-")
      .replace(/_/g, " ")
      .replace(/\b\w/g, (c) => c.toUpperCase());

    $("#prod-code").text(product.product_code || "-");
    $("#prod-method").text(interestMethod);
  }

  /**
   * Populates the Product Item dropdown based on selected product
   */
  function populateProductItems(product, $itemSelect) {
    if (product.product_has_items && product.product_has_items.length > 0) {
      $itemSelect.closest(".col-md-6").show();
      $itemSelect.prop("required", true);

      $.each(product.product_has_items, function (index, item) {
        $itemSelect.append(new Option(item.product_item_name, item.id));
      });

      $itemSelect.trigger("change.select2");
    } else {
      $itemSelect.closest(".col-md-6").hide();
      $itemSelect.prop("required", false);
      $itemSelect.trigger("change.select2");
    }
  }

  // -------------------------------------------------------------------------
  // ROUTE CHANGE LISTENER (For Dynamic Date Strategy)
  // -------------------------------------------------------------------------
  $("#route_id").on("change", function () {
    const routeId = $(this).val();
    const productId = $("#product_id").val();

    if (productId && window.productsData) {
      const product = window.productsData.find((p) => p.id == productId);
      if (product && product.collection_date_type === "according_to_route") {
        handleRouteCollectionStrategy(product, routeId);
      }
    }
  });

  /**
   * Handles "according_to_route" strategy logic
   */
  function handleRouteCollectionStrategy(product, routeId) {
    if (!product || !routeId) return;

    const $routeOption = $(`#route_id option[value="${routeId}"]`);
    const collectionType = $routeOption.data("collection-type"); // e.g., 'fixed'

    const rawValue = (
      $routeOption.data("collection-date-raw") || ""
    ).toLowerCase();

    // Day Index from PHP (1=Mon, 7=Sun). Helper map to Dropdown Values (1=Mon..6=Sat, 0=Sun).
    let dayIndex = parseInt($routeOption.data("collection-day-index"));

    if (!isNaN(dayIndex)) {
      // Map 7 (Sun) to 0. 1-6 remain 1-6.
      const targetDay = dayIndex === 7 ? 0 : dayIndex;

      // Check if it's a specific week (e.g., first_week_monday)
      let weekMatch = rawValue.match(/(first|second|third|fourth)_week/);

      // 1. Set the Dropdown
      let valToSet = rawValue; // Use the raw value (monday, first_week_monday, etc.)
      $("#collection_day_select").val(valToSet).trigger("change");

      // 2. Calculate Date
      let targetDate = null;
      const today = new Date();
      today.setHours(0, 0, 0, 0);

      if (weekMatch) {
        const weekWord = weekMatch[1];
        let n = 1;
        switch (weekWord) {
          case "first":
            n = 1;
            break;
          case "second":
            n = 2;
            break;
          case "third":
            n = 3;
            break;
          case "fourth":
            n = 4;
            break;
        }

        function findNthInMonth(n, day, month, year) {
          let d = new Date(year, month, 1);
          let count = 0;
          while (d.getMonth() === month) {
            if (d.getDay() === day) {
              count++;
              if (count === n) return new Date(d);
            }
            d.setDate(d.getDate() + 1);
          }
          return null;
        }

        // Try current month
        targetDate = findNthInMonth(
          n,
          targetDay,
          today.getMonth(),
          today.getFullYear(),
        );

        // If passed, try next month
        if (!targetDate || targetDate < today) {
          let nextMonth = today.getMonth() + 1;
          let nextYear = today.getFullYear();
          if (nextMonth > 11) {
            nextMonth = 0;
            nextYear++;
          }
          targetDate = findNthInMonth(n, targetDay, nextMonth, nextYear);
        }
      } else {
        // Standard Next Occurrence
        targetDate = new Date();
        let daysToAdd = (targetDay + 7 - targetDate.getDay()) % 7;
        targetDate.setDate(targetDate.getDate() + daysToAdd);
      }

      if (targetDate) {
        // Format YYYY-MM-DD
        const yyyy = targetDate.getFullYear();
        const mm = String(targetDate.getMonth() + 1).padStart(2, "0");
        const dd = String(targetDate.getDate()).padStart(2, "0");
        const formattedDate = `${yyyy}-${mm}-${dd}`;

        // Set Flatpickr
        if (window.fpInstance) {
          window.fpInstance.setDate(formattedDate, true);
        } else {
          $("#first_collection_date").val(formattedDate);
        }
      }

      // Automatically Generate/Update Schedule
      if (typeof generateSchedule === "function") {
        generateSchedule();
      }
    }
  }

  // -------------------------------------------------------------------------
  // PRODUCT ITEM SELECTION LISTENER
  // -------------------------------------------------------------------------
  $('select[name="product_item_id"]').on("change", function () {
    var itemId = $(this).val();
    var productId = $('select[name="product_id"]').val();

    if (!itemId) {
      resetItemDisplays();
      return;
    }

    var product = window.productsData.find((p) => p.id == productId);
    var item = product
      ? product.product_has_items.find((i) => i.id == itemId)
      : null;

    if (item) {
      updateLoanParameterConstraints(item, product);
      updateConfigGrid(item, product);
      generateGuarantorTabs(
        product.guarantee_count || 0,
        item.required_guarantee_count || 0,
      );
      updateCharges();
    }
  });

  /**
   * Resets item-specific display elements
   */
  function resetItemDisplays() {
    const helpIds = [
      "#help_loan_amount",
      "#help_interest_rate",
      "#help_loan_period",
      "#help_collection_period",
    ];
    helpIds.forEach((id) => $(id).text("Min: - | Max: -"));

    const infoIds = [
      "#info-min-amt",
      "#info-max-amt",
      "#info-int-rate",
      "#info-max-term",
    ];
    infoIds.forEach((id) => $(id).text("-"));

    const confIds = [
      "#conf_penalty_method",
      "#conf_penalty_rate",
      "#conf_saving_status",
      "#conf_saving_amount",
      "#conf_saving_collection",
      "#conf_saving_interest",
      "#conf_saving_int_calc",
      "#conf_recovery_status",
    ];
    confIds.forEach((id) => $(id).text("-"));

    $("#input_collection_period").closest(".col-md-6").show();
  }

  /**
   * Updates input constraints (min/max/readonly) and pre-fills values based on selected item
   */
  function updateLoanParameterConstraints(item, product) {
    // Helper to set input state
    function setInputState($input, min, max) {
      $input.val(min).attr("min", min).attr("max", max);
      if (parseFloat(min) === parseFloat(max)) {
        $input.prop("readonly", true).addClass("bg-light");
      } else {
        $input.prop("readonly", false).removeClass("bg-light");
      }
    }

    // Loan Amount
    $("#help_loan_amount").text(
      `Min: ${Number(item.minimum_loan_amount).toLocaleString()} | Max: ${Number(item.maximum_loan_amount).toLocaleString()}`,
    );
    $("#info-min-amt").text(Number(item.minimum_loan_amount).toLocaleString());
    $("#info-max-amt").text(Number(item.maximum_loan_amount).toLocaleString());
    setInputState(
      $('input[name="loan_amount"]'),
      item.minimum_loan_amount,
      item.maximum_loan_amount,
    );

    // Interest Rate
    $("#help_interest_rate").text(
      `Min: ${item.minimum_interest} | Max: ${item.maximum_interest}`,
    );
    $("#info-int-rate").text(item.minimum_interest + "%");
    setInputState(
      $('input[name="interest_rate"]'),
      item.minimum_interest,
      item.maximum_interest,
    );

    const intCalcType = (product.interest_period_type || "month")
      .replace(/_/g, " ")
      .replace(/\b\w/g, (c) => c.toUpperCase());
    $("#lbl_interest_rate_unit").text(`% / ${intCalcType}`);

    // Loan Period
    $("#help_loan_period").text(
      `${item.minimum_loan_period} - ${item.maximum_loan_period} ${product.loan_period_type || "Months"}`,
    );
    $("#info-max-term").text(
      item.maximum_loan_period + " " + (product.loan_period_type || "Months"),
    );
    setInputState(
      $('input[name="loan_period"]'),
      item.minimum_loan_period,
      item.maximum_loan_period,
    );
    $("#lbl_loan_period_unit").text(product.loan_period_type || "Months");

    // Collection Period
    const colPeriodDisplay = (product.collection_period_type || "Weeks")
      .replace(/_/g, " ")
      .replace(/\b\w/g, (c) => c.toUpperCase());
    $("#help_collection_period").text(
      `${item.minimum_collection_period || "-"} - ${item.maximum_collection_period || "-"} ${colPeriodDisplay}`,
    );

    const isDiff =
      item.is_different_collection_period == 1 ||
      item.is_different_collection_period === true ||
      item.is_different_collection_period === "true";

    const $colPeriodContainer = $("#input_collection_period").closest(
      ".col-md-6",
    );
    if (isDiff) {
      $colPeriodContainer.show();
      $("#lbl_collection_period_unit").text(colPeriodDisplay);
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
      const loanPeriod = $('input[name="loan_period"]').val();
      $('input[name="collection_period"]').val(loanPeriod);
      $("#lbl_collection_period_unit").text($("#lbl_loan_period_unit").text());
    }

    updateDateConstraints(
      product.collection_period_type,
      product.collection_date_type,
    );
    calculateSummary();
  }

  /**
   * Updates the Product Configuration Grid display
   */
  function updateConfigGrid(item, product) {
    $("#conf_penalty_method").text(
      (item.penalty_method || "-")
        .replace(/_/g, " ")
        .replace(/\b\w/g, (c) => c.toUpperCase()),
    );

    let penaltyText = `${item.penalty_percentage}%`;
    if (item.penalty_apply_type) {
      penaltyText += ` per ${item.penalty_apply_type
        .replace(/_/g, " ")
        .replace(/\b\w/g, (c) => c.toUpperCase())}`;
    }
    if (item.penalty_start_after_days)
      penaltyText += ` after ${item.penalty_start_after_days} days`;
    $("#conf_penalty_rate").text(penaltyText);

    $("#conf_saving_status").text(
      product.saving_account_status === "active" ? "Enabled" : "Disabled",
    );
    $("#conf_saving_amount").text(
      item.saving_amount ? Number(item.saving_amount).toFixed(2) : "0.00",
    );
    $("#conf_saving_collection").text(
      (product.saving_collection_type || "-")
        .replace(/_/g, " ")
        .replace(/\b\w/g, (c) => c.toUpperCase()),
    );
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
  }

  // Function to generate Guarantor Tabs
  function generateGuarantorTabs(totalCount, requiredCount) {
    const $tabs = $("#guarantor-tabs");
    const $content = $("#guarantor-tabs-content");
    const $placeholder = $("#guarantors-placeholder");
    const $wrapper = $("#guarantors-content");

    // Hide placeholder and show content wrapper
    if ($placeholder.length) $placeholder.addClass("d-none");
    if ($wrapper.length) $wrapper.removeClass("d-none");

    $tabs.empty();
    $content.empty();

    if (totalCount <= 0) {
      $content.html(
        '<div class="text-center text-muted py-4"><i class="bi bi-check-circle mb-2 fs-4 d-block text-success"></i> No guarantors required for this product.</div>',
      );
      return;
    }

    for (let i = 1; i <= totalCount; i++) {
      const isActive = i === 1 ? "active" : "";
      const isShow = i === 1 ? "show" : "";
      const isRequired = i <= requiredCount;

      // Append Tab Nav Button
      $tabs.append(`
            <li class="nav-item" role="presentation">
                <button class="nav-link nav-link-compact ${i === 1 ? "active" : ""}"
                    id="guarantor-tab-${i}"
                    data-bs-toggle="pill"
                    data-bs-target="#guarantor-content-${i}"
                    type="button"
                    role="tab"
                    title="Guarantor ${i}"
                    aria-controls="guarantor-content-${i}"
                    aria-selected="${i === 1}"
                    style="border: none; background: transparent; padding: 10px 15px; border-bottom: ${i === 1 ? "2px solid #144bb8" : "2px solid transparent"}; color: ${i === 1 ? "#144bb8" : "#6c757d"}; font-weight: bold;">
                    <span class="fs-6 d-flex align-items-center">G${i} ${isRequired ? '<span class="text-danger ms-1" style="font-size:20px; line-height: 0;">&bull;</span>' : ""}</span>
                </button>
            </li>
        `);

      // Tab Content
      $content.append(`
            <div class="tab-pane fade ${i === 1 ? "show active" : ""}" id="guarantor-content-${i}" role="tabpanel">
                <div class="bg-white rounded-4 pt-3 pb-4">
                    <div class="d-flex justify-content-between align-items-start mb-5 pb-4 border-bottom border-light">
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-person-vcard fs-4"></i>
                            </div>
                            <div>
                                <h6 class="text-dark fw-bold mb-1 fs-5">Guarantor ${i} Details</h6>
                                <span class="text-muted small">Verification and Identity summary</span>
                            </div>
                        </div>
                        ${isRequired ? '<span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3 py-2 fw-bold" style="font-size: 0.8rem;">Required</span>' : '<span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary px-3 py-2 fw-bold" style="font-size: 0.8rem;">Optional</span>'}
                    </div>
                    
                    <style>
                        /* Custom styles for Guarantor Select2 to look like a standard outline input */
                        .guarantor-select-container .select2-container--bootstrap-5 .select2-selection {
                            border: 1px solid #e2e8f0 !important;
                            border-radius: 10px !important;
                            height: 42px !important;
                            display: flex !important;
                            align-items: center !important;
                            background-color: #fdfdfd !important;
                        }
                        .guarantor-select-container .select2-container--bootstrap-5 .select2-selection__rendered {
                            color: #495057;
                            padding: 5px 12px;
                            font-size: 0.9rem;
                            font-weight: 400;
                        }
                        .guarantor-select-container .select2-container--bootstrap-5 .select2-selection__arrow {
                            height: 36px;
                            right: 10px;
                        }
                        .guarantor-select-container .form-label-simple {
                            font-weight: 600;
                            color: #6c757d;
                            font-size: 0.85rem;
                            margin-bottom: 0.5rem;
                        }
                    </style>
                    <div class="row gx-4 mb-4 guarantor-select-container">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <label class="form-label-simple">Guarantor Type <span class="text-danger">*</span></label>
                            <select class="form-select select2 guarantor-type-select" name="guarantors[${i}][type]" data-index="${i}" ${isRequired ? "required" : ""}>
                                <option value="separate">Separate</option>
                                <option value="guardian">Guardian</option>
                                <option value="cross_customer" class="opt-cross-customer">Cross Customer (Group/Center)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-simple">Select Guarantor <span class="text-danger">*</span></label>
                            <select class="form-select select2 select2-guarantor" name="guarantors[${i}][customer_id]" data-index="${i}" ${isRequired ? "required" : ""}>
                                <option value="">Select Guarantor</option>
                                <!-- Populated by updateGuarantorDropdowns() or initial render -->
                            </select>
                        </div>
                    </div>

                    <!-- Guarantor Preview (Hidden until selected) -->
                    <div class="guarantor-preview d-none mt-4" id="guarantor-preview-${i}">
                        <div class="card border rounded-4 shadow-sm" style="border-color: #e2e8f0 !important; max-width: 850px;">
                            <div class="card-body p-4 p-md-5">
                                <div class="row align-items-center">
                                    <div class="col-md-4 text-center border-end">
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-4 mx-auto position-relative" style="width: 120px; height: 120px; border: 4px solid #f8faff; outline: 1px solid #e2e8f0; overflow: hidden;">
                                            <i class="bi bi-person fs-1 text-secondary g-photo-icon"></i>
                                            <img src="" class="w-100 h-100 object-fit-cover d-none g-photo-img" alt="Guarantor Photo">
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-4 py-2 fw-bold btn-guarantor-kyc d-inline-flex align-items-center text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;" data-index="${i}">
                                            <i class="bi bi-phone me-2"></i> View KYC Profile
                                        </button>
                                    </div>
                                    <div class="col-md-8 ps-md-5 py-2">
                                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-3 border-bottom border-light">
                                            <span class="text-muted fw-bold mb-1 mb-sm-0" style="font-size: 0.75rem; letter-spacing: 0.5px;">FULL LEGAL NAME</span> 
                                            <span class="fw-bold text-dark fs-6 g-name">-</span>
                                        </div>
                                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-3 border-bottom border-light">
                                            <span class="text-muted fw-bold mb-1 mb-sm-0" style="font-size: 0.75rem; letter-spacing: 0.5px;">IDENTITY NUMBER (NIC)</span> 
                                            <span class="fw-bold text-dark fs-6 g-nic">-</span>
                                        </div>
                                         <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-3">
                                            <span class="text-muted fw-bold mb-1 mb-sm-0" style="font-size: 0.75rem; letter-spacing: 0.5px;">CONTACT INFORMATION</span> 
                                            <span class="fw-bold text-dark fs-6 g-contact">-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
         `);
    }

    // Append Hint
    $tabs.append(`
        <li class="nav-item ms-4 align-self-center">
            <span class="text-muted fw-bold" style="font-size: 0.85rem;">G - Guarantor</span>
        </li>
    `);

    // Init Standard Select2 on new elements
    setTimeout(() => {
      $(".select2-guarantor, .guarantor-type-select").each(function () {
        const $this = $(this);
        // Destroy existing Select2 to prevent duplicate value errors and positioning issues
        if ($this.data("select2")) {
          $this.select2("destroy");
        }

        $this.select2({
          theme: "bootstrap-5",
          width: "100%",
          placeholder: $this.hasClass("guarantor-type-select")
            ? "Select Type"
            : "Select Guarantor",
          allowClear: true,
        });
      });

      // Update tab styling on change
      $('button[data-bs-toggle="pill"]')
        .off("shown.bs.tab")
        .on("shown.bs.tab", function (e) {
          // Reset all tabs within guarantor-tabs
          $("#guarantor-tabs").find("button.nav-link").css({
            "border-bottom": "2px solid transparent",
            color: "#6c757d",
          });
          // Set active tab
          $(e.target).css({
            "border-bottom": "2px solid #144bb8",
            color: "#144bb8",
          });
        });
    }, 100);

    // Populate dropdowns initially
    updateGuarantorDropdowns();

    // Update Visibility based on Loan Type
    updateGuarantorVisibility();
  }

  /**
   * Dynamic Loading for Guarantors based on Type
   */
  $(document).on("change", ".guarantor-type-select", function () {
    const $typeSelect = $(this);
    const index = $typeSelect.data("index");
    const type = $typeSelect.val();
    const $targetDropdown = $(
      `select[name="guarantors[${index}][customer_id]"]`,
    );
    const primaryCustomerId = $("#customer_id").val();

    console.log(`Guarantor Type Changed: ${type} for index ${index}`);

    if (type === "separate") {
      // Clear current selection and hide preview
      $targetDropdown.val("").trigger("change.select2");
      $(`#guarantor-preview-${index}`).addClass("d-none");

      // Re-trigger global sync for normal customers
      updateGuarantorDropdowns();
      return;
    }

    if (!type) {
      $targetDropdown
        .empty()
        .append('<option value="">Select Type First</option>')
        .trigger("change.select2");
      $(`#guarantor-preview-${index}`).addClass("d-none");
      return;
    }

    // Clear current selection and hide preview before loading new options
    $targetDropdown.val("").trigger("change.select2");
    $(`#guarantor-preview-${index}`).addClass("d-none");

    // Show loading state
    $targetDropdown
      .empty()
      .append('<option value="">Loading...</option>')
      .trigger("change.select2");

    // Endpoint: /load_customer/{type_id}/{primary_cus_id}
    // 1: Guardian, 2: Separate (All), 3: Cross Customer (Group)
    let endpointType = "2";
    if (type === "guardian") endpointType = "1";
    if (type === "cross_customer") endpointType = "3";

    $.ajax({
      url: `/load_customer/${endpointType}/${primaryCustomerId || 0}`,
      method: "GET",
      success: function (response) {
        $targetDropdown
          .empty()
          .append('<option value="">Select Guarantor</option>');

        if (response.customer && response.customer.length > 0) {
          response.customer.forEach((cus) => {
            const name =
              `${cus.First_Name || ""} ${cus.Last_Name || ""}`.trim();
            const option = $("<option></option>")
              .val(cus.idCustomer)
              .text(`${name} (${cus.Nic || "N/A"})`)
              .attr("data-name", name)
              .attr("data-nic", cus.Nic || "")
              .attr("data-contact", cus.Contact_No || "")
              .attr("data-acc-center-id", cus.acc_center_cus_id || "");

            $targetDropdown.append(option);
          });
        } else {
          $targetDropdown.append('<option value="">No members found</option>');
        }
        $targetDropdown.trigger("change.select2");

        // Re-run validation to disable options that are already selected in other tabs
        disableSelectedGuarantors();
      },
      error: function (xhr) {
        console.error("Failed to load guarantors", xhr);
        $targetDropdown
          .empty()
          .append('<option value="">Error loading</option>')
          .trigger("change.select2");
      },
    });
  });

  // Preview Logic Delegate
  $(document).on("change", ".select2-guarantor", function (e) {
    const $select = $(this);
    const index = $select.data("index");
    const $preview = $(`#guarantor-preview-${index}`);

    // Prevent duplicate guarantors across tabs
    disableSelectedGuarantors();

    // Get selected option
    const $option = $select.find("option:selected");

    if (!$select.val()) {
      $preview.addClass("d-none");
      return;
    }

    const name = $option.data("name") || "-";
    const nic = $option.data("nic") || "-";
    const contact = $option.data("contact") || "-";
    const accCenterId = $option.data("acc-center-id");
    const photo = $option.data("photo");

    $preview.find(".g-name").text(name);
    $preview.find(".g-nic").text(nic);
    $preview.find(".g-contact").text(contact);

    // Update Photo
    const $photoImg = $preview.find(".g-photo-img");
    const $photoIcon = $preview.find(".g-photo-icon");

    if (photo && photo !== "") {
      $photoImg.attr("src", photo).removeClass("d-none");
      $photoIcon.addClass("d-none");
    } else {
      $photoImg.addClass("d-none").attr("src", "");
      $photoIcon.removeClass("d-none");
    }

    // Update KYC button data
    $preview.find(".btn-guarantor-kyc").attr("data-acc-center-id", accCenterId);

    $preview.removeClass("d-none");
  });

  // Guarantor KYC Click
  $(document).on("click", ".btn-guarantor-kyc", function () {
    const accCenterId = $(this).attr("data-acc-center-id");
    if (accCenterId && accCenterId !== "undefined" && accCenterId !== "null") {
      window.openKycPage(accCenterId);
    } else {
      window.showAlert({
        title: "Incomplete Data",
        text: "External ID not available for this guarantor.",
        icon: "warning",
      });
    }
  });

  // Loan Type Change Listener for Guarantors
  $('input[name="loan_type"]').change(updateGuarantorVisibility);

  function updateGuarantorVisibility() {
    const loanType = $('input[name="loan_type"]:checked').val();
    const isIndividual = loanType === "individual";

    $(".opt-cross-customer").each(function () {
      if (isIndividual) {
        $(this).prop("disabled", true).hide();
        const $select = $(this).closest("select");
        if ($select.val() === "cross_customer") {
          $select.val("separate").trigger("change");
        }
      } else {
        $(this).prop("disabled", false).show();
      }
    });
  }

  // Helper to disable selected guarantors in other dropdowns
  function disableSelectedGuarantors() {
    const selectedIds = [];
    $(".select2-guarantor").each(function () {
      const val = $(this).val();
      if (val) {
        selectedIds.push(val);
      }
    });

    let needsReinitOptions = {
      theme: "bootstrap-5",
      width: "100%",
      allowClear: true,
      placeholder: "Select Guarantor",
    };

    $(".select2-guarantor").each(function () {
      const $currentSelect = $(this);
      const currentVal = $currentSelect.val();

      let optionsChanged = false;
      $currentSelect.find("option").each(function () {
        const optionVal = $(this).val();
        if (!optionVal) return; // skip placeholder

        const shouldBeDisabled =
          selectedIds.includes(optionVal) && optionVal !== currentVal;
        if ($(this).prop("disabled") !== shouldBeDisabled) {
          $(this).prop("disabled", shouldBeDisabled);
          optionsChanged = true;
        }
      });

      if (
        optionsChanged &&
        $currentSelect.hasClass("select2-hidden-accessible")
      ) {
        // Reinitialize select2 to reflect disabled state
        needsReinitOptions.dropdownParent = $currentSelect.parent();
        $currentSelect.select2("destroy").select2(needsReinitOptions);
      }
    });
  }

  // Function to calculate and update charges
  function updateCharges() {
    const params = getLoanParameters();

    if (!params.product_id || !window.productsData) return;

    const product = window.productsData.find((p) => p.id == params.product_id);
    // We might not need item for general charges, but if item specific logic exists...
    // Current logic uses product.additional_charges.

    if (!product) return;

    const $chargesTableBody = $("#other_charges_tbody");
    $chargesTableBody.empty();

    const loanAmount = params.loan_amount;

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

  // Function to update required documents list based on product
  function updateProductDocuments(product) {
    const $container = $("#doc-requirements-list");
    const $placeholder = $("#product-documents-list-placeholder");
    const $previewContainer = $("#doc-preview-container");

    $container.empty();
    $previewContainer.html(
      '<div class="text-center py-5 text-muted small" id="doc-preview-empty">Select a file to view its preview here.</div>',
    );

    if (!product) {
      $placeholder.removeClass("d-none");
      return;
    }

    $placeholder.addClass("d-none");

    if (
      !product.required_documents ||
      product.required_documents.length === 0
    ) {
      $container.append(`
                <div class="text-center py-4 border rounded-3 bg-light">
                    <i class="bi bi-info-circle mb-2 fs-4 d-block text-primary"></i> 
                    <span class="text-muted small">No specific documents required for this product.</span>
                </div>
            `);
      return;
    }

    $.each(product.required_documents, function (index, doc) {
      const isRequired = doc.required_status == 1;
      const safeId =
        "doc_" + doc.name.replace(/[^a-z0-9]/gi, "_").toLowerCase();

      $container.append(`
            <div class="document-item mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="fw-bold text-dark text-uppercase m-0" style="font-size: 0.8rem;">
                        ${doc.name} ${isRequired ? '<span class="text-danger">*</span>' : ""}
                    </label>
                    <span class="badge border border-primary border-opacity-25 bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 d-none d-flex align-items-center" style="font-size: 0.7rem;" id="status_${safeId}">
                        <i class="bi bi-check-circle me-1"></i> Done
                    </span>
                </div>
                
                <div class="d-flex align-items-center gap-2">
                    <div class="input-group bg-white border rounded flex-grow-1" style="border-color: #e2e8f0 !important; height: 38px;">
                        <label class="input-group-text bg-transparent border-0 border-end doc-upload-label text-truncate d-flex align-items-center m-0" style="cursor: pointer; color: #1e293b; font-weight: 500; font-size: 0.85rem;" for="${safeId}">
                            <i class="bi bi-upload me-2 opacity-75"></i> Choose File
                        </label>
                        <input type="file" class="form-control d-none product-doc-input" 
                            id="${safeId}" 
                            name="loan_documents[${doc.name}]" 
                            data-doc-name="${doc.name}"
                            accept=".pdf,.jpg,.jpeg,.png"
                            ${isRequired ? "required" : ""}>
                        <input type="text" class="form-control bg-transparent border-0 text-muted shadow-none doc-name-preview fst-italic ps-2" 
                            readonly placeholder="No file chosen" style="font-size: 0.85rem; pointer-events: none; text-overflow: ellipsis; overflow: hidden; white-space: nowrap; height: 100%;">
                    </div>
                    <button type="button" class="btn btn-light border rounded btn-clear-doc text-muted hover-danger transition-all duration-200 disabled flex-shrink-0 d-flex align-items-center justify-content-center" style="border-color: #e2e8f0 !important; width: 38px; height: 38px; padding: 0;" title="Clear">
                        <i class="bi bi-trash" style="font-size: 1.1rem;"></i>
                    </button>
                </div>
                <div class="text-muted mt-1 ps-1" style="font-size: 0.7rem;">
                    <i class="bi bi-info-circle me-1"></i> Accepted formats: PDF, JPG, PNG (Max 5MB)
                </div>
            </div>
        `);
    });
  }

  // Helper to format file size
  function formatBytes(bytes, decimals = 2) {
    if (!+bytes) return "0 Bytes";
    const k = 1024;
    const dm = decimals < 0 ? 0 : decimals;
    const sizes = ["Bytes", "KB", "MB", "GB", "TB"];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`;
  }

  // Event handlers for dynamic documents
  $(document).on("click", ".doc-upload-label", function (e) {
    // Label inherently triggers input, just prevent default if not needed, but here it's fine.
  });

  $(document).on("change", ".product-doc-input", function () {
    const file = this.files.length > 0 ? this.files[0] : null;
    const $parentItem = $(this).closest(".document-item");
    const $namePreview = $parentItem.find(".doc-name-preview");
    const $clearBtn = $parentItem.find(".btn-clear-doc");
    const safeId = $(this).attr("id");
    const docName = $(this).data("doc-name");
    const $statusBadge = $(`#status_${safeId}`);

    const $previewContainer = $("#doc-preview-container");
    const previewId = `preview_${safeId}`;

    if (file) {
      $namePreview
        .val(file.name)
        .removeClass("text-muted text-opacity-50 fst-italic")
        .addClass("text-dark fw-medium");
      $clearBtn.removeClass("disabled text-muted").addClass("text-danger");
      $statusBadge.removeClass("d-none");

      // Remove empty state if present
      $("#doc-preview-empty").remove();

      // Check if preview already exists for this input
      let $existingPreview = $(`#${previewId}`);

      let iconHtml =
        '<i class="bi bi-file-earmark fs-3 text-muted opacity-50"></i>';
      let fileType = file.type.toLowerCase();

      if (fileType.includes("pdf")) {
        iconHtml =
          '<i class="bi bi-file-earmark-pdf fs-3" style="color: #cbd5e1;"></i> <div class="position-absolute bottom-0 start-50 translate-middle-x pb-1 mb-1 fw-bold text-muted" style="font-size: 0.55rem;">PDF</div>';
      } else if (fileType.includes("image")) {
        iconHtml =
          '<i class="bi bi-file-earmark-image fs-3" style="color: #cbd5e1;"></i> <div class="position-absolute bottom-0 start-50 translate-middle-x pb-1 mb-1 fw-bold text-muted" style="font-size: 0.55rem;">IMG</div>';
      }

      const previewHtml = `
            <div class="bg-white rounded-3 p-3 d-flex align-items-center shadow-sm transition-all" id="${previewId}" style="width: 250px; border: 1px solid #e2e8f0; height: 100px;">
                <div class="bg-light rounded d-flex align-items-center justify-content-center position-relative me-3 border doc-preview-trigger hover-opacity-75 transition-all" style="width: 54px; height: 68px; flex-shrink: 0; cursor: pointer; border-color: #e2e8f0 !important;" title="Click to view file" data-target="${safeId}">
                    ${iconHtml}
                </div>
                <div class="flex-grow-1 min-w-0 d-flex flex-column justify-content-center h-100">
                    <h6 class="text-dark fw-bold mb-1 text-truncate doc-preview-trigger cursor-pointer hover-text-primary transition-all" style="font-size: 0.85rem;" title="Click to view file" data-target="${safeId}">${docName}</h6>
                    <div class="text-muted mb-2" style="font-size: 0.7rem;">${formatBytes(file.size)}</div>
                    <a href="javascript:void(0)" class="text-danger fw-bold text-decoration-none remove-preview-btn" style="font-size: 0.75rem;" data-target="${safeId}">Remove</a>
                </div>
            </div>
        `;

      if ($existingPreview.length) {
        $existingPreview.replaceWith(previewHtml);
      } else {
        $previewContainer.append(previewHtml);
      }
    } else {
      // Reset state
      $namePreview
        .val("")
        .attr("placeholder", "No file chosen")
        .addClass("text-muted text-opacity-50 fst-italic")
        .removeClass("text-dark fw-medium");
      $clearBtn.addClass("disabled text-muted").removeClass("text-danger");
      $statusBadge.addClass("d-none");

      // Remove preview
      $(`#${previewId}`).remove();

      // Check if container is empty
      if ($previewContainer.children().length === 0) {
        $previewContainer.html(
          '<div id="doc-preview-empty" class="text-center w-100 mt-4"><div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3 mx-auto" style="width: 50px; height: 50px; border: 1px solid #e2e8f0;"><i class="bi bi-eye text-muted fs-4"></i></div><div class="preview-empty text-muted small fw-medium">Select file to preview</div></div>',
        );
      }
    }
  });

  $(document).on("click", ".remove-preview-btn", function (e) {
    e.stopPropagation();
    const targetId = $(this).data("target");
    const $input = $(`#${targetId}`);
    if ($input.length) {
      // Clear the file input
      $input.val("");
      // Trigger change event to update UI and remove preview card
      $input.trigger("change");
    }
  });

  $(document).on("click", ".btn-clear-doc", function (e) {
    e.stopPropagation();
    if ($(this).hasClass("disabled")) return;

    const $parentItem = $(this).closest(".document-item");
    const $input = $parentItem.find(".product-doc-input");

    if ($input.length) {
      // Clear the file input
      $input.val("");
      // Trigger change event to update UI and remove preview card
      $input.trigger("change");
    }
  });

  // Document Preview Modal Trigger
  $(document).on("click", ".doc-preview-trigger", function (e) {
    e.preventDefault();
    const targetId = $(this).data("target");
    const fileInput = document.getElementById(targetId);

    if (fileInput && fileInput.files && fileInput.files.length > 0) {
      const file = fileInput.files[0];
      const fileType = file.type.toLowerCase();
      const $previewContent = $("#documentPreviewContent");
      const $modalTitle = $("#documentPreviewModalTitle");

      $previewContent.empty();
      $modalTitle.text(file.name);

      const fileUrl = URL.createObjectURL(file);

      if (fileType.includes("image")) {
        $previewContent.html(
          `<img src="${fileUrl}" class="img-fluid rounded" style="max-height: 65vh; object-fit: contain;" alt="Document Preview">`,
        );
      } else if (fileType.includes("pdf")) {
        $previewContent.html(
          `<iframe src="${fileUrl}" width="100%" height="600px" style="border: none; border-radius: 8px;"></iframe>`,
        );
      } else {
        $previewContent.html(
          `<div class="alert alert-warning">Preview not available for this file type.</div>`,
        );
      }

      const previewModal = new bootstrap.Modal(
        document.getElementById("documentPreviewModal"),
      );
      previewModal.show();

      // Clean up object URL when modal is hidden to prevent memory leaks
      $("#documentPreviewModal").one("hidden.bs.modal", function () {
        URL.revokeObjectURL(fileUrl);
        $previewContent.empty();
      });
    }
  });

  // -------------------------------------------------------------------------
  // WEEKDAY SELECTION HANDLER
  // -------------------------------------------------------------------------
  $("#collection_day_select").on("change", function () {
    // -------------------------------------------------------------------------
    // CRITICAL: Only apply weekday constraints if the selector is VISIBLE.
    // If hidden (e.g., Daily/Monthly), the enablement logic is handled strictly
    // by updateDateConstraints() to avoid accidentally disabling all dates.
    // -------------------------------------------------------------------------
    if (!$("#day_select_wrapper").is(":visible")) return;

    const selectedValue = $(this).val(); // 0-6 or first_week_1, etc.

    if (window.fpInstance) {
      if (selectedValue && selectedValue !== "") {
        let dayIndex = null;
        let weekN = null;

        if (selectedValue.includes("_week_")) {
          const parts = selectedValue.split("_week_");
          const weekWord = parts[0];
          const dayNamePart = parts[1]; // e.g. "monday"

          // Map day name to flatpickr index (0-6)
          const dayMap = {
            sunday: 0,
            monday: 1,
            tuesday: 2,
            wednesday: 3,
            thursday: 4,
            friday: 5,
            saturday: 6,
          };
          dayIndex = dayMap[dayNamePart];

          switch (weekWord) {
            case "first":
              weekN = 1;
              break;
            case "second":
              weekN = 2;
              break;
            case "third":
              weekN = 3;
              break;
            case "fourth":
              weekN = 4;
              break;
          }
        } else {
          const dayMap = {
            sunday: 0,
            monday: 1,
            tuesday: 2,
            wednesday: 3,
            thursday: 4,
            friday: 5,
            saturday: 6,
          };
          dayIndex = dayMap[selectedValue];
        }

        // Enable logic (restricted to specific day and collection status)
        window.fpInstance.set("enable", [
          function (date) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            if (date < today) return false;
            if (date.getDay() !== dayIndex) return false;
            if (!isCollectionDayEnabled(date)) return false;

            if (weekN) {
              const weekOccurrence = Math.floor((date.getDate() - 1) / 7) + 1;
              return weekOccurrence === weekN;
            }

            return true;
          },
        ]);
      } else {
        // For Weekly products: Force empty calendar until a day is picked
        window.fpInstance.set("enable", []);
      }

      window.fpInstance.set("minDate", "today");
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

  /**
   * Reads and returns current loan configuration from the form.
   * Useful for AJAX calls that require the latest state.
   */
  function getLoanParameters() {
    return {
      loan_amount: parseFloat($("#input_loan_amount").val()) || 0,
      interest_rate: parseFloat($("#input_interest_rate").val()) || 0,
      loan_period: parseFloat($("#input_loan_period").val()) || 0,
      collection_period: parseFloat($("#input_collection_period").val()) || 0,
      product_id: $("#product_id").val() || "",
      product_item_id: $("#product_item_id").val() || "",
      disbursement_charge_mode:
        $("#c_disbursement_charges_select").val() || "deduct_from_disbursement",
      first_collection_date: $("#first_collection_date").val() || "",
    };
  }

  const calculateSummary = debounce(function () {
    const params = getLoanParameters();

    // Immediate UI update for Capital
    $("#c_loan_capital").text(
      params.loan_amount.toLocaleString("en-US", {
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
      data: params,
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
        $("#c_installment_charges").text(
          (response.installment_charges || "0.00") + " LKR",
        );
        $("#c_saving_total").text(response.saving_total + " LKR");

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
  }, 500);

  // -------------------------------------------------------------------------
  // SCHEDULE GENERATION
  // -------------------------------------------------------------------------
  // Initially hide the table
  $("#section-schedule .table-responsive").hide();

  // Reusable function for generating schedule
  const generateSchedule = debounce(function () {
    const params = getLoanParameters();

    if (
      !params.loan_amount ||
      !params.interest_rate ||
      !params.loan_period ||
      !params.collection_period ||
      !params.first_collection_date ||
      !params.product_id
    ) {
      console.log("Schedule generation skipped: missing required fields.");
      $("#section-schedule .table-responsive").slideUp();
      return;
    }

    const $btn = $("#btn_generate_schedule");
    const originalBtnText =
      '<i class="bi bi-arrow-repeat me-1"></i> Generate Schedule';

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
      data: params,
      success: function (response) {
        if (response.error) {
          console.warn("Schedule gen error:", response.error);
          return;
        }

        const $tbody = $("#schedule_tbody");
        $tbody.empty();

        if (response.length > 0) {
          // Initialize or re-initialize DataTable
          if ($.fn.DataTable.isDataTable("#schedule_table")) {
            $("#schedule_table").DataTable().clear().destroy();
          }

          $.each(response, function (index, row) {
            $tbody.append(`
              <tr class="small">
                <td class="py-1">${row.no}</td>
                <td class="py-1">${row.due_date}</td>
                <td class="py-1">${row.collection_date}</td>
                <td class="py-1">${row.capital}</td>
                <td class="py-1">${row.interest}</td>
                <td class="py-1">${row.saving}</td>
                <td class="py-1">${row.charges}</td>
                <td class="py-1 fw-bold text-dark">${row.total_due}</td>
              </tr>
            `);
          });

          $("#schedule_table").DataTable({
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            responsive: true,
            autoWidth: false,
            order: [[0, "asc"]], // Order by 'No' column ascending
            language: {
              search: "",
              searchPlaceholder: "Search Schedule...",
              lengthMenu: "_MENU_ per page",
              info: "Showing _START_ to _END_ of _TOTAL_ installments",
              infoEmpty: "No installments available",
              zeroRecords: "No matching installments found",
            },
          });

          // Calculate and Update Total Surcharges
          let totalSurcharges = 0;
          $.each(response, function (index, row) {
            // Extract numeric value from 'charges' string (e.g., "150.00")
            let chargeValue = parseFloat(row.charges.replace(/,/g, ""));
            if (!isNaN(chargeValue)) {
              totalSurcharges += chargeValue;
            }
          });
          $("#total_estimated_surcharges").text(
            totalSurcharges.toFixed(2) + " LKR",
          );

          $("#section-schedule .table-responsive").slideDown(); // Show the table
        } else {
          if ($.fn.DataTable.isDataTable("#schedule_table")) {
            $("#schedule_table").DataTable().clear().destroy();
          }
          $tbody.html(
            '<tr><td colspan="8" class="text-center text-muted">No schedule generated</td></tr>',
          );
          $("#section-schedule .table-responsive").slideDown();
        }
      },
      error: function (xhr) {
        console.error("Schedule generation failed", xhr);
        const errorMsg = xhr.responseJSON
          ? xhr.responseJSON.message
          : "Internal Server Error";
        if (typeof Swal !== "undefined") {
          Swal.fire({
            icon: "error",
            title: "Generation Failed",
            text: errorMsg,
          });
        }
      },
      complete: function () {
        $btn.prop("disabled", false).html(originalBtnText);
      },
    });
  }, 600); // 600ms debounce

  // Manual Trigger
  $("#btn_generate_schedule").click(function () {
    const params = getLoanParameters();
    let isValid = true;

    // Reset styles
    $(".is-invalid").removeClass("is-invalid");
    $("#date-error").hide();

    if (!params.first_collection_date) {
      $("#first_collection_date").addClass("is-invalid");
      $("#date-error").show();
      isValid = false;
    }

    const requiredFields = [
      { id: "#input_loan_amount", val: params.loan_amount },
      { id: "#input_interest_rate", val: params.interest_rate },
      { id: "#input_loan_period", val: params.loan_period },
      { id: "#input_collection_period", val: params.collection_period },
      { id: "#product_id", val: params.product_id },
    ];

    requiredFields.forEach((f) => {
      if (!f.val || f.val <= 0) {
        $(f.id).addClass("is-invalid");
        isValid = false;
      }
    });

    if (!isValid) {
      const alertOptions = {
        icon: "warning",
        title: "Incomplete Data",
        text: "Please fill all required fields before generating the schedule.",
      };
      if (typeof window.Toast !== "undefined") {
        window.Toast.fire(alertOptions);
      } else if (typeof Swal !== "undefined") {
        Swal.fire(alertOptions);
      }
      return;
    }

    generateSchedule();
  });

  // Auto Trigger on Inputs Change
  $(
    "#input_loan_amount, #input_interest_rate, #input_loan_period, #input_collection_period, #first_collection_date, #c_disbursement_charges_select",
  ).on("input change blur", function () {
    const $this = $(this);
    const id = $this.attr("id");

    // Enforce Max Value
    const val = parseFloat($this.val());
    const max = parseFloat($this.attr("max"));
    if (!isNaN(val) && !isNaN(max) && val > max) {
      $this.val(max);
    }

    // Clear validation state
    if ($this.val()) {
      $this.removeClass("is-invalid");
      if (id === "first_collection_date") {
        $("#date-error").hide();
      }
    }

    // Sync Collection Period if hidden
    const $colPeriodContainer = $("#input_collection_period").closest(
      ".col-md-6",
    );
    if ($colPeriodContainer.is(":hidden")) {
      $("#input_collection_period").val($("#input_loan_period").val());
    }

    // Trigger updates
    if (id === "c_disbursement_charges_select") {
      calculateSummary();
    } else if (id === "input_loan_amount" || id === "input_collection_period") {
      updateCharges();
    } else {
      calculateSummary();
    }

    generateSchedule();
  });

  // Auto Trigger on Product Change
  $('select[name="product_id"]').on("change", function () {
    // Delay slightly to allow product details (like interest rate bounds) to populate first if needed
    // But since `generateSchedule` is debounced, it should be fine.
    generateSchedule();
  });

  // -------------------------------------------------------------------------
  // FORM SUBMISSION VALIDATION & AJAX HANDLER
  // -------------------------------------------------------------------------
  if (typeof window.handleAjaxFormSubmission === "function") {
    // Add a slight delay or just let it bind normally, event delegation means it runs after direct bindings unless stopped.
    window.handleAjaxFormSubmission("#loan-form");
  }

  // VALIDATION FIX: Handle hidden inputs in tabs
  // Intercept the invalid event to switch tabs automatically
  document.addEventListener(
    "invalid",
    (function () {
      return function (e) {
        // Prevent default browser popup to handle it manually (optional, but we want to focus)
        // e.preventDefault();

        // Find the invalid element
        var $el = $(e.target);

        // Check if it's inside a hidden tab pane
        var $hiddenTab = $el.closest(".tab-pane");

        if ($hiddenTab.length > 0 && !$hiddenTab.hasClass("active")) {
          // Find the tab button that targets this pane
          var tabId = $hiddenTab.attr("id");
          var $tabBtn = $('[data-bs-target="#' + tabId + '"]');

          if ($tabBtn.length > 0) {
            // Activate the tab using native Bootstrap 5 API
            const tabTrigger = new bootstrap.Tab($tabBtn[0]);
            tabTrigger.show();

            // Wait slightly for transition then focus
            setTimeout(function () {
              // If it's a select2, open it
              if ($el.hasClass("select2-hidden-accessible")) {
                $el.select2("open");
              } else {
                $el.focus();
              }
            }, 200);
          }
        }
      };
    })(),
    true,
  );

  // -------------------------------------------------------------------------
  // BANK MODAL LOGIC
  // -------------------------------------------------------------------------

  // Show Modal
  $("#btn-show-add-bank-loan").click(function () {
    $("#addBankModalLoan").modal("show");
  });

  // Safely destroy and remove global classes to prevent duplication
  const $bankSelect = $("#loan_new_bank_name");
  const $branchSelect = $("#loan_new_branch");

  if ($bankSelect.hasClass("select2-hidden-accessible")) {
    $bankSelect.select2("destroy");
  }
  $bankSelect.removeClass("select2 form-select");

  if ($branchSelect.hasClass("select2-hidden-accessible")) {
    $branchSelect.select2("destroy");
  }
  $branchSelect.removeClass("select2 form-select");

  $bankSelect.select2({
    theme: "bootstrap-5",
    width: "100%",
    dropdownParent: $("#addBankModalLoan"),
    placeholder: "Search & Select Bank",
    allowClear: true,
  });

  // Handle Bank Change -> Load Branches
  $bankSelect.on("change", function () {
    const bankCode = $(this).val();

    if ($branchSelect.hasClass("select2-hidden-accessible")) {
      $branchSelect.select2("destroy");
    }
    $branchSelect.val(null);

    if (!bankCode) {
      $branchSelect.prop("disabled", true);
      return;
    }

    $branchSelect.prop("disabled", false).select2({
      theme: "bootstrap-5",
      width: "100%",
      dropdownParent: $("#addBankModalLoan"),
      placeholder: "Search & Select Branch",
      allowClear: true,
      ajax: {
        url: `/lk-live/banks/${bankCode}/branches`,
        dataType: "json",
        delay: 250,
        data: function (params) {
          return {
            q: params.term,
          };
        },
        processResults: function (data) {
          return {
            results: data.results,
          };
        },
        cache: true,
      },
    });
  });

  // Save New Bank Handler
  $("#loanSaveNewBankBtn").click(function () {
    const $btn = $(this);
    const customerId = $('select[name="customer_id"]').val();

    if (!customerId) {
      window.showAlert({
        title: "Missing Customer",
        text: "Please select a customer first.",
        icon: "warning",
      });
      return;
    }

    const bankData = {
      customer_id: customerId,
      bank_name:
        $("#loan_new_bank_name option:selected").data("name") ||
        $("#loan_new_bank_name option:selected").text().split(" (")[0],
      bank_code: $("#loan_new_bank_name").val(),
      branch:
        $("#loan_new_branch option:selected").data("branch_name") ||
        $("#loan_new_branch option:selected").text().split(" (")[0],
      branch_code: $("#loan_new_branch").val(),
      account_number: $("#loan_new_account_number").val(),
      account_name: $("#loan_new_account_name").val(),
    };

    // Simple validation
    if (
      !bankData.bank_code ||
      !bankData.branch_code ||
      !bankData.account_number ||
      !bankData.account_name
    ) {
      window.showAlert({
        title: "Incomplete Data",
        text: "Please fill all bank details.",
        icon: "warning",
      });
      return;
    }

    $btn
      .prop("disabled", true)
      .html(
        '<span class="spinner-border spinner-border-sm me-1"></span> Saving...',
      );

    $.ajax({
      url: "/save-bank-details-single",
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
      },
      data: bankData,
      success: function (response) {
        if (response.success) {
          window.showAlert({
            title: "Success",
            text: response.message,
            icon: "success",
          });

          // Update main bank dropdown
          const $mainBankSelect = $('select[name="bank_account_id"]');
          const newOption = new Option(
            `${bankData.bank_name} - ${bankData.account_number} (${bankData.account_name})`,
            response.external_id || response.id,
            true,
            true,
          );
          $mainBankSelect.append(newOption).trigger("change");

          // Close modal and reset
          $("#addBankModalLoan").modal("hide");
          $("#loan_new_bank_name").val(null).trigger("change");
          $("#loan_new_account_number").val("");
          $("#loan_new_account_name").val("");
        } else {
          window.showAlert({
            title: "Error",
            text: response.message,
            icon: "error",
          });
        }
      },
      error: function (xhr) {
        console.error("Failed to save bank", xhr);
        window.showAlert({
          title: "Error",
          text: xhr.responseJSON
            ? xhr.responseJSON.message
            : "Failed to save bank details.",
          icon: "error",
        });
      },
      complete: function () {
        $btn.prop("disabled", false).text("Save Account");
      },
    });
  });
});
