@extends('layouts.app')
@section('css')
<style>
    #comment-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(0, 0, 0, 0.65);
        align-items: flex-start;
        justify-content: center;
        padding: 6rem 1rem 1rem;
        overflow-y: auto;
            top: 0px;
    }

    #comment-modal.show {
        display: flex;
    }

    #comment-modal .modal-content {
        width: 100%;
        max-width: 900px;
        margin-top: 1rem;
        max-height: calc(100vh - 4rem);
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.2);
        overflow: hidden;
    }

    #comment-modal .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 1.75rem;
        border-bottom: 1px solid #e5e7eb;
    }

    #comment-modal .modal-body {
        padding: 1.75rem;
        max-height: calc(100vh - 9rem);
        overflow-y: auto;
    }

    body.modal-open {
        overflow: hidden;
    }
</style>
@endsection
@section('content')
    <div class="content content--top-nav">
        <div class="intro-y flex items-center mt-8">
            <h2 class="text-lg font-medium mr-auto">
                Edit Booking
            </h2>
        </div>
        <div class="intro-y box mt-4">
            <div id="input" class="p-5">
                <div class="preview">
                    <form action="{{ route('booking.update', $booking->id) }}" method="POST">
                        @csrf
                        @method('POST')

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Supplier --}}
                                                            @php
                                                            $user = Auth::user();
                                                        @endphp
                       
                        <div class="grid grid-cols-12 gap-6 mt-3">
                             @if($user->role_id == 1)
                            <div class="col-span-12 lg:col-span-6">
                                <label>Users</label>
                                <select class="tom-select w-full" name="user_id">
                                    <option value="">Please Select</option>
                                    @foreach ($users as $item)
                                        <option value="{{ $item->id }}"
                                            {{ $booking->user_id == $item->id ? 'selected' : '' }} >
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <div class="col-span-12 lg:col-span-6">
                                <label>Supplier</label>
                                <select class="tom-select w-full" name="supplier_id">
                                    <option value="">Please Select</option>
                                    @foreach ($supplier as $item)
                                        <option value="{{ $item->id }}"
                                            {{ $booking->supplier_id == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Title --}}
                            <div class="col-span-12 lg:col-span-6">
                                <label>Title</label>
                                <select class="tom-select w-full" name="title">
                                    <option value="">Please Select</option>
                                    @foreach (['Mr', 'Mrs', 'Miss', 'Mstr', 'Dr', 'Ms'] as $title)
                                        <option value="{{ $title }}"
                                            {{ $booking->title == $title ? 'selected' : '' }}>{{ $title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Customer Info --}}
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <label>Customer Name</label>
                                <input name="cus_name" type="text" class="form-control"
                            
                            
                              value="{{ old('cus_name', $booking->cus_name) }}">
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <label>Phone</label>
                                <input name="phone" type="text" class="form-control"
                                    value="{{ old('phone', $booking->phone) }}">
                            </div>
                        </div>

                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <label>Email</label>
                                <input name="email" type="email" class="form-control"
                                    value="{{ old('email', $booking->email) }}">
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <label>Post Code</label>
                                <input name="post_code" type="text" class="form-control"
                                    value="{{ old('post_code', $booking->post_code) }}">
                            </div>
                        </div>

                        {{-- PNR & Baggage --}}
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <label>Booking Confirmation Number (PNR)</label>
                                <input name="booking_conf_num" type="text" class="form-control"
                                    value="{{ old('booking_conf_num', $booking->booking_conf_num) }}">
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <label>Baggage</label>
                                <input name="baggage" type="number" max="10" class="form-control"
                                    value="{{ old('baggage', $booking->baggage) }}">
                            </div>
                        </div>

                        {{-- Airports --}}
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <label>Departure Airport</label>
                                <input name="dept_loc" type="text" class="form-control"
                                    value="{{ old('dept_loc', $booking->dept_loc) }}">
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <label>Destination</label>
                                <input name="dest_loc" type="text" class="form-control"
                                    value="{{ old('dest_loc', $booking->dest_loc) }}">
                            </div>
                        </div>

                        {{-- Dates --}}
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <label>Departure Date</label>
                                <input name="dept_date" type="date" class="form-control"
                                    value="{{ old('dept_date', $booking->dept_date) }}">
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <label>Return Date</label>
                                <input name="return_date" type="date" class="form-control"
                                    value="{{ old('return_date', $booking->return_date) }}">
                            </div>
                        </div>

                        {{-- Flight Type & Class --}}
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <label>Flight Type</label>
                                <select class="tom-select w-full" name="flight_type">
                                    <option value="">Please Select</option>
                                    @foreach (['One-Way', 'Return'] as $type)
                                        <option value="{{ $type }}"
                                            {{ $booking->flight_type == $type ? 'selected' : '' }}>{{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <label>Booking Class</label>
                                <select class="tom-select w-full" name="flight_class">
                                    <option value="">Please Select</option>
                                    @foreach (['Economy', 'Premium-Economy', 'Business-Class', 'First-Class'] as $class)
                                        <option value="{{ $class }}"
                                            {{ $booking->flight_class == $class ? 'selected' : '' }}>{{ $class }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Airline & Passengers --}}
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <label>Airline</label>
                                <select class="tom-select w-full" name="airline_id">
                                    <option value="">Please Select</option>
                                    @foreach ($airlines as $item)
                                        <option value="{{ $item->id }}"
                                            {{ $booking->airline_id == $item->id ? 'selected' : '' }}>{{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                                                         <div class="col-span-12 lg:col-span-6">
                                <div class="mt-2">
                                    <label>Flight Stop Over</label>
                                    <div class="mt-2">
                                    <select data-placeholder="Select Flight Stop Over" class="tom-select w-full"
                                        name="stop_over">
                                        <option value="">Please Select</option>
                                        <option value="Direct" {{ $booking->stop_over == 'Direct' ? 'selected' : '' }}>Direct</option>
                                        <option value="Indirect" {{ $booking->stop_over == 'Indirect' ? 'selected' : '' }}>Indirect</option>
                                    </select>

                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                             <div class="col-span-12 lg:col-span-6">
                                <label>Number of Passengers</label>
                                <input name="no_passengers" type="number" class="form-control" id="no_passengers"
                                    value="{{ old('no_passengers', $booking->no_passengers) }}">
                            </div>
                        </div>

                        <h3 class="mt-5">Passengers</h3>
                        @php
                            $oldPassengerCount = count(old('pass_title', []));
                            $bookingPassengerCount = $booking->passengers->count();
                            $passengerCount = max($oldPassengerCount, $bookingPassengerCount);
                        @endphp
                        <div id="passenger_fields_container" class="mt-5">
                            @for ($index = 0; $index < $passengerCount; $index++)
                                @php
                                    $passenger = $booking->passengers->get($index);
                                    $passTitle = old('pass_title.' . $index, $passenger?->title);
                                    $passFirstName = old('pass_first_name.' . $index, $passenger?->f_name);
                                    $passMiddleName = old('pass_m_name.' . $index, $passenger?->m_name);
                                    $passSrName = old('pass_sr_name.' . $index, $passenger?->sr_name);
                                    $passAge = old('pass_age.' . $index, $passenger?->age);
                                    $passPrice = old('pass_price.' . $index, $passenger?->price);
                                @endphp
                                <h4 class="mt-5">Passenger {{ $index + 1 }}</h4>
                                <div class="grid grid-cols-12 gap-6 mt-3">
                                    <div class="col-span-12 lg:col-span-2">
                                        <label>Title</label>
                                        <select class="tom-select w-full" name="pass_title[]">
                                            @foreach (['Mr', 'Mrs', 'Miss', 'Mstr', 'Dr', 'Ms'] as $title)
                                                <option value="{{ $title }}"
                                                    {{ $passTitle == $title ? 'selected' : '' }}>
                                                    {{ $title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-span-12 lg:col-span-2">
                                        <label class="form-label">First Name</label>
                                        <input name="pass_first_name[]" type="text" class="form-control"
                                            value="{{ $passFirstName }}">
                                    </div>
                                    <div class="col-span-12 lg:col-span-2">
                                        <label class="form-label">Middle Name</label>
                                        <input name="pass_m_name[]" type="text" class="form-control"
                                            value="{{ $passMiddleName }}">
                                    </div>
                                    <div class="col-span-12 lg:col-span-2">
                                        <label class="form-label">Sr. Name</label>
                                        <input name="pass_sr_name[]" type="text" class="form-control"
                                            value="{{ $passSrName }}">
                                    </div>
                                    <div class="col-span-12 lg:col-span-2">
                                        <label class="form-label">Age</label>
                                        <input name="pass_age[]" type="date" class="form-control"
                                            value="{{ $passAge }}">
                                    </div>
                                    <div class="col-span-12 lg:col-span-2">
                                        <label class="form-label">Price</label>
                                        <input name="pass_price[]" type="text" class="form-control pass_price"
                                            value="{{ $passPrice }}">
                                    </div>
                                </div>
                            @endfor
                        </div>


                        {{-- Sale, Supplier Cost, Profit --}}
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <label>Sale Price</label>
                                <input name="sale_price" type="text" class="form-control" id="sale_price"
                                    value="{{ old('sale_price', $booking->sale_price) }}" readonly>
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <label>Supplier Cost</label>
                                <input name="supplier_cost" type="text" class="form-control" id="supplier_cost"
                                    value="{{ old('supplier_cost', $booking->supplier_cost) }}">
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <label>Profit</label>
                                <input name="profit" type="text" class="form-control" id="profit"
                                    value="{{ old('profit', $booking->profit) }}" readonly>
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <label>Payment Type</label>
                                <select class="tom-select w-full" name="payment_type" required>
                                    <option value="" selected disabled>Please Select</option>
                                    <option value="Partial" {{ $booking->payment_type == 'Partial' ? 'selected' : '' }}>
                                        Partial</option>
                                    <option value="Full" {{ $booking->payment_type == 'Full' ? 'selected' : '' }}>Full
                                    </option>
                                </select>
                            </div>
                        </div>

                        {{-- Partial Payment Fields --}}
                        <div id="partial-payment-fields" class="grid grid-cols-12 gap-6 mt-3" style="display: none;">
                            <div class="col-span-12 lg:col-span-4">
                                <label>Received Amount</label>
                                <input name="recived_amount" type="text" class="form-control" id="recived_amount"
                                    value="{{ old('recived_amount', $booking->recived_amount) }}">
                            </div>
                            <div class="col-span-12 lg:col-span-4">
                                <label>Remaining Amount</label>
                                <input name="remaining_amount" type="text" class="form-control" id="remaining_amount"
                                    value="{{ old('remaining_amount', $booking->remaining_amount) }}" readonly>
                            </div>
                            <div class="col-span-12 lg:col-span-4">
                                <label>Due Date</label>
                                <input name="due_date" type="date" class="form-control" id="due_date"
                                    value="{{ old('due_date', $booking->due_date) }}">
                            </div>
                        </div>

                        {{-- Flight Details --}}
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12">
                                <label>Flight Details</label>
                                <textarea name="flight_details" class="form-control ckeditor">{{ old('flight_details', $booking->flight_details) }}</textarea>
                            </div>
                        </div>

                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12">
                                <label>Airline Segments</label>
                                <textarea id="airline_segments" name="airline_segments" class="form-control ckeditor">{{ old('airline_segments', $booking->airline_segments) }}</textarea>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 mt-5">
                            <button type="submit" class="btn btn-primary">Update Booking</button>
                            <button type="button" class="btn btn-secondary" onclick='openCommentModal({{ $booking->id }}, @json($booking->cus_name))'>Add Comment</button>
                        </div>
                    </form>


                </div>
            </div>
        </div>

        <div class="intro-y box mt-8 p-5">
            <h3 class="text-lg font-semibold mb-4">Booking Comments</h3>
            @if($booking->comments->isEmpty())
                <div class="text-slate-500">No comments have been added for this booking yet.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="table table-report table-striped">
                        <thead>
                            <tr>
                                <th class="whitespace-nowrap">Date</th>
                                <th class="whitespace-nowrap">Comment</th>
                                <th class="whitespace-nowrap">Name</th>
                                <th class="whitespace-nowrap">Email</th>
                                <th class="whitespace-nowrap">Role</th>
                                <th class="whitespace-nowrap">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($booking->comments->sortByDesc('date') as $comment)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($comment->date)->format('Y-m-d') }}</td>
                                    <td>{{ $comment->text }}</td>
                                    <td>{{ $comment->user?->name ?? 'Unknown' }}</td>
                                    <td>{{ $comment->user?->email ?? 'Unknown' }}</td>
                                    <td>{{ $comment->user?->roles?->name ?? 'Unknown' }}</td>

                                    @if($user->role_id == 1)
                                    <td>
                                        <a href="{{ route('cmnt.delete', $comment->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Delete this comment?');">Delete</a>
                                    </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

                        <div id="comment-modal">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="text-2xl font-semibold">Add Comment</h2>
                                <button type="button" onclick="closeCommentModal()" class="text-slate-500 hover:text-slate-900 text-3xl leading-none">×</button>
                            </div>
                            <form id="comment-form" method="POST" action="{{ route('cmnt.store') }}" class="modal-body">
                                @csrf
                                <input type="hidden" name="booking_id" id="commentModalBookingId" value="{{ $booking->id }}">
                                <div class="grid gap-5">
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                        <div>
                                            <label class="form-label">Booking ID</label>
                                            <input type="text" id="commentModalBookingIdReadonly" class="form-control" readonly value="{{ $booking->id }}">
                                        </div>
                                        <div>
                                            <label class="form-label">Client Name</label>
                                            <input type="text" id="commentModalClientName" class="form-control" readonly value="{{ $booking->cus_name }}">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                        <div>
                                            <label class="form-label">Comment Date</label>
                                            <input type="date" name="date" class="form-control" required>
                                        </div>
                                        <div></div>
                                    </div>
                                    <div>
                                        <label class="form-label">Comment</label>
                                        <textarea name="text" class="form-control" rows="5" required></textarea>
                                    </div>
                                    <div class="flex items-center justify-end gap-3 mt-4">
                                        <button type="button" onclick="closeCommentModal()" class="btn btn-secondary">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save Comment</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
@endsection

@section('js')
    @parent
    <script>
        $(document).ready(function() {
            const paymentType = $('select[name="payment_type"]').val();
            if (paymentType === 'Partial') {
                $('#partial-payment-fields').show();
            }

            $('select[name="payment_type"]').on('change', function() {
                if ($(this).val() === 'Partial') {
                    $('#partial-payment-fields').slideDown();
                } else {
                    $('#partial-payment-fields').slideUp();
                }
            });
        });

        const commentModal = document.getElementById('comment-modal');
        const commentForm = document.getElementById('comment-form');

        function openCommentModal(bookingId, clientName) {
            if (!commentModal || !commentForm) return;
            document.getElementById('commentModalBookingId').value = bookingId;
            document.getElementById('commentModalBookingIdReadonly').value = bookingId;
            document.getElementById('commentModalClientName').value = clientName;
            commentModal.classList.add('show');
            document.body.classList.add('modal-open');
        }

        function closeCommentModal() {
            if (!commentModal || !commentForm) return;
            commentModal.classList.remove('show');
            document.body.classList.remove('modal-open');
            commentForm.reset();
        }

        if (commentForm) {
            commentForm.addEventListener('submit', function (event) {
                event.preventDefault();
                const formData = new FormData(commentForm);
                const tokenInput = commentForm.querySelector('input[name="_token"]');
                const token = tokenInput ? tokenInput.value : '';
                fetch(commentForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: formData,
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => Promise.reject(err));
                    }
                    return response.json();
                })
                .then(() => {
                    closeCommentModal();
                    window.location.reload();
                })
                .catch(error => {
                    console.error(error);
                    alert('Unable to save comment. Please try again.');
                });
            });
        }
    </script>
    {{-- <script>
    $(document).ready(function () {
        $('#no_passengers').on('input', function () {
            let count = parseInt($(this).val());
            let container = $('#passenger_fields_container');
            container.empty();

            if (!isNaN(count) && count > 0) {
                for (let i = 0; i < count; i++) {
                    container.append(getPassengerFieldHTML(i + 1));
                }
            }
        });

        function getPassengerFieldHTML(index) {
            return `
                <h4 class="mt-5">Passenger ${index}</h4>
                <div class="grid grid-cols-12 gap-6 mt-3">
                    <div class="col-span-12 lg:col-span-2">
                        <label>Title</label>
                        <select class="tom-select w-full" name="pass_title[]">
                            <option value="">Please Select</option>
                            <option value="Mr">Mr</option>
                            <option value="Mrs">Mrs</option>
                            <option value="Miss">Miss</option>
                            <option value="Mstr">Mstr</option>
                            <option value="Dr">Dr</option>
                            <option value="Ms">Ms</option>
                        </select>
                    </div>
                    <div class="col-span-12 lg:col-span-2">
                        <label class="form-label">First Name</label>
                        <input name="pass_first_name[]" type="text" class="form-control" placeholder="First Name">
                    </div>
                    <div class="col-span-12 lg:col-span-2">
                        <label class="form-label">Middle Name</label>
                        <input name="pass_m_name[]" type="text" class="form-control" placeholder="Middle Name">
                    </div>
                    <div class="col-span-12 lg:col-span-2">
                        <label class="form-label">Sr. Name</label>
                        <input name="pass_sr_name[]" type="text" class="form-control" placeholder="Sr. Name">
                    </div>
                    <div class="col-span-12 lg:col-span-2">
                        <label class="form-label">Age</label>
                        <input name="pass_age[]" type="date" class="form-control">
                    </div>
                    <div class="col-span-12 lg:col-span-2">
                        <label class="form-label">Price</label>
                        <input name="pass_price[]" type="text" class="form-control pass_price" placeholder="Price">
                    </div>
                </div>
            `;
        }
    });
</script> --}}
    <script>
        let hasSalePriceCalculated = false; // Flag to track if sale price has been calculated

        function calculateTotalSalePrice() {
            let total = 0;

            $('.pass_price').each(function() {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    total += val;
                }
            });

            $('#sale_price').val(total.toFixed(2));

            hasSalePriceCalculated = true; // Set flag
            calculateProfit(); // Now trigger profit calculation
        }

        function calculateProfit() {
            let salePrice = parseFloat($('#sale_price').val());
            let supplierCostField = $('#supplier_cost');
            let supplierCost = parseFloat(supplierCostField.val());

            if (hasSalePriceCalculated && supplierCostField.val() === '') {
                alert('Please enter the supplier cost to calculate profit.');
                $('#profit').val('');
                return;
            }

            if (!isNaN(salePrice) && !isNaN(supplierCost)) {
                let profit = salePrice - supplierCost;
                $('#profit').val(profit.toFixed(2));
            } else {
                $('#profit').val('');
            }
        }

        // Trigger calculation on input change
        $(document).on('input', '.pass_price', function() {
            calculateTotalSalePrice();
        });

        $('#supplier_cost').on('input', function() {
            calculateProfit();
        });

        $('#no_passengers').on('input', function() {
            setTimeout(() => {
                calculateTotalSalePrice();
            }, 300);
        });

        $(document).ready(function() {
            // No alert triggered until user interacts
        });
    </script>

    <script>
        $(document).ready(function() {
            function togglePaymentFields() {
                const paymentType = $('select[name="payment_type"]').val();
                if (paymentType === 'Partial') {
                    $('#partial-payment-fields').slideDown();
                } else {
                    $('#partial-payment-fields').slideUp();
                    // Optionally clear the inputs
                    $('#recived_amount').val('');
                    $('#remaining_amount').val('');
                    $('#due_date').val('');
                }
            }

            // On change of payment type
            $('select[name="payment_type"]').on('change', function() {
                togglePaymentFields();
            });

            // Run once on page load in case it's an edit form
            togglePaymentFields();
        });
    </script>

    <script>
        function calculateRemainingAmount() {
            let salePrice = parseFloat($('#sale_price').val());
            let received = parseFloat($('#recived_amount').val());

            if (!isNaN(salePrice) && !isNaN(received)) {
                let remaining = salePrice - received;
                $('#remaining_amount').val(remaining.toFixed(2));
            } else {
                $('#remaining_amount').val('');
            }
        }

        // Recalculate remaining when received amount changes
        $('#recived_amount').on('input', function() {
            calculateRemainingAmount();
        });

        // Optional: also recalculate if sale price changes
        $('#sale_price').on('input', function() {
            calculateRemainingAmount();
        });
    </script>
    <script>
        $(document).ready(function() {
            function getPassengerFieldHTML(index = 0) {
                return `
                    <h4 class="mt-5">Passenger ${index}</h4>
                    <div class="grid grid-cols-12 gap-6 mt-3">
                        <div class="col-span-12 lg:col-span-2">
                            <label>Title</label>
                            <select class="tom-select w-full" name="pass_title[]">
                                <option value="">Please Select</option>
                                <option value="Mr">Mr</option>
                                <option value="Mrs">Mrs</option>
                                <option value="Miss">Miss</option>
                                <option value="Mstr">Mstr</option>
                                <option value="Dr">Dr</option>
                                <option value="Ms">Ms</option>
                            </select>
                        </div>
                        <div class="col-span-12 lg:col-span-2">
                            <label class="form-label">First Name</label>
                            <input name="pass_first_name[]" type="text" class="form-control" placeholder="First Name">
                        </div>
                        <div class="col-span-12 lg:col-span-2">
                            <label class="form-label">Middle Name</label>
                            <input name="pass_m_name[]" type="text" class="form-control" placeholder="Middle Name">
                        </div>
                        <div class="col-span-12 lg:col-span-2">
                            <label class="form-label">Sr. Name</label>
                            <input name="pass_sr_name[]" type="text" class="form-control" placeholder="Sr. Name">
                        </div>
                        <div class="col-span-12 lg:col-span-2">
                            <label class="form-label">Age</label>
                            <input name="pass_age[]" type="date" class="form-control">
                        </div>
                        <div class="col-span-12 lg:col-span-2">
                            <label class="form-label">Price</label>
                            <input name="pass_price[]" type="text" class="form-control pass_price" placeholder="Price">
                        </div>
                    </div>
                `;
            }

            let container = $('#passenger_fields_container');
            let bookingPassengerCount = {{ $booking->passengers->count() }};
            let oldPassengerCount = {{ count(old('pass_title', [])) }};
            let initialCount = Math.max(bookingPassengerCount, oldPassengerCount);
            let currentCount = initialCount;

            // The "Number of Passengers" input can hold a stale value (e.g. it was
            // saved as 2 previously even though only 1 passenger row exists). If we
            // only react to the 'input' event, a user who never actually changes the
            // number (because it already shows the value they want) never gets the
            // missing row appended, and that passenger's data is silently never
            // submitted. Reconcile on load instead of waiting for an 'input' event.
            let displayedCount = parseInt($('#no_passengers').val());
            if (!isNaN(displayedCount) && displayedCount > currentCount) {
                for (let i = currentCount; i < displayedCount; i++) {
                    container.append(getPassengerFieldHTML(i + 1));
                }
                currentCount = displayedCount;
            }

            $('#no_passengers').on('input', function() {
                let newCount = parseInt($(this).val());
                if (isNaN(newCount) || newCount < 0) return;

                // Add new fields if needed
                if (newCount > currentCount) {
                    for (let i = currentCount; i < newCount; i++) {
                        container.append(getPassengerFieldHTML(i + 1));
                    }
                }

                // Remove extra fields if decreased
                else if (newCount < currentCount) {
                    for (let i = currentCount; i > newCount; i--) {
                        container.children().last().remove(); // remove fields
                        container.children().last().remove(); // remove heading
                    }
                }

                currentCount = newCount;
            });

            // Initialize tom-select after appending new selects (MutationObserver replaces
            // the deprecated/unreliable DOMNodeInserted event)
            const passengerObserver = new MutationObserver(function() {
                container.find('.tom-select').each(function() {
                    if (!$(this).hasClass('ts-initialized')) {
                        new TomSelect(this, {});
                        $(this).addClass('ts-initialized');
                    }
                });
            });
            passengerObserver.observe(container[0], { childList: true });
        });
    </script>
    <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
    <script>
        $(document).ready(function() {
            $('textarea.ckeditor').each(function() {
                if (!CKEDITOR.instances[this.name]) {
                    CKEDITOR.replace(this.name, {
                        extraPlugins: 'uploadimage,image2,uploadwidget',
                        filebrowserUploadUrl: "{{ route('ckeditor', ['_token' => csrf_token()]) }}",
                        filebrowserImageUploadUrl: "{{ route('ckeditor', ['_token' => csrf_token()]) }}",
                        filebrowserUploadMethod: 'form',
                        uploadUrl: "{{ route('ckeditor', ['_token' => csrf_token()]) }}",
                        toolbar: [
                            ['Source', '-', 'Bold', 'Italic', 'Underline'],
                            ['Image', 'UploadImage', 'Table', 'Link', 'Unlink'],
                            ['JustifyLeft', 'JustifyCenter', 'JustifyRight']
                        ]
                    });
                }
            });
        });
    </script>
@endsection
