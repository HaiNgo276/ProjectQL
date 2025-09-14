<?php
namespace App\Services\Interfaces\Auth;
use App\Http\Requests\Auth\AuthRequest;
use Illuminate\Http\Request;

interface AuthServiceInterface {
    public function signin(AuthRequest $request);
    public function getMe();
    public function refresh(Request $request);
    public function logout();
}