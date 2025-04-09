<?php

namespace App\Validation;

class svProfileValidation
{
    protected $rules = [
        'user_name' => 'required',
        'user_email' => 'required|valid_email',
        'user_phone' => 'required',
    ];

    protected $messages = [
        'user_name' => [
            'required' => 'Supervisor Name is required',
        ],
        'user_email' => [
            'required' => 'notification is required',
            'valid_email' => 'Please provide a valid email address',
        ],
        'user_phone' => [
            'required' => 'Phone number is required',
            'regex_match' => 'Phone number must start with 0 and be followed by 9 digits',
        ],

    ];

    public function getRules(): array
    {
        return $this->rules;
    }

    public function getMessages(): array
    {
        return $this->messages;
    }
}
