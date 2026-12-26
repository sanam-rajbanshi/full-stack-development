<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'm.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.level = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM courses m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.id, m.title, m.description, m.image, m.subject, m.level, m.length_weeks'
     . $fromSql . $whereSql
     . ' ORDER BY m.id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Courses</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <strong>Courses</strong>
    <nav><a href="index.php">Home</a> <a href="add.php">Add Course</a></nav>
  </header>
  <main>
    <h1>Courses</h1>

    <form class="search-form" method="get" action="index.php">
      <input type="search" name="q" placeholder="Search" aria-label="Search by title"
             value="<?= htmlspecialchars($search) ?>">
      <select name="filter" aria-label="Filter by level">
        <option value="">All</option>
        <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $option): ?>
          <option value="<?= $option ?>" <?= $option === $filter ? 'selected' : '' ?>><?= $option ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Search</button>
      <a href="index.php">Reset</a>
    </form>

    <section class="resource-grid">
    <?php if (!$rows): ?>
      <p>No records found.</p>
    <?php endif; ?>
    <?php foreach ($rows as $row): ?>
      <article class="card">
        <?php if (!empty($row['image'])): ?>
          <?php if (preg_match('#^https?://#i', $row['image'])): // the first four courses use web images ?>
            <img src="<?= htmlspecialchars($row['image']) ?>" alt="">
          <?php else: ?>
            <img src="uploads/<?= rawurlencode($row['image']) ?>" alt="">
          <?php endif; ?>
        <?php endif; ?>
        <h3><?= htmlspecialchars($row['title']) ?></h3>
        <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
        <p><?= htmlspecialchars($row['subject']) ?> | <?= htmlspecialchars($row['level']) ?> | <?= (int) $row['length_weeks'] ?> week(s)</p>
        <p>
          <a href="edit.php?id=<?= (int) $row['id'] ?>">Edit</a>
          <a href="delete.php?id=<?= (int) $row['id'] ?>">Delete</a>
        </p>
      </article>
    <?php endforeach; ?>
    </section>

    <div class="page-links">
      <?php
      for ($i = 1; $i <= $totalPages; $i++) {
          $linkParams = ['page' => $i];
          if ($search !== '') {
              $linkParams['q'] = $search;
          }
          if ($filter !== '') {
              $linkParams['filter'] = $filter;
          }
          $url = 'index.php?' . http_build_query($linkParams);
          echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
      }
      ?>
    </div>
  </main>
</body>
</html>
