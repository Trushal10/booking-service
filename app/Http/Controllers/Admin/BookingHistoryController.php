<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookingHistoryController extends Controller
{
    public function index(Request $request)
    {

        $query = Booking::query()
            ->select('id', 'user_id', 'booking_no', 'date', 'slot', 'total', 'status')
            ->with(['bookingservices.service:name,id', 'user'])
            ->latest();

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereLike('booking_no', "%$search%")
                ->orwhereLike('date', "%$search%")
                ->orwhereLike('total', "%$search%")
                ->orwhereLike('slot', "%$search%")
                ->orWhereLike('status', "%$search%")
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%$search%");
                });
        }

        $bookings = $query->paginate(5)->withQueryString();

        return Inertia::render('Admin/Bookins/Index', [
            'bookings' => $bookings,
            'filters' => $request->only(['search']),
        ]);
    }

    public function detail($id)
    {
        $booking = Booking::query()
            ->where('id', $id)
            ->select('id', 'user_id', 'user_address_id', 'booking_no', 'date', 'slot', 'sub_total', 'total', 'status')
            ->with(['bookingservices.service:name,id,price', 'user', 'useraddress'])
            ->latest()
            ->first();

        return Inertia::render('Admin/Bookins/Detail', [
            'booking' => $booking,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->status = $request->status;
        $booking->save();

        return back()->with('success', 'Booking status updated successfully.');
    }

    public function delete(Booking $booking)
    {
        $booking->where('id', $booking->id)->with(['bookingservices.service'])->delete();

        return redirect()->back()->with('success', 'Service Deleted Succefully');
    }
}
