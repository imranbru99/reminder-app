@extends('layouts.app')

@section('title', 'Pingme')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Montreal</p>
        <h1>Pingme</h1>
        <p>Pingme is a reminder with a when, a short text, and a done flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Pings</a>
        </div>
        <ul><li><strong>When</strong> — stored on each Reminder App record.</li><li><strong>Text</strong> — stored on each Reminder App record.</li><li><strong>Done</strong> — stored on each Reminder App record.</li><li><strong>Repeat</strong> — stored on each Reminder App record.</li></ul>
    </div>
</section>
@endsection
