<?php

namespace App\Http\Controllers\Api;

use App\DTO\UserDTO;
use App\Http\Requests\Auth\AuthLoginRequest;
use App\Http\Requests\Auth\AuthRegisterRequest;
use App\Services\AuthService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class AuthController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(AuthRegisterRequest $request)
    {
        $userDto = UserDTO::formRequest($request);
        $result = $this->authService->registerUser($userDto);
        $lifetime = time() + 60 * 60 * 24 * 365;
        return response()
            ->json($result)
            ->withCookie(cookie('access_token', $result['token'], $lifetime));
    }

    public function login(AuthLoginRequest $request)
    {
        $userDto = UserDTO::formRequest($request);
        $result = $this->authService->loginUser($userDto);
        $lifetime = time() + 60 * 60 * 24 * 365;
        return response()
            ->json($result)
            ->withCookie(cookie('access_token', $result['token'], $lifetime));
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json("OK", 200);
    }

    public function logoutAll(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json("OK", 200);
    }

    public function registerForm()
    {
        return view('pages.register');
    }

    public function loginForm()
    {
        return view('pages.login');
    }
}
