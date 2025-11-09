<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AchievmentRequest extends FormRequest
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
            'name.required' => 'اسم صاحب الإنجاز مطلوب',
            'name.string' => 'اسم صاحب الإنجاز يجب أن يكون نص',
            'name.max' => 'اسم صاحب الإنجاز لا يجب أن يتجاوز 255 حرف',
            'title.required' => 'لقب صاحب الإنجاز مطلوب',
            'title.string' => 'لقب صاحب الإنجاز يجب أن يكون نص',
            'title.max' => 'لقب صاحب الإنجاز لا يجب أن يتجاوز 255 حرف',
            'description.required' => 'وصف الإنجاز مطلوب',
            'description.string' => 'وصف الإنجاز يجب أن يكون نص',
            'description.max' => 'وصف الإنجاز لا يجب أن يتجاوز 1000 حرف',
            'date.required' => 'تاريخ الإنجاز مطلوب',
            'date.date' => 'تاريخ الإنجاز يجب أن يكون تاريخ صحيح',
        ];
    }
}
