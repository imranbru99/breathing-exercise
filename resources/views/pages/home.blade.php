@extends('layouts.app')

@section('title', 'Breathcount')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Breathcount</h1>
        <p>Breathcount logs a round: the pattern, the minutes, and how tight the chest felt after.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Breath</a>
        </div>
        <ul><li><strong>Pattern</strong> — stored on each Breathing Exercise record.</li><li><strong>Minutes</strong> — stored on each Breathing Exercise record.</li><li><strong>After</strong> — stored on each Breathing Exercise record.</li><li><strong>Note</strong> — stored on each Breathing Exercise record.</li></ul>
    </div>
</section>
@endsection
