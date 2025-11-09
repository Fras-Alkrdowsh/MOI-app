<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TourRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'date' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم صاحب الجولة مطلوب',
            'name.string' => 'اسم صاحب الجولة يجب أن يكون نص',
            'name.max' => 'اسم صاحب الجولة لا يجب أن يتجاوز 255 حرف',
            'title.required' => 'لقب صاحب الجولة مطلوب',
            'title.string' => 'لقب صاحب الجولة يجب أن يكون نص',
            'title.max' => 'لقب صاحب الجولة لا يجب أن يتجاوز 255 حرف',
            'description.required' => 'نتائج الجولة الجولة مطلوب',
            'description.string' => 'نتائج  الجولة يجب أن يكون نص',
            'description.max' => 'نتائج الجولة لا يجب أن يتجاوز 1000 حرف',
            'date.required' => 'تاريخ الجولة مطلوب',
            'date.date' => 'تاريخ الجولة يجب أن يكون تاريخ صحيح',
        ];
    }
}