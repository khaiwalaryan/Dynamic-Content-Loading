const listEl = document.getElementById("content-list");
const statusEl = document.getElementById("status");
const loadMoreBtn = document.getElementById("load-more");
const searchInput = document.getElementById("search-input");
const searchBtn = document.getElementById("search-button");

const state = {
  page: 1,
  limit: 4,
  query: "",
  loading: false,
  hasMore: true
};

function setStatus(message) {
  statusEl.textContent = message;
}

function escapeHtml(unsafe) {
  return unsafe
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/\"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function renderItems(items, reset = false) {
  if (reset) {
    listEl.innerHTML = "";
  }

  if (items.length === 0 && reset) {
    listEl.innerHTML = "<div class=\"card\"><h2>No content found</h2><p>Try a different search term.</p></div>";
    return;
  }

  const html = items
    .map(
      (item) => `
      <article class="card">
        <h2>${escapeHtml(item.title)}</h2>
        <p class="meta">By ${escapeHtml(item.author)} on ${escapeHtml(item.created_at)}</p>
        <p>${escapeHtml(item.body)}</p>
      </article>
    `
    )
    .join("");

  listEl.insertAdjacentHTML("beforeend", html);
}

async function loadContent({ reset = false } = {}) {
  if (state.loading) {
    return;
  }

  state.loading = true;
  loadMoreBtn.disabled = true;
  setStatus("Loading content...");

  if (reset) {
    state.page = 1;
    state.hasMore = true;
  }

  const params = new URLSearchParams({
    page: state.page.toString(),
    limit: state.limit.toString(),
    q: state.query
  });

  try {
    const response = await fetch(`api/content.php?${params.toString()}`);
    if (!response.ok) {
      throw new Error(`Request failed with status ${response.status}`);
    }

    const payload = await response.json();
    renderItems(payload.items, reset);

    state.hasMore = payload.pagination.hasMore;
    state.page += 1;

    if (payload.items.length === 0 && !reset) {
      setStatus("No more content to load.");
    } else {
      setStatus(`Loaded ${payload.items.length} item(s).`);
    }

    loadMoreBtn.style.display = state.hasMore ? "block" : "none";
  } catch (error) {
    setStatus(`Unable to load data: ${error.message}`);
  } finally {
    state.loading = false;
    loadMoreBtn.disabled = false;
  }
}

function runSearch() {
  state.query = searchInput.value.trim();
  loadContent({ reset: true });
}

searchBtn.addEventListener("click", runSearch);
searchInput.addEventListener("keydown", (event) => {
  if (event.key === "Enter") {
    runSearch();
  }
});

loadMoreBtn.addEventListener("click", () => {
  loadContent({ reset: false });
});

loadContent({ reset: true });
