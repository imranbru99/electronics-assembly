@extends('layouts.app')

@section('title', 'Pintrail Assembly')
@section('meta_description', 'San Jose electronics assembly for SMT, through-hole, and box-build — stencil, feeder, and AOI notes live on one job from NPI to packed board.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pintrail<br>Assembly</h1>
        <p>San Jose electronics assembly for SMT, through-hole, and box-build — stencil, feeder, and AOI notes live on one job from NPI to packed board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an NPI consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View assembly services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pintrail runs SMT assembly, through-hole, AOI/X-ray support, rework & ECO, box-build integration, and NPI first-article builds across the South Bay.</p>
        <div class="grid-3">
            @foreach([
                ['smt-assembly','SMT Assembly','Feeders and AOI notes on every lot.','https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1600&q=80'],
                ['npi-first-article','NPI / First Article','Process lock before volume.','https://images.unsplash.com/photo-1581092918056-0c4c3fae4e1f?auto=format&fit=crop&w=1600&q=80'],
                ['box-build','Box-Build','Enclosure and cable with board lots.','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why South Bay hardware trusts Pintrail</h2>
        <p class="lede">Assemblers who treat BOM risk, feeder setup, and AOI escapes as documented process — not tribal knowledge.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>NPI before volume</h3>
                <p>First-article notes land before the feeder farm commits.</p>
            </div>
            <div class="panel">
                <h3>AOI on the lot</h3>
                <p>Inspection findings attach to the ERP job for buyers.</p>
            </div>
            <div class="panel">
                <h3>Box-build ready</h3>
                <p>Cable and enclosure steps share the same ship window.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pintrail ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Open builds</div>
                    <div class="metric"><strong>$520k</strong> EMS pipeline</div>
                    <div class="metric"><strong>110</strong> Component SKUs</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
