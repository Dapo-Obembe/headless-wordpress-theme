/**
 * Auto-recovers from a stale `wp_rest` nonce on HTMX write requests.
 *
 * Pairs with:
 *   - inc/htmx-routes/class-veloce-htmx-controller.php (returns 409
 *     + code "veloce_nonce_expired" instead of a flat 403 when the
 *     nonce fails verification)
 *   - inc/htmx-routes/class-htmx-nonce-refresh.php (issues a fresh,
 *     uncached nonce on demand)
 *
 * Why this exists: the nonce baked into <body hx-headers> is only
 * valid for ~24h. If a page is served from a full-page cache older
 * than that, every hx-post on it fails until the visitor hard-reloads.
 * This listens for that specific failure, silently fetches a new
 * nonce, updates <body>, and replays the original request — the user
 * never sees the failure.
 *
 * Import this once, after htmx is loaded, e.g. from your Vite entry:
 *   import 'htmx.org';
 *   import './assets/js/veloce-nonce-refresh.js';
 */

(function () {
  "use strict";

  var FALLBACK_REFRESH_URL = "/wp-json/veloce/v1/nonce";
  var NONCE_ERROR_CODE = "veloce_nonce_expired";

  /**
   * Merge a fresh nonce into <body>'s existing hx-headers JSON
   * without clobbering any other headers already declared there.
   *
   * @param {string} nonce
   */
  function updateBodyNonce(nonce) {
    var body = document.body;
    var headers = {};

    try {
      headers = JSON.parse(body.getAttribute("hx-headers") || "{}");
    } catch (err) {
      headers = {};
    }

    headers["X-WP-Nonce"] = nonce;
    body.setAttribute("hx-headers", JSON.stringify(headers));
  }

  document.body.addEventListener("htmx:responseError", function (evt) {
    var xhr = evt.detail.xhr;

    if (!xhr || 409 !== xhr.status) {
      return; // not our error — let HTMX / the app handle it normally
    }

    var payload;
    try {
      payload = JSON.parse(xhr.responseText);
    } catch (err) {
      return;
    }

    if (!payload || NONCE_ERROR_CODE !== payload.code) {
      return; // a real 409 from somewhere else — don't intercept it
    }

    var elt = evt.detail.elt;

    // Guard against retry loops: if a refreshed nonce still gets a
    // 409, something else is wrong (clock skew, logged-out session,
    // tampered cookie) — bail instead of hammering the endpoint.
    if (!elt || "1" === elt.dataset.veloceNonceRetry) {
      return;
    }

    var refreshUrl =
      (payload.data && payload.data.refresh_url) || FALLBACK_REFRESH_URL;

    fetch(refreshUrl, { credentials: "same-origin" })
      .then(function (res) {
        return res.json();
      })
      .then(function (data) {
        if (!data || !data.nonce) {
          return;
        }

        updateBodyNonce(data.nonce);
        elt.dataset.veloceNonceRetry = "1";

        var requestConfig = evt.detail.requestConfig;

        htmx
          .ajax(requestConfig.verb, requestConfig.path, {
            source: elt,
            target: evt.detail.target,
          })
          .finally(function () {
            delete elt.dataset.veloceNonceRetry;
          });
      })
      .catch(function () {
        // Refresh itself failed (offline, endpoint down, etc).
        // Leave the original 409 to surface as-is — nothing
        // further to do here.
      });
  });
})();
