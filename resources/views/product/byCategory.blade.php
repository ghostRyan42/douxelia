@extends('layouts.app')

@section('content')


<section class="features-area py-5 pt-0">

    <div class="w-100">
        <product-catalogue @product-single="productDetail" :categories="{{ json_encode($categories) }}" :is-logged-in={{ json_encode(Auth::check()) }} ></product-catalogue>
    </div>
</section>

@endsection