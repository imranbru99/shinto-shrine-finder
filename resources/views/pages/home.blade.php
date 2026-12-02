@extends('layouts.app')

@section('title', 'Jinjashrine')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Shinto</p>
        <h1>Jinjashrine</h1>
        <p>Jinjashrine lists a shrine, the kami enshrined, the city, and whether you have confirmed the visit hours before Hatsumode.</p>
        <p>Hatsumode, the first shrine visit of the year, comes in the opening days of January 2027. December is the year-end approach to that visit.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Shrines</a></div>
        <ul><li><strong>Shrine</strong> — recorded on each shrines row.</li><li><strong>Kami</strong> — recorded on each shrines row.</li><li><strong>City</strong> — recorded on each shrines row.</li><li><strong>Hours</strong> — recorded on each shrines row.</li><li><strong>Checked</strong> — recorded on each shrines row.</li><li><strong>Visited</strong> — recorded on each shrines row.</li><li><strong>Note</strong> — recorded on each shrines row.</li></ul>
    </div>
</section>
@endsection
