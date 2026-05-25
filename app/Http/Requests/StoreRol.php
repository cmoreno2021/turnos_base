<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRol extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        if($this->method()==='PUT'){
            $rol = $this->role;//Es el parametro para el update
            return [
                'nombre' => 'bail|required|unique:roles,name,'.$rol.',id|max:191',
                'slug' => 'bail|required|unique:roles,slug,'.$rol.',id|max:191',
                'descripcion' => 'bail|max:255'
            ];
        }
        else{
            return [
                'nombre' => 'bail|required|unique:roles,name|max:191',
                'slug' => 'bail|required|unique:roles,slug|max:191',
                'descripcion' => 'bail|max:255'
            ];
        }        
    }
}
