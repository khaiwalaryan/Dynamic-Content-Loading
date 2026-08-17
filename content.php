<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');

$dbPath = __DIR__ . '/../data/content.sqlite';

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS articles (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            body TEXT NOT NULL,
            author TEXT NOT NULL,
            created_at TEXT NOT NULL
        )'
    );

    $rowCount = (int)$pdo->query('SELECT COUNT(*) FROM articles')->fetchColumn();
    if ($rowCount === 0) {
        $seed = [
            ['Building with PHP APIs', 'PHP can serve JSON endpoints quickly and cleanly.', 'Arjun', '2026-04-01'],
            ['Async JavaScript Updates', 'Use fetch and DOM updates to avoid full page reloads.', 'Nina', '2026-04-02'],
            ['Why SQLite is Handy', 'SQLite is file-based, portable, and great for demos.', 'Ravi', '2026-04-03'],
            ['Designing Better UIs', 'Small visual details can make interfaces feel intentional.', 'Maya', '2026-04-04'],
            ['Pagination Basics', 'Load data in chunks for faster first paint.', 'Leo', '2026-04-05'],
            ['Simple Search Patterns', 'Filter content server-side to keep payloads small.', 'Asha', '2026-04-06'],
            ['Error Handling Tips', 'Return clear status codes and safe error messages.', 'Ishan', '2026-04-07'],
            ['Progressive Enhancement', 'Start with HTML, then improve with JS behavior.', 'Zara', '2026-04-08']
        ];

        $insert = $pdo->prepare(
            'INSERT INTO articles (title, body, author, created_at) VALUES (:title, :body, :author, :created_at)'
        );

        foreach ($seed as $article) {
            $insert->execute([
                ':title' => $article[0],
                ':body' => $article[1],
                ':author' => $article[2],
                ':created_at' => $article[3]
            ]);
        }
    }

    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = max(1, min(20, (int)($_GET['limit'] ?? 4)));
    $query = trim((string)($_GET['q'] ?? ''));
    $offset = ($page - 1) * $limit;

    if ($query !== '') {
        $countStmt = $pdo->prepare('SELECT COUNT(*) FROM articles WHERE title LIKE :q OR body LIKE :q');
        $countStmt->execute([':q' => '%' . $query . '%']);

        $stmt = $pdo->prepare(
            'SELECT id, title, body, author, created_at
             FROM articles
             WHERE title LIKE :q OR body LIKE :q
             ORDER BY id DESC
             LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue(':q', '%' . $query . '%', PDO::PARAM_STR);
    } else {
        $countStmt = $pdo->query('SELECT COUNT(*) FROM articles');

        $stmt = $pdo->prepare(
            'SELECT id, title, body, author, created_at
             FROM articles
             ORDER BY id DESC
             LIMIT :limit OFFSET :offset'
        );
    }

    $total = (int)$countStmt->fetchColumn();
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'items' => $items,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'hasMore' => ($offset + count($items)) < $total
        ]
    ], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Server error',
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_SLASHES);
}
