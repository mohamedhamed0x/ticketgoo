<?php

namespace App\Http\Requests\Dashboard;

use CodeZero\UniqueTranslation\UniqueTranslationRule;
use Illuminate\Foundation\Http\FormRequest;

class GameTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $id = $this->game_type ?? null;
        return [
            'name.*' => [
                'required',
                'string',
                UniqueTranslationRule::for('game_types')->ignore($id)->whereNull('deleted_at'),
            ],
            'type' => ['required', 'in:1v1,group'],
            'thumbnail' => 'nullable|image',
            'image' => 'nullable|image',
            'video' => 'nullable|file|mimes:jpg,jpeg,png,bmp,gif,svg,webp,mp4,mov,avi,mpeg,webm',
            'main_text.*' => 'nullable|string',
            'sub_text.*' => 'nullable|string',
            'home_league_ids' => 'nullable|array',
            'home_league_ids.*' => 'exists:leagues,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('Name'),
            'type' => __('Type'),
            'thumbnail' => __('Thumbnail'),
            'image' => __('Main image'),
            'video' => __('Video'),
            'main_text' => __('Main text'),
            'sub_text' => __('Sub text'),
            'home_league_ids' => __('Home page leagues'),
        ];
    }
}

