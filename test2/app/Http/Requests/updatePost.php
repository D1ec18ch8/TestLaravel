<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class updatePost extends FormRequest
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
            'title'=>'sometimes|required|max:20',
            'content'=>'sometimes|required|min:10',
            //'image_path'=>'nullable|mimes:jpeg,png,jpg,gif|max:2048'
        ];
    }
    public function attributes():array
    {
        return[
            'title'=>'titulo',
            'content'=>'descripcion',
          //  'image_path'=>'imagen'
        ];
    }
    public function Messages() : array
    {
        return[
            'title.required'=>'La publicacion requiere de un titulo',
            'content.required'=>'La publicacion requiere de una descripcion',
          //  'image_path.mimes'=>'Solo se aceptan imagenes del siguiente formato:jpeg,png,jpg,gif',
          //  'image_path.max'=>'Solo se permite 2048KB por imagen'
        ];
    }
}
