<?php

namespace App\Http\Requests\Dashboard;

use CodeZero\UniqueTranslation\UniqueTranslationRule;
use Illuminate\Foundation\Http\FormRequest;

class QuestionRequest extends FormRequest {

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
        $id = $this->question ?? null;
        return [
            'question.*' =>[
                'required',
                'string'
            ],
            'answer_1.*' =>[
                'required',
                'string'
            ],
            'answer_2.*' =>[
                'required',
                'string'
            ],
            'answer_3.*' =>[
                'required',
                'string'
            ],
            'right_answer' =>[
                'required',
                'integer'
            ],
            'score' => 'required|integer',
            'group_id' => 'required|integer',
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
