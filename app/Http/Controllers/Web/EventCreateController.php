<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EventCreateController extends Controller
{
    private string $apiBase = 'http://127.0.0.1/laravelpelatihan/api';

    /**
     * Show form (like Android formData)
     */
    public function create()
    {
        $response = Http::get($this->apiBase . '/training-events/form-data');

        if ($response->failed()) {
            abort(500, 'Failed to load form data');
        }

        $data = $response->json();

        return view('events.create', [
            'trainings' => $data['trainings'],
            'trainers' => $data['trainers'],
            'employees' => $data['employees'],
        ]);
    }

    /**
     * Submit form → API
     */
    public function store(Request $request)
{
    $data = $request->json()->all();

    $payload = [
        'id_event'    => $data['id_event'],
        'id_training' => $data['id_training'],
        'id_trainer'  => $data['id_trainer'],
        'tgl_mulai'   => $data['tgl_mulai'],
        'tgl_akhir'   => $data['tgl_akhir'],
        'lokasi'      => $data['lokasi'],
        'employees'   => $data['employees'],
    ];

    $response = Http::post($this->apiBase . '/training-events', $payload);

    if ($response->failed()) {
        return response()->json([
            'message' => 'Failed to create event'
        ], 422);
    }

    return response()->json([
        'message' => 'Event created successfully'
    ]);
}
}
