<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CallNextTicketRequest;
use App\Http\Requests\TakeTicketRequest;
use App\Http\Resources\DisplayTicketResource;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketQueueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class TicketController extends Controller
{
    public function __construct(private TicketQueueService $queue) {}

    /**
     * GET /api/v1/display/tickets (publik — tanpa NIM mahasiswa untuk layar TV ruang tunggu)
     */
    public function display(): AnonymousResourceCollection
    {
        $tickets = Ticket::query()
            ->with(['service', 'counter'])
            ->whereDate('created_at', today())
            ->whereIn('status', ['waiting', 'called'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        return DisplayTicketResource::collection($tickets);
    }

    /**
     * GET /api/v1/tickets -> mahasiswa: tiket miliknya; petugas/admin: semua antrean aktif hari ini.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = $request->user();

        $tickets = Ticket::query()
            ->with(['service', 'counter'])
            ->whereDate('created_at', today())
            ->whereIn('status', ['waiting', 'called'])
            ->when(
                ! $user->hasRole(User::ROLE_PETUGAS, User::ROLE_ADMIN),
                fn ($query) => $query->where('student_nim', $user->nim ?? '__none__')
            )
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        return TicketResource::collection($tickets);
    }

    /**
     * GET /api/v1/tickets/{ticket} -> 200 | 401 | 404 (cegah BOLA)
     */
    public function show(Ticket $ticket): TicketResource
    {
        Gate::authorize('view', $ticket);

        return new TicketResource($ticket->load(['service', 'counter']));
    }

    /**
     * POST /api/v1/tickets -> 201 + Location | 401 | 403 | 422 | 429
     */
    public function store(TakeTicketRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        // Identitas mahasiswa selalu diambil dari token (bukan body request) untuk cegah pemalsuan identitas.
        $studentNim = $user->hasRole(User::ROLE_PETUGAS, User::ROLE_ADMIN)
            ? (string) $request->validated('student_nim')
            : (string) ($user->nim ?? '');

        if ($studentNim === '') {
            throw ValidationException::withMessages([
                'student_nim' => ['Akun mahasiswa belum memiliki NIM terdaftar.'],
            ]);
        }

        $ticket = $this->queue->take(
            (int) $request->validated('service_id'),
            $studentNim,
        );

        return (new TicketResource($ticket))
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('v1.tickets.show', $ticket));
    }

    /**
     * POST /api/v1/tickets/call-next -> 200 | 401 | 403 | 409 | 422
     */
    public function callNext(CallNextTicketRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        try {
            // Nama petugas selalu diambil dari token agar tidak dapat dipalsukan dari body.
            $ticket = $this->queue->callNext(
                (int) $request->validated('counter_id'),
                $user->name,
            );
        } catch (ConflictHttpException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'code' => 'QUEUE_EMPTY',
            ], 409);
        }

        return (new TicketResource($ticket))->response();
    }
}
