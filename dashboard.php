<?php
require_once 'config.php';
requireLogin();

$userId = currentUserId();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $title = trim($_POST['title'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $category = trim($_POST['category'] ?? 'Other');
    $date = $_POST['date'] ?? date('Y-m-d');
    $note = trim($_POST['note'] ?? '');

    if ($title === '' || $amount <= 0) {
        $message = 'Enter an expense title and amount.';
    } else {
        $stmt = $db->prepare('INSERT INTO expenses (user_id, title, amount, category, expense_date, note) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$userId, $title, $amount, $category, $date, $note]);
        header('Location: dashboard.php');
        exit;
    }
}

$stmt = $db->prepare('SELECT * FROM expenses WHERE user_id = ? ORDER BY expense_date DESC, id DESC');
$stmt->execute([$userId]);
$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalStmt = $db->prepare('SELECT SUM(amount) AS total FROM expenses WHERE user_id = ?');
$totalStmt->execute([$userId]);
$total = $totalStmt->fetchColumn() ?: 0;

$categoryStmt = $db->prepare('SELECT category, SUM(amount) AS category_total FROM expenses WHERE user_id = ? GROUP BY category ORDER BY category_total DESC');
$categoryStmt->execute([$userId]);
$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);

$editExpense = null;
if (isset($_GET['edit_id'])) {
    $editId = intval($_GET['edit_id']);
    if ($editId > 0) {
        $stmt = $db->prepare('SELECT * FROM expenses WHERE id = ? AND user_id = ?');
        $stmt->execute([$editId, $userId]);
        $editExpense = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

$editVisible = $editExpense !== null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Expense Tracker</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>My Expenses</h1>
      <p>Welcome back, <?= htmlspecialchars(currentUserEmail()) ?>.</p>
    </div>

    <?php if ($message): ?>
      <div class="error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="card">
      <h2>Add Expense</h2>
      <form method="post" action="dashboard.php">
        <input type="hidden" name="action" value="add">
        <label>Title</label>
        <input type="text" name="title" required>

        <label>Amount</label>
        <input type="number" step="0.01" name="amount" required>

        <label>Category</label>
        <select name="category">
          <option value="Food">Food</option>
          <option value="Transport">Transport</option>
          <option value="Shopping">Shopping</option>
          <option value="Bills">Bills</option>
          <option value="Other">Other</option>
        </select>

        <label>Date</label>
        <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>

        <label>Note</label>
        <textarea name="note" rows="3"></textarea>

        <button type="submit">Add Expense</button>
      </form>
    </div>

    <div class="card">
      <h2>Summary</h2>
      <p class="status">Total spent: <strong>$<?= number_format($total, 2) ?></strong></p>
      <?php if ($categories): ?>
        <div class="table-wrapper">
          <table>
            <thead>
              <tr><th>Category</th><th>Amount</th></tr>
            </thead>
            <tbody>
              <?php foreach ($categories as $row): ?>
                <tr>
                  <td><?= htmlspecialchars($row['category']) ?></td>
                  <td>$<?= number_format($row['category_total'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p class="status">No expenses yet.</p>
      <?php endif; ?>
    </div>

    <div class="card">
      <h2>Expense History</h2>
      <?php if ($expenses): ?>
        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>Title</th>
                <th>Amount</th>
                <th>Category</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($expenses as $expense): ?>
                <tr>
                  <td><?= htmlspecialchars($expense['title']) ?></td>
                  <td>$<?= number_format($expense['amount'], 2) ?></td>
                  <td><?= htmlspecialchars($expense['category']) ?></td>
                  <td><?= htmlspecialchars($expense['expense_date']) ?></td>
                  <td>
                    <a class="secondary" href="dashboard.php?edit_id=<?= $expense['id'] ?>">Edit</a>
                    <button type="button" class="secondary" onclick="confirmDelete(<?= $expense['id'] ?>)">Delete</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p class="status">No expense records found.</p>
      <?php endif; ?>
    </div>

    <div class="card" id="edit-form" style="display:<?= $editVisible ? 'block' : 'none' ?>;">
      <h2>Edit Expense</h2>
      <form method="post" action="edit_expense.php">
        <input type="hidden" name="id" value="<?= htmlspecialchars($editExpense['id'] ?? '') ?>">

        <label>Title</label>
        <input type="text" name="title" required value="<?= htmlspecialchars($editExpense['title'] ?? '') ?>">

        <label>Amount</label>
        <input type="number" step="0.01" name="amount" required value="<?= htmlspecialchars($editExpense['amount'] ?? '') ?>">

        <label>Category</label>
        <select name="category">
          <option value="Food" <?= isset($editExpense['category']) && $editExpense['category'] === 'Food' ? 'selected' : '' ?>>Food</option>
          <option value="Transport" <?= isset($editExpense['category']) && $editExpense['category'] === 'Transport' ? 'selected' : '' ?>>Transport</option>
          <option value="Shopping" <?= isset($editExpense['category']) && $editExpense['category'] === 'Shopping' ? 'selected' : '' ?>>Shopping</option>
          <option value="Bills" <?= isset($editExpense['category']) && $editExpense['category'] === 'Bills' ? 'selected' : '' ?>>Bills</option>
          <option value="Other" <?= isset($editExpense['category']) && $editExpense['category'] === 'Other' ? 'selected' : '' ?>>Other</option>
        </select>

        <label>Date</label>
        <input type="date" name="date" required value="<?= htmlspecialchars($editExpense['expense_date'] ?? '') ?>">

        <label>Note</label>
        <textarea name="note" rows="3"><?= htmlspecialchars($editExpense['note'] ?? '') ?></textarea>

        <div class="form-actions">
          <button type="submit">Save Changes</button>
          <button type="button" class="secondary" onclick="hideEditForm()">Cancel</button>
        </div>
      </form>
    </div>

    <div class="card">
      <a href="logout.php">Logout</a>
  </div>
</body>
</html>
