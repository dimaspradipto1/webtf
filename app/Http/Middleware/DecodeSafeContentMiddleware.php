<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DecodeSafeContentMiddleware
{
    /**
     * Decode any input field starting with B64_SAFE: to prevent LiteSpeed Web Server / ModSecurity 403 Forbidden,
     * and intercept PHP-level file upload size errors (UPLOAD_ERR_INI_SIZE / UPLOAD_ERR_FORM_SIZE) with a clear warning.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('PATCH')) {
            $toMerge = [];
            foreach ($request->keys() as $key) {
                $val = $request->input($key);
                if (is_string($val) && str_starts_with($val, 'B64_SAFE:')) {
                    $decoded = base64_decode(substr($val, 9), true);
                    if ($decoded !== false) {
                        $toMerge[$key] = $decoded;
                    }
                }
            }
            if (!empty($toMerge)) {
                $request->merge($toMerge);
            }

            // Cek apakah ada file yang ditolak oleh PHP karena melebihi batas ukuran (UPLOAD_ERR_INI_SIZE / UPLOAD_ERR_FORM_SIZE)
            $oversizedErrors = $this->detectOversizedPhpUploads();
            if (!empty($oversizedErrors)) {
                $firstMsg = reset($oversizedErrors);
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => $firstMsg,
                        'errors' => $oversizedErrors,
                    ], 422);
                }

                return back()
                    ->withInput($request->except(['password', 'password_confirmation']))
                    ->withErrors($oversizedErrors)
                    ->with('upload_warning', $firstMsg);
            }
        }

        return $next($request);
    }

    /**
     * Deteksi file di $_FILES maupun $request->allFiles() yang gagal diunggah karena melebihi batas ukuran.
     */
    protected function detectOversizedPhpUploads(): array
    {
        $errors = [];
        if (empty($_FILES) || !is_array($_FILES)) {
            return $errors;
        }

        foreach ($_FILES as $field => $info) {
            if (!is_array($info) || !isset($info['error'])) {
                continue;
            }

            if (is_array($info['error'])) {
                foreach ($info['error'] as $idx => $errCode) {
                    if (in_array((int) $errCode, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
                        $name = $info['name'][$idx] ?? ('File #' . ((int) $idx + 1));
                        $msg = "Peringatan: Ukuran file \"{$name}\" melebihi batas maksimal ketentuan upload (Maks. 20 MB). Silakan pilih file dengan ukuran lebih kecil.";
                        $errors[$field] = $msg;
                        $errors["{$field}.{$idx}"] = $msg;
                    }
                }
            } else {
                $errCode = (int) $info['error'];
                if (in_array($errCode, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
                    $name = $info['name'] ?? $field;
                    $errors[$field] = "Peringatan: Ukuran file \"{$name}\" melebihi batas maksimal ketentuan upload (Maks. 20 MB). Silakan pilih file dengan ukuran lebih kecil.";
                }
            }
        }

        return $errors;
    }
}
