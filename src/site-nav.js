"use strict";

const navToggle = document.querySelector("#menuToggle");
const navMenu = document.querySelector("#navMenu");
if (navToggle && navMenu) {
  navToggle.addEventListener("click", () => {
    navMenu.classList.toggle("active");
    navToggle.setAttribute("aria-expanded", String(navMenu.classList.contains("active")));
  });
  navMenu.querySelectorAll("a").forEach((link) => link.addEventListener("click", () => {
    navMenu.classList.remove("active");
    navToggle.setAttribute("aria-expanded", "false");
  }));
}

const sessionNav = document.querySelector("#sessionNav");
if (sessionNav && window.FlipPlay) {
  window.FlipPlay.currentUser().then((user) => {
    if (!user) {
      sessionNav.innerHTML = '<a href="auth.html">Sign in / Register</a>';
      return;
    }
    if (user.role === "creator") {
      const studioLink = document.createElement("a");
      studioLink.href = "creator.html";
      studioLink.textContent = "Creator Studio";
      sessionNav.append(studioLink);
    }
    if (user.role === "admin") {
      const adminLink = document.createElement("a");
      adminLink.href = "admin.html";
      adminLink.textContent = "Admin";
      sessionNav.append(adminLink);
    }
    const name = document.createElement("span");
    name.className = "session-name";
    name.textContent = user.name;
    const logout = document.createElement("button");
    logout.type = "button";
    logout.id = "logoutButton";
    logout.textContent = "Log out";
    sessionNav.replaceChildren(...Array.from(sessionNav.children).filter((child) => child.tagName === "A" && (child.href.endsWith("creator.html") || child.href.endsWith("admin.html"))), name, logout);
    logout.addEventListener("click", async () => {
      const button = logout;
      button.disabled = true;
      try { await window.FlipPlay.request("/auth/logout", { method: "POST" }); } catch { /* token dibersihkan di bawah */ }
      window.FlipPlay.clearSession();
      window.location.reload();
    });
  });
}
