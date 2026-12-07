<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PreferenceResource;
use App\Models\Preference;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PreferenceController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $preferences = Preference::query()->withCount('trajets')->orderBy('nom')->get();

        return PreferenceResource::collection($preferences);
    }
}
