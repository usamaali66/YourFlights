<?php

namespace App\Http\Controllers;

use App\Models\Airline;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Inquiry;
use RealRashid\SweetAlert\Facades\Alert;

class AirlineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $srno = 1;
        $airline = Airline::all();
        return view('airlines.index', compact('airline', 'srno'));
    }
    public function indexinq()
    {
        $srno = 1;
        $inquiry = Inquiry::orderBy('id', 'desc')->get();
        // dd($inquiry);
        return view('inquiry.index', compact('inquiry', 'srno'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('airlines.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:airlines,code',
            'name' => 'required|max:255',
            'via' => 'required'
        ]);
        Airline::create([
            'code' => $request->code,
            'name' => $request->name,
            'via' => $request->via,
        ]);
        Alert::success('Success', "Airline Updated successfully");
           return redirect()->route('airline.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Airline $airline)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $airline = Airline::find($id);
        return view('airlines.edit', compact('airline'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|unique:airlines,code,' . $id,
            'name' => 'required|max:255',
             'via' => 'required'
        ]);
        $airline = Airline::find($id);
        $airline->update([
            'code' => $request->code,
            'name' => $request->name,
             'via' => $request->via,
        ]);
        Alert::success('Success', "Airline Updated successfully");
        return redirect()->route('airline.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
         $airline = Airline::find($id);
        $bookingcheck = Booking::where('airline_id', $airline->id)->get();
        if(count($bookingcheck) > 0)
            {
                Alert::error('OOPS', "Please Delete the Related Booking First!");
                return redirect()->route("airline.index");
            }
            else{
                $airline->delete();
                Alert::success("Success","Airline Deleted Successfully!");
                return redirect()->route("airline.index");
            }
    }
}
