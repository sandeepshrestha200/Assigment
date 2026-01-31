<!-- The Task: Write a PHP function that takes an array of strings (e.g., product names)
and returns only those that start with the letter "S," sorted alphabetically. -->


<?php

$products = ['Samsung', 'Apple', 'Sony', 'LG'];

function filterProductsWithS($products) {
    $filteredProducts = [];
    foreach ($products as $product) {
        if ($product[0] === 'S' || $product[0] === 's') {
            $filteredProducts[] = $product;
        }
    }
    sort($filteredProducts);
    return $filteredProducts;
}

print_r(filterProductsWithS($products));
?>