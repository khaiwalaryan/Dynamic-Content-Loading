# Dynamic Content Loading

A simple webpage that loads article content from a SQLite database using a PHP API and asynchronous JavaScript fetch calls.

## Features

- PHP backend endpoint (`api/content.php`) returning JSON
- SQLite database storage (`data/content.sqlite`)
- Automatic database/table initialization and seed content
- Frontend search + pagination without full page reload

## Run

From this folder:

```bash
php -S localhost:8080
```

Then open:

```text
http://localhost:8080/index.php
```
