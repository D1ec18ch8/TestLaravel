<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;


class storePost extends FormRequest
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
            'user_id' => 'required|integer',
            'title' => 'required|max:20',
            'content' => 'required|min:10',
            'image_path' => 'nullable|mimes:jpeg,png,jpg,gif|max:2048'
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id' => 'usuario',
            'title' => 'titulo',
            'content' => 'descripcion',
            'image_path' => 'imagen'
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'El usuario es requerido',
            'title.required' => 'La publicación requiere de un titulo',
            'content.required' => 'La publicación requiere de una descripción',
            'image_path.mimes' => 'Solo se aceptan imágenes del siguiente formato: jpeg, png, jpg, gif',
            'image_path.max' => 'Solo se permite 2048KB por imagen'
        ];
    }
}
