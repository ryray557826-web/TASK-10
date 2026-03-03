<?php
require_once 'insert.php';
require_once 'update.php';
require_once 'delete.php';
require_once 'select.php';

$editUser = null;
if (isset($_GET['edit'])) {
    $u_id = intval($_GET['edit']);
    $stmt = $pdo->prepare(
        'SELECT u.*, o.product, o.amount
         FROM users u
         JOIN orders o ON u.user_id = o.user_id
         WHERE u.user_id = ?'
    );
    $stmt->execute([$u_id]);
    $editUser = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Management System</title>
<style>
body {
    font-family: sans-serif;
    background: #f0f2f5;
    color: #1c1e21;
    display: flex;
    justify-content: center;
    padding: 20px;
}

.container {
    width: 100%;
    max-width: 800px;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* Form Styling */
form {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 40px;
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
}

input {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
}

/* Buttons */
.btn {
    padding: 12px;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
}

.btn-add { background: #28a745; color: white; }
.btn-update { background: #007bff; color: white; }
.btn-cancel { background: #6c757d; color: white; margin-top: 5px; }

/* Table Styling */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th { background: #f8f9fa; color: #666; font-size: 13px; text-transform: uppercase; }

.edit-link { color: #007bff; text-decoration: none; margin-right: 10px; }
.delete-link { color: #dc3545; text-decoration: none; }</style>
</head>
<body>
<div class="container">
    <h2>PDO CRUD</h2>
    <h3><?= $editUser ? 'Update Record' : 'Add New User & Order' ?></h3>
    <form method="POST">
        <?php if ($editUser): ?>
            <input type="hidden" name="user_id" value="<?= $editUser['user_id'] ?>">
        <?php endif; ?>
        <input type="text" name="name" placeholder="Full Name"
               value="<?= htmlspecialchars($editUser['name'] ?? '') ?>" required>
        <input type="email" name="email" placeholder="Email"
               value="<?= htmlspecialchars($editUser['email'] ?? '') ?>" required>
        <input type="text" name="product" placeholder="Product"
               value="<?= htmlspecialchars($editUser['product'] ?? '') ?>" required>
        <input type="number" step="0.01" name="amount" placeholder="0.00"
               value="<?= htmlspecialchars($editUser['amount'] ?? '') ?>" required>
        <div style="grid-column: 1 / -1;">
            <button type="submit"
                    name="<?= $editUser ? 'update' : 'add' ?>"
                    class="btn <?= $editUser ? 'btn-update' : 'btn-add' ?>">
                <?= $editUser ? 'Update Record' : 'Add Record' ?>
            </button>
            <?php if ($editUser): ?>
                <a href="landing.php" class="btn" style="background:#95a5a6">Cancel</a>
            <?php endif; ?>
        </div>
    </form>

    <h3>User & Order List</h3>
    <table>
        <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Product</th>
                <th>Amount</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['user_id'] ?></td>
                <td><strong><?= htmlspecialchars($user['name']) ?></strong></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['product']) ?></td>
                <td>$<?= number_format($user['amount'], 2) ?></td>
                <td>
                    <a href="?edit=<?= $user['user_id'] ?>"
                       class="edit-link">Edit</a>
                    <a href="?delete=<?= $user['user_id'] ?>"
                       class="delete-link"
                       onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>