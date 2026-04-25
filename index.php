<?php
session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        ['id'=>1,'name'=>'iPhone 15','price'=>999,'img'=>'📱','cat'=>'Electronics'],
        ['id'=>2,'name'=>'MacBook Pro','price'=>1999,'img'=>'💻','cat'=>'Electronics'],
        ['id'=>3,'name'=>'Nike Shoes','price'=>129,'
