<?php

namespace App\Validation;

class ProposalVerification{
    protected $rules = [
        'pro_title' => 'required',
        'pro_description' => 'required',
    ];

    protected $messages = [
        'pro_title' => [
            'required' => 'Title is required',
        ],
        'pro_description' => [
            'required' => 'Please provide some description for your idea',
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