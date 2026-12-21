"use strict";

const authForm = document.querySelector("#authForm");
const loginTab = document.querySelector("#loginTab");
const registerTab = document.querySelector("#registerTab");
const nameField = document.querySelector("#nameField");
const authMessage = document.querySelector("#authMessage");
const authSubmit = document.querySelector("#authSubmit");
let mode = "login";

function setMode(nextMode) {
  mode = nextMode;
  const registering = mode === "register";
  nameField.hidden = !registering;
  document.querySelector("#name").required = registering;
  loginTab.setAttribute("aria-pressed", String(!registering));
  registerTab.setAttribute("aria-pressed", String(registering));
  authSubmit.textContent = registering ? "Create account" : "Sign in";
  document.querySelector("#password").autocomplete = registering ? "new-password" : "current-password";
  authMessage.textContent = "";
  authMessage.classList.remove("error");
}

loginTab.addEventListener("click", () => setMode("login"));
registerTab.addEventListener("click", () => setMode("register"));

authForm.addEventListener("submit", async (event) => {
  event.preventDefault();
  authSubmit.disabled = true;
  authMessage.classList.remove("error");
  authMessage.textContent = mode === "register" ? "Membuat akun..." : "Memeriksa akun...";
  const credentials = {
    email: document.querySelector("#email").value.trim(),
    password: document.querySelector("#password").value,
  };
  try {
    if (mode === "register") {
      await window.FlipPlay.request("/auth/register", {
        method: "POST",
        auth: false,
        body: { name: document.querySelector("#name").value.trim(), ...credentials },
      });
      authMessage.textContent = "Account created. Preparing your session...";
    }
    const result = await window.FlipPlay.request("/auth/login", { method: "POST", auth: false, body: credentials });
    window.FlipPlay.saveSession(result);
    const destinations = { admin: "admin.html", creator: "creator.html", user: "index.html" };
    window.location.href = destinations[result.user.role] || "index.html";
  } catch (error) {
    authMessage.textContent = error.message;
    authMessage.classList.add("error");
  } finally {
    authSubmit.disabled = false;
  }
});
