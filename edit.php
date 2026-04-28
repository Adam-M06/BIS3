<?php
include "server1.php"; 


if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    
    $qry = mysqli_query($db, "SELECT * FROM product WHERE id='$id'");
    $data = mysqli_fetch_array($qry);

    if(!$data) {
        die("Product not found!");
    }
} else {
    header("location:products.php");
    exit();
}

if(isset($_POST['update'])) {
    $productname = mysqli_real_escape_string($db, $_POST['productname']);
    $description = mysqli_real_escape_string($db, $_POST['Discription']);
    $price = mysqli_real_escape_string($db, $_POST['price']);
    
    
    $sql = "UPDATE product SET productname='$productname', Discription='$description', price='$price' WHERE id='$id'";
    $edit = mysqli_query($db, $sql);
    
    if($edit) {
        header("location:products.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Product | Project</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <div class="nav-container">
    <h1>Travilife</h1>
    <nav>
      <ul class="nav-items">
        <li><a href="products.php">Back to Products</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="auth fade-in">
  <h2>Update Product</h2>
  <form class="auth-form" method="POST">
    <label style="display:block; margin-bottom:5px; color:var(--primary); font-weight:bold;">Product Name</label>
    <input type="text" name="productname" value="<?php echo $data['productname']; ?>" required>
    
    <label style="display:block; margin-bottom:5px; color:var(--primary); font-weight:bold;">Discription</label>
    <input type="text" name="Discription" value="<?php echo $data['Discription']; ?>" required>
    
    <label style="display:block; margin-bottom:5px; color:var(--primary); font-weight:bold;">Price (EGP)</label>
    <input type="text" name="price" value="<?php echo $data['price']; ?>" required>
    
    <button type="submit" name="update">Save Changes</button>
  </form>
</section>

</body>
</html>