@extends('layouts.app')

@section('title', 'Strikehollow Studio')
@section('meta_description', 'Strikehollow Studio is a Miami kickboxing studio for bag work, pad circuits, and cardio combat classes with membership ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Strikehollow<br>Studio</h1>
        <p>Kickboxing that hits hard and finishes clean — Miami bag circuits, pad rounds, and cardio combat with memberships tracked from first drop-in.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a class</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See class types</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Strikehollow offers group kickboxing, pad clinics, HIIT combat, beginner foundations, corporate team sweat, and 1:1 coaching across Brickell and Wynwood.</p>
        <div class="grid-3">
            @foreach([
                ['group-kickboxing','Group Kickboxing','Bag + pad rounds for all levels.','https://images.unsplash.com/photo-1517438327921-4e91b7ad9d41?auto=format&fit=crop&w=1600&q=80'],
                ['pad-clinic','Pad Clinic','Technical pad work with coaches.','https://images.unsplash.com/photo-1601422407692-ec4eeec1d9b3?auto=format&fit=crop&w=1600&q=80'],
                ['hiit-combat','HIIT Combat','Intervals that keep form honest.','https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Miami trains at Strikehollow</h2>
        <p class="lede">Coaches call real combinations — clear progressions, glove rentals, and class packs that stay documented.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Combinations with purpose</h3>
                <p>Every round has a technical focus, not random flailing.</p>
            </div>
            <div class="panel">
                <h3>Beginner-safe intensity</h3>
                <p>Foundations classes scale power without ego sparring.</p>
            </div>
            <div class="panel">
                <h3>ERP-run class packs</h3>
                <p>Drop-ins, packs, and invoices sync so every member has a next bookable slot.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Strikehollow ERP used to manage cases, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>214</strong> Active packs</div>
                    <div class="metric"><strong>$36k</strong> MRR</div>
                    <div class="metric"><strong>88</strong> Classes / mo</div>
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
        <p class="lede">Practical notes for customers and staff.</p>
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