<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'image' => 'nullable|mimes:jpeg,bmp,png,jpg,webp,svg,gif',
            'title.*' => 'required|string',
            'description.*' => 'required|string',
            'reading_time' => 'required|integer|min:1',
        ];
    }

    public function attributes()
    {
        return [
            'image' => __('Image'),
            'title.*' => __('Title'),
            'description.*' => __('Description'),
            'reading_time' => __('Minutes to read'),
        ];
    }
}
