<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class EventDetailController extends Controller
{
    private string $apiBase = 'http://127.0.0.1/laravelpelatihan/api';

    public function show($id)
    {
        $response = Http::get($this->apiBase . '/training-events/' . $id);

        if ($response->failed()) {
            abort(404, 'Event not found');
        }

        $event = $response->json();

        return view('events.detail', [
            'event' => $event
        ]);
    }
}
