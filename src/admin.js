"use strict";

const adminIdentity = document.querySelector("#adminIdentity");
const catalogSummary = document.querySelector("#catalogSummary");
const confirmText = document.querySelector("#confirmText");
const adminMessage = document.querySelector("#adminMessage");
const deleteAllButton = document.querySelector("#deleteAllButton");
let totalMedia = 0;

function updateDeleteButton() {
  deleteAllButton.disabled = totalMedia === 0 || confirmText.value.trim() !== "DELETE ALL";
}

async function loadSummary() {
  catalogSummary.textContent = "Loading catalog count...";
  try {
    const result = await window.FlipPlay.request("/admin/catalog");
    const data = result.data;
    totalMedia = data.total_media;
    catalogSummary.textContent = `Catalog contains ${data.total_media} titles, ${data.media_with_files} have cover files.`;
    updateDeleteButton();
  } catch (error) {
    catalogSummary.textContent = error.message;
    adminMessage.classList.add("error");
  }
}

async function startAdmin() {
  const user = await window.FlipPlay.currentUser();
  if (!user) {
    window.location.href = "auth.html";
    return;
  }
  adminIdentity.textContent = user.name;
  if (user.role !== "admin") {
    catalogSummary.textContent = "This page is available to admins only.";
    deleteAllButton.hidden = true;
    confirmText.hidden = true;
    return;
  }
  await loadSummary();
}

confirmText.addEventListener("input", updateDeleteButton);
deleteAllButton.addEventListener("click", async () => {
  if (confirmText.value.trim() !== "DELETE ALL") return;
  if (!window.confirm("Delete ALL catalog titles, related collections, and cover images? This action cannot be undone.")) return;

  deleteAllButton.disabled = true;
  adminMessage.classList.remove("error");
  adminMessage.textContent = "Deleting the entire catalog...";
  try {
    const result = await window.FlipPlay.request("/admin/catalog", { method: "DELETE" });
    adminMessage.textContent = `${result.message} ${result.deleted_count} titles and ${result.deleted_files} cover images deleted.`;
    confirmText.value = "";
    await loadSummary();
  } catch (error) {
    adminMessage.textContent = error.message;
    adminMessage.classList.add("error");
    updateDeleteButton();
  }
});

document.querySelector("#logoutButton").addEventListener("click", async (event) => {
  event.currentTarget.disabled = true;
  try { await window.FlipPlay.request("/auth/logout", { method: "POST" }); } catch { /* sesi lokal tetap dibersihkan */ }
  window.FlipPlay.clearSession();
  window.location.href = "index.html";
});

startAdmin();
