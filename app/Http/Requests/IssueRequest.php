<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IssueRequest extends FormRequest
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
            'name.required' => 'اسم متابع القضية مطلوب',
            'name.string' => 'اسم متابع القضية يجب أن يكون نص',
            'name.max' => 'اسم متابع القضية لا يجب أن يتجاوز 255 حرف',
            'title.required' => ' لقب متابع القضية مطلوب',
            'title.string' => 'لقب متابع القضية يجب أن يكون نص',
            'title.max' => 'لقب متابع القضية لا يجب أن يتجاوز 255 حرف',
            'description.required' => 'تفاصيل القضية مطلوبة',
            'description.string' => ' تفاصيل القضية يجب أن تكون نص',
            'description.max' => ' تفاصيل القضية لا يجب أن تتجاوز 1000 حرف',
            'date.required' => 'تاريخ المتابعة مطلوب',
            'date.date' => 'تاريخ المتابعة يجب أن يكون تاريخ صحيح',
        ];
    }
}