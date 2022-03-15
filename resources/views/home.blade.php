@extends('layouts.app')

@push('css')
<style>
#wellcome-text{
    padding-top: 150px;
    font-weight: 500;
    font-size: 60px;
    color: #6A68AF;
}
</style>
@endpush

@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <h1 id="wellcome-text" class="text-center">Wellcome To</h1>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 text-center">
            <img src="{{asset('static/img/sams_pay_logo.png')}}">
        </div>
    </div>
</div>
@endsection
