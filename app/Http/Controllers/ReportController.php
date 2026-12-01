<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class ReportController extends Controller
{
    public function index()
    {
        $apiUrl         = rtrim(env('API_URL', 'http://127.0.0.1:8011/api'), '/');
        $apiError       = null;
        $summary        = [];
        $bookingsReport = [];

        try {
            $response = Http::timeout(5)->get($apiUrl . '/reports');

            if ($response->successful()) {
                $data           = $response->json();
                $summary        = $data['summary'] ?? [];
                $bookingsReport = $data['bookings'] ?? [];
            } else {
                $apiError = 'Server API merespons dengan status HTTP ' . $response->status();
            }
        } catch (ConnectionException $e) {
            $apiError = 'Tidak dapat terhubung ke server API di ' . $apiUrl;
        }

        return view('reports.index', compact('apiError', 'summary', 'bookingsReport'));
    }
}