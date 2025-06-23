<?php

namespace App\Validation;

class LoginValidation
{
    protected $rules = [
        'email' => 'required|valid_email|regex_match[/^[a-zA-Z0-9]+@student\.uthm\.edu\.my$/]',
//        'password' => 'required|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/]',
    ];

    protected $messages = [
        'email' => [
            'required' => 'notification is required',
            'valid_email' => 'Please enter a valid email address',
            'regex_match' => 'Email must be in a valid format (e.g., matric_number@student.uthm.edu.my)',
        ],
        'password' => [
            'required' => 'Password is required',
            'regex_match' => 'Password must include uppercase, lowercase, numbers and at least 8 characters',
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
