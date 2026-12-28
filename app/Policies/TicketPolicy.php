<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TicketPolicy
{
    /**
     * Admin lolos seluruh pemeriksaan otorisasi; peran lain diteruskan ke method spesifik.
     */
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole(User::ROLE_ADMIN) ? true : null;
    }

    /**
     * Mahasiswa hanya boleh melihat tiket miliknya sendiri (cegah BOLA / OWASP API1).
     */
    public function view(User $user, Ticket $ticket): Response
    {
        if ($user->hasRole(User::ROLE_PETUGAS)) {
            return Response::allow();
        }

        if ($user->nim !== null && $user->nim === $ticket->student_nim) {
            return Response::allow();
        }

        return Response::denyAsNotFound();
    }

    /**
     * Hanya petugas (dan admin via before) yang boleh memanggil antrean berikutnya (cegah BFLA / OWASP API5).
     */
    public function callNext(User $user): bool
    {
        return $user->hasRole(User::ROLE_PETUGAS);
    }
}
