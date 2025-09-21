<?php

namespace App\Http\Controllers;

use App\Models\ScheduleTimetable;
use Illuminate\Http\Request;

class ScheduleTimetableController extends Controller
{
    public function index()
    {
        return response()->json(ScheduleTimetable::all());
    }

    public function show($uuid)
    {
        $timetable = ScheduleTimetable::where('uuid', $uuid)->firstOrFail();
        return response()->json($timetable);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vet_uuid' => 'required|uuid',
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time'
        ]);

        $timetable = ScheduleTimetable::create($data);
        return response()->json($timetable, 201);
    }

    public function update(Request $request, $uuid)
    {
        $timetable = ScheduleTimetable::where('uuid', $uuid)->firstOrFail();
        $timetable->update($request->all());
        return response()->json($timetable);
    }

    public function destroy($uuid)
    {
        $timetable = ScheduleTimetable::where('uuid', $uuid)->firstOrFail();
        $timetable->delete();
        return response()->json(null, 204);
    }
}