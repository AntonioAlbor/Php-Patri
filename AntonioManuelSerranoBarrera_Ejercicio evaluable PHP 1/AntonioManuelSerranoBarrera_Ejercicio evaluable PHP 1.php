<?php

$categories = ["smartphones", "laptops", "televisions"];

$inventory = [
    "smartphones" => [
        ["name" => "Iphone 16", "price" => 600.99, "stock" => 60],
        ["name" => "Samsung Galaxy S24", "price" => 240.50, "stock" => 50]
    ],
    "laptops" => [
        ["name" => "Lenovo ThinkPad X1 Carbon", "price" => 750.00, "stock" => 20],
        ["name" => "Dell XPS 13", "price" => 1200.50, "stock" => 15]
    ],
    "televisions" => [
        ["name" => "LG OLED C1", "price" => 1300.99, "stock" => 25],
        ["name" => "Samsung QN90A", "price" => 1500.50, "stock" => 18]
    ]
];

$carrito = [];
function agregarAlCarrito($categoria, $producto, $cantidad)
{
    global $inventory, $carrito;

    foreach ($inventory[$categoria] as $item) {
        if ($item["name"] === $producto) {

            // Comprobamos si queda stock
            if ($item["stock"] < $cantidad) {
                echo "No hay suficiente stock del producto seleccionado";
                return;
            } else {
                $item["stock"] -= $cantidad; // Lo restamos
            }

            // Creamos el carrito
            $carrito[] = [
                "category" => $categoria,
                "product" => $producto,
                "quantity" => $cantidad,
                "price" => $item["price"],
            ];
            return;
        }
    }

    echo "El producto seleccionado no existe";
}

// Llamamos a la funcion mostrarCarrito
agregarAlCarrito("smartphones", "Iphone 16", 20);
agregarAlCarrito("laptops", "Dell XPS 13", 1);
agregarAlCarrito("televisions", "LG OLED C1", 1);
mostrarCarrito($carrito);

function mostrarCarrito($carrito)
{
    // Inicializamos variables
    $discount = 0;
    $total_amount = 0;
    $total_product_list = "";

    echo "Carrito de Compras:\n";
    foreach ($carrito as $item) {
        $subtotal = $item['price'] * $item['quantity'];
        $total_amount += $subtotal; // Sacamos el total 

        // Guardamos los productos en una lista para mostrarlo luego 
        $total_product_list = "$total_product_list {$item['product']} ({$item['quantity']})";
    }

    // Comprobación para aplicar discount 
    if ($total_amount > 100) {
        $discount = $total_amount * 0.10;
        $total_amount -= $discount;
        echo "Descuento del 10% aplicado\n";
    }

    echo "Carrito de Compras: $total_product_list - Total: $total_amount";
}
