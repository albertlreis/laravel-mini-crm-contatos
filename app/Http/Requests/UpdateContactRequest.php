<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateContactRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('id') ?? $this->route('contact');
        return [
            'name'  => ['sometimes','required','string','max:255'],
            'email' => [
                'sometimes','required','email','max:255',
                Rule::unique('contacts','email')->ignore($id)
            ],
            'phone' => ['sometimes','required','string','max:50'],
        ];
    }
}
