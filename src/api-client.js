"use strict";

(() => {
  const storedBase = localStorage.getItem("flipplay_api_base");
  const queryBase = new URLSearchParams(window.location.search).get("api");
  const configuredBase = window.FLIPPLAY_API_BASE || queryBase || storedBase;
  const defaultBase = ["localhost", "127.0.0.1"].includes(window.location.hostname)
    ? "http://127.0.0.1:8000/api"
    : "https://divine-vision-production-c52827eb.up.railway.app/api";
  const baseUrl = (configuredBase || defaultBase).replace(/\/+$/, "");
  const tokenKey = "flipplay_access_token";
  const userKey = "flipplay_user";

  function saveSession(payload) {
    localStorage.setItem(tokenKey, payload.access_token);
    localStorage.setItem(userKey, JSON.stringify(payload.user));
  }

  function clearSession() {
    localStorage.removeItem(tokenKey);
    localStorage.removeItem(userKey);
  }

  function readUser() {
    try {
      return JSON.parse(localStorage.getItem(userKey) || "null");
    } catch {
      return null;
    }
  }

  function errorMessage(payload, fallback) {
    if (payload?.errors) {
      return Object.values(payload.errors).flat().join(" ");
    }
    return payload?.message || fallback;
  }

  async function request(path, options = {}) {
    const headers = new Headers(options.headers || {});
    headers.set("Accept", "application/json");
    const token = localStorage.getItem(tokenKey);
    if (token && options.auth !== false) headers.set("Authorization", `Bearer ${token}`);

    let body = options.body;
    if (body && !(body instanceof FormData) && typeof body !== "string") {
      headers.set("Content-Type", "application/json");
      body = JSON.stringify(body);
    }

    const response = await fetch(`${baseUrl}${path}`, {
      method: options.method || "GET",
      headers,
      body,
    });
    const payload = response.status === 204 ? null : await response.json().catch(() => null);
    if (!response.ok) {
      if (response.status === 401) clearSession();
      throw new Error(errorMessage(payload, `Request failed (${response.status}).`));
    }
    return payload;
  }

  async function currentUser() {
    if (!localStorage.getItem(tokenKey)) return null;
    try {
      const payload = await request("/auth/me");
      const user = payload.data || payload.user || payload;
      localStorage.setItem(userKey, JSON.stringify(user));
      return user;
    } catch {
      clearSession();
      return null;
    }
  }

  window.FlipPlay = {
    baseUrl,
    request,
    saveSession,
    clearSession,
    readUser,
    currentUser,
    get token() { return localStorage.getItem(tokenKey); },
  };
})();
