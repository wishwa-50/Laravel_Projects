/**
 * Session Handler
 * Tracks user inactivity and logs out after 20 minutes (1200000ms).
 */

(function () {
  const INACTIVITY_LIMIT = 60 * 60 * 1000; // 60 minutes in milliseconds
  const REFRESH_INTERVAL = 15 * 60 * 1000; // 15 minutes in milliseconds
  let timeoutId;
  let refreshIntervalId;

  function startTimer() {
    // Clear existing timer
    if (timeoutId) clearTimeout(timeoutId);

    // Set new timer
    timeoutId = setTimeout(doLogout, INACTIVITY_LIMIT);
  }

  function startRefreshInterval() {
    if (refreshIntervalId) clearInterval(refreshIntervalId);
    refreshIntervalId = setInterval(refreshSessionToken, REFRESH_INTERVAL);
  }

  async function refreshSessionToken() {
    try {
      const response = await fetch("/auth/refresh-token", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content"),
        },
      });

      if (response.ok) {
        const data = await response.json();
        console.log("Token refreshed successfully.");
        // If window.config exists, we can update it too (though session-based auth handles it)
        if (window.config) {
          window.config.authToken = data.accessToken;
        }
      } else {
        console.error("Token refresh failed.");
        // If it's a 401, we might want to log out, but let's be cautious
      }
    } catch (error) {
      console.error("Error refreshing token:", error);
    }
  }

  function doLogout() {
    // Clear Client Storage
    localStorage.clear();
    sessionStorage.clear();

    // Redirect to logout
    // Assuming there is a named route or standard path.
    // Based on routes/web.php: Route::get('/logout', ...)->name('user.logout');
    window.location.href = "/logout";
  }

  function resetTimer() {
    startTimer();
  }

  // Events to track activity
  const activityEvents = [
    "mousedown",
    "mousemove",
    "keydown",
    "scroll",
    "touchstart",
  ];

  // Attach listeners
  activityEvents.forEach((event) => {
    document.addEventListener(event, resetTimer, true);
  });

  // Initialize
  console.log(
    "Session handler initialized. Timeout:",
    INACTIVITY_LIMIT / 60000,
    "minutes.",
  );
  startTimer();
  startRefreshInterval();
})();
