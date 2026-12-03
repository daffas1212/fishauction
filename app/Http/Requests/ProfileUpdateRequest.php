<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'no_telepon' => ['sometimes', 'nullable', 'regex:/^\+?[0-9]{9,15}$/'],
            'alamat' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama tidak boleh kosong.',
            'no_telepon.regex' => 'Nomor telepon harus berupa 9-15 digit angka (boleh diawali +).',
        ];
    }
}
