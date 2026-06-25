import "./bootstrap";

// select2 is now handled via CDN in admin.blade.php

// Import DataTables
import "datatables.net-bs5";
import "datatables.net-buttons-bs5";

import flatpickr from "flatpickr";
import Choices from "choices.js";
import Swal from "sweetalert2";
window.Swal = Swal;

// Common Colors
window.CommonColors = {
  primary: "#144BB8",
  edit: "#14B82E",
  delete: "#B86314",
  other1: "#8114B8",
  other2: "#B8A814",
};

// Initialize global plugins
import "./global-submit";
import "./common";
import "./customer";
import "./draft-common";

// Import Bootstrap Bundle (includes Popper)
import * as bootstrap from "bootstrap";
window.bootstrap = bootstrap;

document.addEventListener("DOMContentLoaded", function () {
  // Initialize Bootstrap Tooltips
  const tooltipTriggerList = document.querySelectorAll(
    '[data-bs-toggle="tooltip"], [data-bs-custom-class="shadcn-tooltip"]',
  );
  const tooltipList = [...tooltipTriggerList].map((tooltipTriggerEl) => {
    if (!bootstrap.Tooltip.getInstance(tooltipTriggerEl)) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    }
  });

  // Initialize Flatpickr
  flatpickr(".datepicker, .flatpickr-input", {
    dateFormat: "Y-m-d",
  });

  // Initialize Choices.js
  const selectElements = document.querySelectorAll(".choices-select");
  selectElements.forEach(function (element) {
    new Choices(element, {
      itemSelectText: "",
      searchEnabled: true,
    });
  });

  // Sidebar Toggle Logic
  initSidebarToggle();
});

// function initDynamicSidebarWidth() {
//   // logic removed to allow CSS to handle transitions smoothly
// }

function initSidebarToggle() {
  const html = document.documentElement;
  const body = document.body;
  const toggleBtns = document.querySelectorAll(".button-toggle-menu");
  const sidebar = document.querySelector(".leftside-menu");
  const backdrop = document.getElementById("custom-backdrop");

  // Toggle Function
  const toggleSidebar = () => {
    if (window.innerWidth < 992) {
      body.classList.toggle("sidebar-enable");
      if (backdrop) {
        backdrop.style.display = body.classList.contains("sidebar-enable")
          ? "block"
          : "none";
      }
    } else {
      const currentSize = html.getAttribute("data-sidenav-size");
      const newSize = currentSize === "condensed" ? "default" : "condensed";
      html.setAttribute("data-sidenav-size", newSize);
    }
  };

  // Toggle Button Click
  toggleBtns.forEach((btn) => {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      e.stopPropagation();
      toggleSidebar();
    });
  });

  // Backdrop Click to Close
  if (backdrop) {
    backdrop.addEventListener("click", function () {
      body.classList.remove("sidebar-enable");
      backdrop.style.display = "none";
    });
  }

  // Sidebar Click - Expand when clicked (only in condensed mode & desktop)
  if (sidebar) {
    sidebar.addEventListener("click", function (e) {
      if (window.innerWidth >= 992) {
        const currentSize = html.getAttribute("data-sidenav-size");
        if (currentSize === "condensed") {
          html.setAttribute("data-sidenav-size", "default");
        }
      }
    });

    // Ensure links trigger expansion
    const links = sidebar.querySelectorAll(".side-nav-link");
    links.forEach((link) => {
      link.addEventListener("click", function (e) {
        if (
          window.innerWidth >= 992 &&
          html.getAttribute("data-sidenav-size") === "condensed"
        ) {
          html.setAttribute("data-sidenav-size", "default");
        }
      });
    });
  }

  // Close on click outside (Mobile)
  document.addEventListener("click", function (e) {
    if (window.innerWidth < 992 && body.classList.contains("sidebar-enable")) {
      if (
        sidebar &&
        !sidebar.contains(e.target) &&
        ![...toggleBtns].some((btn) => btn.contains(e.target))
      ) {
        body.classList.remove("sidebar-enable");
        if (backdrop) backdrop.style.display = "none";
      }
    }
  });

  // Mobile Close Button
  const closeBtn = document.querySelector(".close-mobile-menu");
  if (closeBtn) {
    closeBtn.addEventListener("click", function () {
      body.classList.remove("sidebar-enable");
      if (backdrop) backdrop.style.display = "none";
    });
  }

  // Close on Side Nav Link Click (Mobile)
  const navLinks = document.querySelectorAll(".side-nav-link, .side-nav-second-level li a");
  navLinks.forEach(link => {
    link.addEventListener("click", function() {
      if (window.innerWidth < 992 && body.classList.contains("sidebar-enable")) {
        body.classList.remove("sidebar-enable");
        if (backdrop) backdrop.style.display = "none";
      }
    });
  });

  // Mobile Branch Select
  const mobileBranchSelect = document.querySelector(".mobile-branch-select");
  if (mobileBranchSelect) {
    mobileBranchSelect.addEventListener("change", function() {
      const branchId = this.value;
      const branchName = this.options[this.selectedIndex].text;
      
      // Assuming there's a global function or it can be handled via AJAX
      // For now, mirroring the desktop approach if it exists
      if (window.updateBranch) {
        window.updateBranch(branchId, branchName);
      } else {
        // Fallback: search for existing branch switch logic in the page
        const desktopOption = document.querySelector(`.branch-option[data-branch-id="${branchId}"]`);
        if (desktopOption) {
          desktopOption.click();
        }
      }
    });
  }
}

  // Navbar Dropdown Behavior Fix
  // Ensure that clicking one dropdown explicitly closes others if Bootstrap doesn't auto-handle it due to nesting
  const navbarDropdowns = document.querySelectorAll(".navbar .dropdown-toggle");
  navbarDropdowns.forEach(function (dropdownToggle) {
    dropdownToggle.addEventListener("click", function () {
      // Close other open dropdowns in the navbar
      navbarDropdowns.forEach(function (otherToggle) {
        if (
          otherToggle !== dropdownToggle &&
          otherToggle.getAttribute("aria-expanded") === "true"
        ) {
          // We can click it to toggle it, or use the Bootstrap API if available
          // Simulating click is often safest if instance access is tricky without importing
          otherToggle.click();
          // Or manually:
          // otherToggle.classList.remove('show');
          // otherToggle.setAttribute('aria-expanded', 'false');
          // otherToggle.nextElementSibling.classList.remove('show');
        }
      });
    });
  });
