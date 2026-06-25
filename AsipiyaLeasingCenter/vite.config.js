import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
  plugins: [
    laravel({
      input: [
        "resources/css/app.scss",
        "resources/js/app.js",
        "resources/js/common.js",
        "resources/js/customer.js",
        "resources/js/session-handler.js",
        "resources/js/customer-list.js",
        "resources/js/pages/customer-loan-create.js",
        "resources/js/pages/holiday-skip.js",
        "resources/css/customer-list.css",
        "resources/css/flatpickr-modern.css",
      ],
      refresh: true,
    }),
  ],
});
