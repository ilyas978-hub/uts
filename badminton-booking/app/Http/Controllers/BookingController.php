<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Court;
use App\Models\Booking;
use Midtrans\Config;
use Midtrans\Snap;

class BookingController extends Controller
{
    public function index()
    {
        return view('booking.index', [
            'courts' => Court::all()
        ]);
    }

    public function store(Request $r)
    {
        $exists = Booking::where('court_id',$r->court_id)
            ->where('date',$r->date)
            ->where(function($q) use ($r){
                $q->whereBetween('start_time',[$r->start_time,$r->end_time])
                  ->orWhereBetween('end_time',[$r->start_time,$r->end_time]);
            })->exists();

        if($exists){
            return response()->json(['error'=>'Jadwal bentrok'],400);
        }

        $booking = Booking::create([
            'court_id'=>$r->court_id,
            'name'=>$r->name,
            'date'=>$r->date,
            'start_time'=>$r->start_time,
            'end_time'=>$r->end_time,
            'price'=>50000
        ]);

        // MIDTRANS CONFIG
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false;

        $params = [
            'transaction_details' => [
                'order_id' => 'BOOK-'.$booking->id,
                'gross_amount' => $booking->price,
            ],
            'callbacks' => [
                'finish' => url('/success'), // 🔥 FIX REDIRECT
            ],
        ];

        $snap = Snap::getSnapToken($params);

        return response()->json(['snap_token'=>$snap]);
    }
}