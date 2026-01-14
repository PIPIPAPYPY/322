<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AvailableCarsRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class CarController extends Controller
{
    public function available(AvailableCarsRequest $request): JsonResponse
    {
        $cars = cars()->getAvailableCarsForUser(
            userId: $request->validated('user_id'),
            startAt: Carbon::parse($request->validated('start_at')),
            endAt: Carbon::parse($request->validated('end_at')),
            carModelId: $request->validated('car_model_id'),
            comfortCategoryId: $request->validated('comfort_category_id')
        );

        return response()->json([
            'data' => $cars,
        ]);
    }
}
