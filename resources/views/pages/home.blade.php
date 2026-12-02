@extends('layouts.app')

@section('title', 'Threegoals')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Colombo</p>
        <h1>Threegoals</h1>
        <p>Threegoals allows a small set of outcomes for a date, each with a done flag and a miss note.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Goals</a>
        </div>
        <ul><li><strong>Goal</strong> — stored on each Daily Goals Tracker record.</li><li><strong>Date</strong> — stored on each Daily Goals Tracker record.</li><li><strong>Met</strong> — stored on each Daily Goals Tracker record.</li><li><strong>If missed</strong> — stored on each Daily Goals Tracker record.</li></ul>
    </div>
</section>
@endsection
