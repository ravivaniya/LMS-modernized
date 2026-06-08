<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="LMS API",
 *     description="Library Management System REST API",
 *     @OA\Contact(email="admin@lms.local")
 * )
 *
 * @OA\Server(
 *     url="/api",
 *     description="API Server"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="Token",
 *     description="Laravel Sanctum token — prefix NOT needed (Bearer is added automatically)"
 * )
 */
abstract class Controller
{
    //
}
