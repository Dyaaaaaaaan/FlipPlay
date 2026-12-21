"use strict";

const COVERS = { anime: "img/anime.jpg", drama: "img/drama.jpg", manga: "img/manga.jpg", light_novel: "img/novel.jpg" };
const searchInput = document.querySelector("#searchInput");
const resultInfo = document.querySelector("#resultInfo");
const stateBox = document.querySelector("#stateBox");
const mediaGrid = document.querySelector("#mediaGrid");
const catalogError = document.querySelector("#catalogError");
const typeFilter = document.querySelector("#typeFilter");
const tabButtons = document.querySelectorAll(".tab-btn");
const collectionStatuses = { want: "Ingin ditonton", watching: "Sedang diikuti", completed: "Selesai" };
let currentView = "all";
let currentType = new URLSearchParams(window.location.search).get("type") || "";
let debounceTimer = null;
let activeRequest = 0;
let activeUser = null;
let collectionIds = new Set();
typeFilter.value = ["anime", "drama", "manga", "light_novel"].includes(currentType) ? currentType : "";
currentType = typeFilter.value;

function escapeHTML(value) {
  const element = document.createElement("span");
  element.textContent = value ?? "";
  return element.innerHTML;
}

function showState(message, isError = false) {
  mediaGrid.innerHTML = "";
  resultInfo.textContent = "";
  stateBox.innerHTML = `<p class="state-box ${isError ? "error" : ""}">${escapeHTML(message)}</p>`;
}

async function fetchAllMedia(path) {
  const items = [];
  let page = 1;
  let lastPage = 1;
  do {
    const suffix = `${path.includes("?") ? "&" : "?"}page=${page}`;
    const payload = await window.FlipPlay.request(`${path}${suffix}`, { auth: currentView === "collection" });
    items.push(...(payload.data || []));
    lastPage = payload.meta?.last_page || 1;
    page += 1;
  } while (page <= lastPage);
  return items;
}

function renderCards(items) {
  stateBox.innerHTML = "";
  resultInfo.textContent = `${items.length} media ditemukan.`;
  if (!items.length) return showState("Tidak ada media yang cocok.");
  mediaGrid.innerHTML = items.map((item) => {
    const genres = (item.genres || []).map((genre) => `<span class="genre-chip">${escapeHTML(genre)}</span>`).join("");
    const cover = item.file_url || COVERS[item.type] || "img/welcome.jpg";
    const typeName = item.type === "light_novel" ? "Light Novel" : item.type;
    return `<article class="media-card">
      <img src="${escapeHTML(cover)}" alt="Sampul ${escapeHTML(item.title)}" loading="lazy" onerror="this.onerror=null;this.src='${COVERS[item.type] || "img/welcome.jpg"}'">
      <div class="media-body"><h2 class="media-title">${escapeHTML(item.title)}</h2>
      <p class="media-meta">${escapeHTML(typeName)} &bull; ${item.year} &bull; ★ ${Number(item.rating || 0).toFixed(1)}</p>
      <p class="media-meta">${Number(item.units || 0)} episode / chapter</p><div class="genre-list">${genres}</div>
      ${currentView === "collection" ? `<label class="collection-status-label" for="status-${item.id}">Status</label><select id="status-${item.id}" class="collection-status" data-collection-status="${item.id}" data-previous-status="${item.collection_status || "want"}">${Object.entries(collectionStatuses).map(([value, label]) => `<option value="${value}" ${item.collection_status === value || (!item.collection_status && value === "want") ? "selected" : ""}>${label}</option>`).join("")}</select>` : ""}
      ${activeUser ? `<button type="button" class="collection-action" data-collection-id="${item.id}" aria-pressed="${collectionIds.has(Number(item.id))}">${collectionIds.has(Number(item.id)) ? "Hapus dari koleksi" : "+ Tambah ke koleksi"}</button>` : '<a class="collection-action inline-block" href="auth.html">Masuk untuk menyimpan</a>'}</div>
    </article>`;
  }).join("");
}

async function refresh() {
  const requestId = ++activeRequest;
  const keyword = searchInput.value.trim();
  const isCollection = currentView === "collection";
  activeUser = await window.FlipPlay.currentUser();
  collectionIds = new Set();
  catalogError.textContent = "";
  showState(isCollection ? "Memuat koleksi..." : "Memuat katalog...");
  try {
    let path;
    if (isCollection) {
      if (!activeUser) {
        showState("Masuk untuk melihat koleksi Anda.");
        return;
      }
      path = `/users/${activeUser.id}/collection`;
    } else {
      const query = new URLSearchParams();
      if (keyword) query.set("search", keyword);
      if (currentType) query.set("type", currentType);
      path = `/media${query.size ? `?${query}` : ""}`;
    }
    let items = await fetchAllMedia(path);
    if (isCollection && currentType) items = items.filter((item) => item.type === currentType);
    if (activeUser) {
      const collection = await window.FlipPlay.request(`/users/${activeUser.id}/collection`, { auth: false });
      collectionIds = new Set((collection.data || []).map((item) => Number(item.id)));
    }
    if (requestId === activeRequest) renderCards(items);
  } catch (error) {
    if (requestId !== activeRequest) return;
    showState(error.message, true);
    catalogError.textContent = `API: ${window.FlipPlay.baseUrl}`;
  }
}

mediaGrid.addEventListener("click", async (event) => {
  const button = event.target.closest("[data-collection-id]");
  if (!button || !activeUser) return;

  const mediaId = Number(button.dataset.collectionId);
  const isCollected = collectionIds.has(mediaId);
  button.disabled = true;
  button.textContent = isCollected ? "Menghapus..." : "Menambahkan...";
  try {
    if (isCollected) {
      await window.FlipPlay.request(`/users/${activeUser.id}/collection/${mediaId}`, { method: "DELETE" });
    } else {
      await window.FlipPlay.request(`/users/${activeUser.id}/collection`, { method: "POST", body: { media_id: mediaId } });
    }
    await refresh();
  } catch (error) {
    catalogError.textContent = error.message;
    button.disabled = false;
    button.textContent = isCollected ? "Hapus dari koleksi" : "+ Tambah ke koleksi";
  }
});

mediaGrid.addEventListener("change", async (event) => {
  const select = event.target.closest("[data-collection-status]");
  if (!select || !activeUser) return;
  const previousStatus = select.dataset.previousStatus || "want";
  select.disabled = true;
  try {
    await window.FlipPlay.request(`/users/${activeUser.id}/collection/${select.dataset.collectionStatus}`, {
      method: "PATCH",
      body: { status: select.value },
    });
    select.dataset.previousStatus = select.value;
    catalogError.textContent = "Status koleksi berhasil diperbarui.";
  } catch (error) {
    select.value = previousStatus;
    catalogError.textContent = error.message;
  } finally {
    select.disabled = false;
  }
});

function setActiveTab(view) {
  tabButtons.forEach((button) => button.setAttribute("aria-pressed", String(button.dataset.view === view)));
}

searchInput.addEventListener("input", () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    currentView = "all";
    setActiveTab("all");
    refresh();
  }, 300);
});

tabButtons.forEach((button) => button.addEventListener("click", () => {
  currentView = button.dataset.view;
  setActiveTab(currentView);
  refresh();
}));

typeFilter.addEventListener("change", () => {
  currentType = typeFilter.value;
  const url = new URL(window.location.href);
  if (currentType) url.searchParams.set("type", currentType);
  else url.searchParams.delete("type");
  window.history.replaceState({}, "", url);
  refresh();
});

refresh();
