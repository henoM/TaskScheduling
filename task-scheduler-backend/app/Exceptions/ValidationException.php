<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException as IlluminateValidationException;

class ValidationException extends Exception
{
    protected $errors;

    public function __construct($message = '', $errors = [], $code = 422)
    {
        parent::__construct($message, $code);
        $this->errors = $errors;
    }

    public function render(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $this->errors,
            ], 422);
        }

        return redirect()->back()
            ->withInput()
            ->withErrors($this->errors);
    }

    public static function withMessages(array $messages)
    {
        return new static('Validation failed', $messages, 422);
    }
}
