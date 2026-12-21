"use strict";

const homeMediaGrid = document.querySelector("#homeMediaGrid");
const homeMediaState = document.querySelector("#homeMediaState");

function escapeHomeHTML(value) {
  const element = document.createElement("span");
  element.textContent = value ?? "";
  return element.innerHTML;
}

async function loadLatestMedia() {
  try {
    const allItems = [];
    let page = 1;
    let lastPage = 1;
    do {
      const result = await window.FlipPlay.request(`/media?page=${page}`, { auth: false });
      allItems.push(...(result.data || []));
      lastPage = result.meta?.last_page || 1;
      page += 1;
    } while (page <= lastPage);

    const latest = allItems.sort((first, second) => Number(second.id) - Number(first.id)).slice(0, 4);
    if (!latest.length) {
      homeMediaState.textContent = "Belum ada konten. Creator dapat menambahkannya lewat Creator Studio.";
      return;
    }
    homeMediaState.textContent = "";
    homeMediaGrid.innerHTML = latest.map((item) => {
      const cover = item.file_url || ({ anime: "img/anime.jpg", drama: "img/drama.jpg", manga: "img/manga.jpg", light_novel: "img/novel.jpg" }[item.type] || "img/welcome.jpg");
      return `<a href="catalog.html" class="block bg-white rounded-xl overflow-hidden shadow hover:shadow-lg">
        <img src="${escapeHomeHTML(cover)}" alt="Sampul ${escapeHomeHTML(item.title)}" class="w-full h-64 object-cover" loading="lazy">
        <div class="p-4"><p class="text-xs text-primary font-bold uppercase">${escapeHomeHTML(item.type.replace("_", " "))}</p><h3 class="font-bold text-primary mt-1">${escapeHomeHTML(item.title)}</h3><p class="text-gray-600 text-sm mt-1">${item.year} · ★ ${Number(item.rating || 0).toFixed(1)}</p></div>
      </a>`;
    }).join("");
  } catch (error) {
    homeMediaState.textContent = `Katalog belum tersedia: ${error.message}`;
  }
}

loadLatestMedia();
