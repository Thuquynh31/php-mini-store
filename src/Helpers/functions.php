<?php

function getStockStatus($quantity) {
    if ($quantity <= 0) {
        return "Out of stock";
    } elseif ($quantity <= 2) {
        return "Low stock";
    }
    return "Available";
}

function getTotalQuantity($products) {
    $total = 0;
    foreach ($products as $p) {
        $total += $p['quantity'];
    }
    return $total;
}

function getAvailableProducts($products) {
    $result = [];
    foreach ($products as $p) {
        if ($p['quantity'] > 0) {
            $result[] = $p;
        }
    }
    return $result;
}