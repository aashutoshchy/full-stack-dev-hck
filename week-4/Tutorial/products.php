<?php
require 'connect.php';


$q = trim($_GET['q'] ?? '');
$search = '%' . $q . '%';
$perPage = 10;

$count = $pdo->prepare(
    'SELECT COUNT(*) FROM Products WHERE ProductName LIKE ?'
);
$count->execute([$search]);
$totalPages = max(1, (int) ceil($count->fetchColumn() / $perPage));

$page = (int) ($_GET['page'] ?? 1);
$page = min(max(1, $page), $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare(
    'SELECT * FROM Products WHERE ProductName LIKE ?
     ORDER BY ProductID LIMIT ? OFFSET ?'
);
$stmt->bindValue(1, $search);
$stmt->bindValue(2, $perPage, PDO::PARAM_INT);
$stmt->bindValue(3, $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Products</title>
    <style>
        body {
            background-color: #322f2f;
            color: white;
        }

        /*table {
            border: 2px solid white;
        }

        tr {
            display: flex;
            justify-content: space-between;
            gap: 80px;
            align-items: center;
        }

        tr:first-child {
            background: black;
        }*/

        tr td{
            padding: 10px 10px;
        }

        .action-btns {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        a {
            background-color: white;
            padding: 8px 15px;
            outline: none;
            border-radius: 18px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>Products</h1>
    <p><a href="add.php">Add product</a></p>

    <form method="get">
        <input type="search" name="q" value="<?= htmlspecialchars($q) ?>">
        <button type="submit">Search</button>
    </form>

    <?php if (!$products): ?>
        <p>No products found.</p>
    <?php endif; ?>

    <table>
        <tr>
            <th>Image</th><th>Name</th><th>Price</th><th>Actions</th>
        </tr>
        <?php foreach ($products as $row): ?>
            <tr>
                <td>
                    <?php if ($row['ProductImage']): ?>
                        <img src="uploads/<?= htmlspecialchars($row['ProductImage']) ?>"
                             alt="<?= htmlspecialchars($row['ProductName']) ?>"
                             width="80">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['ProductName']) ?></td>
                <td><?= htmlspecialchars($row['Price']) ?></td>
                <td class="action-btns">
                    <a href="edit.php?id=<?= (int) $row['ProductID'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $row['ProductID'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p>Page:
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php $link = http_build_query(['q' => $q, 'page' => $i]); ?>
            <a href="?<?= htmlspecialchars($link) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </p>
</body>
</html>
