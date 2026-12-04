<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $memberId = $this->route('member');

        return [
'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('members', 'email')->ignore($memberId),
            ],

            'phone' => [
                'required',
                'string',
                'min:10',
                'max:20',
                Rule::unique('members', 'phone')->ignore($memberId),
            ],
        ];
    }
}
