<?php

namespace App\Http\Middleware;

use App\Constants\CommonConstant;
use App\Repositories\Contracts\MessageRepositoryInterface;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;

class AdminMiddleware
{
    protected $messages;

    public function __construct(MessageRepositoryInterface $messages)
    {
        $this->messages = $messages;
    }

    public function handle(Request $request, Closure $next): Response
    {
        try {
            // Lấy user từ token
            $user = JWTAuth::parseToken()->authenticate();
        } catch (\Exception $e) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body' => null,
                'message' => $e->getMessage()
            ], 401);
        }

        if (!$user || $user->role !== 'admin') {
            return response()->json([
                'result_cd' => 1,
                'body' => null,
                'message' => $this->messages->getMessageByCode('0403')
            ], 403);
        }

        return $next($request);
    }
}
