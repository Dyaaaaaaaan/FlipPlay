"use strict";

const studioIdentity = document.querySelector("#studioIdentity");
const accessMessage = document.querySelector("#accessMessage");
const studioContent = document.querySelector("#studioContent");
const mediaForm = document.querySelector("#mediaForm");
const formMessage = document.querySelector("#formMessage");
const listMessage = document.querySelector("#listMessage");
const mediaList = document.querySelector("#mediaList");
const saveButton = document.querySelector("#saveButton");
const cancelEdit = document.querySelector("#cancelEdit");
let editingId = null;

function showError(node, message) {
  node.textContent = message;
  node.classList.add("error");
}

function clearForm() {
  editingId = null;
  mediaForm.reset();
  document.querySelector("#rating").value = "0";
  document.querySelector("#units").value = "0";
  document.querySelector("#formTitle").textContent = "Tambah konten";
  saveButton.textContent = "Simpan konten";
  cancelEdit.hidden = true;
  formMessage.textContent = "";
  formMessage.classList.remove("error");
}

function escapeHTML(value) {
  const element = document.createElement("span");
  element.textContent = value ?? "";
  return element.innerHTML;
}

async function loadMedia() {
  listMessage.textContent = "Memuat konten...";
  listMessage.classList.remove("error");
  mediaList.innerHTML = "";
  try {
    const response = await window.FlipPlay.request("/creator/media");
    const items = response.data || [];
    listMessage.textContent = items.length ? `${items.length} konten milik Anda.` : "Belum ada konten. Tambahkan konten pertama Anda.";
    mediaList.innerHTML = items.map((item) => `
      <article class="studio-item" data-id="${item.id}">
        <img src="${escapeHTML(item.file_url || "img/welcome.jpg")}" alt="Sampul ${escapeHTML(item.title)}" loading="lazy">
        <div class="studio-item-copy"><h3 class="font-semibold">${escapeHTML(item.title)}</h3><p class="text-gray-600 text-sm">${escapeHTML(item.type)} · ${item.year} · ★ ${Number(item.rating || 0).toFixed(1)}</p><p class="text-gray-500 text-sm">${escapeHTML((item.genres || []).join(", "))}</p></div>
        <div class="studio-actions"><button class="studio-button secondary" type="button" data-edit="${item.id}">Edit</button><button class="studio-button danger" type="button" data-delete="${item.id}">Hapus</button></div>
      </article>`).join("");
  } catch (error) {
    showError(listMessage, error.message);
  }
}

async function startStudio() {
  const user = await window.FlipPlay.currentUser();
  if (!user) {
    accessMessage.textContent = "Silakan masuk untuk membuka Creator Studio.";
    window.setTimeout(() => { window.location.href = "auth.html"; }, 900);
    return;
  }
  studioIdentity.textContent = user.name;
  if (user.role !== "creator") {
    accessMessage.textContent = "Akun Anda memiliki role user. Creator Studio hanya tersedia untuk creator.";
    return;
  }
  accessMessage.textContent = "Akses creator aktif.";
  studioContent.hidden = false;
  await loadMedia();
}

mediaForm.addEventListener("submit", async (event) => {
  event.preventDefault();
  saveButton.disabled = true;
  formMessage.textContent = editingId ? "Memperbarui konten..." : "Mengirim konten...";
  formMessage.classList.remove("error");
  const data = new FormData(mediaForm);
  const genreList = document.querySelector("#genres").value.split(",").map((genre) => genre.trim()).filter(Boolean);
  data.delete("genres");
  genreList.forEach((genre, index) => data.append(`genres[${index}]`, genre));
  data.set("year", document.querySelector("#year").value);
  data.set("rating", document.querySelector("#rating").value);
  data.set("units", document.querySelector("#units").value);
  if (!document.querySelector("#file").files.length) data.delete("file");
  if (editingId) data.append("_method", "PATCH");

  try {
    const response = await window.FlipPlay.request(editingId ? `/creator/media/${editingId}` : "/creator/media", {
      method: "POST",
      body: data,
    });
    formMessage.textContent = editingId ? "Konten berhasil diperbarui." : "Konten berhasil ditambahkan.";
    clearForm();
    await loadMedia();
    window.dispatchEvent(new CustomEvent("flipplay:media-updated", { detail: response }));
  } catch (error) {
    showError(formMessage, error.message);
  } finally {
    saveButton.disabled = false;
  }
});

mediaList.addEventListener("click", async (event) => {
  const editButton = event.target.closest("[data-edit]");
  const deleteButton = event.target.closest("[data-delete]");
  if (editButton) {
    try {
      const response = await window.FlipPlay.request(`/creator/media/${editButton.dataset.edit}`);
      const item = response.data;
      editingId = item.id;
      document.querySelector("#title").value = item.title;
      document.querySelector("#type").value = item.type;
      document.querySelector("#year").value = item.year;
      document.querySelector("#genres").value = (item.genres || []).join(", ");
      document.querySelector("#rating").value = item.rating ?? 0;
      document.querySelector("#units").value = item.units ?? 0;
      document.querySelector("#formTitle").textContent = "Edit konten";
      saveButton.textContent = "Simpan perubahan";
      cancelEdit.hidden = false;
      document.querySelector("#formTitle").scrollIntoView({ behavior: "smooth", block: "start" });
    } catch (error) {
      showError(formMessage, error.message);
    }
  }
  if (deleteButton && window.confirm("Hapus konten ini?")) {
    deleteButton.disabled = true;
    try {
      await window.FlipPlay.request(`/creator/media/${deleteButton.dataset.delete}`, { method: "DELETE" });
      await loadMedia();
    } catch (error) {
      showError(listMessage, error.message);
      deleteButton.disabled = false;
    }
  }
});

cancelEdit.addEventListener("click", clearForm);
document.querySelector("#refreshButton").addEventListener("click", loadMedia);
document.querySelector("#logoutButton").addEventListener("click", async (event) => {
  event.currentTarget.disabled = true;
  try { await window.FlipPlay.request("/auth/logout", { method: "POST" }); } catch { /* sesi lokal tetap dibersihkan */ }
  window.FlipPlay.clearSession();
  window.location.href = "index.html";
});

startStudio();
