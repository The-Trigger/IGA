/**
 * IGA — Service Worker
 * Cache shell for offline access; falls back to maintenance page when offline.
 */
const CACHE_VERSION = "iga-v1";
const OFFLINE_URL = "pages/errors/maintenance.html";

/** Resolve paths relative to SW scope (works for /IGA/ and domain-root installs). */
function scopePath(relative) {
  const base = self.registration.scope;
  return new URL(relative, base).href;
}

const SHELL_ASSETS = [
  "index.html",
  OFFLINE_URL,
  "assets/css/main.css",
  "assets/css/variables.css",
  "assets/css/components.css",
  "assets/css/dark-mode.css",
  "assets/js/main.js",
  "assets/js/components.js",
  "assets/images/logo.svg",
  "manifest.webmanifest",
].map(scopePath);

// ---------- Install ----------
self.addEventListener("install", (event) => {
  event.waitUntil(
    caches
      .open(CACHE_VERSION)
      .then((cache) => cache.addAll(SHELL_ASSETS))
      .then(() => self.skipWaiting())
      .catch((err) => console.warn("[IGA SW] Install cache failed:", err))
  );
});

// ---------- Activate ----------
self.addEventListener("activate", (event) => {
  event.waitUntil(
    caches
      .keys()
      .then((keys) =>
        Promise.all(
          keys.filter((key) => key !== CACHE_VERSION).map((key) => caches.delete(key))
        )
      )
      .then(() => self.clients.claim())
  );
});

// ---------- Fetch ----------
self.addEventListener("fetch", (event) => {
  const { request } = event;

  if (request.method !== "GET") return;

  const url = new URL(request.url);

  // Only handle same-origin requests within SW scope
  if (url.origin !== self.location.origin) return;
  if (!url.href.startsWith(self.registration.scope)) return;

  const isNavigation = request.mode === "navigate" || request.destination === "document";

  if (isNavigation) {
    event.respondWith(networkFirstNavigation(request));
    return;
  }

  // Static assets: cache-first, then network
  if (isShellAsset(url.pathname) || isStaticAsset(url.pathname)) {
    event.respondWith(cacheFirst(request));
    return;
  }
});

function isShellAsset(pathname) {
  const shell = [
    "/index.html",
    "/pages/errors/maintenance.html",
    "/assets/css/",
    "/assets/js/",
    "/assets/images/logo.svg",
    "/manifest.webmanifest",
  ];
  const normalized = normalizePath(pathname);
  return shell.some((s) => normalized.endsWith(s.replace(/^\//, "")) || normalized.includes(s));
}

function isStaticAsset(pathname) {
  return /\.(css|js|svg|png|jpg|jpeg|webp|woff2?)$/i.test(pathname);
}

function normalizePath(pathname) {
  // Strip /IGA prefix if present for matching
  return pathname.replace(/^\/IGA/, "").replace(/^\//, "");
}

async function cacheFirst(request) {
  const cached = await caches.match(request);
  if (cached) return cached;

  try {
    const response = await fetch(request);
    if (response.ok) {
      const cache = await caches.open(CACHE_VERSION);
      cache.put(request, response.clone());
    }
    return response;
  } catch {
    return offlineFallback();
  }
}

async function networkFirstNavigation(request) {
  try {
    const response = await fetch(request);
    if (response.ok) {
      const cache = await caches.open(CACHE_VERSION);
      cache.put(request, response.clone());
    }
    return response;
  } catch {
    const cached = await caches.match(request);
    if (cached) return cached;

    const offlinePage = await caches.match(scopePath(OFFLINE_URL));
    if (offlinePage) return offlinePage;

    return offlineFallback();
  }
}

function offlineFallback() {
  const html = `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#198754" />
  <title>Offline | IGA</title>
  <style>
    body { font-family: system-ui, sans-serif; display: grid; place-items: center; min-height: 100vh; margin: 0; background: #f8faf9; color: #1a1d1e; text-align: center; padding: 2rem; }
    h1 { color: #198754; font-size: 1.5rem; }
    p { color: #6c757d; max-width: 360px; }
    a { color: #198754; font-weight: 600; }
  </style>
</head>
<body>
  <div>
    <h1>You're offline</h1>
    <p>IGA needs an internet connection for this page. Cached content may still be available from the home screen app.</p>
    <p><a href="./index.html">Try again</a></p>
  </div>
</body>
</html>`;
  return new Response(html, {
    status: 503,
    headers: { "Content-Type": "text/html; charset=utf-8" },
  });
}
