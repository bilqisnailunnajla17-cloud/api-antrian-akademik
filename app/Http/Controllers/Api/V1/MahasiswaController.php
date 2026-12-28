<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\MahasiswaApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function __construct(private MahasiswaApiService $mahasiswaService) {}

    /**
     * GET /api/v1/mahasiswa/{nim} -> 200 | 401 | 404
     * Mahasiswa hanya boleh melihat profil NIM miliknya sendiri (cegah BOLA / OWASP API1).
     */
    public function show(Request $request, string $nim): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->hasRole(User::ROLE_PETUGAS, User::ROLE_ADMIN) && $user->nim !== $nim) {
            return response()->json([
                'message' => 'Resource tidak ditemukan.',
                'code' => 'NOT_FOUND',
            ], 404);
        }

        $hasil = $this->mahasiswaService->cariMahasiswa($nim);

        if ($hasil['status'] === 'not_found' || $hasil['data'] === null) {
            return response()->json([
                'message' => 'Mahasiswa tidak ditemukan.',
                'code' => 'NOT_FOUND',
            ], 404);
        }

        $student = $hasil['data'];

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa ditemukan',
            'source' => $hasil['source'],
            'data' => [
                'id' => $student->id,
                'nim' => $student->nim,
                'nama' => $student->nama,
                'prodi' => $student->prodi,
                'status' => $student->status,
            ],
        ], 200);
    }
}
