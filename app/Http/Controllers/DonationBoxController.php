<?php
namespace App\Http\Controllers;

use App\Models\DonationBox;
use Illuminate\Http\Request;

class DonationBoxController extends Controller
{
    public function getNearest(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $lat = $request->lat;
        $lng = $request->lng;

        $boxes = DonationBox::selectRaw("*, 
            ( 6371 * acos( cos( radians(?) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians(?) ) + sin( radians(?) ) * sin( radians( latitude ) ) ) ) AS distance",
            [$lat, $lng, $lat]
        )
            ->having('distance', '<', 50)
            ->orderBy('distance', 'asc')
            ->limit(3)
            ->get();

        return response()->json($boxes);
    }
}