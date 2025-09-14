<?php

namespace App\Http\Requests\Attribute\AttributeCatalogue;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\BaseRequest;
use Illuminate\Support\Str;

class BulkStoreRequest extends BaseRequest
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
            'data' => 'array|required',
            'data.*.name' => 'required|string',   
            'data.*.publish' => 'required|gte:1|lte:2'      
        ];
    }

    public function prepareForValidation()
    {
        $data = $this->input('data', []);
        $updateData = [];

        foreach($data as $key => $item){
            $item['created_at'] = now();
            $item['updated_at'] = now();
            $updateData[$key] = $item;
        }

        $this->merge([
            'data' => $updateData
        ]);
    }
}
