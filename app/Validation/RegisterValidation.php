<?php

namespace App\Validation;

class RegisterValidation
{
    protected $rules = [
        'name' => 'required',
        'matric_number' => 'required|regex_match[/^[a-zA-Z]{2}\d{6}$/]',
        'email' => 'required|valid_email|regex_match[/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/]',
        'course' => 'required|greater_than[0]|less_than[6]',
//        'phone' => 'required|regex_match[/^0\d{9}$/]',
        'password' => 'required|min_length[8]',
        'repassword' => 'required|matches[password]',
    ];

    protected $messages = [
        'name' => [
            'required' => 'Name is required',
        ],
        'matric_number' => [
            'required' => 'Matric number is required',
            'regex_match' => 'Matric number must start with two letters followed by six digits (e.g., AI220272)',
        ],
        'email' => [
            'required' => 'notification is required',
            'valid_email' => 'Please enter a valid email address',
            'regex_match' => 'notification must be in a valid format (e.g., example@domain.com)',
        ],
        'course' => [
            'required' => 'Course selection is required',
            'greater_than' => 'Please select a valid course',
            'less_than' => 'Please select a valid course',
        ],
        'phone' => [
            'required' => 'Phone number is required',
            'regex_match' => 'Phone number must start with 0 and be 10 digits long (e.g., 0123456789)',
        ],
        'password' => [
            'required' => 'Password is required',
            'min_length' => 'Password must be at least 8 characters long',
        ],
        'repassword' => [
            'required' => 'Please re-enter your password',
            'matches' => 'Passwords do not match',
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
