@extends('layouts.app')
@section('content')

        <!-- BEGIN: Content -->
        <div class="content content--top-nav">
            <div class="intro-y flex items-center mt-8">
                <h2 class="text-lg font-medium mr-auto">
                    Airline
                </h2>


            </div>
                                <!-- BEGIN: Striped Rows -->
                                <div class="intro-y box mt-5">
                                    <div class="p-5" id="striped-rows-table">
                                        <div class="preview">
                                            <div class="overflow-x-auto">
                                                <table id="example" class="table table-report">
                                                    <thead>
                                                        <tr>
                                                            <th class="whitespace-nowrap">Sr.</th>
                                                             <th class="whitespace-nowrap">Name</th>
                                                             <th class="whitespace-nowrap">Phone Number</th>
                                                             <th class="whitespace-nowrap">From</th>
                                                            <th class="whitespace-nowrap">To</th>
                                                            <th class="whitespace-nowrap">Date From</th>
                                                            <th class="whitespace-nowrap">Date To</th>
                                                            <th class="whitespace-nowrap">Email</th>
                                                            <th class="whitespace-nowrap">Button</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        @foreach ($inquiry as $item)
                                                        <tr>
                                                            <td>{{$srno++}}</td>
                                                            <td>{{$item->name}}</td>
                                                            <td>{{$item->phone}}</td>
                                                            <td>{{$item->departure}}</td>
                                                            <td>{{$item->destination}}</td>
                                                            <td>{{$item->checkindate}}</td>
                                                            <td>{{$item->checkoutdate}}</td>
                                                            <td>{{ $item->email }}</td>
                                                            <td><a class="btn btn-primary" style="color: #fff">Pick</a></td>
                                                            <!--<td>{{$item->checkindate}}</td>-->
                                                            <!--<td>{{$item->checkoutdate}}</td>-->
                                                            
                                                        </tr>
                                                        @endforeach

                                                        
                                                        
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
