@extends('layouts.app')
@section('content')
    <!-- BEGIN: Content -->
    <div class="content content--top-nav">
        <div class="intro-y flex items-center mt-8">
            <h2 class="text-lg font-medium mr-auto">
                Edit Airline
            </h2>
        </div>
        <!-- BEGIN: Input -->
        <div class="intro-y box mt-4">

            <div id="input" class="p-5">
                <div class="preview">
                    <form action="{{route('airline.update',$airline->id)}}" method="POST">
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
                        <div class="mt-3">
                            <label for="regular-form-3" class="form-label">Airline Code</label>
                            <input id="regular-form-3" name="code" type="text" value="{{$airline->code}}" class="form-control" placeholder="Airline Code">
                            <div class="form-help">Airline Code  Must be Unique</div>
                        </div>
                            </div>
                            <div class="col-span-12 lg:col-span-6">
                                <div class="mt-3">
                            <label for="regular-form-3" class="form-label">Name</label>
                            <input id="regular-form-3" name="name" value="{{$airline->name}}" type="text" class="form-control" placeholder="Airline Name">
                        </div>
                            </div>
                         </div>
                                                  <div class="grid grid-cols-12 gap-6 mt-3">
                            <div class="col-span-12 lg:col-span-6">
                             <div class="mt-3">
                            <label for="regular-form-3" class="form-label">VIA</label>
                            <input id="regular-form-3" name="via" type="text" class="form-control" value="{{ $airline->via }}" placeholder="VIA">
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
