<?php
session_start();

class Product {
    private $code, $name, $price, $stock; 

    public function __construct($code, $name, $price, $stock) {
        $this->code = $code; $this->name = $name;
        $this->price = $price; $this->stock = $stock; 
    }

    public function isInStock() { return $this->stock > 0; } 
    
  
    public function getCode() { return $this->code; }
    public function getName() { return $this->name; }
    public function getPrice() { return $this->price; }
    public function getStock() { return $this->stock; }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addProduct'])) {
    $newProduct = new Product($_POST['code'], $_POST['name'], $_POST['price'], $_POST['stock']); 
    $_SESSION['products'][] = $newProduct; 
    echo "Product added successfully!"; 
}
?>

<form method="POST">
    Code: <input type="text" name="code" required><br>
    Name: <input type="text" name="name" required><br>
    Price: <input type="number" name="price" required><br>
    Stock: <input type="number" name="stock" required><br>
    <button type="submit" name="addProduct">Add Product</button>
</form>

<table border="1">
    <tr><th>Code</th><th>Name</th><th>Price</th><th>Stock</th><th>Status</th></tr>
    <?php if(isset($_SESSION['products'])): ?>
        <?php foreach($_SESSION['products'] as $p): ?>
            <tr>
                <td><?= $p->getCode() ?></td>
                <td><?= $p->getName() ?></td>
                <td><?= number_format($p->getPrice()) ?> VND</td>
                <td><?= $p->getStock() ?></td>
                <td><?= $p->isInStock() ? "In Stock" : "Out of Stock" ?></td> </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>