
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">


<title>Booking Confirmation Invoice</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style type="text/css">
    	body{
    margin-top:20px;
    background:#eee;
}
b, strong {
    font-weight: 600 !important;
}

.invoice {
    background: #fff;
    padding: 20px
}

.invoice-company {
    font-size: 20px
}

.invoice-header {
    margin: 0 -20px;
    background: #f0f3f4;
    padding: 20px
}

.invoice-date,
.invoice-from,
.invoice-to {
    display: table-cell;
    width: 1%
}

.invoice-from,
.invoice-to {
    padding-right: 20px
}

.invoice-date .date,
.invoice-from strong,
.invoice-to strong {
    font-size: 16px;
    font-weight: 600
}

.invoice-date {
    text-align: right;
    padding-left: 20px
}

.invoice-price {
    background: #f0f3f4;
    display: table;
    width: 100%
}

.invoice-price .invoice-price-left,
.invoice-price .invoice-price-right {
    display: table-cell;
    padding: 20px;
    font-size: 20px;
    font-weight: 600;
    width: 75%;
    position: relative;
    vertical-align: middle
}

.invoice-price .invoice-price-left .sub-price {
    display: table-cell;
    vertical-align: middle;
    padding: 0 20px
}

.invoice-price small {
    font-size: 12px;
    font-weight: 400;
    display: block
}

.invoice-price .invoice-price-row {
    display: table;
    float: left
}

.invoice-price .invoice-price-right {
    width: 25%;
    background: #101F46;
    color: #fff;
    font-size: 28px;
    text-align: right;
    vertical-align: bottom;
    font-weight: 300
}

.invoice-price .invoice-price-right small {
    display: block;
    opacity: .6;
    position: absolute;
    top: 10px;
    left: 10px;
    font-size: 12px
}

.invoice-footer {
    border-top: 1px solid #ddd;
    padding-top: 10px;
    font-size: 10px
}

.invoice-note {
    color: #999;
    margin-top: 80px;
    font-size: 85%
}

.invoice>div:not(.invoice-footer) {
    margin-bottom: 20px
}

.btn.btn-white, .btn.btn-white.disabled, .btn.btn-white.disabled:focus, .btn.btn-white.disabled:hover, .btn.btn-white[disabled], .btn.btn-white[disabled]:focus, .btn.btn-white[disabled]:hover {
    color: #2d353c;
    background: #fff;
    border-color: #d9dfe3;
}
span.currancy{
    font-size: 10px;
    padding: 0 5px;
}
    </style>
</head>
<body id="body">
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
<div class="container">
<div class="col-md-12">
<div class="invoice">

<div class="invoice-company text-inverse f-w-600">
<span class="pull-right hidden-print">
{{-- <a href="javascript:;" id="export-pdf" class="btn btn-sm btn-white m-b-10 p-l-5"><i class="fa fa-file t-plus-1 text-danger fa-fw fa-lg"></i> Export as PDF</a> --}}
<a href="javascript:;" onclick="window.print()" class="btn btn-sm btn-white m-b-10 p-l-5"><i class="fa fa-print t-plus-1 fa-fw fa-lg"></i> Print</a>
</span>
<img src="{{ asset('images/travele-logo.png') }}" alt="">
{{-- The Journey Inventors Ltd --}}
{{-- <span>12 Anderton Road Coventry, England   CV66JN
</span>
<span>Email: admin@thejourneyinventors.co.uk</span> --}}
</div>


<div class="invoice-header">
<div class="invoice-from">
<small>To</small>
<address class="m-t-5 m-b-5">
<strong class="text-inverse">{{$booking->cus_name}}</strong><br>
<strong> Phone:</strong> {{$booking->phone}}<br>
<strong>Email:</strong> {{$booking->email}}<br>

<strong>Departuring From:</strong> {{ $booking->dept_loc}}<br>
<strong>Returning From:</strong> {{ $booking->dest_loc}}<br>
<strong>Airline:</strong> {{ $booking->airline->name}} <br>
<strong>Booking Class:</strong> {{ $booking->flight_class}}<br>
<strong>Flight Type:</strong> {{ $booking->flight_type }} <br>

