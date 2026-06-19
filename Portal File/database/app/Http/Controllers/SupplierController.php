<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\Booking;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $srno = 1;
        $supplier = Supplier::all();
        return view('supplier.index', compact('supplier', 'srno'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('supplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required |  unique:suppliers,name',
        ]);
        Supplier::create([
            'name' => $request->name
           ]);
           Alert::success('Success', "Supplier created successfully");
           return redirect()->route('supplier.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $supplier = Supplier::find($id);
        return view('supplier.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        $request->validate([
            'name' => 'required |  unique:suppliers,name,'.$id,
        ]);
        $supplier = Supplier::find($id);
        $supplier->update([
            'name' => $request->name
           ]);
           Alert::success('Success', "Supplier Updated successfully");
           return redirect()->route('supplier.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
          $supplier = Supplier::find($id);
        $bookingcheck = Booking::where('supplier_id', $supplier->id)->get();
        if(count($bookingcheck) > 0)
            {
                Alert::error('OOPS', "Please Delete the Related Booking First!");
                return redirect()->route("supplier.index");
            }
            else{
                $supplier->delete();
                Alert::success("Success","Airline Deleted Successfully!");
                return redirect()->route("supplier.index");
            }
    }
}
