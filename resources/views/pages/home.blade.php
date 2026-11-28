@extends('layouts.app')

@section('title', 'Snaporch Photo Booths')
@section('meta_description', 'Open-air, classic, and 360 booths with branded overlays and same-night galleries — props and print stock tracked so Nashville events never run dry mid-reception.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Snaporch<br>Photo Booths</h1>
        <p>Open-air, classic, and 360 booths with branded overlays and same-night galleries — props and print stock tracked so Nashville events never run dry mid-reception.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a booth night</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Compare booth styles</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Snaporch rents open-air booths, classic enclosures, 360 spin booths, custom overlays, prop crates, and attendant packages across Nashville and Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['open-air-booth','Open-Air Booth','Modern mirror and iPad setups.','https://images.unsplash.com/photo-1527529482830-6ea74c1d5b5e?auto=format&fit=crop&w=1600&q=80'],
                ['360-spin-booth','360 Spin Booth','Slow-mo shares with attendant.','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1600&q=80'],
                ['classic-enclosure','Classic Enclosure','Curtains, strips, and guest books.','https://images.unsplash.com/photo-1516035069371-29a1b824cc32?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Music City chooses Snaporch</h2>
        <p class="lede">Booth teams who treat props, prints, and power like inventory — not afterthoughts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Style-matched kits</h3>
                <p>Open-air, enclosure, and 360 packages book with the right backdrop and lighting.</p>
            </div>
            <div class="panel">
                <h3>Print stock clarity</h3>
                <p>Paper and ribbon counts live on the job before doors open.</p>
            </div>
            <div class="panel">
                <h3>ERP-run bookings</h3>
                <p>Deposits, travel fees, and galleries sit next to the event timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Snaporch ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Weekend holds</div>
                    <div class="metric"><strong>$94k</strong> Pipeline</div>
                    <div class="metric"><strong>31</strong> Prop crates</div>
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
