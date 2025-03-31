@extends('layouts.app')

@section('content')


<section class="features-area py-5 pt-0">

    <div class="w-100">
        <product-single :product="{{ json_encode($product[0]) }}" :is-logged-in={{ json_encode(Auth::check()) }} ></product-single>
    </div>
</section>

@endsection