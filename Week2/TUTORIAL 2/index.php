<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
        // Exercise 1

        // echo "<h2>Exercise 1</h2>";

        // $categories = ["Laptops", "Phones", "Accessories", "Audio"];
        // foreach ($categories as $x){
        //     echo "$x <br>";
        // }


        // Exercise 2

        // echo "<h2>Exercise 2</h2>";

        // $product = [
        //     "name" => "Wireless Mouse",
        //     "price" => 850,
        //     "stock" => 12
        // ];

        // echo $product["name"];
        // echo "<br>";
        // echo $product["price"];
        // echo "<br>";
        // echo $product["stock"];
        // echo "<br>";

        // Exercise 3

        // echo "<h2>Exercise 3</h2>";

        // $products = [
        //     ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        //     ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        //     ["id"=>103, "name"=>"USB-A Cable", "category"=>"Accessories", "price"=>250, "stock"=>20],
        //     ["id"=>104, "name"=>"Headphone", "category"=>"Accessories", "price"=>4000, "stock"=>22],
        //     ["id"=>105, "name"=>"Laptop", "category"=>"Computer", "price"=>600000, "stock"=>24]
            
        // ];

        // foreach ($products as $product){
        //     echo "Product name: ". $product["name"]."<br>";
        //     echo "Category: ". $product["category"]. "<br>";
        //     echo "Price: ". $product["price"]."<br>";
        //     echo "Stock: ". $product["stock"]."<br> <br>";
        // }


        // Exercise 4

        // echo "<h2>Exercise 5</h2>";

        // $products = [
        //     ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>542],
        //     ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>532],
        //     ["id"=>103, "name"=>"USB-A Cable", "category"=>"Accessories", "price"=>250, "stock"=>6542],
        //     ["id"=>104, "name"=>"Headphone", "category"=>"Accessories", "price"=>4000, "stock"=>199],
        //     ["id"=>105, "name"=>"Laptop", "category"=>"Computer", "price"=>600000, "stock"=>499]
        // ];

        // $filtered_products = array_filter($products, function($product){
        //     return $product["price"] > 500;
        // });

        // foreach ($filtered_products as $product) {
        //     echo "Product name: " . $product["name"] . "<br>";
        //     echo "Category: " . $product["category"] . "<br>";
        //     echo "Price: " . $product["price"] . "<br>";
        //     echo "Stock: " . $product["stock"] . "<br>";
        //     echo "<br>";
        // };

        // Exercise 5

        // echo "<h2>Exercise 7</h2>";

        // $products = [
        //     ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>4],
        //     ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>32],
        //     ["id"=>103, "name"=>"USB-A Cable", "category"=>"Accessories", "price"=>250, "stock"=>2],
        //     ["id"=>104, "name"=>"Headphone", "category"=>"Accessories", "price"=>4000, "stock"=>199],
        //     ["id"=>105, "name"=>"Laptop", "category"=>"Computer", "price"=>600000, "stock"=>9]
        // ];

        // $product_names = array_map(fn($product)=> $product["name"], $products);

        // foreach ($product_names as $name) {
        //     echo $name . "<br> <br>";
        // };


        // Exercise 6

        // echo "<h2>Exercise 9</h2>";

        // $products = [
        //     ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>4],
        //     ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>32],
        //     ["id"=>103, "name"=>"USB-A Cable", "category"=>"Accessories", "price"=>250, "stock"=>2],
        //     ["id"=>104, "name"=>"Headphone", "category"=>"Accessories", "price"=>4000, "stock"=>199],
        //     ["id"=>105, "name"=>"Laptop", "category"=>"Computer", "price"=>600000, "stock"=>9]
        // ];

        // $product_value = array_reduce($products, fn ($total, $product) => $total + ($product["price"] * $product["stock"]), 0 );

        // echo "Total Stock Value: Rs. " . $product_value;

     // Exercise 8

        // echo "<h2>Exercise 8</h2>";

        // $products = [
        //     ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>4],
        //     ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>32],
        //     ["id"=>103, "name"=>"USB-A Cable", "category"=>"Accessories", "price"=>250, "stock"=>2],
        //     ["id"=>104, "name"=>"Headphone", "category"=>"Accessories", "price"=>4000, "stock"=>199],
        //     ["id"=>105, "name"=>"Laptop", "category"=>"Computer", "price"=>600000, "stock"=>9]
        // ];

        // $reversed_products = array_reverse($products);

        // echo "<h3>Original</h3>";
        // foreach ($products as $product) {
        //     echo $product["name"] . "<br>";
        // };

        // echo "<h3>Reversed</h3>";
        // foreach ($reversed_products as $product) {
        //     echo $product["name"] . "<br>";
        // };

        // Exercise 9

        // echo "<h2>Exercise 9</h2>";

        // $products = [
        //     ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>4],
        //     ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>32],
        //     ["id"=>103, "name"=>"USB-A Cable", "category"=>"Accessories", "price"=>250, "stock"=>2],
        //     ["id"=>104, "name"=>"Headphone", "category"=>"Accessories", "price"=>4000, "stock"=>199],
        //     ["id"=>105, "name"=>"Laptop", "category"=>"Computer", "price"=>600000, "stock"=>9]
        // ];

        // function formatPrice($price) {
        //     return "Rs. " . $price;
        // }

        // foreach ($products as $product) {
        //     echo "Product name: " . $product["name"] . "<br>";
        //     echo "Price: " . formatPrice($product["price"]) . "<br>";
        //     echo "<br>";
        // };

        // Exercise 10

        // echo "<h2>Exercise 10</h2>";

        // $products = [
        //     ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>4],
        //     ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>32],
        //     ["id"=>103, "name"=>"USB-A Cable", "category"=>"Accessories", "price"=>250, "stock"=>2],
        //     ["id"=>104, "name"=>"Headphone", "category"=>"Accessories", "price"=>4000, "stock"=>199],
        //     ["id"=>105, "name"=>"Laptop", "category"=>"Computer", "price"=>600000, "stock"=>9]
        // ];

        // function formatPrice($price) {
        //     return "Rs. " . $price;
        // }

        // function getProductsUnderPrice($products, $maxPrice) {
        //     return array_filter($products, fn($product) => $product["price"] <= $maxPrice);
        // }

        // $cheap_products = getProductsUnderPrice($products, 1000);

        // foreach ($cheap_products as $product) {
        //     echo "Product name: " . $product["name"] . "<br>";
        //     echo "Price: " . formatPrice($product["price"]) . "<br>";
        //     echo "<br>";
        // };

        // Exercise 11

        echo "<h2>Exercise 11</h2>";

        require_once "functions.php";

        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>4],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>32],
            ["id"=>103, "name"=>"USB-A Cable", "category"=>"Accessories", "price"=>250, "stock"=>2],
            ["id"=>104, "name"=>"Headphone", "category"=>"Accessories", "price"=>4000, "stock"=>199],
            ["id"=>105, "name"=>"Laptop", "category"=>"Computer", "price"=>600000, "stock"=>9]
        ];

        $cheap_products = getProductsUnderPrice($products, 1000);

        foreach ($cheap_products as $product) {
            echo "Product name: " . $product["name"] . "<br>";
            echo "Price: " . formatPrice($product["price"]) . "<br>";
            echo "<br>";
        };

    ?>
</body>
</html>
