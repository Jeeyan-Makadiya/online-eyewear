<?php
session_start();
require '../db/config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin') { 
  header('Location: ../login.php'); 
  exit; 
}

// Handle Add Product
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add'])) {
  $name=$_POST['name']; 
  $desc=$_POST['description']; 
  $price=(float)$_POST['price']; 
  $category=$_POST['category'];

  $image = '';
  if (!empty($_FILES['image']['name'])) {
    $image = time() . '_' . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $image);
  }

  $ins = $conn->prepare('INSERT INTO products (name,description,price,image,category) VALUES (?,?,?,?,?)');
  $ins->bind_param('ssdss',$name,$desc,$price,$image,$category);
  $ins->execute();
}

// Handle Delete
if (isset($_GET['del'])) {
  $id=(int)$_GET['del']; 
  $d = $conn->prepare('DELETE FROM products WHERE product_id = ?'); 
  $d->bind_param('i',$id); 
  $d->execute();
}

$res = $conn->query('SELECT * FROM products ORDER BY created_at DESC');
$products = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Manage Products | Eyewear Store</title>
  <link rel="stylesheet" href="../assets/style.css">
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
    }

    main.wrap {
      max-width: 1000px;
      margin: 50px auto;
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    }

    h1, h2 {
      color: #333;
      text-align: center;
      margin-bottom: 25px;
    }

    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px 25px;
      margin-bottom: 40px;
    }

    form input[type="text"],
    form input[type="number"],
    form input[type="file"],
    form textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      transition: border-color 0.3s;
    }

    form input:focus,
    form textarea:focus {
      border-color: #0077cc;
      outline: none;
    }

    form textarea {
      grid-column: span 2;
      resize: none;
      height: 80px;
    }

    form button {
      grid-column: span 2;
      background: #0077cc;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    form button:hover {
      background: #005fa3;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 15px;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background: #0077cc;
      color: white;
      text-transform: uppercase;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    tr:nth-child(even) {
      background: #f9f9f9;
    }

    tr:hover {
      background: #eef6ff;
      transition: background 0.3s;
    }

    td a {
      color: #d64545;
      text-decoration: none;
      font-weight: 600;
    }

    td a:hover {
      text-decoration: underline;
    }

    footer, header {
      background: #222;
      color: white;
      text-align: center;
      padding: 10px 0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      form {
        grid-template-columns: 1fr;
      }
      form textarea {
        grid-column: 1;
      }
    }
  </style>
</head>
<body>
  <?php include '../partials/header.php'; ?>

  <main class="wrap">
    <h1>🛍 Manage Products</h1>

    <h2>Add New Product</h2>
    <form method="post" enctype="multipart/form-data">
      <input type="text" name="name" placeholder="Product Name" required>
      <input type="text" name="category" placeholder="Category">
      <textarea name="description" placeholder="Description"></textarea>
      <input type="number" step="0.01" name="price" placeholder="Price" required>
      <input type="file" name="image" accept="image/*">
      <button type="submit" name="add">Add Product</button>
    </form>

    <h2>Existing Products</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Category</th>
        <th>Image</th>
        <th>Action</th>
      </tr>
      <?php foreach($products as $p): ?>
      <tr>
        <td><?= $p['product_id'] ?></td>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td>₹ <?= number_format($p['price'], 2) ?></td>
        <td><?= htmlspecialchars($p['category']) ?></td>
        <td>
          <?php if (!empty($p['image'])): ?>
            <img src="../assets/images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" width="60" style="border-radius:6px;">
          <?php else: ?>
            <em>No image</em>
          <?php endif; ?>
        </td>
        <td><a href="?del=<?= $p['product_id'] ?>" onclick="return confirm('Delete this product?')">Delete</a></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </main>

  <?php include '../partials/footer.php'; ?>
</body>
</html>
