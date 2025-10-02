<?php

namespace App\Constants;

class CommonConstant
{
    // Result code
    const SUCCESS = 0;
    const ERROR   = 1;

    // HTTP-like response codes
    const OK                = 200;
    const BAD_REQUEST       = 400;
    const UNAUTHORIZED      = 401;
    const FORBIDDEN         = 403;
    const NOT_FOUND         = 404;
    const SERVER_ERROR      = 500;

    // Business logic codes (nếu cần thêm)
    const LOGIN_SUCCESS     = '0001';
    const LOGIN_FAIL        = '0002';
    const REGISTER_SUCCESS  = '0003';
    const REGISTER_FAIL     = '0004';
    const LOGOUT_SUCCESS    = '0005';
}
