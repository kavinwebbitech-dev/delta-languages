<?php

use Illuminate\Support\Facades\Session;

if (!function_exists('isProductInCart')) {
    function isProductInCart($productId) {
        $cart = Session::get('cart', []);
        return isset($cart[$productId]);
    }
}
