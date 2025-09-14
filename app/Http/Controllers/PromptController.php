<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class PromptController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'message' => "Please enter your first name and last name, and also provide your address.",
        ]);
    }
}