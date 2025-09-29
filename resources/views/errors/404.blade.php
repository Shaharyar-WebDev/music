@extends('errors::minimal')

@php
    $error = empty($exception->getMessage()) ? 'Not Found' : $exception->getMessage();
@endphp

@section('title', __('Not Found'))
@section('code', '404')
@section('message', __($error))
