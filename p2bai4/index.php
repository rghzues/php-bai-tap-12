<?php
session_start();

class Product {
    public $id, $name, $price, $quantity, $category;

    public function __construct($id, $name, $price, $quantity, $category) {
        $this->id = $id; $this->name = $name;
        $this->price = $price; $this->quantity = $quantity;
        $this->category = $category;
    }

    public function getTotalValue() { return $this->price * $this->quantity; }
    
    public function getStatus() {
        if ($this->quantity >= 5) return "Available";
        if ($this->quantity >= 1) return "Low Stock";
        return "Out of Stock";
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newP = new Product($_POST['id'], $_POST['name'], $_POST['price'], $_POST['quantity'], $_POST['category']);
    $_SESSION['inventory'][] = $newP;
}
?>

<form method="POST">
    ID: <input type="text" name="id" required><br>
    Name: <input type="text" name="name" required><br>
    Price: <input type="number" name="price" required><br>
    Qty: <input type="number" name="quantity" required><br>
    Category: 
    <select name="category">
        <option value="Electronics">Electronics</option>
        <option value="Clothing">Clothing</option>
        <option value="Food">Food</option>
    </select><br>
    <button type="submit">Add Product</button>
</form>

<table border="1" width="100%" style="margin-top: 20px;">
    <tr><th>ID</th><th>Name</th><th>Price</th><th>Qty</th><th>Category</th><th>Total</th><th>Status</th></tr>
    <?php if(isset($_SESSION['inventory'])) foreach($_SESSION['inventory'] as $item): ?>
    <tr>
        <td><?= $item->id ?></td>
        <td><?= $item->name ?></td>
        <td><?= number_format($item->price) ?></td>
        <td><?= $item->quantity ?></td>
        <td><?= $item->category ?></td>
        <td><?= number_format($item->getTotalValue()) ?></td>
        <td><?= $item->getStatus() ?></td>
    </tr>
    <?php endforeach; ?>
</table>