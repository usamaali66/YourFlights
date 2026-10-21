@extends('layouts.app')
@section('content')
@if(Auth::check())
<?php
// $mperm = App\Models\perm;
$user = Auth::user();
$perm = App\Models\perm::where('role_id', $user->role_id)->where('name', "airline")->first();
$bookingPerm = App\Models\perm::where('role_id', $user->role_id)->whereIn('name', ['booking.move_stage', 'booking'])->first();
// $permuser = App\Models\perm::where('role_id', $user->role_id)->where('name', "Users")->first();
// $permsheet = App\Models\perm::where('role_id', $user->role_id)->where('name', "Sales")->first();
?>
@endif
        <!-- BEGIN: Content -->
        <div class="content content--top-nav">
            <div class="intro-y flex items-center mt-8">
                <h2 class="text-lg font-medium mr-auto">
                    @if(isset($stageView) && $stageView === 'issued')
                        Issued Bookings
                    @elseif(isset($stageView) && $stageView === 'clear')
                        Clear Bookings
                    @elseif(isset($stageView) && $stageView === 'reminder')
                        Flight Reminders
                    @else
                        Bookings
                    @endif
                </h2>
               @if ($perm->create == 1)
               <a href="{{route('booking.create')}}" class="btn btn-primary shadow-md mr-2">Add New Booking</a>
               @endif
            </div>
                            <form method="GET"  class="intro-y  grid grid-cols-12 gap-6 mt-5" style="display: flex;">
                                <div class="col-span-12 sm:col-span-2">
                                    <label>Invoice ID</label>
                                    <input type="text" name="invoice_number" class="form-control" 
                                        placeholder="Search Invoice ID..."
                                        value="{{ request('invoice_number') }}">
                                </div>
                                <div class="col-span-12 sm:col-span-2">
                                    <label>Date From</label>
                                    <input type="date" name="date_from" class="form-control" 
                                        value="{{ request('date_from') }}">
                                </div>
                                <div class="col-span-12 sm:col-span-2">
                                    <label>Date To</label>
                                    <input type="date" name="date_to" class="form-control" 
                                        value="{{ request('date_to') }}">
                                </div>
                                <div class="col-span-12 sm:col-span-2">
                                    <label>Customer Name</label>
                                    <input type="text" name="cus_name" class="form-control" 
                                        placeholder="Search Name..."
                                        value="{{ request('cus_name') }}">
                                </div>
                                <div class="col-span-12 sm:col-span-2">
                                    <label>Phone Number</label>
                                    <input type="text" name="phone" class="form-control" 
                                        placeholder="Search Phone..."
                                        value="{{ request('phone') }}">
                                </div>
                                <div class="col-span-12 sm:col-span-2">
                                    <label>Agent Name</label>
                                    <select name="user_id" class="form-control">
                                        <option value="">-- All Agents --</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" 
                                                {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-12 flex items-center gap-2">
                                    <button class="btn btn-primary" type="submit">Filter</button>
                                    @if(isset($stageView) && $stageView === 'reminder')
                                        <a href="{{ route('booking.reminder') }}" class="btn btn-secondary">Reset</a>
                                    @else
                                        <a href="{{ route('booking.index') }}" class="btn btn-secondary">Reset</a>
                                    @endif
                                </div>
                            </form>
                                <!-- BEGIN: Striped Rows -->
                                <div class="intro-y box mt-5">
                                    <div class="p-5" id="striped-rows-table">
                                        <div class="preview">
                                            <div class="overflow-x-auto">
                                                <table id="example" class="table table-report">
                                                    <thead>
                                                        <tr>
                                                            <th class="whitespace-nowrap">Sr.</th>
                                                            <th class="whitespace-nowrap">Invoice ID</th>
                                                            <th class="whitespace-nowrap">Booking Date</th>
                                                             <th class="whitespace-nowrap">Name</th>
                                                            <th class="whitespace-nowrap">Travelling Date</th>
                                                             <th class="whitespace-nowrap">Payment Type</th>
                                                            <th class="whitespace-nowrap">Received Amount</th>
                                                            <th class="whitespace-nowrap">Phone Number</th>
                                                             <th class="whitespace-nowrap">Agent Name</th>
                                                            <th class="whitespace-nowrap">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $user = Auth::user();
                                                        @endphp
                                                        @if($user->role_id == 1)
                                                            @foreach ($booking as $item)
                                                                <tr>
                                                                    <td>{{$srno++}}</td>
                                                                    <td>{{$item->invoice_number}}</td>
                                                                    <td>{{ $item->created_at->format('Y-m-d') }}</td>
                                                                    <td>{{$item->cus_name}}</td>
                                                                    <td>{{$item->dept_date}}</td>
                                                                    <td>@if($item->payment_type == 'Full')
                                                                        <span class="btn badge bg-success" style="color: #000">Full Payment</span>
                                                                        @else
                                                                        <span class="btn badge bg-warning" style="color: #000">Partial Payment</span>
                                                                        @endif</td>
                                                                    <td>{{ filled($item->recived_amount) ? '£' . $item->recived_amount : 'N/A' }}</td>
                                                                    <td>{{$item->phone}}</td>
                                                                    <td>{{$item->user->name}}</td>
                                                                            <td>
                                                                        @if(($item->booking_stage !== 'issued' && $item->booking_stage !== 'clear') || auth()->user()->role_id == 1)
                                                                            @if($perm->edit == 1 )<a class="btn btn-warning mr-1 mb-2" href="{{ route('booking.edit',$item->id) }}" > <i data-lucide="edit" style="color: #fff" class="w-5 h-5"></i> </a>@endif
                                                                        @endif
                                                                        @if($perm->view == 1)<a href="{{route('booking.detail', $item->id)}}" class="btn btn-success mr-1 mb-2"> <i data-lucide="eye" class="w-5 h-5" style="color: #fff"></i> </a>@endif
                                                                        @if($perm->delete == 1  )<a  href="{{route('booking.delete', $item->id)}}"  class="btn btn-danger mr-1 mb-2"> <i data-lucide="trash" class="w-5 h-5"></i> </a>@endif
                                                                        @php
                                                                            $canMoveStage = $bookingPerm && $bookingPerm->edit == 1;
                                                                        @endphp
                                                                        @if($canMoveStage)
                                                                            @if($item->booking_stage === 'booking')
                                                                                <form method="POST" action="{{ route('booking.move.to.issued', $item->id) }}" class="inline-block mt-1">
                                                                                    @csrf
                                                                                    <button type="submit" class="btn btn-primary mr-1 mb-2">Move to Issued</button>
                                                                                </form>
                                                                            @elseif($item->booking_stage === 'issued')
                                                                                <form method="POST" action="{{ route('booking.move.to.clear', $item->id) }}" class="inline-block mt-1">
                                                                                    @csrf
                                                                                    <button type="submit" class="btn btn-primary mr-1 mb-2">Move to Clear</button>
                                                                                </form>
                                                                                <form method="POST" action="{{ route('booking.move.back.to.booking', $item->id) }}" class="inline-block mt-1">
                                                                                    @csrf
                                                                                    <button type="submit" class="btn btn-secondary mr-1 mb-2">Move Back to Booking</button>
                                                                                </form>
                                                                            @elseif($item->booking_stage === 'clear')
                                                                                <form method="POST" action="{{ route('booking.move.back.to.issued', $item->id) }}" class="inline-block mt-1">
                                                                                    @csrf
                                                                                    <button type="submit" class="btn btn-primary mr-1 mb-2">Move Back to Issued</button>
                                                                                </form>
                                                                                <form method="POST" action="{{ route('booking.move.back.to.booking', $item->id) }}" class="inline-block mt-1">
                                                                                    @csrf
                                                                                    <button type="submit" class="btn btn-secondary mr-1 mb-2">Move Back to Booking</button>
                                                                                </form>
                                                                            @endif
                                                                        @endif
                                                                        @if($item->comments->count() > 0)
                                                                            @php
                                                                                $latestComment = $item->comments->sortByDesc('date')->first();
                                                                            @endphp
                                                                            <div class="mt-2" class="background-warning" >
                                                                                <span class="inline-flex items-center rounded-full  px-2.5 py-1 text-xs text-slate-700" style="background-color: #ffd48a;" >
                                                                                    <strong class="mr-1">Latest Comment:</strong> {{ $latestComment->text }}
                                                                                    <span class="ml-2 text-slate-500">By {{ $latestComment->user?->name ?? 'Unknown' }} on {{ \Carbon\Carbon::parse($latestComment->date)->format('Y-m-d') }}</span>
                                                                                </span>
                                                                            </div>
                                                                        @endif
                                                                    </td>
                                                                </tr>


                                                            @endforeach
                                                        @else
                                                            @foreach ($booking as $item)
                                                                @if($item->user_id == $user->id)
                                                                    <tr>
                                                                        <td>{{$srno++}}</td>
                                                                        <td>{{$item->invoice_number}}</td>
                                                                        <td>{{ $item->created_at->format('Y-m-d') }}</td>
                                                                        <td>{{$item->cus_name}}</td>
                                                                        <td>{{$item->dept_date}}</td>
                                                                        <td>@if($item->payment_type == 'Full')
                                                                            <span class="btn badge bg-success" style="color: #000">Full Payment</span>
                                                                            @else
                                                                            <span class="btn badge bg-warning" style="color: #000">Partial Payment</span>
                                                                            @endif</td>
                                                                        <td>{{ filled($item->recived_amount) ? '£' . $item->recived_amount : 'N/A' }}</td>
                                                                        <td>{{$item->phone}}</td>
                                                                        <td>{{$item->user->name}}</td>
                                                                        <td>
                                                                            @if(($item->booking_stage !== 'issued' && $item->booking_stage !== 'clear') || auth()->user()->role_id == 1)
                                                                                @if($perm->edit == 1 )<a class="btn btn-warning mr-1 mb-2" href="{{ route('booking.edit',$item->id) }}" > <i data-lucide="edit" style="color: #fff" class="w-5 h-5"></i> </a>@endif
                                                                            @endif
                                                                            @if($perm->view == 1)<a href="{{route('booking.detail', $item->id)}}" class="btn btn-success mr-1 mb-2"> <i data-lucide="eye" class="w-5 h-5" style="color: #fff"></i> </a>@endif
                                                                            @if($perm->delete == 1  )<a  href="{{route('booking.delete', $item->id)}}"  class="btn btn-danger mr-1 mb-2"> <i data-lucide="trash" class="w-5 h-5"></i> </a>@endif
                                                                            @php
                                                                                $canMoveStage = $bookingPerm && $bookingPerm->edit == 1;
                                                                            @endphp
                                                                            @if($canMoveStage)
                                                                                @if($item->booking_stage === 'booking')
                                                                                    <form method="POST" action="{{ route('booking.move.to.issued', $item->id) }}" class="inline-block mt-1">
                                                                                        @csrf
                                                                                        <button type="submit" class="btn btn-primary mr-1 mb-2">Move to Issued</button>
                                                                                    </form>
                                                                                @elseif($item->booking_stage === 'issued')
                                                                                    <form method="POST" action="{{ route('booking.move.to.clear', $item->id) }}" class="inline-block mt-1">
                                                                                        @csrf
                                                                                        <button type="submit" class="btn btn-primary mr-1 mb-2">Move to Clear</button>
                                                                                    </form>
                                                                                    @if(auth()->user()->role_id == 1)
                                                                                        <form method="POST" action="{{ route('booking.move.back.to.booking', $item->id) }}" class="inline-block mt-1">
                                                                                            @csrf
                                                                                            <button type="submit" class="btn btn-secondary mr-1 mb-2">Move Back to Booking</button>
                                                                                        </form>
                                                                                    @endif
                                                                                @elseif($item->booking_stage === 'clear')
                                                                                    @if(auth()->user()->role_id == 1)
                                                                                        <form method="POST" action="{{ route('booking.move.back.to.issued', $item->id) }}" class="inline-block mt-1">
                                                                                            @csrf
                                                                                            <button type="submit" class="btn btn-primary mr-1 mb-2">Move Back to Issued</button>
                                                                                        </form>
                                                                                        <form method="POST" action="{{ route('booking.move.back.to.booking', $item->id) }}" class="inline-block mt-1">
                                                                                            @csrf
                                                                                            <button type="submit" class="btn btn-secondary mr-1 mb-2">Move Back to Booking</button>
                                                                                        </form>
                                                                                    @endif
                                                                                @endif
                                                                            @endif
                                                                            @if($item->comments->count() > 0)
                                                                                @php
                                                                                    $latestComment = $item->comments->sortByDesc('date')->first();
                                                                                @endphp
                                                                                <div class="mt-2">
                                                                                    <span class="inline-flex items-center rounded-full  px-2.5 py-1 text-xs text-slate-700"  style="background-color: #ffd48a;">
                                                                                        <strong class="mr-1">Latest Comment:</strong> {{ $latestComment->text }}
                                                                                        <span class="ml-2 text-slate-500">By {{ $latestComment->user?->name ?? 'Unknown' }} on {{ \Carbon\Carbon::parse($latestComment->date)->format('Y-m-d') }}</span>
                                                                                    </span>
                                                                                </div>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                        
                                                        
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- END: Striped Rows -->
        </div>

        <!-- END: Content -->
@endsection
