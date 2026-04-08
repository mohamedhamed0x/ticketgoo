<?php

namespace App\Http\Requests\Dashboard;

use CodeZero\UniqueTranslation\UniqueTranslationRule;
use Illuminate\Foundation\Http\FormRequest;

class LeagueRequest extends FormRequest {

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize() {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() {
        $id = $this->league ?? null;
        return [
            'image' => 'nullable|image',
            'game_type_id' => 'required|exists:game_types,id',
            'is_popular' => ['nullable', 'boolean'],
            'football_ticket_net_id' => ['nullable', 'string', 'unique:leagues,football_ticket_net_id,' . $id],
            'name.*' =>[
                'required',
                'string',
                UniqueTranslationRule::for('leagues')->ignore($id)->whereNull('deleted_at'),
            ],
            'nice_name.*' =>[
                'nullable',
                'string',
                UniqueTranslationRule::for('leagues')->ignore($id)->whereNull('deleted_at'),
            ],
        ];
    }

    public function attributes()
    {
        return [
            'image'             => __('Image'),
            'game_type_id'      => __('Game type'),
            'is_popular'       => __('Is popular'),
            'football_ticket_net_id' => __('Football ticket net ID'),
            'name'           => __('Name'),
            'nice_name'           => __('Nice name'),
        ];
    }
}
