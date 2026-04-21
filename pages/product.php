<?php
require '../includes/db.php';
require '../includes/session.php';
include '../includes/header.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
?>

<div class="p-6">
    <img src="../assets/<?php echo $product['image']; ?>" class="h-60">
    <h1 class="text-2xl"><?php echo $product['name']; ?></h1>
    <p><?php echo $product['description']; ?></p>
    <p class="text-xl">₹<?php echo $product['price']; ?></p>

    <a href="../pages/cart.php?add=<?php echo $product['id']; ?>" 
       class="bg-green-500 text-white px-4 py-2">
       Add to Cart
    </a>
</div>

<?php include '../includes/footer.php'; ?>