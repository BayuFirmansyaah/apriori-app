<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Rule;
use App\Models\Report;
use App\Models\PipelineLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApiController extends Controller
{
    /**
     * Update status aktivitas (dipanggil oleh Python backend).
     */
    public function updateStatus(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);

        $data = [];

        if ($request->has('status')) {
            $data['status'] = $request->input('status');
        }
        if ($request->has('current_step')) {
            $data['current_step'] = $request->input('current_step');
        }
        if ($request->has('error_message')) {
            $data['error_message'] = $request->input('error_message');
        }
        if ($request->has('total_transactions')) {
            $data['total_transactions'] = $request->input('total_transactions');
        }
        if ($request->has('total_rules')) {
            $data['total_rules'] = $request->input('total_rules');
        }

        $activity->update($data);

        Log::info("Activity {$id} status updated", $data);

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diupdate',
        ]);
    }

    /**
     * Simpan association rules (dipanggil oleh Python backend).
     */
    public function storeRules(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);

        $rules = $request->input('rules', []);

        // Delete existing rules for this activity (if re-processing)
        Rule::where('activity_id', $id)->delete();

        // Insert new rules
        $insertData = [];
        foreach ($rules as $rule) {
            $insertData[] = [
                'activity_id' => $activity->id,
                'antecedents' => $rule['antecedents'],
                'consequents' => $rule['consequents'],
                'support' => $rule['support'],
                'confidence' => $rule['confidence'],
                'lift' => $rule['lift'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Batch insert for performance
        foreach (array_chunk($insertData, 100) as $chunk) {
            Rule::insert($chunk);
        }

        // Update total rules count
        $activity->update(['total_rules' => count($insertData)]);

        Log::info("Activity {$id}: {$activity->total_rules} rules stored");

        return response()->json([
            'success' => true,
            'message' => "{$activity->total_rules} rules berhasil disimpan",
        ]);
    }

    /**
     * Simpan report (dipanggil oleh Python backend).
     */
    public function storeReport(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);

        // Delete existing report (if re-processing)
        Report::where('activity_id', $id)->delete();

        Report::create([
            'activity_id' => $activity->id,
            'report_text' => $request->input('report_text', ''),
            'insights' => $request->input('insights', []),
        ]);

        Log::info("Activity {$id}: report stored");

        return response()->json([
            'success' => true,
            'message' => 'Report berhasil disimpan',
        ]);
    }

    /**
     * Simpan pipeline log (dipanggil oleh Python backend).
     * Mendukung single log dan batch logs.
     */
    public function storeLogs(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);

        $logs = $request->input('logs', []);

        // Support single log too
        if (empty($logs) && $request->has('level')) {
            $logs = [$request->all()];
        }

        $insertData = [];
        foreach ($logs as $log) {
            $insertData[] = [
                'activity_id' => $activity->id,
                'level' => $log['level'] ?? 'info',
                'step' => $log['step'] ?? null,
                'message' => $log['message'] ?? '',
                'context' => isset($log['context']) ? json_encode($log['context']) : null,
                'duration_ms' => $log['duration_ms'] ?? null,
                'memory_mb' => $log['memory_mb'] ?? null,
                'logged_at' => $log['logged_at'] ?? now(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Batch insert
        foreach (array_chunk($insertData, 100) as $chunk) {
            PipelineLog::insert($chunk);
        }

        return response()->json([
            'success' => true,
            'message' => count($insertData) . ' log(s) stored',
        ]);
    }
}
