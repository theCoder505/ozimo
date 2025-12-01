@extends('userpanel.layout.app')

@section('title')
    Terms & Conditions | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <style>
        .pre_wrap {
            white-space: pre-wrap;
            text-decoration: none;
            text-transform: capitalize;
            font-family: Inter, Helvetica, sans-serif;
            font-size: 1.25rem;
            margin-top: 1.5rem
        }
    </style>
@endsection


@section('content')
    <div class="main-container">
        <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
        <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">
        <img src="/assets/media/shape/sign-3.svg" class="sign-bg-3" alt="">
        <div class="container py-10">
            <h1 class="font-weight-bold">Our Terms & Policies</h1>

            <pre class="pre_wrap">{!! $data !!}</pre>

        </div>

    </div>

    {{-- @include('userpanel.pages.wallet_modal') --}}
@endsection


@section('customjs')
@endsection
