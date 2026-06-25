import * as bootstrap from "bootstrap";
$(document).ready(function () {
  $.ajaxSetup({
    headers: {
      "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
  });

  var table = $("#customer-table").DataTable({
    processing: true,
    serverSide: true,
    // scrollX: false, // Removed to allow responsive helper to work better
    ajax: {
      url: customerIndexRoute,
      data: function (d) {
        if (typeof isHeadOffice !== "undefined" && isHeadOffice) {
          d.branch_id = $("#filter-branch").val();
        }
        d.route_id = $("#filter-route").val();
        d.customer_code = $("#filter-code").val();
        d.nic = $("#filter-nic").val();
        d.status = $("#filter-status").val();
      },
    },
    columns: [
      {
        data: "DT_RowIndex",
        name: "DT_RowIndex",
        orderable: false,
        searchable: false,
      },
      {
        data: "identity",
        name: "full_name", // We search by full_name usually
      },
      {
        data: "status_details",
        name: "status",
        orderable: false,
        searchable: false,
        className: "text-center",
      },
      {
        data: "contact_points",
        name: "contact_no",
        orderable: false,
      },
      {
        data: "location_context",
        name: "route.route_name",
        orderable: false,
      },
      {
        data: "action",
        name: "action",
        orderable: false,
        searchable: false,
        className: "text-end",
      },
    ],
    language: {
      search: "_INPUT_",
      searchPlaceholder: "Search customers...",
      emptyTable: "No customers found",
    },
    // Updated DOM for better styling match
    dom: '<"d-flex justify-content-between align-items-center mb-3"Bf><"table-responsive"t><"d-flex justify-content-between align-items-center mt-3"ip>',
    buttons: [],
    drawCallback: function () {
      // Re-initialize tooltips on draw
      var tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]'),
      );
      var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
      });
    },
  });

  // Status Toggle
  $(document).on("change", ".status-toggle", function () {
    var status = $(this).prop("checked") ? "Active" : "Inactive";
    var id = $(this).data("id");

    if (typeof customerStatusUpdateRoute !== "undefined") {
      $.ajax({
        type: "POST",
        dataType: "json",
        url: customerStatusUpdateRoute,
        data: {
          status: status,
          customer_id: id,
        },
        success: function (data) {
          // Toast usually defined globally or via library
          if (typeof Toast !== "undefined") {
            Toast.fire({
              icon: "success",
              title: data.message || "Status updated successfully",
            });
          } else {
            alert("Status updated successfully");
          }
          table.draw();
        },
        error: function (data) {
          if (typeof Toast !== "undefined") {
            Toast.fire({
              icon: "error",
              title: "Error updating status",
            });
          } else {
            alert("Error updating status");
          }
          $(this).prop("checked", !$(this).prop("checked"));
        },
      });
    } else {
      alert("Status update route not defined");
    }
  });

  // Filter Trigger
  $("#filter-route, #filter-status").on("change", function () {
    table.draw();
  });

  $("#filter-branch").on("change", function () {
    var branchId = $(this).val();
    if (branchId && typeof getRoutesByBranchRoute !== "undefined") {
      $.ajax({
        url: getRoutesByBranchRoute,
        type: "GET",
        data: { branch_id: branchId },
        success: function (routes) {
          var routeSelect = $("#filter-route");
          var label = "Route / Region"; // Fallback or use a variable if available
          routeSelect.empty().append('<option value="">All ' + label + 's</option>');
          routes.forEach(function (route) {
            routeSelect.append(
              `<option value="${route.id}">${route.route_name}</option>`,
            );
          });
          table.draw();
        },
        error: function () {
          console.error("Failed to fetch routes for branch:", branchId);
          table.draw();
        },
      });
    } else {
      table.draw();
    }
  });

  // Debounce text inputs
  let timeout = null;
  $("#filter-code, #filter-nic").on("input", function () {
    clearTimeout(timeout);
    timeout = setTimeout(function () {
      table.draw();
    }, 500);
  });

  // Delete Trigger
  $(document).on("click", ".js-delete-customer", function (e) {
    e.preventDefault();
    var url = $(this).data("url");

    // Check if showConfirmDialog is available (custom helper)
    if (typeof window.showConfirmDialog === "function") {
      window.showConfirmDialog({
        title: "Delete customer?",
        text: "Are you sure you want to delete this customer? This action cannot be undone.",
        icon: "error",
        confirmButtonText: "Delete",
        cancelButtonText: "Cancel",
        onConfirm: function () {
          submitDeleteForm(url);
        },
      });
    } else {
      if (confirm("Are you sure you want to delete this customer?")) {
        submitDeleteForm(url);
      }
    }
  });

  function submitDeleteForm(url) {
    var form = $("<form>", {
      method: "POST",
      action: url,
    });
    form.append(
      $("<input>", {
        type: "hidden",
        name: "_method",
        value: "DELETE",
      }),
    );
    form.append(
      $("<input>", {
        type: "hidden",
        name: "_token",
        value: $('meta[name="csrf-token"]').attr("content"),
      }),
    );
    $("body").append(form);
    form.submit();
  }

  // View Customer Trigger (Modal)
  $(document).on("click", ".js-view-customer", function () {
    var id = $(this).data("id");
    var modalEl = document.getElementById("viewCustomerModal");
    var contentBody = $("#customerModalContent");

    if (!modalEl) {
      console.error("Modal #viewCustomerModal not found.");
      return;
    }

    var modal = new bootstrap.Modal(modalEl);

    // Show spinner
    contentBody.html(`
        <div class="text-center p-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading customer details...</p>
        </div>
    `);

    modal.show();

    // Fetch Content
    // We can use the generic 'show' route /customers/{id} which should return a view or JSON.
    // However, usually 'show' returns the full page. We might need a partial or JSON.
    // If we request JSON, we can render it on client side (like pending approval does).
    // Let's try fetching the HTML partial if implemented, or JSON.
    // Note: The previous side-drawer implementation fetched `/customers/${id}`.
    // If `CustomerController@show` returns a full page `view('pages.Customers.ViewCustomer')`, loading it in modal might include header/footer.
    // We should probably check `CustomerController@show` or create a specific API/partial route.
    // For now, let's assume `customers.show` can return a partial if requested via AJAX or we modify it.
    // Or we can simple render the data ourselves if we get JSON.

    $.ajax({
      url: "/customers/" + id, // Standard REST show
      type: "GET",
      dataType: "json", // Expect JSON to client-side render
      success: function (response) {
        if (response.item || response.customer) {
          // adjust based on actual response structure
          var data = response.item || response.customer;
          renderCustomerDetails(data, contentBody);
        } else {
          // Fallback if it returns HTML or unexpected format
          // contentBody.html(response);
          // If the controller returns a view, passing 'dataType: json' might fail or return HTML string.
          // If it returns HTML string, we can inject it, but we need to ensure it's a partial.
          // Let's assume for this "pending approval style" request, we want to RENDER the data cleanly.
          // So getting JSON is best.
          // If controller returns view, we might need to adjust controller.
          // Let's try to handle both or fail gracefully.
          console.log("Response:", response);
          contentBody.html(
            '<div class="alert alert-warning">Response format not supported yet.</div>',
          );
        }
      },
      error: function (xhr, status, error) {
        // If standard `show` returns HTML view (non-JSON), it will trigger error here if we asked for JSON??
        // Actually if we asked for JSON and got HTML, parser error.
        // Let's try to handle if it is simply returning HTML (partial).
        if (xhr.status == 200 && xhr.responseText) {
          // Maybe it returned HTML?
          contentBody.html(xhr.responseText);
        } else {
          contentBody.html(`
                <div class="text-center p-5 text-danger">
                    <i class="bi bi-exclamation-circle display-1"></i>
                    <p class="mt-3 fw-bold">Failed to load details.</p>
                </div>
            `);
        }
      },
    });
  });

  function renderCustomerDetails(data, container) {
    // Basic Renderer similar to Pending Approval
    var html = `
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h6 class="mb-0 fw-bold text-uppercase text-secondary small ls-wider">Basic Information</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                     <div class="col-md-6 border-end">
                         ${detailRow("Full Name", (data.title || "") + " " + (data.first_name || "") + " " + (data.last_name || ""))}
                         ${detailRow("NIC", data.nic_number || data.new_nic || "-")}
                         ${detailRow("Date of Birth", data.dob || "-")}
                         ${detailRow("Gender", data.gender || "-")}
                         ${detailRow("Civil Status", data.civil_status || "-")}
                     </div>
                     <div class="col-md-6 ps-md-4">
                         ${detailRow("Address", data.address || "-")}
                         ${detailRow("Contact No", data.contact_no || "-")}
                         ${detailRow("Route", data.route ? data.route.route_name : "-")}
                         ${detailRow("Center", data.center ? data.center.center_name : "-")}
                     </div>
                </div>
            </div>
        </div>
      `;
    // We can add more sections (Occupations, Banks) if data includes them.

    container.html(html);
  }

  function detailRow(label, value) {
    return `
        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom border-light">
            <span class="text-secondary small">${label}</span>
            <span class="fw-bold text-dark small text-end">${value}</span>
        </div>
      `;
  }

  // Map Variables
  let locMap, locMarker;

  function initLocationMap(lat, lng) {
    const center = [lat || 7.8731, lng || 80.7718]; // Default to SL center
    const zoom = lat && lng ? 16 : 8;

    if (!locMap) {
      locMap = L.map('locationMap').setView(center, zoom);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
      }).addTo(locMap);

      locMarker = L.marker(center, { draggable: true }).addTo(locMap);

      locMarker.on('dragend', function() {
        const pos = locMarker.getLatLng();
        $("#loc-latitude").val(pos.lat.toFixed(15));
        $("#loc-longitude").val(pos.lng.toFixed(15));
      });

      locMap.on('click', function(e) {
        locMarker.setLatLng(e.latlng);
        $("#loc-latitude").val(e.latlng.lat.toFixed(15));
        $("#loc-longitude").val(e.latlng.lng.toFixed(15));
      });
    } else {
      locMap.setView(center, zoom);
      locMarker.setLatLng(center);
    }
    
    setTimeout(() => locMap.invalidateSize(), 300);
  }

  // Update marker from input
  function updateMarkerFromInput() {
    const lat = parseFloat($("#loc-latitude").val());
    const lng = parseFloat($("#loc-longitude").val());
    if (!isNaN(lat) && !isNaN(lng)) {
      const pos = [lat, lng];
      locMarker.setLatLng(pos);
      locMap.setView(pos);
    }
  }

  $("#loc-latitude, #loc-longitude").on("input", updateMarkerFromInput);

  // Capture Location Trigger - Open Modal
  $(document).on("click", ".js-update-location", function () {
    var id = $(this).data("id");
    var latitude = $(this).data("lat");
    var longitude = $(this).data("lng");

    $("#loc-customer-id").val(id);
    $("#loc-latitude").val(latitude || "");
    $("#loc-longitude").val(longitude || "");

    var locationModal = new bootstrap.Modal(
      document.getElementById("locationModal"),
    );
    locationModal.show();

    // Init map after modal is shown to ensure height is calculated
    setTimeout(() => {
        initLocationMap(parseFloat(latitude), parseFloat(longitude));
    }, 400);
  });

  // Modal Capture Button
  $("#btn-capture-modal").on("click", function () {
    var btn = $(this);
    var originalHtml = btn.html();

    if (!navigator.geolocation) {
      alert("Geolocation is not supported by your browser");
      return;
    }

    btn.prop("disabled", true).html(`
        <span class="spinner-border spinner-border-sm me-2" role="status"></span>
        Retrieving...
    `);

    navigator.geolocation.getCurrentPosition(
      (position) => {
        const lat = position.coords.latitude;
        const lng = position.coords.longitude;
        $("#loc-latitude").val(lat.toFixed(15));
        $("#loc-longitude").val(lng.toFixed(15));
        
        // Update Map
        if (locMap && locMarker) {
            const pos = [lat, lng];
            locMarker.setLatLng(pos);
            locMap.setView(pos, 18);
        }

        btn.prop("disabled", false).html(originalHtml);
        
        if (typeof Toast !== "undefined") {
            Toast.fire({ icon: 'info', title: 'Location captured from GPS' });
        }
      },
      (error) => {
        btn.prop("disabled", false).html(originalHtml);
        let msg = "Unable to retrieve location";
        if (error.code === 1) msg = "Location permission denied";
        else if (error.code === 2) msg = "Location unavailable";
        else if (error.code === 3) msg = "Location request timed out";
        alert(msg);
      },
      { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 },
    );
  });

  // Location Form Save
  $("#locationForm").on("submit", function (e) {
    e.preventDefault();
    var id = $("#loc-customer-id").val();
    var lat = $("#loc-latitude").val();
    var lng = $("#loc-longitude").val();
    var saveBtn = $("#btn-save-location");

    if (!lat || !lng) {
      alert("Please enter both latitude and longitude.");
      return;
    }

    saveBtn.prop("disabled", true).html(`
        <span class="spinner-border spinner-border-sm me-2" role="status"></span>
        Updating...
    `);

    $.ajax({
      url: `/customers/${id}/update-location`,
      type: "POST",
      data: {
        latitude: lat,
        longitude: lng,
      },
      success: function (response) {
        saveBtn.prop("disabled", false).html(`
            <i class="bi bi-check-circle me-2"></i>Save Coordinates
        `);

        if (response.success) {
          bootstrap.Modal.getInstance(
            document.getElementById("locationModal"),
          ).hide();

          if (typeof Toast !== "undefined") {
            Toast.fire({
              icon: "success",
              title: response.message || "Location updated successfully",
            });
          } else {
            alert(response.message || "Location updated successfully");
          }
          table.draw(false);
        } else {
          alert(response.message || "Something went wrong");
        }
      },
      error: function (xhr) {
        saveBtn.prop("disabled", false).html(`
            <i class="bi bi-check-circle me-2"></i>Save Coordinates
        `);
        var msg = xhr.responseJSON?.message || "Failed to update location";
        alert(msg);
      },
    });
  });
});
