<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class HomeController extends Controller
{
    private string $apiBase = 'http://127.0.0.1/laravelpelatihan/api';

    public function index()
    {
        // ✅ Keep your login system intact
        if (!session()->has('logged_in')) {
            return redirect('/login');
        }

        // Fetch events from API
        $response = Http::get($this->apiBase . '/training-events');

        if ($response->failed()) {
            abort(500, 'Failed to fetch events from API');
        }

        $events = $response->json();

        // Prepare summary
        $summary = [
            'total' => count($events),
            'scheduled' => 0,
            'running' => 0,
            'finished' => 0,
        ];

        $today = Carbon::today();

        foreach ($events as &$event) {
            $start = Carbon::parse($event['tgl_mulai']);
            $end   = Carbon::parse($event['tgl_akhir']);

            if ($today->lt($start)) {
                $event['status'] = 'Scheduled';
                $summary['scheduled']++;
            } elseif ($today->gt($end)) {
                $event['status'] = 'Finished';
                $summary['finished']++;
            } else {
                $event['status'] = 'Running';
                $summary['running']++;
            }
        }

        return view('home', [
            'user'    => session('user'),
            'events'  => $events,
            'summary' => $summary,
        ]);
    }
}
