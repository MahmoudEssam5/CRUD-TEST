<?php

namespace App\Helpers;

class ApiResponse
{

    public static function success($data, $message = 'success')
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ]);
    }

    public static function error($message, $code = 400)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
        ], $code);
    }

    public static function validationError($errors)
    {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation error',
            'errors' => $errors,
        ], 422);
    }

    public static function notFound($message = 'Not Found')
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
        ], 404);
    }

}
