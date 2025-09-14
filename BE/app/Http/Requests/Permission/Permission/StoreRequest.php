<?php

namespace App\Http\Requests\Permission\Permission;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreRequest extends BaseRequest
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
            'name' => 'required|string|regex:/^[a-z_]+:[a-zA-Z]+$/|unique:permissions,id',
            'module'=> 'required|string',
            'value' => 'required',
            'title' => 'string',
            'publish' => 'required|gte:1|lte:2',
            'user_id' => 'required|exists:users,id'
        ];
    }

    public function prepareForValidation(){
        
    }
}
