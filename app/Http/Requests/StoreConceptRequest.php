<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConceptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'explanation' => 'required|string',
            'difficulty' => 'required|in:junior,mid,senior',
            'status' => 'nullable|in:to_review,in_progress,mastered',
        ];
    }
}