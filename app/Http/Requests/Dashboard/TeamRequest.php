<?php

namespace App\Http\Requests\Dashboard;

use CodeZero\UniqueTranslation\UniqueTranslationRule;
use Illuminate\Foundation\Http\FormRequest;

class TeamRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->team ?? null;
        return [
            'image' => 'nullable|image',
            'is_popular' => ['nullable', 'boolean'],
            'football_ticket_net_id' => ['nullable', 'string', 'unique:teams,football_ticket_net_id,' . $id],
            'name.*' => [
                'required',
                'string',
                UniqueTranslationRule::for('teams')->ignore($id)->whereNull('deleted_at'),
            ],
            'nice_name.*' => [
                'nullable',
                'string',
                UniqueTranslationRule::for('teams')->ignore($id)->whereNull('deleted_at'),
            ],
        ];
    }

    public function attributes()
    {
        return [
            'image' => __('Image'),
            'is_popular' => __('Is popular'),
            'football_ticket_net_id' => __('Football ticket net ID'),
            'name' => __('Name'),
            'nice_name' => __('Nice name'),
        ];
    }
}
