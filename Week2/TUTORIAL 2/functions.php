<?php

function formatPrice($price) {
    return "Rs. " . $price;
}

function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, fn($product) => $product["price"] <= $maxPrice);
}