<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimeRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class TimeRecordController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'hr') {
            return redirect()->route('hr.dashboard');
        }

        $today = Carbon::today();
        $todayRecord = TimeRecord::where('user_id', $user->id)
            ->where('date', $today->toDateString())
            ->first();
            
        $history = TimeRecord::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', compact('todayRecord', 'history'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();
        $now = Carbon::now();

        $record = TimeRecord::firstOrCreate(
            ['user_id' => $user->id, 'date' => $today->toDateString()]
        );

        if (!$record->clock_in) {
            $record->clock_in = $now;
        } elseif (!$record->lunch_out) {
            $record->lunch_out = $now;
        } elseif (!$record->lunch_in) {
            $record->lunch_in = $now;
        } elseif (!$record->clock_out) {
            $record->clock_out = $now;
            
            // Calculate total hours worked
            $clockIn = Carbon::parse($record->clock_in);
            $lunchOut = Carbon::parse($record->lunch_out);
            $lunchIn = Carbon::parse($record->lunch_in);
            $clockOut = Carbon::parse($record->clock_out);
            
            $morningMinutes = abs($clockIn->diffInMinutes($lunchOut));
            $afternoonMinutes = abs($lunchIn->diffInMinutes($clockOut));
            
            $record->total_hours = round(($morningMinutes + $afternoonMinutes) / 60, 2);
        } else {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jornada de hoje já foi encerrada.'
                ], 422);
            }
            return back()->with('error', 'Jornada de hoje já foi encerrada.');
        }

        $record->save();

        // Determine the next step label
        $nextStep = 'Jornada Encerrada';
        if (!$record->lunch_out) $nextStep = 'Saída para Almoço';
        elseif (!$record->lunch_in) $nextStep = 'Retorno do Almoço';
        elseif (!$record->clock_out) $nextStep = 'Saída Final';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Ponto registrado com sucesso!',
                'record' => [
                    'clock_in' => $record->clock_in ? Carbon::parse($record->clock_in)->format('H:i') : null,
                    'lunch_out' => $record->lunch_out ? Carbon::parse($record->lunch_out)->format('H:i') : null,
                    'lunch_in' => $record->lunch_in ? Carbon::parse($record->lunch_in)->format('H:i') : null,
                    'clock_out' => $record->clock_out ? Carbon::parse($record->clock_out)->format('H:i') : null,
                    'total_hours' => $record->total_hours,
                ],
                'next_step' => $nextStep,
                'completed' => (bool)$record->clock_out,
            ]);
        }

        return back()->with('success', 'Ponto registrado com sucesso!');
    }
}
