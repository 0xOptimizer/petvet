<?php

namespace App\Http\Controllers;

use App\Models\Leaderboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class LeaderboardController extends Controller
{
    public function index()
    {
        $leaderboards = Leaderboard::all();
        return response()->json($leaderboards);
    }

    public function show($id)
    {
        $leaderboard = Leaderboard::find($id);

        if (!$leaderboard) {
            return response()->json(['error' => 'Leaderboard entry not found'], 404);
        }

        return response()->json($leaderboard);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'team' => 'required|string|max:255',
            'member' => 'sometimes|string|max:255',
            'type' => 'sometimes|string|max:255',
            'currency' => 'sometimes|string|max:255',
            'amount' => 'required|numeric',
            'date_added' => 'sometimes|date',
        ]);

        $leaderboard = Leaderboard::create([
            'team' => $validated['team'],
            'member' => $validated['member'] ?? '',
            'type' => $validated['type'] ?? 'unknown',
            'currency' => $validated['currency'] ?? 'NULL',
            'amount' => $validated['amount'],
            'date_added' => $validated['date_added'] ?? now(),
        ]);

        return response()->json($leaderboard, 201);
    }

    public function update(Request $request, $id)
    {
        $leaderboard = Leaderboard::find($id);

        if (!$leaderboard) {
            return response()->json(['error' => 'Leaderboard entry not found'], 404);
        }

        $validated = $request->validate([
            'team' => 'sometimes|string|max:255',
            'member' => 'sometimes|string|max:255',
            'type' => 'sometimes|string|max:255',
            'currency' => 'sometimes|string|max:255',
            'amount' => 'sometimes|numeric',
            'date_added' => 'sometimes|date',
        ]);

        $leaderboard->update($validated);

        return response()->json($leaderboard);
    }

    public function destroy($id)
    {
        $leaderboard = Leaderboard::find($id);

        if (!$leaderboard) {
            return response()->json(['error' => 'Leaderboard entry not found'], 404);
        }

        $leaderboard->delete();

        return response()->json(['message' => 'Leaderboard entry deleted successfully']);
    }

    public function chartData(Request $request)
    {
        $chart_type = $request->input('type');
        if ($chart_type === 'leaderboard') {
            $start = $request->filled('start_date')
                ? Carbon::parse($request->input('start_date'))
                : Carbon::today()->subDays(6);
            $end = $request->filled('end_date')
                ? Carbon::parse($request->input('end_date'))
                : Carbon::today();
        
            $monthDate = $request->input('month_date', Carbon::today()->format('Y-m'));
            [$year, $month] = explode('-', $monthDate);
            $year = (int) $year;
            $month = (int) $month;
        
            $currentMonthStart = Carbon::create($year, $month, 1)->startOfMonth();
            $currentMonth = Carbon::create($year, $month, 1)->format('F Y');
        
            $data = Leaderboard::whereRaw('DATE(date_added) BETWEEN ? AND ?', [$start, $end])
                ->select(DB::raw('DATE(date_added) as date'), 'team', 'type', DB::raw('SUM(amount) as total'))
                ->groupBy('date', 'team', 'type')
                ->get();
        
            $monthlyTotals = Leaderboard::whereRaw('DATE(date_added) >= ?', [$currentMonthStart])
                ->select('team', DB::raw('SUM(amount) as total'))
                ->groupBy('team')
                ->pluck('total', 'team');
        
            $teams = $data->pluck('team')->unique();
            $types = $data->pluck('type')->unique();
            $period = new \DatePeriod($start, new \DateInterval('P1D'), (clone $end)->addDay());
        
            $dates = array_reverse(array_map(fn($date) => $date->format('M d, D'), iterator_to_array($period)));
        
            $readableTypes = [
                'unknown' => 'Unknown',
                'distributors' => 'Distri.',
                'dealer' => 'Dealers',
                'sdn' => 'SDN',
                'mk9' => 'MK9BU',
                'iagd' => 'IAGD',
                'mrh_/_f&b' => 'MRH',
                'osd' => 'OSD',
                'retail' => 'Retail'
            ];
        
            $datasets = [];
            foreach ($teams as $team) {
                $teamData = [];
                $typeSubtotals = [];
        
                foreach ($dates as $date) {
                    $row = ['date' => $date];
        
                    foreach ($types as $type) {
                        $record = $data->firstWhere(fn($item) =>
                            $item->team === $team &&
                            $item->type === $type &&
                            Carbon::parse($item->date)->format('M d, D') === $date
                        );
        
                        $typeKey = $readableTypes[$type] ?? $type;
                        $row[$typeKey] = $record ? $record->total : 0;
                        $typeSubtotals[$typeKey] = ($typeSubtotals[$typeKey] ?? 0) + $row[$typeKey];
                    }
        
                    $teamData[] = $row;
                }
        
                $datasets[] = [
                    'team' => $team,
                    'month' => $currentMonth,
                    'data' => $teamData,
                    'subtotals' => $typeSubtotals,
                    'total' => $monthlyTotals[$team] ?? 0
                ];
            }
        
            return response()->json(['datasets' => $datasets]);
        } elseif ($chart_type === 'weekly') {
            $start = $request->filled('start_date')
                ? Carbon::parse($request->input('start_date'))
                : Carbon::today()->subDays(6);
            $end = $request->filled('end_date')
                ? Carbon::parse($request->input('end_date'))
                : Carbon::today();
        
            DB::flushQueryLog();
            DB::enableQueryLog();
        
            $data = Leaderboard::whereRaw('DATE(date_added) BETWEEN ? AND ?', [$start, $end])
                ->select(DB::raw('DATE(date_added) as date'), 'team', 'type', DB::raw('SUM(amount) as total'))
                ->groupBy('date', 'team', 'type')
                ->get();
        
            Log::debug('Weekly DB Query:', DB::getQueryLog());
        
            $teams = $data->pluck('team')->unique();
            $types = $data->pluck('type')->unique();
            $period = new \DatePeriod($start, new \DateInterval('P1D'), (clone $end)->addDay());
            $dates = iterator_to_array($period);
            $labels = array_map(fn($date) => $date->format('M d'), $dates);
        
            $datasets = [];
            foreach ($teams as $team) {
                $formattedTeam = ucwords(str_replace('_', ' ', $team));
                $teamData = [];
                foreach ($dates as $date) {
                    $record = $data->firstWhere(fn($item) =>
                        $item->team === $team &&
                        $item->date === $date->format('Y-m-d')
                    );
                    $teamData[] = $record ? $record->total : 0;
                }
                $datasets[] = ['label' => $formattedTeam, 'data' => $teamData];
                Log::debug("Weekly dataset for team $formattedTeam:", $teamData);
            }
        
            $readableTypes = [
                'unknown' => 'Unknown',
                'distributors' => 'Distributors',
                'dealer' => 'Dealers',
                'sdn' => 'SDN',
                'mk9' => 'MK9BU',
                'iagd' => 'IAGD',
                'mrh_/_f&b' => 'MRH / F&B',
                'osd' => 'OSD',
                'retail' => 'Retail'
            ];

            $totalsByTeam = [];
            foreach ($teams as $team) {
                $teamTotal = $data->where('team', $team)->sum('total');
                $typesByTeam = [];
                
                foreach ($types as $type) {
                    $typeTotal = $data->where('team', $team)->where('type', $type)->sum('total');
                    $percentage = $teamTotal > 0 ? round(($typeTotal / $teamTotal) * 100, 2) : 0;
                    $typesByTeam[$readableTypes[$type]] = ['total' => $typeTotal, 'percentage' => $percentage];
                }
        
                $totalsByTeam[$team] = [
                    'total' => $teamTotal,
                    'types' => $typesByTeam
                ];
            }
        
            return response()->json([
                'labels'       => $labels,
                'datasets'     => $datasets,
                'labelText'    => 'Weekly Sales by Member',
                'totalsByTeam' => $totalsByTeam
            ]);
        } elseif ($chart_type === 'monthly') {
            $year = $request->input('year', Carbon::now()->year);

            DB::flushQueryLog();
            DB::enableQueryLog();

            $data = Leaderboard::whereYear('date_added', $year)
                ->select(DB::raw('MONTH(date_added) as month'), 'team', DB::raw('SUM(amount) as total'))
                ->groupBy('month', 'team')
                ->get();

            Log::debug('Monthly DB Query:', DB::getQueryLog());

            $teams = $data->pluck('team')->unique();
            $labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            $datasets = [];

            foreach ($teams as $team) {
                $formattedTeam = ucwords(str_replace('_', ' ', $team));
                $teamData = [];
                for ($i = 1; $i <= 12; $i++) {
                    $record = $data->firstWhere(fn($item) =>
                        $item->team === $team && $item->month == $i
                    );
                    $teamData[] = $record ? $record->total : 0;
                }
                $datasets[] = ['label' => $formattedTeam, 'data' => $teamData];
                Log::debug("Monthly dataset for team $formattedTeam:", $teamData);
            }            

            return response()->json([
                'labels'    => $labels,
                'datasets'  => $datasets,
                'labelText' => 'Monthly Sales by Member'
            ]);
        } else {
            Log::debug('chartData: invalid chart_type', ['chart_type' => $chart_type]);
            return response()->json(['labels' => [], 'datasets' => []]);
        }
    }

    public function highestMember(Request $request)
    {
        $team = $request->input('team');
        $members = Leaderboard::where('team', $team)
            ->groupBy('member')
            ->select('member', DB::raw('SUM(amount) as total'))
            ->orderByDesc('total')
            ->get();
        if ($members->isEmpty()) {
            return response()->json([]);
        }
        return response()->json($members);
    }

    public function latestSalesOld(Request $request) {
        $limit = $request->input('limit', 5);
        $records = Leaderboard::limit($limit)->orderBy('id', 'DESC')->get()->map(function ($record) {
            $record->team = ucwords(str_replace('_', ' ', $record->team));
            return $record;
        });
        return response()->json($records);
    }

    public function latestSales(Request $request) {
        $perPage = $request->input('per_page', 5);
        $records = Leaderboard::orderBy('date_added', 'DESC')
            ->get()
            ->groupBy(function ($record) {
                return \Carbon\Carbon::parse($record->date_added)->toDateString();
            })
            ->map(function ($group) {
                return $group->map(function ($record) {
                    $record->team = ucwords(str_replace('_', ' ', $record->team));
                    return $record;
                });
            });
    
        $paginated = $records->forPage($request->input('page', 1), $perPage);
        
        return response()->json($paginated);
    }
    
}