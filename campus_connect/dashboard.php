<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit();
}

$stmt = $conn->query("SELECT marketplace_Items.*, users.username FROM marketplace_Items JOIN users ON marketplace_Items.user_id = users.id ORDER BY created_at DESC");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
<a href="add_item.php">Add Item</a> | <a href="logout.php">Logout</a>

<h3>Marketplace</h3>
<?php foreach($items as $item): ?>
    <div style="border:1px solid #ccc; padding:10px; margin:10px;">
        <strong><?php echo htmlspecialchars($item['title']); ?></strong> by <?php echo htmlspecialchars($item['username']); ?><br/>
        Price: $<?php echo $item['price']; ?><br/>
        <?php if($item['image']): ?>
            <img src="uploads/<?php echo $item['image']; ?>" width="100"/>
        <?php endif; ?>
        <p><?php echo htmlspecialchars($item['description']); ?></p>
    </div>
<?php endforeach; ?>