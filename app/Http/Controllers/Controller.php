<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

/**
 * Base controller for the application.
 *
 * Provides authorization and validation helpers shared
 * by all other controllers.
 */
abstract class Controller
{
    use AuthorizesRequests;
    use ValidatesRequests;
}
