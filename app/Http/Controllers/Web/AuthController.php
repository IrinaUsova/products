<?php

namespace App\Http\Controllers\Web;

use App\DTO\UserDTO;
use App\Http\Requests\Auth\AuthLoginRequest;
use App\Http\Requests\Auth\AuthRegisterRequest;
use App\Services\AuthService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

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

    public function registerForm()
    {
        if(Auth::check()){
            return redirect('/');
        }
        return view('pages.register');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function logoutAll(Request $request)
    {
        Auth::logoutCurrentDevice();
        Auth::logoutOtherDevices('password');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->intended();
    }

    public function errorAuth(Request $request)
    {
        return view('errorAuth');
    }


}
