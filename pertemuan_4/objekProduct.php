<?php
require_once 'product.php';

//objek product
$product1 = new Product("Laptop", 15000000);
echo $product1->getName() . "<br>";
echo $product1->getHarga()  . "<br>";