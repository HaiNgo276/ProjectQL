<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Response;

class AuthRequest extends BaseRequest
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
            'email' => 'required|string|email',
            'password' => 'required|string|min:6',
        ];
    }

    public function messages(){
        return [
            'email.required' => 'email khong duoc de trong',
            'email.string' => 'email phai la dang chuoi',
            'email.email' => 'email khong dung dinh dang vidu: abc@gmail.com',
            'password.required' => 'mat khau khong duoc de trong',
            'password.string' => 'mat khau khong dung dinh dang',
            'password.min' => 'mau khau phai co it nhat :min',
            
        ];
    }
}
