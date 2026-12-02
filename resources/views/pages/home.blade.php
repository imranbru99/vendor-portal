@extends('layouts.app')

@section('title', 'Vendorroom')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Montreal</p>
        <h1>Vendorroom</h1>
        <p>Vendorroom lists what a vendor can see: the order, the vendor, and a visible flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Vendor portal</a>
        </div>
        <ul><li><strong>Vendor</strong> — stored on each Vendor Portal record.</li><li><strong>Order</strong> — stored on each Vendor Portal record.</li><li><strong>Visible</strong> — stored on each Vendor Portal record.</li><li><strong>Updated</strong> — stored on each Vendor Portal record.</li></ul>
    </div>
</section>
@endsection
