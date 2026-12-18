<?php
require_once __DIR__ . '/config.php';

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
    $obj = ketNoi();
    $sql = 'SELECT masach, tensach, hinh, gia FROM sach';
    $params = [];
    $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
    if ($q !== '') {
        $sql .= " WHERE masach = ? OR tensach LIKE ? ESCAPE '!'";
        $key = strtr($q, ['!' => '!!', '%' => '!%', '_' => '!_']);
        $params = [$q, '%' . $key . '%'];
    }
    $stm = $obj->prepare($sql . ' ORDER BY masach');
    $stm->execute($params);
    $data = $stm->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Chưa đọc được danh mục. Kiểm tra kết nối và bảng sach trong cơ sở dữ liệu.');
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bookstore | Danh mục sách</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Xin chào 123</h1>
<main id="container">
    <header>
        <strong><svg aria-hidden="true" width="30" height="28" viewBox="0 0 30 28" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 7Q9 3 2 4v18q7-1 13 3 6-4 13-3V4Q21 3 15 7v18"/></svg> Bookstore</strong>
        <span>THƯ VIỆN SÁCH</span>
    </header>
    <section class="tools">
        <h1>Danh mục sách <small><?= count($data) ?></small></h1>
        <form method="get">
            <input type="search" name="q" value="<?= h($q) ?>" aria-label="Tên hoặc mã sách" placeholder="Nhập tên hoặc mã sách">
            <button type="submit">Tìm sách</button>
        </form>
    </section>
    <?php if (!$data): ?>
        <p>Không tìm thấy sách. <a href="./">Xem tất cả</a></p>
    <?php endif; ?>
    <section class="books" aria-label="Danh sách sách">
    <?php foreach ($data as $book): ?>
        <article class="book">
            <div class="cover">
                <img src="image_data/<?= rawurlencode($book['hinh']) ?>" alt="<?= h($book['tensach']) ?>">
            </div>
            <div class="meta">
                <span><?= h($book['masach']) ?></span>
                <b><?= number_format($book['gia'], 0, ',', '.') ?> đ</b>
            </div>
            <h2><?= h($book['tensach']) ?></h2>
        </article>
    <?php endforeach; ?>
    </section>
</main>
</body>
</html>
