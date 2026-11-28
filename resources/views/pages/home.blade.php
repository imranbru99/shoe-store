@extends('layouts.app')

@section('title', 'Solecraft Footwear')
@section('meta_description', 'Brannock-measured fits, weather-ready soles, and honest resoling for Chicago sidewalks — a shoe store that tracks sizes, holds, and invoices cleanly.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Solecraft<br>Footwear</h1>
        <p>Brannock-measured fits, weather-ready soles, and honest resoling for Chicago sidewalks — a shoe store that tracks sizes, holds, and invoices cleanly.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a fit appointment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See footwear services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Solecraft fits everyday, work, and occasion shoes, offers resoling and stretch service, and keeps special-order holds across metro Chicago.</p>
        <div class="grid-3">
            @foreach([
                ['fit-appointment','Fit Appointment','Brannock-measured try-ons.','https://images.unsplash.com/photo-1515347619252-60a4bf4fff4f?auto=format&fit=crop&w=1600&q=80'],
                ['resoling-service','Resoling','Fresh soles for leather favorites.','https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=1600&q=80'],
                ['winter-boot-fit','Winter Boot Fit','Lake-effect ready pairs.','https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago walks Solecraft</h2>
        <p class="lede">Shoe people who treat length, width, and winter soles as non-negotiable — not a quick box grab.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Measured every time</h3>
                <p>Brannock checks and width notes before the first try-on.</p>
            </div>
            <div class="panel">
                <h3>Weather-ready pairs</h3>
                <p>City soles and waterproof options for lake-effect winters.</p>
            </div>
            <div class="panel">
                <h3>ERP-run stock</h3>
                <p>Sizes, holds, resoling tickets, and invoices live together.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Solecraft ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>420</strong> Pairs stocked</div>
                    <div class="metric"><strong>$31k</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> Resole jobs</div>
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
