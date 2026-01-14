<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\CarRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class CarService
{
    public function __construct(
        private readonly CarRepository $carRepository
    ) {}

    public function getAvailableCarsForUser(
        int $userId,
        Carbon $startAt,
        Carbon $endAt,
        ?int $carModelId = null,
        ?int $comfortCategoryId = null
    ): Collection {
        $user = User::with('position.comfortCategories')->findOrFail($userId);

        $comfortCategoryIds = $user->position?->comfortCategories->pluck('id')->toArray() ?? [];

        if (empty($comfortCategoryIds)) {
            return new Collection();
        }

        return $this->carRepository->getAvailableCars(
            $comfortCategoryIds,
            $startAt,
            $endAt,
            $carModelId,
            $comfortCategoryId
        );
    }
}
