<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Schedule;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index()
    {
        return response()->json(Pet::all());
    }

    public function show($uuid)
    {
        $pet = Pet::where('uuid', $uuid)->firstOrFail();
        return response()->json($pet);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_uuid' => 'required|uuid',
            'name' => 'required|string|max:100',
            'type' => 'required|in:cat,dog',
            'breed' => 'nullable|string|max:100',
            'gender' => 'required|in:male,female',
            'age' => 'nullable|string|max:50',
            'weight' => 'nullable|string|max:50',
            'consultation_reason' => 'required|string',
            'consultation_food' => 'nullable|string',
            'consultation_medications' => 'nullable|string'
        ]);

        $pet = Pet::create($data);
        return response()->json($pet, 201);
    }

    public function update(Request $request, $uuid)
    {
        $pet = Pet::where('uuid', $uuid)->firstOrFail();
        $pet->update($request->all());
        return response()->json($pet);
    }

    public function destroy($uuid)
    {
        $pet = Pet::where('uuid', $uuid)->firstOrFail();
        $pet->delete();
        return response()->json(null, 204);
    }

    public function getUserPets($userUuid)
    {
        return response()->json(Pet::where('user_uuid', $userUuid)->get());
    }

    public function getVetPets($vetUuid)
    {
        $pets = Pet::whereIn('uuid', function ($query) use ($vetUuid) {
            $query->select('pet_uuid')
                ->from('schedules')
                ->where('vet_uuid', $vetUuid);
        })->get();

        return response()->json($pets);
    }
}