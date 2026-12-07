<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VilleResource;
use App\Models\Ville;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class VilleController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $villes = Ville::query()->withCount('trajets')->orderBy('nom')->get();

        return VilleResource::collection($villes);
    }
}
