<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Event::with(['country', 'city', 'district']);

        if ($request->has('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->has('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        if ($request->has('region_type')) {
            $query->where('region_type', $request->region_type);
        }

        if ($request->has('world')) {
            $query->where('region_type', 'world');
        }

        $events = $query->latest('event_date')->paginate(20);

        return response()->json($events);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $event = Event::with(['country', 'city', 'district'])->findOrFail($id);

        return response()->json($event);
    }
}
