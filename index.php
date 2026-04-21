<?php
require 'includes/db.php';
require 'includes/session.php';
include 'includes/header.php';

$result = $conn->query("SELECT * FROM products");
?>

<div class="p-6 grid grid-cols-3 gap-6">
<?php while ($row = $result->fetch_assoc()): ?>
    <div class="bg-white p-4 shadow">
        <img src="assets/<?php echo $row['image']; ?>" class="h-40 w-full object-cover">
        <h2 class="text-lg font-bold"><?php echo $row['name']; ?></h2>
        <p>₹<?php echo $row['price']; ?></p>

        <a href="pages/product.php?id=<?php echo $row['id']; ?>" 
           class="bg-blue-500 text-white px-3 py-1 inline-block mt-2">
           View
        </a>
    </div>
<?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>