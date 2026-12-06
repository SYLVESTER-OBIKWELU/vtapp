@extends('errors.layout')
@section('code', '419')
@section('icon', 'icon-clock-history')
@section('title', 'Page expired')
@section('message', 'Your session expired for security reasons. Refresh the page and submit the form again.')
@section('actions')
    <button type="button" onclick="location.reload()" class="btn btn-primary px-5 py-3"><i class="icon icon-arrow-clockwise" aria-hidden="true"></i> Refresh page</button>
    <button type="button" onclick="history.length > 1 ? history.back() : (location.href = '{{ url('/') }}')" class="btn btn-secondary px-5 py-3"><i class="icon icon-arrow-left" aria-hidden="true"></i> Go back</button>
@endsection
