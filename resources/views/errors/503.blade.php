@extends('errors.layout')
@section('code', '503')
@section('icon', 'icon-gear-wide-connected')
@section('title', 'We will be back shortly')
@section('message', 'We are carrying out scheduled maintenance to improve the website. This usually takes only a few minutes. Thank you for your patience.')
@section('actions')
    <button type="button" onclick="location.reload()" class="btn btn-primary px-5 py-3"><i class="icon icon-arrow-clockwise" aria-hidden="true"></i> Try again</button>
    <a href="mailto:hello@vtapp.com.ng" class="btn btn-secondary px-5 py-3"><i class="icon icon-envelope" aria-hidden="true"></i> Email us</a>
@endsection
