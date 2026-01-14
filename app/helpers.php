<?php

use App\Services\CarService;

if (!function_exists('cars')) {
    function cars(): CarService
    {
        return app(CarService::class);
    }
}
