<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="SCM Scout API",
 *     version="1.0.0",
 *     description="API documentation for SCM Scout platform"
 * )
 *
 * @OA\Server(
 *     url="/projects/scm_scout/public",
 *     description="API Base URL"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */


abstract class Controller
{
    //
}