</address>
</div>
{{-- <div class="invoice-to">
<small>to</small>
<address class="m-t-5 m-b-5">
<strong class="text-inverse">Company Name</strong><br>
Street Address<br>
City, Zip Code<br>
Phone: (123) 456-7890<br>
Fax: (123) 456-7890
</address>
</div> --}}
<div class="invoice-date">
<small>Invoice ID / {{ $booking->invoice_number }}  </small><br>
<small>Booking Confirmation / {{ $booking->booking_conf_num }}  </small>
<div class="date text-inverse m-t-5">{{ \Carbon\Carbon::parse($booking->created_at)->format('d M Y') }}</div>
<div class="invoice-detail">

<strong>Baggage:</strong> {{ $booking->baggage }} <br>
<strong>Agent:</strong> {{ $booking->user->name }} <br>
<strong>Departure Date:</strong> {{ $booking->dept_date }} <br>
<strong>Return Date:</strong> {{ $booking->return_date }} <br>
<strong>Via:</strong>@if ($booking->stop_over == "Indirect")
    {{ $booking->airline->via }}

    @else
    N/A
@endif <br>
@if($booking->payment_type == "Partial" || !empty($booking->due_date))
<strong>Due Date:</strong> {{ $booking->due_date ? \Carbon\Carbon::parse($booking->due_date)->format('d M Y') : 'N/A' }} <br>
@endif

</div>
</div>
</div>


<div class="invoice-content">

@if(!empty($booking->airline_segments))
    <div class="mt-4 mb-4">
        <p style="color: #000"><b>Airline Segments: </b></p>
        <div style="color: #000">{!! $booking->airline_segments !!}</div>
    </div>
@endif

<div class="table-responsive">
<table class="table table-invoice">
<thead>
<tr>
<th>Title</th>
{{-- <th class="text-center" width="10%">RATE</th>
<th class="text-center" width="10%">HOURS</th> --}}
<th >First Name</th>
<th>Middle Name</th>
<th>Sur Name</th>
<th>Age</th>
<th>Amount</th>
</tr>
</thead>
<tbody>


@foreach ($booking->passengers as $item)
@php
    $temp = App\Helpers\GlobalHelper::getAgeCategory($item->age);
@endphp

    <tr>

<td>{{ $item->title ?? 'N/A' }}</td>
    <td>{{ $item->f_name ?? 'N/A' }}</td>
    <td>{{ $item->m_name ?? 'N/A' }}</td>
    <td>{{ $item->sr_name ?? 'N/A' }}</td>
    <td>{{ $item->age ? $temp : 'N/A' }}</td>
    <td>£{{ $item->price ?? 'N/A' }}</td>
</tr>
@endforeach



</tbody>
</table>
</div>


<div class="invoice-price">
<div class="invoice-price-left">
<div class="invoice-price-row">
<div class="sub-price">
<small>Total</small>
<span class="text-inverse">£{{ (int) $booking->sale_price}}<span class="currancy">GBP</span></span>
</div>
<div class="sub-price">
<i class="fa fa-plus text-muted"></i>
</div>
    @if($booking->payment_type == "Partial")
<div class="sub-price">
<small>Received Amount</small>
<span class="text-inverse">£{{ (int) $booking->recived_amount}}<span class="currancy">GBP</span></span>
</div>
<div class="sub-price">
<small>Remaining Amount</small>
<span class="text-inverse">£{{ (int) $booking->remaining_amount}}<span class="currancy">GBP</span></span>
</div>
@else
<div class="sub-price">
<small>Fully Paid</small>
</div>
@endif
</div>
</div>
<div class="invoice-price-right">
        <small>Grand Total</small> <span class="f-w-600">£{{$booking->sale_price}}<span class="currancy">GBP</span></span>
</div>
</div>

</div>


<div class="invoice-note">
    <p style="color: #000"><b>Flight Itinerary: </b>&nbsp; {!! $booking->flight_details !!}</p>
</div>

