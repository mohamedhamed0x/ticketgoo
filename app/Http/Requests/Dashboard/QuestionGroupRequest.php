<?php

namespace App\Http\Requests\Dashboard;

use CodeZero\UniqueTranslation\UniqueTranslationRule;
use Illuminate\Foundation\Http\FormRequest;

class QuestionGroupRequest extends FormRequest {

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
        $id = $this->question_group ?? null;
        return [
            'name.*' =>[
                'required',
                'string',
                ],
            'quantity_for_exam' => 'required|integer',
            'level_id' => 'required|integer',
        ];
    }

    public function attributes()
    {
        return [
            'name'           => __('Name'),
            'quantity_for_exam'             => __('Quantity for exam'),
            'level_id'          => __('Level'),
        ];
    }
}
