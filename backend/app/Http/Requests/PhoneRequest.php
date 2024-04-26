<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhoneRequest extends FormRequest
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
            'name' => ["required","string","max:255"],
            "manufacturer_id" => ["exists:manufacturers,id"],
            'operatingSystem' => ["required","string","max:20"],
            'batteryCapacity' => ["required","integer","min:0"],
            'RAM' => ["required","integer","min:0"],
            'colorOptions' => ["required","string"],
            'price' => ["required","integer","min:0"],
        ];
    }
}
