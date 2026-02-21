<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ActivityController extends Controller
{
    /**
     * Tampilkan form upload file (Halaman Analisa).
     */
    public function create()
    {
        return view('analisa');
    }

    /**
     * Handle upload file dan trigger analisis.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xls,xlsx|max:102400', // max 100MB
            'title' => 'required|string|max:255',
        ], [
            'file.required' => 'File wajib diupload.',
            'file.mimes' => 'Format file harus CSV, XLS, atau XLSX.',
            'file.max' => 'Ukuran file maksimal 10MB.',
            'title.required' => 'Judul analisa wajib diisi.',
        ]);

        try {
            // Store file
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('uploads', 'local');

            // Create activity record
            $activity = Activity::create([
                'title' => $request->title,
                'file_name' => $fileName,
                'file_path' => $filePath,
                'status' => 'pending',
                'current_step' => 'Menunggu proses...',
            ]);

            // Send file to Python backend for processing
            $pythonUrl = config('services.python.url', 'http://localhost:5000');
            $fullFilePath = storage_path('app/private/' . $filePath);

            try {
                $response = Http::timeout(30)
                    ->attach('file', file_get_contents($fullFilePath), $fileName)
                    ->post("{$pythonUrl}/api/analyze", [
                        'activity_id' => $activity->id,
                    ]);

                if ($response->successful()) {
                    $activity->update([
                        'status' => 'processing',
                        'current_step' => 'Memulai analisa...',
                    ]);
                } else {
                    $activity->update([
                        'status' => 'failed',
                        'error_message' => 'Gagal menghubungi server analisis: ' . $response->body(),
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Python backend error: ' . $e->getMessage());
                $activity->update([
                    'status' => 'failed',
                    'error_message' => 'Server analisis tidak tersedia. Pastikan Python backend sudah berjalan.',
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'File berhasil diupload. Analisis sedang diproses.',
                'activity_id' => $activity->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Upload error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload file: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Tampilkan daftar history aktivitas.
     */
    public function index()
    {
        $activities = Activity::orderBy('created_at', 'desc')
            ->paginate(15);

        return view('history', compact('activities'));
    }

    /**
     * Tampilkan detail satu aktivitas.
     */
    public function show($id)
    {
        $activity = Activity::with(['rules', 'report', 'pipelineLogs'])->findOrFail($id);

        return view('detail', compact('activity'));
    }

    /**
     * API: Cek status aktivitas (untuk AJAX polling).
     */
    public function status($id)
    {
        $activity = Activity::findOrFail($id);

        return response()->json([
            'id' => $activity->id,
            'status' => $activity->status,
            'current_step' => $activity->current_step,
            'total_transactions' => $activity->total_transactions,
            'total_rules' => $activity->total_rules,
            'error_message' => $activity->error_message,
        ]);
    }
}
