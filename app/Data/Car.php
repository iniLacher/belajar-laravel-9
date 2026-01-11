<?php
namespace App\Data;

class Car {
    public function __construct(
        public string $brand,
        public string $model
    ) {
        
    }
}