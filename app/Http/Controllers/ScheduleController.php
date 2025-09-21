<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\ScheduleTimetable;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    public function index()
    {
        return response()->json(Schedule::all());
    }

    public function show($uuid)
    {
        $schedule = Schedule::where('uuid', $uuid)->firstOrFail();
        return response()->json($schedule);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vet_uuid' => 'required|uuid',
            'user_uuid' => 'required|uuid',
            'pet_uuid' => 'nullable|uuid',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'schedule_type' => 'required|string|max:50',
            'pet' => 'nullable|array' // optional nested pet data
        ]);

        if (empty($data['pet_uuid']) && !empty($data['pet'])) {
            $pet = \App\Models\Pet::create([
                'user_uuid' => $data['user_uuid'],
                'name' => $data['pet']['name'],
                'type' => $data['pet']['type'],
                'breed' => $data['pet']['breed'] ?? null,
                'gender' => $data['pet']['gender'],
                'age' => $data['pet']['age'] ?? null,
                'weight' => $data['pet']['weight'] ?? null,
                'consultation_reason' => $data['pet']['consultation_reason'],
                'consultation_food' => $data['pet']['consultation_food'] ?? null,
                'consultation_medications' => $data['pet']['consultation_medications'] ?? null,
            ]);
            $data['pet_uuid'] = $pet->uuid;
        }

        $schedule = Schedule::create($data);
        return response()->json($schedule, 201);
    }

    public function update(Request $request, $uuid)
    {
        $schedule = Schedule::where('uuid', $uuid)->firstOrFail();
        $schedule->update($request->all());
        return response()->json($schedule);
    }

    public function destroy($uuid)
    {
        $schedule = Schedule::where('uuid', $uuid)->firstOrFail();
        $schedule->delete();
        return response()->json(null, 204);
    }

    public function getUserSchedules($userUuid)
    {
        return response()->json(Schedule::where('user_uuid', $userUuid)->get());
    }

    public function getVetSchedules($vetUuid)
    {
        return response()->json(Schedule::where('vet_uuid', $vetUuid)->get());
    }

    public function checkAvailability($vetUuid, $date, $time)
    {
        $range = ScheduleTimetable::where('vet_uuid', $vetUuid)
            ->where('date', $date)
            ->where('start_time', '<=', $time)
            ->where('end_time', '>=', $time)
            ->first();

        if (!$range) {
            return response()->json([
                'available' => false,
                'reason' => 'Vet not working at this time'
            ]);
        }

        $exists = Schedule::where('vet_uuid', $vetUuid)
            ->where('date', $date)
            ->where('time', $time)
            ->exists();

        return response()->json(['available' => !$exists]);
    }

    public function getAvailableSlots($vetUuid, $date, $intervalMinutes = 30)
    {
        $range = ScheduleTimetable::where('vet_uuid', $vetUuid)
            ->where('date', $date)
            ->first();

        if (!$range) {
            return response()->json(['slots' => []]);
        }

        $start = Carbon::parse($range->start_time);
        $end = Carbon::parse($range->end_time);

        $booked = Schedule::where('vet_uuid', $vetUuid)
            ->where('date', $date)
            ->pluck('time')
            ->toArray();

        $slots = [];
        while ($start->lt($end)) {
            $slot = $start->format('H:i');
            if (!in_array($slot, $booked)) {
                $slots[] = $slot;
            }
            $start->addMinutes($intervalMinutes);
        }

        return response()->json(['slots' => $slots]);
    }
}