<div class="invoice-note" style="color: #000">
    <h2 style="text-align: center; color:#000">Booking Terms & Conditions</h2>
<p>Please read these carefully as the person making this booking (either for him selves or for any other passenger) accepts all the below terms and conditions.
</p>

<h6>Deposits and Tickets Are Neither Refundable Nor Changeable</h6>
<p>(Terms & Conditions May Apply). Unless specified, all the deposits paid and tickets purchased/issued are non-refundable in case of cancellation or no-show (failure to arrive at departure airport on time), and non-changeable before or after departure (date change is not permitted). Once flights are reserved, bookings/tickets are non-transferable to any other person, meaning that name changes are not permitted. Issued tickets are also not re-routable.</p>

<h6>Advance Partial Payment</h6>
<p>If you are reserving the flight by making the advance partial payment (initial deposit), then please note that fare/taxes may increase at any time without prior notice. This means the price is not guaranteed unless the ticket is issued because the airline/consolidator has the right to increase the price due to any reason. In that case, we will not be liable, and the passenger has to pay the fare/tax difference. We always recommend you pay ASAP and get your ticket issued to avoid this situation. Furthermore, if you cancel your reservation for any reason, the paid deposit(s) will not be refunded.</p>

<h6>Cancellation Charges Before Ticket Issuance</h6>
<p>Regardless of any reason, £75 per person will be charged if you cancel your reservation before ticket issuance. After issuance, all payments are non-refundable.</p>

<h6>Checking All Flight Details & Passenger Name(s)</h6>
<p>It is your responsibility to check all the details are correct, i.e., passenger names (as they appear on the passport/travel documents), travel dates, transit time, origin & destination, stopover, baggage allowance, and other flight information. Once the ticket is issued, no changes can be made.</p>

<h6>Passport, Visa and Immigration Requirements</h6>
<p>You are responsible for checking all these items like passport, visa (including transit visa), and other immigration requirements. You must consult with the relevant embassy/consulate well before departure time for up-to-date information, as requirements may change from time to time. We cannot accept any liability if you are refused entry onto the flight or into any country due to failure on your part to carry the correct passport, visa, or other documents required by any airline, authority, or country.</p>

<h6>Reconfirming Return/Onward Flights</h6>
<p>It is your responsibility to reconfirm your flights at least 72 hours before your departure time, either with your travel agent or the relevant airline directly. The company will not be liable for any additional costs due to your failure to reconfirm your flights.</p>

<h6>Insurance and Baggage Loss</h6>
<p>We recommend that you purchase travel insurance. It is your responsibility to ensure you have valid travel insurance that covers your needs and also to ensure that you have complied with all the health and vaccination requirements for the countries you are traveling to. Advice can be obtained from your GP or travel clinic. We do not accept any claim for lost/stolen/damaged baggage—you must contact the relevant airline directly.</p>

<h6>Special Requests and Medical Problems</h6>
<p>If you have any special requests like meal preference, seat allocation, or wheelchair requests, please advise us at the time of ticket issuance. We will try our best to fulfill these by passing the request to the relevant airline, but we cannot guarantee it. Failure to meet any special request will not make us liable for any claim.</p>

<h6>Very Important</h6>
<p>We do not accept responsibility for any financial loss if the airline fails to operate. Passengers will be solely responsible for that, so it is highly recommended that separate travel insurance be arranged to protect yourself.</p>

<h6>Note</h6>
<p>We advise you to read our complete terms and conditions mentioned on our website.</p>

</div>



<div class="invoice-footer">
<p class="text-center m-b-5 f-w-600">
Powerd By The Your Flight Hub Limited
</p>
<p class="text-center">
<a href="mailto: info@yourflighthub.co.uk"><span class="m-r-10"><i class="fa fa-fw fa-lg fa-globe"></i>   info@yourflighthub.co.uk</span></a>
<a href="#"><span class="m-r-10"><i class="fa fa-fw fa-lg fa-globe"></i> Office No 17668 182-184, High Street North, London, England, E6 2JA
</span></a>
</p>
</div>

</div>
</div>
</div>
<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
