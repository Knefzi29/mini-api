<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrajetRequest;
use App\Http\Requests\UpdateTrajetRequest;
use App\Http\Resources\TrajetResource;
use App\Models\Trajet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class TrajetController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Trajet::query()
            ->with(['user', 'ville', 'preferences'])
            ->disponible()
            ->when($request->filled('ville'), function ($q) use ($request) {
                $q->whereHas('ville', fn ($vq) => $vq->where('slug', $request->string('ville')));
            })
            ->when($request->filled('preference'), function ($q) use ($request) {
                $q->whereHas('preferences', fn ($pq) => $pq->where('slug', $request->string('preference')));
            })
            ->latest('date_depart');

        $perPage = min((int) $request->integer('per_page', 10), 50);

        return TrajetResource::collection($query->paginate($perPage));
    }

    public function show(Trajet $trajet): TrajetResource
    {
        $trajet->load(['user', 'ville', 'preferences']);

        return new TrajetResource($trajet);
    }

    public function store(StoreTrajetRequest $request): JsonResponse
    {
        $data = $request->safe()->except('preferences');
        $data['user_id'] = $request->user()->id;

        $trajet = Trajet::create($data);

        if ($request->has('preferences')) {
            $trajet->preferences()->sync($request->validated('preferences'));
        }

        $trajet->load(['user', 'ville', 'preferences']);

        return (new TrajetResource($trajet))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateTrajetRequest $request, Trajet $trajet): TrajetResource
    {
        Gate::authorize('update', $trajet);

        $trajet->update($request->safe()->except('preferences'));

        if ($request->has('preferences')) {
            $trajet->preferences()->sync($request->validated('preferences'));
        }

        $trajet->load(['user', 'ville', 'preferences']);

        return new TrajetResource($trajet);
    }

    public function destroy(Trajet $trajet): Response
    {
        Gate::authorize('delete', $trajet);

        $trajet->delete();

        return response()->noContent();
    }
}
