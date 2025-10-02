<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Repositories\Contracts\MessageRepositoryInterface;
use App\Constants\CommonConstant;

class AuthController extends Controller
{
    protected $messages;

    public function __construct(MessageRepositoryInterface $messages)
    {
        $this->messages = $messages;
    }

    /**
     * Đăng ký tài khoản mới (Client)
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'result_cd' => CommonConstant::SUCCESS,
            'body' => $user,
            'message' => $this->messages->getMessageByCode(CommonConstant::REGISTER_SUCCESS)
        ], CommonConstant::OK);
    }

    /**
     * Đăng nhập (JWT)
     */
    public function login(Request $request)
    {
        $credentials = $request->only(['email', 'password']);

        if (! $token = auth('api')->attempt($credentials)) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body' => null,
                'message' => $this->messages->getMessageByCode(CommonConstant::LOGIN_FAIL)
            ], CommonConstant::UNAUTHORIZED);
        }

        return response()->json([
            'result_cd' => CommonConstant::SUCCESS,
            'body' => [
                'access_token' => $token,
                'token_type'   => 'bearer',
                'expires_in'   => auth('api')->factory()->getTTL() * 60
            ],
            'message' => $this->messages->getMessageByCode(CommonConstant::LOGIN_SUCCESS)
        ], CommonConstant::OK);
    }

    /**
     * Đăng xuất
     */
    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'result_cd' => CommonConstant::SUCCESS,
            'body' => null,
            'message' => $this->messages->getMessageByCode(CommonConstant::LOGOUT_SUCCESS)
        ], CommonConstant::OK);
    }

    /**
     * Refresh token
     */
    public function refresh()
    {
        return response()->json([
            'result_cd' => CommonConstant::SUCCESS,
            'body' => [
                'access_token' => auth('api')->refresh(),
                'token_type'   => 'bearer',
                'expires_in'   => auth('api')->factory()->getTTL() * 60
            ],
            'message' => null
        ], CommonConstant::OK);
    }

    /**
     * Lấy thông tin user đang login
     */
    public function me()
    {
        return response()->json([
            'result_cd' => CommonConstant::SUCCESS,
            'body' => auth('api')->user(),
            'message' => null
        ], CommonConstant::OK);
    }
}
