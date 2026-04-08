<?php

namespace App\Http\Requests\Dashboard;

use CodeZero\UniqueTranslation\UniqueTranslationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GovernorateRequest extends FormRequest {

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
        $id = $this->governorate ?? null;
        return [
//
            'name.*' =>[
                'required',
                'string',
                UniqueTranslationRule::for('governorates')->ignore($id)->whereNull('deleted_at'),
                ]

        ];
    }

    public function attributes()
    {
        return [
            'name'           => __('Name'),
            'name.ar' => __('Name in Arabic'),
            'name.en' => __('Name in English'),
        ];
    }
}
