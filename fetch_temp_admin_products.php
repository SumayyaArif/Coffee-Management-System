<?php
session_start();
header('Content-Type: application/json');

$temp_products_for_display = [];
if (isset($_SESSION['temp_product_details']) && is_array($_SESSION['temp_product_details'])) {
    foreach ($_SESSION['temp_product_details'] as $id => $data) {
        $temp_products_for_display[] = [
            'Product_Id' => $id,
            'image' => $data['image'],
            'description' => $data['description']
        ];
    }
}

echo json_encode($temp_products_for_display);
?>