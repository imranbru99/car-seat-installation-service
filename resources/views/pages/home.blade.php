@extends('layouts.app')

@section('title', 'Bucklewise Install Co')
@section('meta_description', 'Mobile car seat installs and safety checks across Seattle — LATCH reviews, travel seat fits, and ERP-tracked appointments from driveway to Eastside garage.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Bucklewise<br>Install Co</h1>
        <p>Mobile car seat installs and safety checks across Seattle — LATCH reviews, travel seat fits, and ERP-tracked appointments from driveway to Eastside garage.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a seat install</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View install services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bucklewise provides new-seat installs, reinstall checks, travel seat reviews, multi-vehicle moves, education sessions, and loaner base staging across Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['new-seat-install','New Seat Install','Mode, path, and angle documented.','https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1600&q=80'],
                ['travel-seat-review','Travel Seat Review','Airline and rental-car fit checks.','https://images.unsplash.com/photo-1485291571150-772bcfc10da5?auto=format&fit=crop&w=1600&q=80'],
                ['reinstall-check','Reinstall Check','Post-move seat verification.','https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why families book Bucklewise</h2>
        <p class="lede">Technicians who treat angle, path, and expiration dates as one checklist — not a rushed parking-lot guess.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Vehicle-first fit</h3>
                <p>We match seat mode and vehicle anchors before tightening.</p>
            </div>
            <div class="panel">
                <h3>Travel seat reviews</h3>
                <p>Airline and rental-car fits get the same documentation as daily drivers.</p>
            </div>
            <div class="panel">
                <h3>ERP-run schedule</h3>
                <p>Appointments, loaner bases, and invoices stay on one job record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Bucklewise ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>36</strong> Open installs</div>
                    <div class="metric"><strong>$41k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Loaner bases</div>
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
