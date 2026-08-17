<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dynamic Content Loading</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main class="page">
    <header class="hero">
      <p class="eyebrow">PHP + JavaScript + SQLite</p>
      <h1>Dynamic Content Loading</h1>
      <p class="subtitle">Fetch content asynchronously from a PHP API backed by a database.</p>
    </header>

    <section class="controls" aria-label="Content controls">
      <label for="search-input">Search Articles</label>
      <div class="search-row">
        <input id="search-input" type="search" placeholder="Type title or body text...">
        <button id="search-button" type="button">Search</button>
      </div>
    </section>

    <section aria-live="polite" aria-busy="false">
      <div id="status" class="status">Ready to load content.</div>
      <div id="content-list" class="content-list"></div>
      <button id="load-more" type="button" class="load-more">Load More</button>
    </section>
  </main>

  <script src="app.js"></script>
</body>
</html>
