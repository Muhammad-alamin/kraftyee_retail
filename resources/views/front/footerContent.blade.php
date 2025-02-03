@extends('front.layouts.master')
@section('content')

<main class="main">
    <div class="section-box">
      <div class="breadcrumbs-div">
        <div class="container">
          <ul class="breadcrumb">
            <li><a class="font-xs color-gray-1000" href="{{  route('home') }}">Home</a></li>
            @if (isset($content))
            <li><a class="font-xs color-gray-500" href="page-term.html">{{ $content->title }}</a></li>
            @endif
          </ul>
        </div>
      </div>
    </div>
    <section class="section-box shop-template mt-30">
      <div class="container">
        <div class="row">
          <div class="col-lg-10 mx-auto page-content">
            @if (isset($content))
            <h2 class="text-center mb-20">{{ $content->title }}</h2>
            @endif
            @if (isset($content->image))
            <img class="mb-30" src="{{ asset($content->image) }}" alt="Ecom">
            @endif
            {{-- @if (!empty($paragraphs))
                @foreach ($paragraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            @endif --}}
            @if (isset($content->content))
            <p>{!! $content->content !!}</p>
            @endif
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection
