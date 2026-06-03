<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateEmployeeRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'dob' => 'required|date',
            'nationality' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'national_insurance_number' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'day_time_phone' => 'required|string|max:20',
            'home_telephone' => 'required|string|max:20',
            'marital_status' => 'required|string|max:50',
            'first_address' => 'required|string|max:255',
            'second_address' => 'required|string|max:255',
            'third_address' => 'required|string|max:255',
            'town' => 'required|string|max:100',
            'postcode' => 'required|string|max:20',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10000',
            'salary_type' => 'required|in:monthly,hourly',
            'salary' => 'required|numeric|min:0',
            'date_of_join' => 'required|date',
            'notes' => 'required|string',
            'password' => 'nullable|string|min:6',
        ];
    }
}
