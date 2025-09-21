<?php

namespace App\Http\Controllers;

use App\Models\Marketplace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MarketplaceController extends Controller
{
    /**
     * Display a listing of all marketplace entries.
     */
    public function index()
    {
        // Paginate results for efficiency
        $listings = Marketplace::where('expires_at', '>', Carbon::now())
            ->orWhereNull('expires_at')
            ->latest()
            ->paginate(15);
            
        return response()->json($listings);
    }

    /**
     * Store a newly created marketplace entry in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_uuid' => 'required|uuid', 
            'pet_uuid' => 'required|uuid|exists:pets,uuid',
            'price' => 'nullable|numeric|min:0',
            'is_a_stud' => 'required|boolean',
            'stud_terms' => 'nullable|string',
            'contact_number' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:255',
            'expires_at' => 'nullable|date|after:today',
        ]);
        
        $listing = Marketplace::create($data);

        return response()->json($listing, 201);
    }

    /**
     * Display the specified marketplace entry.
     */
    public function show($uuid)
    {
        $listing = Marketplace::where('uuid', $uuid)->firstOrFail();
        return response()->json($listing);
    }

    /**
     * Update the specified marketplace entry in storage.
     */
    public function update(Request $request, $uuid)
    {
        $listing = Marketplace::where('uuid', $uuid)->firstOrFail();

        // Authorization check: Ensure the user owns this listing
        if ($listing->user_uuid !== Auth::user()->uuid) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'price' => 'nullable|numeric|min:0',
            'is_a_stud' => 'sometimes|required|boolean',
            'stud_terms' => 'nullable|string',
            'contact_number' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'address' => 'sometimes|required|string|max:255',
            'expires_at' => 'nullable|date|after:today',
        ]);

        $listing->update($data);

        return response()->json($listing);
    }

    /**
     * Remove the specified marketplace entry from storage.
     */
    public function destroy($uuid)
    {
        $listing = Marketplace::where('uuid', $uuid)->firstOrFail();

        // Authorization check
        if ($listing->user_uuid !== Auth::user()->uuid) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $listing->delete();

        return response()->json(null, 204);
    }

    /**
     * Get all listings for the currently authenticated user.
     */
    public function getUserListings()
    {
        $userUuid = Auth::user()->uuid;
        $listings = Marketplace::where('user_uuid', $userUuid)->latest()->get();
        return response()->json($listings);
    }

    /**
     * Calculate and return statistics for the user's listings.
     */
    public function statistics()
    {
        $userUuid = Auth::user()->uuid;

        $stats = [
            'total_listings' => Marketplace::where('user_uuid', $userUuid)->count(),
            'active_listings' => Marketplace::where('user_uuid', $userUuid)
                ->where(function ($query) {
                    $query->where('expires_at', '>', Carbon::now())
                          ->orWhereNull('expires_at');
                })
                ->count(),
            'stud_listings' => Marketplace::where('user_uuid', $userUuid)->where('is_a_stud', true)->count(),
            'average_price' => (float) Marketplace::where('user_uuid', $userUuid)->whereNotNull('price')->avg('price'),
        ];

        return response()->json($stats);
    }
}