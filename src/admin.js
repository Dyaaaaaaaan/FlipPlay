"use strict";

const adminIdentity = document.querySelector("#adminIdentity");
const catalogSummary = document.querySelector("#catalogSummary");
const confirmText = document.querySelector("#confirmText");
const adminMessage = document.querySelector("#adminMessage");
const deleteAllButton = document.querySelector("#deleteAllButton");
let totalMedia = 0;

function updateDeleteButton() {
  deleteAllButton.disabled = totalMedia === 0 || confirmText.value.trim() !== "HAPUS SEMUA";
}

async function loadSummary() {
  catalogSummary.textContent = "Memuat jumlah konten...";
  try {
    const result = await window.FlipPlay.request("/admin/catalog");
    const data = result.data;
    totalMedia = data.total_media;
    catalogSummary.textContent = `Katalog berisi ${data.total_media} konten, ${data.media_with_files} di antaranya memiliki file sampul.`;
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
    catalogSummary.textContent = "Halaman ini hanya tersedia untuk admin.";
    deleteAllButton.hidden = true;
    confirmText.hidden = true;
    return;
  }
  await loadSummary();
}

confirmText.addEventListener("input", updateDeleteButton);
deleteAllButton.addEventListener("click", async () => {
  if (confirmText.value.trim() !== "HAPUS SEMUA") return;
  if (!window.confirm("Hapus SEMUA konten katalog, koleksi terkait, dan file sampul? Tindakan ini tidak dapat dibatalkan.")) return;

  deleteAllButton.disabled = true;
  adminMessage.classList.remove("error");
  adminMessage.textContent = "Menghapus seluruh katalog...";
  try {
    const result = await window.FlipPlay.request("/admin/catalog", { method: "DELETE" });
    adminMessage.textContent = `${result.message} ${result.deleted_count} konten dan ${result.deleted_files} file sampul dihapus.`;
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
