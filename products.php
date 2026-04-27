<?php 
include('server1.php'); 


if (!isset($_SESSION['username'])) {
    header('location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products | INANCE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <style>
    .admin-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 15px;
        padding-bottom: 15px;
    }
    .btn-edit {
        background-color: #ffc107;
        color: #000;
        padding: 5px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: bold;
    }
    .btn-delete {
        background-color: #dc3545;
        color: #fff;
        padding: 5px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: bold;
    }
  </style>
</head>
<body>

<header>
  <div class="nav-container">
    <h1>INANCE</h1>
    <nav>
      <ul class="nav-items">
        <li><a href="index.html">Home</a></li>
        <li><a href="products.php" class="active">Products</a></li>
        <li><a href="about.html">About Us</a></li>
        <li><a href="feedback.html">Feedback</a></li>
        <li><a href="contact.html">Contact Us</a></li>
        <li><a href="server1.php?logout=1" style="color: #dc3545;">Logout</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="products fade-in">
  <h2>Our Equipments</h2>
  <div class="products-container">
    <?php
    $records = mysqli_query($db, "SELECT * FROM product"); 
    if (mysqli_num_rows($records) > 0) {
        while($data = mysqli_fetch_array($records)) { 
        ?>
            <div class="product-card">
                <img src="img/<?php echo $data['image']; ?>" alt="Maintenance Equipment">
                <h3><?php echo $data['productname']; ?></h3>
                <p><?php echo $data['Discription']; ?></p>
                <strong>EGP <?php echo $data['price']; ?></strong>
                <div class="admin-actions">
                    <a href="edit.php?id=<?php echo $data['id']; ?>" class="btn-edit"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                    <a href="delete.php?id=<?php echo $data['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i> Delete</a>
                </div>
            </div>
        <?php 
        } 
    } else {
        echo "<p style='text-align:center; width:100%;'>No equipments found.</p>";
    }
    ?>
  </div>
</section>
</body>
</html>