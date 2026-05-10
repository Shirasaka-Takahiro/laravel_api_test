<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreBlogRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array 
    {
        return [
            return [
                'title' => 'required|string|max:20',
                'article' => 'required|string|max:250'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'タイトルは必須です',
            'article.required' => '記事は必須です',
            'title.max' => 'タイトルは20文字以内です',
            'article.max' => '記事255文字以内です',
        ];
    }

    protected function faildValidation(Validator $validator)
    {
        $errors = (new ValidationException($validator)->errors());
        throw new HttpResponseException(response()->json([
            'message' => 'Falied validation',
            'errors' => $errors,
        ], 400, [], JSON_UNESCAPED_UNICODE));
    }
}
