<?php

use App\Models\Category;
use App\Models\Product;

function getAllCategories(){
    return Category::All();
}