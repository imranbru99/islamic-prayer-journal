@extends('layouts.app')

@section('title', 'Munajatbook')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Munajatbook</h1>
        <p>Munajatbook is a private dua page: the date, the need you named, and whether you raised your hands after the salah.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Journal</a></div>
        <ul><li><strong>Need</strong> — recorded on each journal row.</li><li><strong>Date</strong> — recorded on each journal row.</li><li><strong>After salah</strong> — recorded on each journal row.</li><li><strong>Hands raised</strong> — recorded on each journal row.</li><li><strong>Salah</strong> — recorded on each journal row.</li><li><strong>Private</strong> — recorded on each journal row.</li><li><strong>Words</strong> — recorded on each journal row.</li></ul>
    </div>
</section>
@endsection
