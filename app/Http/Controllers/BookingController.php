<?php

namespace App\Http\Controllers;

use App\Models\Airline;
use App\Models\Booking;
use App\Models\Passenger;
use App\Models\Supplier;
use App\Models\User;
use App\Models\perm;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       $query = Booking::with('user', 'comments.user')
                    ->where('booking_stage', 'booking')
                    ->latest();

    // Filter by Invoice Number
    if ($request->filled('invoice_number')) {
        $query->where('invoice_number', 'like', '%' . $request->invoice_number . '%');
    }

    // Filter by Date Range (using created_at or dept_date — adjust as needed)
    if ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }
    if ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    // Filter by Customer Name
    if ($request->filled('cus_name')) {
        $query->where('cus_name', 'like', '%' . $request->cus_name . '%');
    }

    // Filter by Phone Number
    if ($request->filled('phone')) {
        $query->where('phone', 'like', '%' . $request->phone . '%');
    }

    // Filter by Agent (user_id)
    if ($request->filled('user_id')) {
        $query->where('user_id', $request->user_id);
    }

    $srno = 1;
    $booking = $query->get();
    $users = User::all();

    return view('booking.index', compact('booking', 'users', 'srno'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $supplier = Supplier::all();
        $airlines = Airline::all();
        return view('booking.create', compact('supplier','airlines', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $str = "YFHL_01";
        
        // dd($invoicestring);
        // dd($request->all());
            $request->validate([
            'supplier_id' => 'required',
            'title' => 'required',
            'cus_name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'post_code' => 'required',
            'baggage' => 'required',
            'booking_conf_num' => 'required',
            'dept_loc' => 'required',
            'dest_loc' => 'required',
            'dept_date' => 'required',
            'flight_type' => 'required',
            'flight_class' => 'required',
            'airline_id' => 'required',
            'flight_details' => 'required',
            'airline_segments' => 'nullable|string',
            'sale_price' => 'required',
            'supplier_cost' => 'required',
            'profit' => 'required',
            'payment_type' => ['required', 'in:Partial,Full'],
            'no_passengers' => 'required',

            'pass_title' => 'required|array',
            'pass_first_name' => 'required|array',
            'pass_sr_name' => 'required|array',
            'pass_age' => 'required|array',
            'pass_price' => 'required|array',

        ]);
        $profit = $request->sale_price - $request->supplier_cost;
        // $pin = mt_rand(1000000, 9999999)
        //     .date('Y');
        // $invoicestring = str_shuffle($pin);
        //   $invoicestring = "YFHL1";
        $booking = Booking::latest()->first();
        if ($booking) {
            $str = ($booking->invoice_number);
            $num = (int) filter_var($str, FILTER_SANITIZE_NUMBER_INT);
            $invoicestring = "YFHL" . ($num + 1);

        } else {
            $invoicestring = "YFHL1";
        }

       $bookingStage = $request->payment_type === 'Full' && config('app.booking_auto_move_full_to_issued', false)
            ? 'issued'
            : 'booking';

       $booking = DB::transaction(function () use ($request, $invoicestring, $bookingStage, $profit) {
           $booking = Booking::create([
                'supplier_id' => $request->supplier_id,
                'user_id' => Auth::user()->id,
                'booking_stage' => $bookingStage,
                'title' => $request->title,
                'invoice_number' => $invoicestring,
                'cus_name' => $request->cus_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'post_code' => $request->post_code,
                'baggage' => $request->baggage,
                'booking_conf_num' => $request->booking_conf_num,
                'dept_loc' => $request->dept_loc,
                'dest_loc' => $request->dest_loc,
                'dept_date' => Carbon::parse($request->dept_date)->format('Y-m-d'),
                'return_date' => $request->filled('return_date') ? Carbon::parse($request->return_date)->format('Y-m-d') : null,
                'flight_type' => $request->flight_type ,
                'flight_class'  => $request->flight_class,
                'stop_over' => $request->stop_over,
                'airline_id'  => $request->airline_id,
                'flight_details'  => $request->flight_details,
                'airline_segments' => $request->airline_segments,
                'sale_price'  => $request->sale_price,
                'supplier_cost' => $request->supplier_cost,
                'profit' => $profit,
                'payment_type' => $request->payment_type,
                'recived_amount' => $request->recived_amount,
                'remaining_amount' => $request->remaining_amount,
                'due_date' => $request->filled('due_date') ? Carbon::parse($request->due_date)->format('Y-m-d') : null,
                'no_passengers' => $request->no_passengers,
            ]);

            foreach ($request->pass_title as $index => $title) {
                Passenger::create([
                    'booking_id' => $booking->id,
                    'title' => $title,
                    'f_name' => $request->pass_first_name[$index],
                    'm_name' => $request->pass_m_name[$index] ?? null,
                    'sr_name' => $request->pass_sr_name[$index],
                    'age' => $request->pass_age[$index],
                    'price' => $request->pass_price[$index],
                ]);
            }

            return $booking;
       });

        Alert::success('Success', "New Booking Added!");
        return redirect()->route('booking.index');
    }


    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
        $booking = Booking::findOrFail($id);
        // dd($booking);
        return view('booking.detail', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        $users = User::all();
        $booking = Booking::with(['comments.user', 'passengers'])->findOrFail($id);
        $airlines = Airline::all();
        $supplier = Supplier::all();

        return view('booking.edit', compact('booking', 'airlines', 'supplier',  'users'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    // dd($request->all());
    $request->validate([
        'supplier_id' => 'required',
        'title' => 'required',
        'cus_name' => 'required',
        'phone' => 'required',
        'email' => 'required',
        'post_code' => 'required',
        'baggage' => 'required',
        'booking_conf_num' => 'required',
        'dept_loc' => 'required',
        'dest_loc' => 'required',
        'dept_date' => 'required',
        'flight_type' => 'required',
        'flight_class' => 'required',
        'airline_id' => 'required',
        'flight_details' => 'required',
        'airline_segments' => 'nullable|string',
        'sale_price' => 'required',
        'supplier_cost' => 'required',
        'profit' => 'required',
        'payment_type' => ['required', 'in:Partial,Full'],
        'no_passengers' => 'required',

        'pass_title' => 'required|array',
        'pass_first_name' => 'required|array',
        'pass_sr_name' => 'required|array',
        'pass_age' => 'required|array',
        'pass_price' => 'required|array',
    ]);

    $booking = Booking::findOrFail($id);

    // TEMP DEBUG — remove once the passenger-saving issue is confirmed fixed.
    \Log::info('booking.update payload', [
        'booking_id' => $id,
        'no_passengers' => $request->no_passengers,
        'pass_title' => $request->pass_title,
        'pass_first_name' => $request->pass_first_name,
        'pass_sr_name' => $request->pass_sr_name,
        'pass_age' => $request->pass_age,
        'pass_price' => $request->pass_price,
    ]);

    $profit = $request->sale_price - $request->supplier_cost;
    $bookingStage = $request->payment_type === 'Full' && config('app.booking_auto_move_full_to_issued', false)
        ? 'issued'
        : $booking->booking_stage;

    DB::transaction(function () use ($request, $booking, $profit, $bookingStage) {
        $booking->update([
            'user_id' => $request->user_id ?? $booking->user_id,
            'supplier_id' => $request->supplier_id,
            'title' => $request->title,
            'cus_name' => $request->cus_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'post_code' => $request->post_code,
            'baggage' => $request->baggage,
            'booking_conf_num' => $request->booking_conf_num,
            'stop_over' => $request->stop_over,
            'dept_loc' => $request->dept_loc,
            'dest_loc' => $request->dest_loc,
            'dept_date' => Carbon::parse($request->dept_date)->format('Y-m-d'),
            'return_date' => $request->filled('return_date') ? Carbon::parse($request->return_date)->format('Y-m-d') : null,
            'flight_type' => $request->flight_type,
            'flight_class' => $request->flight_class,
            'airline_id' => $request->airline_id,
            'flight_details' => $request->flight_details,
            'airline_segments' => $request->airline_segments,
            'sale_price' => $request->sale_price,
            'supplier_cost' => $request->supplier_cost,
            'profit' => $profit,
            'payment_type' => $request->payment_type,
            'booking_stage' => $bookingStage,
            'recived_amount' => $request->recived_amount,
            'remaining_amount' => $request->remaining_amount,
            'due_date' => $request->filled('due_date') ? Carbon::parse($request->due_date)->format('Y-m-d') : null,
            'no_passengers' => $request->no_passengers,
        ]);

        // Delete existing passengers
        $booking->passengers()->delete();

        // Recreate passengers
        foreach ($request->pass_title as $index => $title) {
            // Skip a fully-blank row (e.g. a "no_passengers" count increased
            // but the row was never filled in) instead of saving empty data
            if (blank($title) && blank($request->pass_first_name[$index] ?? null)) {
                continue;
            }

            Passenger::create([
                'booking_id' => $booking->id,
                'title' => $title,
                'f_name' => $request->pass_first_name[$index] ?? null,
                'm_name' => $request->pass_m_name[$index] ?? null,
                'sr_name' => $request->pass_sr_name[$index] ?? null,
                'age' => $request->pass_age[$index] ?? null,
                'price' => $request->pass_price[$index] ?? null,
            ]);
        }
    });

    Alert::success('Updated', "Booking updated successfully!");
    return redirect()->route('booking.index');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $booking = Booking::findOrFail($id);
       $booking->delete();
       Alert::success('Success','Booking Deleted Successfully!');
       return redirect()->route('booking.index');
    }

    public function issued(Request $request)
    {
        $query = Booking::with('user', 'comments.user')->where('booking_stage', 'issued')->latest();

        if ($request->filled('invoice_number')) {
            $query->where('invoice_number', 'like', '%' . $request->invoice_number . '%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('cus_name')) {
            $query->where('cus_name', 'like', '%' . $request->cus_name . '%');
        }
        if ($request->filled('phone')) {
            $query->where('phone', 'like', '%' . $request->phone . '%');
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $srno = 1;
        $booking = $query->get();
        $users = User::all();

        return view('booking.index', compact('booking', 'users', 'srno'))->with('stageView', 'issued');
    }

    public function clear(Request $request)
    {
        $query = Booking::with('user', 'comments.user')->where('booking_stage', 'clear')->latest();

        if ($request->filled('invoice_number')) {
            $query->where('invoice_number', 'like', '%' . $request->invoice_number . '%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('cus_name')) {
            $query->where('cus_name', 'like', '%' . $request->cus_name . '%');
        }
        if ($request->filled('phone')) {
            $query->where('phone', 'like', '%' . $request->phone . '%');
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $srno = 1;
        $booking = $query->get();
        $users = User::all();

        return view('booking.index', compact('booking', 'users', 'srno'))->with('stageView', 'clear');
    }

    public function reminder(Request $request)
    {
        $query = Booking::with('user', 'comments.user')
            ->whereNotNull('dept_date')
            ->whereDate('dept_date', '>=', Carbon::today()->addDays(2))
            ->whereDate('dept_date', '<=', Carbon::today()->addDays(7))
            ->orderBy('dept_date', 'asc');

        if (Auth::user() && Auth::user()->role_id != 1) {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('invoice_number')) {
            $query->where('invoice_number', 'like', '%' . $request->invoice_number . '%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('dept_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('dept_date', '<=', $request->date_to);
        }
        if ($request->filled('cus_name')) {
            $query->where('cus_name', 'like', '%' . $request->cus_name . '%');
        }
        if ($request->filled('phone')) {
            $query->where('phone', 'like', '%' . $request->phone . '%');
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $srno = 1;
        $booking = $query->get();
        $users = User::all();

        return view('booking.index', compact('booking', 'users', 'srno'))->with('stageView', 'reminder');
    }

    public function reminderCount()
    {
        $query = Booking::whereNotNull('dept_date')
            ->whereDate('dept_date', '>=', Carbon::today()->addDays(2))
            ->whereDate('dept_date', '<=', Carbon::today()->addDays(7));

        if (Auth::check() && Auth::user()->role_id != 1) {
            $query->where('user_id', Auth::id());
        }

        return response()->json([
            'count' => $query->count(),
        ]);
    }

    public function moveToIssued($id)
    {
        $booking = Booking::findOrFail($id);
        if (!Auth::user() || !self::canMoveStage(Auth::user())) {
            Alert::error('Opps', "You can't perform this operation");
            return back();
        }

        if ($booking->booking_stage === 'booking') {
            $booking->update(['booking_stage' => 'issued']);
            Alert::success('Success', 'Booking moved to Issued successfully!');
        } else {
            Alert::error('Opps', 'Invalid booking stage transition.');
        }

        return back();
    }

    public function moveToClear($id)
    {
        $booking = Booking::findOrFail($id);
        if (!Auth::user() || !self::canMoveStage(Auth::user())) {
            Alert::error('Opps', "You can't perform this operation");
            return back();
        }

        if ($booking->booking_stage === 'issued') {
            $booking->update(['booking_stage' => 'clear']);
            Alert::success('Success', 'Booking moved to Clear successfully!');
        } else {
            Alert::error('Opps', 'Invalid booking stage transition.');
        }

        return back();
    }

    public function moveBackToBooking($id)
    {
        $booking = Booking::findOrFail($id);
        if (!Auth::user() || !self::canMoveStage(Auth::user())) {
            Alert::error('Opps', "You can't perform this operation");
            return back();
        }

        if (in_array($booking->booking_stage, ['issued', 'clear'])) {
            $booking->update(['booking_stage' => 'booking']);
            Alert::success('Success', 'Booking moved back to Booking successfully!');
        } else {
            Alert::error('Opps', 'Invalid booking stage transition.');
        }

        return back();
    }

    public function moveBackToIssued($id)
    {
        $booking = Booking::findOrFail($id);
        if (!Auth::user() || !self::canMoveStage(Auth::user())) {
            Alert::error('Opps', "You can't perform this operation");
            return back();
        }

        if ($booking->booking_stage === 'clear') {
            $booking->update(['booking_stage' => 'issued']);
            Alert::success('Success', 'Booking moved back to Issued successfully!');
        } else {
            Alert::error('Opps', 'Invalid booking stage transition.');
        }

        return back();
    }

    private static function canMoveStage($user)
    {
        $perm = perm::where('role_id', $user->role_id)
            ->whereIn('name', ['booking.move_stage', 'booking'])
            ->first();

        return $perm && $perm->edit == 1;
    }

     public function ckeditor(Request $request)
    {
        if ($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $uploadPath = public_path('assets/blog_content');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $request->file('upload')->move($uploadPath, $fileName);

            $CKEditorFuncNum = $request->input('CKEditorFuncNum');
            $url = asset('/assets/blog_content/' . $fileName);
            $msg = 'Image uploaded successfully';
            $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";

            @header('Content-type: text/html; charset=utf-8');
            echo $response;
        }
    }
}
