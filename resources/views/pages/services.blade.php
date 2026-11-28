@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Strikehollow offers group kickboxing, pad clinics, HIIT combat, beginner foundations, corporate team sweat, and 1:1 coaching across Brickell and Wynwood.</p>
        <div class="grid-3">
            @foreach([
                ['group-kickboxing','Group Kickboxing','https://images.unsplash.com/photo-1517438327921-4e91b7ad9d41?auto=format&fit=crop&w=1600&q=80'],
                ['pad-clinic','Pad Clinic','https://images.unsplash.com/photo-1601422407692-ec4eeec1d9b3?auto=format&fit=crop&w=1600&q=80'],
                ['hiit-combat','HIIT Combat','https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80'],
                ['beginner-foundations','Beginner Foundations','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-team-sweat','Corporate Team Sweat','https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1600&q=80'],
                ['private-coaching','Private Coaching','https://images.unsplash.com/photo-1599058917765-a780704555c0?auto=format&fit=crop&w=1600&q=80'],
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