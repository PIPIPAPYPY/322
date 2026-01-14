<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AvailableCarsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'start_at' => ['required', 'date', 'after_or_equal:now'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'car_model_id' => ['nullable', 'integer', 'exists:car_models,id'],
            'comfort_category_id' => ['nullable', 'integer', 'exists:comfort_categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'ID пользователя обязателен',
            'user_id.exists' => 'Пользователь не найден',
            'start_at.required' => 'Дата начала поездки обязательна',
            'start_at.after_or_equal' => 'Дата начала не может быть в прошлом',
            'end_at.required' => 'Дата окончания поездки обязательна',
            'end_at.after' => 'Дата окончания должна быть позже даты начала',
            'car_model_id.exists' => 'Модель автомобиля не найдена',
            'comfort_category_id.exists' => 'Категория комфорта не найдена',
        ];
    }
}
