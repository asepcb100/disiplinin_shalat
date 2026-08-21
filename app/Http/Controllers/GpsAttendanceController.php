<?php

namespace App\Http\Controllers;

use App\Http\Resources\AttendanceLocationResource;
use App\Models\AttendanceLocation;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class GpsAttendanceController extends Controller
{
    /**
     * Display a listing of GPS attendance locations (API).
     */
    public function index()
    {
        return response()->json([
            'locations' => AttendanceLocationResource::collection(
                AttendanceLocation::where('is_active', true)->get()
            ),
            'count' => AttendanceLocation::where('is_active', true)->count(),
        ], Response::HTTP_OK);
    }

    /**
     * Web view for managing GPS locations in Admin panel.
     */
    public function webIndex()
    {
        $locations = AttendanceLocation::latest()->get();

        return view('gps-attendance.locations', compact('locations'));
    }

    /**
     * Proxy for Nominatim geocoding to avoid frontend CORS/rate limiting issues
     */
    public function geocode(Request $request)
    {
        $q = $request->query('q');
        $lat = $request->query('lat');
        $lon = $request->query('lon');
        $shorturl = $request->query('shorturl');
        
        if ($shorturl) {
            try {
                $context = stream_context_create([
                    'http' => [
                        'method'          => 'GET',
                        'follow_location' => 1,
                        'max_redirects'   => 10,
                        'timeout'         => 10,
                        'ignore_errors'   => true,
                        'header'          => "User-Agent: Mozilla/5.0\r\n",
                    ],
                    'ssl' => [
                        'verify_peer'      => false,
                        'verify_peer_name' => false,
                    ],
                ]);

                $headers = @get_headers($shorturl, 1, $context);
                $finalUrl = $shorturl;

                if ($headers && isset($headers['Location'])) {
                    $location = $headers['Location'];
                    $finalUrl = is_array($location) ? end($location) : $location;
                }

                return response()->json(['url' => $finalUrl]);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
        
        $url = '';
        if ($q) {
            $url = 'https://nominatim.openstreetmap.org/search?format=json&limit=5&q=' . urlencode($q);
        } elseif ($lat && $lon) {
            $url = 'https://nominatim.openstreetmap.org/reverse?format=json&lat=' . $lat . '&lon=' . $lon;
        } else {
            return response()->json([]);
        }

        try {
            // Set User-Agent as required by Nominatim terms of use
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'User-Agent' => 'Smkn1GunungJatiApp/1.0 (admin@smkn1gunungjati.disiplin.my.id)'
            ])->get($url);
            
            $data = $response->json();
            return response()->json($data ?: []);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating a new GPS location.
     */
    public function create()
    {
        return view('gps-attendance.create');
    }

    /**
     * Show the form for editing the specified GPS location.
     */
    public function edit(string $id)
    {
        $location = AttendanceLocation::findOrFail($id);
        return view('gps-attendance.edit', compact('location'));
    }

    /**
     * Store a newly created GPS attendance location (Web/API).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:5|max:5000',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;

        AttendanceLocation::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Location created successfully',
            ], Response::HTTP_CREATED);
        }

        return redirect()->route('gps-attendance.locations.index')->with('success', 'Titik lokasi GPS berhasil ditambahkan!');
    }

    /**
     * Update the specified GPS attendance location (Web/API).
     */
    public function update(Request $request, string $id)
    {
        $location = AttendanceLocation::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:5|max:5000',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;

        $location->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Location updated successfully',
            ], Response::HTTP_OK);
        }

        return redirect()->route('gps-attendance.locations.index')->with('success', 'Titik lokasi GPS berhasil diperbarui!');
    }

    /**
     * Remove the specified GPS attendance location (Web/API).
     */
    public function destroy(Request $request, string $id)
    {
        $location = AttendanceLocation::findOrFail($id);
        $location->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Location deleted successfully',
            ], Response::HTTP_OK);
        }

        return redirect()->route('gps-attendance.locations.index')->with('success', 'Titik lokasi GPS berhasil dihapus!');
    }
}
