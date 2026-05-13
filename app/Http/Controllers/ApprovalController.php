<?php
namespace App\Http\Controllers;

use App\Models\TravelRequest;
use App\Helpers\DistanceHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    public function index() {
        $requests = TravelRequest::where('status', 'pending')
            ->with(['user', 'originCity', 'destinationCity'])
            ->latest()->paginate(10);

        foreach ($requests as $req) {
            $calc = DistanceHelper::calculateAllowance($req->originCity, $req->destinationCity, $req->duration);
            $req->computed_daily  = $calc['daily'];
            $req->computed_total  = $calc['total'];
            $req->computed_distance = $calc['distance'];
        }
        return view('approval.index', compact('requests'));
    }

    public function approve($id) {
        $travel = TravelRequest::findOrFail($id);
        if ($travel->status !== 'pending') return back()->with('error', 'Status bukan pending.');

        $calc = DistanceHelper::calculateAllowance($travel->originCity, $travel->destinationCity, $travel->duration);
        $travel->update([
            'status'          => 'approved',
            'distance_km'     => $calc['distance'],
            'daily_allowance' => $calc['daily'],
            'total_allowance' => $calc['total'],
            'approved_by'     => Auth::id(),
            'approved_at'     => now(),
        ]);
        return back()->with('success', 'Disetujui. Total uang saku Rp ' . number_format($calc['total'],0,',','.'));
    }

    public function reject($id) {
        TravelRequest::findOrFail($id)->update(['status' => 'rejected']);
        return back()->with('success', 'Pengajuan ditolak.');
    }
}