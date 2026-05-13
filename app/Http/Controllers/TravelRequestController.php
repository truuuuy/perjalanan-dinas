<?php
namespace App\Http\Controllers;

use App\Models\City;
use App\Models\TravelRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TravelRequestController extends Controller
{
    public function create() {
        $cities = City::where('is_foreign', false)->orderBy('name')->get();
        $foreignCities = City::where('is_foreign', true)->orderBy('name')->get();
        return view('travel.create', compact('cities', 'foreignCities'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'purpose'           => 'required|string',
            'departure_date'    => 'required|date|after_or_equal:today',
            'return_date'       => 'required|date|after_or_equal:departure_date',
            'origin_city_id'      => 'required|exists:cities,id',
            'destination_city_id' => 'required|exists:cities,id|different:origin_city_id',
        ]);

        $departure = Carbon::parse($validated['departure_date']);
        $return = Carbon::parse($validated['return_date']);
        $duration = $departure->diffInDays($return) + 1;

        TravelRequest::create([
            'user_id'               => Auth::id(),
            'purpose'               => $validated['purpose'],
            'departure_date'        => $validated['departure_date'],
            'return_date'           => $validated['return_date'],
            'origin_city_id'        => $validated['origin_city_id'],
            'destination_city_id'   => $validated['destination_city_id'],
            'duration'              => $duration,
            'status'                => 'pending',
        ]);

        return redirect()->route('travel.index')->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function index() {
        $requests = TravelRequest::where('user_id', Auth::id())
            ->with(['originCity', 'destinationCity'])
            ->latest()->paginate(10);
        return view('travel.index', compact('requests'));
    }
}