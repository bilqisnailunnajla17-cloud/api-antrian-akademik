<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Service\StoreServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ServiceController extends Controller
{
    /**
     * GET /api/v1/services (daftar layanan dengan filter, sort, dan batas per_page maks 50 / OWASP API4)
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 10), 1), 50);

        $services = Service::query()
            ->when($request->has('is_active'), fn ($query) => $query->where('is_active', $request->boolean('is_active')))
            ->when($request->filled('search'), function ($query) use ($request): void {
                $term = (string) $request->string('search');
                $query->where(function ($subQuery) use ($term): void {
                    $subQuery->where('name', 'like', "%{$term}%")
                        ->orWhere('code', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate($perPage);

        return ServiceResource::collection($services);
    }

    /**
     * POST /api/v1/services -> 201 + Location (khusus admin)
     */
    public function store(StoreServiceRequest $request): JsonResponse
    {
        $service = Service::query()->create($request->validated());

        return (new ServiceResource($service))
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('v1.services.show', $service));
    }

    /**
     * GET /api/v1/services/{service} -> 200 | 404
     */
    public function show(Service $service): ServiceResource
    {
        return new ServiceResource($service);
    }

    /**
     * PATCH/PUT /api/v1/services/{service} -> 200 | 403 | 404 | 422 (khusus admin)
     */
    public function update(UpdateServiceRequest $request, Service $service): ServiceResource
    {
        $service->update($request->validated());

        return new ServiceResource($service);
    }

    /**
     * DELETE /api/v1/services/{service} -> 204 | 403 | 404 (khusus admin)
     */
    public function destroy(Service $service): Response
    {
        $service->delete();

        return response()->noContent();
    }
}
