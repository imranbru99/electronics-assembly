@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pintrail runs SMT assembly, through-hole, AOI/X-ray support, rework & ECO, box-build integration, and NPI first-article builds across the South Bay.</p>
        <div class="grid-3">
            @foreach([
                ['smt-assembly','SMT Assembly','https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1600&q=80'],
                ['through-hole-assembly','Through-Hole Assembly','https://images.unsplash.com/photo-1581092918056-0c4c3fae4e1f?auto=format&fit=crop&w=1600&q=80'],
                ['aoi-inspection','AOI / Inspection','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['rework-eco','Rework / ECO','https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=1600&q=80'],
                ['box-build','Box-Build Integration','https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1600&q=80'],
                ['npi-first-article','NPI / First Article','https://images.unsplash.com/photo-1513828583688-c5266147eacb?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
