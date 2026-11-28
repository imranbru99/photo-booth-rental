@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Snaporch rents open-air booths, classic enclosures, 360 spin booths, custom overlays, prop crates, and attendant packages across Nashville and Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['open-air-booth','Open-Air Booth','https://images.unsplash.com/photo-1527529482830-6ea74c1d5b5e?auto=format&fit=crop&w=1600&q=80'],
                ['classic-enclosure','Classic Enclosure Booth','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1600&q=80'],
                ['360-spin-booth','360 Spin Booth','https://images.unsplash.com/photo-1516035069371-29a1b824cc32?auto=format&fit=crop&w=1600&q=80'],
                ['custom-overlay','Custom Overlay Design','https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1600&q=80'],
                ['prop-crate','Prop Crate Add-On','https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80'],
                ['booth-attendant','Booth Attendant','https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80'],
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
