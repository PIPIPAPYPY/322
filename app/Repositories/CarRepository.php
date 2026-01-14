<?php

namespace App\Repositories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class CarRepository
{
    public function getAvailableCars(
        array $comfortCategoryIds,
        Carbon $startAt,
        Carbon $endAt,
        ?int $carModelId = null,
        ?int $comfortCategoryId = null
    ): Collection {
        return Car::query()
            ->with(['carModel.comfortCategory', 'driver'])
            ->whereHas('carModel', function ($query) use ($comfortCategoryIds, $comfortCategoryId) {
                $query->whereIn('comfort_category_id', $comfortCategoryIds);

                if ($comfortCategoryId !== null) {
                    $query->where('comfort_category_id', $comfortCategoryId);
                }
            })
            ->when($carModelId !== null, function ($query) use ($carModelId) {
                $query->where('car_model_id', $carModelId);
            })
            ->whereDoesntHave('bookings', function ($query) use ($startAt, $endAt) {
                $query->where(function ($q) use ($startAt, $endAt) {
                    $q->where('start_at', '<', $endAt)
                      ->where('end_at', '>', $startAt);
                });
            })
            ->get();
    }
}
