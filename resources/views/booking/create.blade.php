@extends('layouts.app')
@section('content')
    <!-- BEGIN: Content -->
    <div class="content content--top-nav">
        <div class="intro-y flex items-center mt-8">
            <h2 class="text-lg font-medium mr-auto">
                Create Booking
            </h2>
        </div>
        <!-- BEGIN: Input -->
        <div class="intro-y box mt-4">

            <div id="input" class="p-5">
                <div class="preview">
                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-2">
                                    <label>Supplier</label>
                                    <div class="mt-2">
                                        <select data-placeholder="Select Supplier" class="tom-select w-full"
                                            name="supplier_id">
                                            @foreach ($supplier as $item)
                                                <option value="">Please Select</option>
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-2">
                                    <label>Title</label>
                                    <div class="mt-2">
                                        <select data-placeholder="title" class="tom-select w-full" name="title">
                                            <option>Please Select</option>
                                            <option value="Mr">Mr</option>
                                            <option value="Mrs">Mrs</option>
                                            <option value="Miss">Miss</option>
                                            <option value="Mstr">Mstr</option>
                                            <option value="Dr">Dr</option>
                                            <option value="Ms">Ms</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-3">
                                    <label for="regular-form-3" class="form-label">Customer Name</label>
                                    <input id="regular-form-3" name="cus_name" type="text" class="form-control"
                                        placeholder="Customer Name">
                                </div>
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-3">
                                    <label for="regular-form-3" class="form-label">Phone Number</label>
                                    <input id="regular-form-3" name="phone" type="text" class="form-control"
                                        placeholder="Phone Number">
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-3">
                                    <label for="regular-form-3" class="form-label">Email</label>
                                    <input id="regular-form-3" name="email" type="email" class="form-control"
                                        placeholder="Email">
                                </div>
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-3">
                                    <label for="regular-form-3" class="form-label">Post Code</label>
                                    <input id="regular-form-3" name="post_code" type="text" class="form-control"
                                        placeholder="Post Code">
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-3">
                                    <label for="regular-form-3" class="form-label">Booking Confermation Number (PNR)</label>
                                    <input id="regular-form-3" name="booking_conf_num" type="text" class="form-control"
                                        placeholder="PNR">
                                </div>
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-3">
                                    <label for="regular-form-3" class="form-label">Baggage</label>
                                    <input id="regular-form-3" name="baggage" type="number" class="form-control"
                                        placeholder="Baggage" max="10">
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-3">
                                    <label for="regular-form-3" class="form-label">Departure Airport</label>
                                    <input id="regular-form-3" name="dept_loc" type="text" class="form-control"
                                        placeholder="Departure Airport">
                                </div>
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-3">
                                    <label for="regular-form-3" class="form-label">Destination</label>
                                    <input id="regular-form-3" name="dest_loc" type="text" class="form-control"
                                        placeholder="Destination">
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-3">
                                    <label for="regular-form-3" class="form-label">Departure Date</label>
                                    <input id="regular-form-3" name="dept_date" type="date" class="form-control"
                                        placeholder="Departure Date">
                                </div>
                            </div>
                             <div class="col-span-12 lg:col-span-6">
                                <div class="mt-2">
                                    <label>Flight Type</label>
                                    <div class="mt-2">
                                        <select data-placeholder="Select Flight Type" class="tom-select w-full"
                                            name="flight_type" id="flight_type">
                                            <option>Please Select</option>
                                            <option value="One-Way">One-Way</option>
                                            <option value="Return">Return</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                                 <div class="col-span-12 lg:col-span-6">
                                <div class="mt-3">
                                    <label for="regular-form-3" class="form-label">Reutrn Date</label>
                                    <input id="return_date" name="return_date" type="date" class="form-control"
                                        placeholder="Reutrn Date" disabled="disabled">
                                </div>
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-2">
                                    <label>Booking Class</label>
                                    <div class="mt-2">
                                        <select data-placeholder="Select Booking Class" class="tom-select w-full"
                                            name="flight_class">
                                            <option>Please Select</option>
                                            <option value="Economy">Economy</option>
                                            <option value="Premium-Economy">Premium-Economy</option>
                                            <option value="Business-Class">Business-Class</option>
                                            <option value="First-Class">First-Class</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-2">
                                    <label>Airline</label>
                                    <div class="mt-2">
                                        <select data-placeholder="Select Airline" class="tom-select w-full"
                                            name="airline_id">
                                            @foreach ($airlines as $item)
                                                <option value="">Please Select</option>
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                             <div class="col-span-12 lg:col-span-6">
                                <div class="mt-2">
                                    <label>Flight Stop Over</label>
                                    <div class="mt-2">
                                        <select data-placeholder="Select Flight Stop Over" class="tom-select w-full"
                                            name="stop_over">
                                            <option>Please Select</option>
                                            <option value="Direct">Direct</option>
                                            <option value="Indirect">Indirect</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                                                        <div class="col-span-12 lg:col-span-6">
                                <div class="mt-3">
                                    <label for="no_passengers" class="form-label">Number of Passengers</label>
                                    <input id="no_passengers" name="no_passengers" type="number" class="form-control"
                                        placeholder="Number of Passengers" min="1" max="10">
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <h3>Passengers</h3>
                        <div id="passenger_fields_container" class="mt-5"></div>
                        </div>

                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <label for="sale_price" class="form-label">Sale Price</label>
                                <input id="sale_price" name="sale_price" type="text" class="form-control" readonly>
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <label for="supplier_cost" class="form-label">Supplier Price</label>
                                <input id="supplier_cost" name="supplier_cost" type="text" class="form-control">
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-2">
                                    <label for="profit" class="form-label">Profit</label>
                                    <input id="profit" name="profit" type="text" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-2">
                                    <label> Payment Type</label>
                                    <div class="mt-2">
                                        <select data-placeholder="Select Payment Type" class="tom-select w-full"
                                            name="payment_type" required>
                                            <option value="" selected disabled>Please Select</option>
                                            <option value="Partial">Partial</option>
                                            <option value="Full">Full</option>

                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="partial-payment-fields" class="grid grid-cols-12 gap-6 mt-3" style="display: : none;">
                            <div class="col-span-12 lg:col-span-4">
                                <label for="recived_amount" class="form-label">Recived Amount</label>
                                <input id="recived_amount" name="recived_amount" type="text" class="form-control">
                            </div>
                            <div class="col-span-12 lg:col-span-4">
                                <label for="remaining_amount" class="form-label">Remaining Amount</label>
                                <input id="remaining_amount" name="remaining_amount" type="text" class="form-control"
                                    readonly>
                            </div>
                            <div class="col-span-12 lg:col-span-4">
                                <div class="mt-3">
                                    <label for="due_date" class="form-label">Due Date</label>
                                    <input id="due_date" name="due_date" type="date" class="form-control"
                                        placeholder="Due Date">
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-12">
                                <div class="mt-2">
                                    <label for="regular-form-3" class="form-label">Flight Details</label>
                                    <textarea name="flight_details" class="form-control ckeditor"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-12">
                                <div class="mt-2">
                                    <label for="regular-form-3" class="form-label">Airline Segments</label>
                                    <textarea name="airline_segments" class="form-control ckeditor"></textarea>
                                </div>
                            </div>
                        </div>


                        <button type="submit" class="btn btn-primary mt-5">Submit</button>
                    </form>
                </div>
            </div>
            <!-- END: Input -->
        </div>
        <!-- END: Content -->


    @endsection
    @section('js')
    <script>
    $(document).ready(function() {
                $('#flight_type').on('change', function() {
                    let val = $(this).val();
            if(val == "Return") {
                $('#return_date').prop('disabled', false);  // Use 'prop' instead of 'attr'
            } else {
                $('#return_date').prop('disabled', true);  // Use 'prop' instead of 'attr'
            }
                })
                })

</script>
        <script>
            $(document).ready(function() {
                $('#no_passengers').on('input', function() {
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
        </script>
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


        {{--
    <script>
        // Function to calculate total price
        function calculateTotalSalePrice() {
            let total = 0;

            $('.pass_price').each(function () {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    total += val;
                }
            });

            $('#sale_price').val(total.toFixed(2));
        }

        // Trigger calculation on input change
        $(document).on('input', '.pass_price', function () {
            calculateTotalSalePrice();
        });

        // Optional: recalculate when passenger fields are added
        $('#no_passengers').on('input', function () {
            setTimeout(() => {
                calculateTotalSalePrice(); // slight delay to allow fields to render
            }, 300);
        });
    </script> --}}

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
