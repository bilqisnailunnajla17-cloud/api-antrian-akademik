<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CounterResource;
use App\Models\Counter;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CounterController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $counters = Counter::query()
            ->whereIn('status', ['open', 'active'])
            ->orderBy('counter_number')
            ->get();

        return CounterResource::collection($counters);
    }
}
