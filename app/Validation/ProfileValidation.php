<?php
namespace App\Validation;

class ProfileValidation {
    protected $rules = [
        'user_name' => 'required',
        'user_email' => 'required|valid_email',
        'user_phone' => 'required',
        'user_matric' => 'required|regex_match[/^[a-zA-Z]{2}\d{6}$/]',
        'user_cgpa' => 'regex_match[/^\d+(\.\d{1,2})?$/]|less_than_equal_to[4.00]|greater_than_equal_to[0.00]'
    ];

    protected $messages = [
        'user_name' => [
            'required' => 'Name is required',
        ],
        'user_email' => [
            'required' => 'notification is required',
            'valid_email' => 'Please provide a valid email address',
        ],
        'user_phone' => [
//            'required' => 'Phone number is required',
            'regex_match' => 'Phone number must start with 0 and be followed by 9 digits',
        ],
        'user_matric' => [
            'required' => 'Matric number is required',
            'regex_match' => 'Matric number must consist of 2 letters followed by 6 digits (e.g., AB123456)',
        ],
        'user_cgpa' => [
            'regex_match' => 'CGPA should is decimal',
            'less_than_equal_to' => 'CGPA must be less than or equal to 4.00',
            'greater_than_equal_to' => 'CGPA must be greater than or equal to 0.00',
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
