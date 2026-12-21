"use strict";


const API_URL = "https://graphql.anilist.co";

const QUERY = `
  query {
    Page(page: 1, perPage: 24) {
      media(type: ANIME, sort: POPULARITY_DESC, isAdult: false) {
        id
        title { romaji english }
        coverImage { large }
        genres
        episodes
        averageScore
        format
      }
    }
  }`;


const AURAS = {
  all: { label: "All", test: () => true },
  energy: {
    label: "High Energy",
    test: (anime) => hasGenre(anime, ["Action", "Adventure", "Sports"]),
  },
  melancholy: {
    label: "Melancholy",
    test: (anime) => hasGenre(anime, ["Drama", "Romance", "Psychological"]),
  },
  cozy: {
    label: "Cozy",
    test: (anime) => hasGenre(anime, ["Comedy", "Slice of Life"]),
  },
  binge: {
    label: "Binge Mode",
    test: (anime) => (anime.episodes || 0) >= 24,
  },
};


const searchInput = document.querySelector("#searchInput");
const auraList = document.querySelector("#auraList");
const resultInfo = document.querySelector("#resultInfo");
const stateBox = document.querySelector("#stateBox");
const animeGrid = document.querySelector("#animeGrid");


let allAnime = []; 
let activeAura = "all";
let keyword = "";


function hasGenre(anime, names) {
  return anime.genres.some((genre) => names.includes(genre));
}


function escapeHTML(text) {
  const div = document.createElement("div");
  div.textContent = text ?? "";
  return div.innerHTML;
}

function getTitle(anime) {
  return anime.title.english || anime.title.romaji;
}


function renderAuraButtons() {
  auraList.innerHTML = Object.entries(AURAS)
    .map(
      ([key, aura]) => `
        <button type="button" class="aura-btn" data-aura="${key}"
          aria-pressed="${key === activeAura}">${aura.label}</button>`
    )
    .join("");
}

function createCard(anime) {
  const genres = anime.genres
    .slice(0, 3)
    .map((genre) => `<span class="genre-chip">${escapeHTML(genre)}</span>`)
    .join("");

    

  
  const score = anime.averageScore
    ? `★ ${(anime.averageScore / 10).toFixed(1)}`
    : "No score yet";
  const episodes = anime.episodes ? `${anime.episodes} eps` : "Eps ?";

  return `
    <article class="anime-card">
      <img src="${escapeHTML(anime.coverImage.large)}"
           alt="Poster ${escapeHTML(getTitle(anime))}" loading="lazy">
      <div class="anime-body">
        <h2 class="anime-title">${escapeHTML(getTitle(anime))}</h2>
        <p class="anime-meta">${score} &bull; ${episodes} &bull; ${escapeHTML(anime.format || "-")}</p>
        <div class="genre-list">${genres}</div>
      </div>
    </article>`;
}





function renderGrid() {
  const query = keyword.trim().toLowerCase();

  const visible = allAnime
    .filter((anime) => AURAS[activeAura].test(anime))
    .filter((anime) => getTitle(anime).toLowerCase().includes(query));

  animeGrid.innerHTML = visible.map(createCard).join("");
  resultInfo.textContent = `Menampilkan ${visible.length} dari ${allAnime.length} anime.`;

  stateBox.innerHTML =
    visible.length === 0
      ? `<div class="state-box">No matching anime found. Try another search term or select the "All" Aura.</div>`
      : "";
}



function showLoading() {
  animeGrid.innerHTML = "";
  resultInfo.textContent = "";
  stateBox.innerHTML = `
    <div class="state-box" role="status">
      <div class="spinner" aria-hidden="true"></div>
      Loading...
    </div>`;
}

function showError(message) {
  animeGrid.innerHTML = "";
  resultInfo.textContent = "";
  stateBox.innerHTML = `
    <div class="state-box error" role="alert">
      <p>Error : ${escapeHTML(message)}</p>
      <p>Check your internet connection, then try again.</p>
      <button type="button" class="retry-btn" data-action="retry">Try Again</button>
    </div>`;
}


async function loadAnime() {
  showLoading();
  searchInput.disabled = true;

  try {
    
    const response = await fetch(API_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json", Accept: "application/json" },
      body: JSON.stringify({ query: QUERY }),
    });

    if (!response.ok) {
      throw new Error(`HTTP error ${response.status}`);
    }

    const result = await response.json();
    allAnime = result.data.Page.media;

    if (!Array.isArray(allAnime) || allAnime.length === 0) {
      throw new Error("No anime data returned.");
    }

    searchInput.disabled = false;
    renderGrid();
  } catch (error) {
    console.error("Failed to load anime data:", error);
    showError(error.message);
  }
}



searchInput.addEventListener("input", (event) => {
  keyword = event.target.value;
  renderGrid();
});


auraList.addEventListener("click", (event) => {
  const button = event.target.closest("[data-aura]");
  if (!button) return;

  activeAura = button.dataset.aura;
  renderAuraButtons();
  renderGrid();
});


stateBox.addEventListener("click", (event) => {
  if (event.target.closest("[data-action='retry']")) {
    loadAnime();
  }
});


renderAuraButtons();
loadAnime();
