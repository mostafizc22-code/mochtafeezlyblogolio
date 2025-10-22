<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVideoRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'url' => 'nullable|url|unique:videos,url,'.$this->route('video')->id,
            'file_path' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:20480', // max 20MB
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // max 5MB
        ];
    }
}
