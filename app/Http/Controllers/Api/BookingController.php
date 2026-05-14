<?php

namespace App\Http\Controllers\Api;

use App\Events\NewBookingEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    function index()
    {
        return response()->json(['data' => BookingResource::collection(Booking::get())]);
    }

    function show(Booking $booking)
    {
        return response()->json(['data' =>  new BookingResource($booking)]);
    }

    function store(BookingRequest $request)
    {
        $booking = Booking::create($request->validated());
        event(new NewBookingEvent($booking));
        return response()->json(['data' => new BookingResource($booking)]);
    }
}
