@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ethichackwell offers Pen-Test Readiness Diagnostic, Cryptography Math Coaching, Security Policy Literacy Block, City Parkway Command Lab, Ethical Hacker Cohort, and CISO Mentor Progress Review across Las Vegas, Downtown, Summerlin, Henderson & Greater Las Vegas.</p>
        <div class="grid-3">
            @foreach([
                ['pen-test-readiness-diagnostic','Pen-Test Readiness Diagnostic','https://images.unsplash.com/photo-1555949963-aa79daea5317?auto=format&fit=crop&w=1600&q=80'],
                ['cryptography-math-coaching','Cryptography Math Coaching','https://images.unsplash.com/photo-1563986768605-322da13575f3?auto=format&fit=crop&w=1600&q=80'],
                ['security-policy-literacy-block','Security Policy Literacy Block','https://images.unsplash.com/photo-1550751828-75bd0c8d74e7?auto=format&fit=crop&w=1600&q=80'],
                ['city-parkway-command-lab','City Parkway Command Lab','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['ethical-hacker-cohort','Ethical Hacker Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['ciso-mentor-progress-review','CISO Mentor Progress Review','https://images.unsplash.com/photo-1526374965328-7f61d4dc18e9?auto=format&fit=crop&w=1600&q=80'],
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
