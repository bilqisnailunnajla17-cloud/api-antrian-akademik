<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ApiLoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * POST /api/v1/auth/login -> 200 | 422 | 429
     */
    public function login(ApiLoginRequest $request): JsonResponse
    {
        $user = User::query()
            ->where('email', $request->validated('email'))
            ->first();

        $valid = $user !== null
            && Hash::check((string) $request->validated('password'), $user->password);

        if (! $valid) {
            // Pesan sama untuk email salah & password salah (anti-enumerasi, OWASP API2)
            throw ValidationException::withMessages([
                'email' => ['Email atau password tidak valid.'],
            ]);
        }

        $expirationHours = max(1, (int) config('sanctum.token_expiration_hours', 8));
        $token = $user->createToken(
            (string) $request->validated('device_name'),
            $user->tokenAbilities(),
            now()->addHours($expirationHours),
        );

        return response()->json([
            'token_type' => 'Bearer',
            'access_token' => $token->plainTextToken,
            'expires_at' => $token->accessToken->expires_at?->toIso8601String(),
            'user' => (new UserResource($user))->resolve($request),
        ]);
    }

    /**
     * POST /api/v1/auth/logout -> 204
     */
    public function logout(Request $request): Response
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->noContent();
    }

    /**
     * GET /api/v1/me -> 200
     */
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }
}
