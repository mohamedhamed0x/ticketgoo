<?php

namespace App\Http\Requests\Dashboard;

use CodeZero\UniqueTranslation\UniqueTranslationRule;
use Illuminate\Foundation\Http\FormRequest;

class StadiumRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->stadium ?? null;
        return [
            'image' => 'nullable|image',
            'map_image' => 'nullable|image',
            'football_ticket_net_id' => ['nullable', 'string', 'unique:stadiums,football_ticket_net_id,' . $id],
            'name.*' => [
                'required',
                'string',
                UniqueTranslationRule::for('stadiums')->ignore($id)->whereNull('deleted_at'),
            ],
            'city.*' => ['required', 'string'],
            'country.*' => ['required', 'string'],
        ];
    }

    public function attributes()
    {
        return [
            'image' => __('Image'),
            'map_image' => __('Map Image'),
            'football_ticket_net_id' => __('Football ticket net ID'),
            'name' => __('Name'),
            'city' => __('City'),
            'country' => __('Country'),
        ];
    }
}
