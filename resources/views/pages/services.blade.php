@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pharmforge offers Pharmacology Skills Diagnostic, Pharmacokinetics Coaching, Drug Literature Block, Davis Dr Study Lab, Pharmacology Scholar Cohort, and Principal Investigator Progress Review across Durham, Raleigh, Chapel Hill, Cary & Research Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['pharmacology-skills-diagnostic','Pharmacology Skills Diagnostic','https://images.unsplash.com/photo-1584308666132-43c5d9c8c6a1?auto=format&fit=crop&w=1600&q=80'],
                ['pharmacokinetics-coaching','Pharmacokinetics Coaching','https://images.unsplash.com/photo-1582719471384-caf2575b8238?auto=format&fit=crop&w=1600&q=80'],
                ['drug-literature-block','Drug Literature Block','https://images.unsplash.com/photo-1576092760806-b548094aafd5?auto=format&fit=crop&w=1600&q=80'],
                ['davis-dr-study-lab','Davis Dr Study Lab','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['pharmacology-scholar-cohort','Pharmacology Scholar Cohort','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['principal-investigator-progress-review','Principal Investigator Progress Review','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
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
