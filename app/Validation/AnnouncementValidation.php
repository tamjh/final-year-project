<?php

namespace App\Validation;

class AnnouncementValidation{
    protected $rules = [
        'ann_title' => 'required',
        'ann_view' => 'required|in_list[1,2,3]',
        'ann_detail' => 'required',
    ];

    protected $messages = [
        'ann_title' => [
            'required' => 'Title is required',
        ],
        'ann_view' => [
            'required' => 'Audience is required',
            'in_list' => 'Invalid audience',
        ],
        'ann_detail' => [
            'required' => 'Detail is required',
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