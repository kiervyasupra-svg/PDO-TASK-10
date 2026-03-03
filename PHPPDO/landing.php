<?php

require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PDO</title>
  <style>
    /* General body styling */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f7f9;
      color: #333;
      margin: 0;
      padding: 20px;
    }

    h2, h3 {
      text-align: center;
      color: #2c3e50;
    }

    /* Form styling */
    form {
      max-width: 500px;
      margin: 20px auto;
      background: #fff;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    form label {
      display: block;
      margin: 10px 0 5px;
      font-weight: 600;
    }

    form input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      transition: border-color 0.3s;
    }

    form input:focus {
      border-color: #3498db;
      outline: none;
    }

    form button {
      padding: 12px 25px;
      background: #3498db;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      transition: background 0.3s;
    }

    form button:hover {
      background: #2980b9;
    }

    form a {
      margin-left: 10px;
      color: #e74c3c;
      text-decoration: none;
      font-weight: bold;
    }

    form a:hover {
      text-decoration: underline;
    }

    /* Table styling */
    table {
      width: 90%;
      margin: 20px auto;
      border-collapse: collapse;
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    table th, table td {
      padding: 15px;
      text-align: left;
    }

    table th {
      background: #3498db;
      color: #fff;
      font-weight: 600;
    }

    table tr:nth-child(even) {
      background: #f2f2f2;
    }

    table a {
      color: #3498db;
      text-decoration: none;
      font-weight: bold;
    }

    table a:hover {
      text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 600px) {
      table, form {
        width: 100%;
      }
    }

  </style>
</head>
<body>

<h2>PDO</h2>

<?php
$editUser = null;

if (isset($_GET['edit'])) {
  $users_id = $_GET['edit'];
  $stmt = $pdo->prepare("SELECT * FROM users WHERE users_id = ?");
  $stmt->execute([$users_id]);
  $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h3><?= $editUser ? 'Update User' : 'Add User' ?></h3>

<form method="POST">
  <?php if (!empty($editUser)): ?>
    <input type="hidden" name="users_id" value="<?= $editUser['users_id'] ?>">
  <?php endif; ?>

  <label>Name:</label>
  <input type="text" name="name" value="<?= !empty($editUser) ? $editUser['name'] : '' ?>" required>

  <label>Email:</label>
  <input type="email" name="email" value="<?= !empty($editUser) ? $editUser['email'] : '' ?>" required>

  <label>Product:</label>
<input type="text" name="product" placeholder="Product"
       value="<?= !empty($editUser) && isset($editUser['product']) ? htmlspecialchars($editUser['product']) : '' ?>" required>

<label>Amount:</label>
<input type="number" step="0.01" name="amount" placeholder="Amount"
       value="<?= !empty($editUser) && isset($editUser['amount']) ? htmlspecialchars($editUser['amount']) : '' ?>" required>
       
  <?php if (!empty($editUser)): ?>
    <button type="submit" name="update">Update</button>
    <a href="landing.php">Cancel</a>
  <?php else: ?>
    <button type="submit" name="add">Add</button>
  <?php endif; ?>
</form>

<hr>

<h3>User List</h3>

<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Product</th>
    <th>Amount</th>
    <th>Action</th>
  </tr>
  <?php foreach ($users as $user): ?>
  <tr>
    <td><?= htmlspecialchars($user['users_id']) ?></td>
    <td><?= htmlspecialchars($user['name']) ?></td>
    <td><?= htmlspecialchars($user['email']) ?></td>
    <td><?= htmlspecialchars($user['product']) ?></td>
    <td><?= htmlspecialchars($user['amount']) ?></td>
    <td>
      <a href="?edit=<?= $user['users_id'] ?>">Edit</a> |
      <a href="?delete=<?= $user['users_id'] ?>" 
         onclick="return confirm('⚠️ Are you sure you want to delete this user?')">
         Delete
      </a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>