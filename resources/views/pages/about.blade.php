@extends('layouts.app')
@section('title', 'About Pintrail')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Boards with a paper trail</h2>
            <p class="lede">Pintrail Assembly is a San Jose SME built by process engineers tired of mystery ECOs and unsigned first articles. Every kit starts with BOM scrub and stencil plan.</p>
            <p class="lede">Line techs place and inspect. Ops tracks inventory, appointments, and invoices in Filament so hardware teams see dates without chasing Slack threads.</p>
        </div>
        <div>
            <img src="https://images.unsplash.com/photo-1581092918056-0c4c3fae4e1f?auto=format&fit=crop&w=1400&q=80" alt="Pintrail Assembly" style="width:100%;height:360px;object-fit:cover;border-radius:1rem;">
        </div>
    </div>
</section>
@endsection
