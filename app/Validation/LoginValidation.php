<?php

namespace App\Validation;

class LoginValidation
{
    protected $rules = [
        'email' => 'required|valid_email|regex_match[/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/]',
//        'password' => 'required|min_length[8]',
        'password' => 'required',
    ];

    protected $messages = [

        'email' => [
            'required' => 'notification is required',
            'valid_email' => 'Please enter a valid email address',
            'regex_match' => 'Email must be in a valid format (e.g., example@domain.com)',
        ],
        'password' => [
            'required' => 'Password is required',
            'min_length' => 'Password must be at least 8 characters long',
        ]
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
