<?php
require '../includes/db.php';
require '../includes/session.php';
include '../includes/header.php';

// add to cart
if (isset($_GET['add'])) {
    $_SESSION['cart'][] = $_GET['add'];
}

// remove
if (isset($_GET['remove'])) {
    $key = array_search($_GET['remove'], $_SESSION['cart']);
    if ($key !== false) {
        unset($_SESSION['cart'][$key]);
    }
}
?>

<div class="p-6">
<h1 class="text-xl mb-4">Cart</h1>

<?php foreach ($_SESSION['cart'] as $id): 
    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $item = $result->fetch_assoc();
?>
    <div class="bg-white p-3 mb-2 flex justify-between">
        <span><?php echo $item['name']; ?></span>
        <a href="?remove=<?php echo $id; ?>" class="text-red-500">Remove</a>
    </div>
<?php endforeach; ?>

</div>

<?php include '../includes/footer.php'; ?>