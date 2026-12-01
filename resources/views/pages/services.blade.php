@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Crescentfaith offers Admissions & Masjid Tour, Islamic School Enrollment, Quran & Arabic Block, Family Ummah Conference, After-School Halaqa, and Summer Ramadan Bridge across Dearborn, Detroit, Hamtramck, Canton & Metro Detroit.</p>
        <div class="grid-3">
            @foreach([
                ['admissions-masjid-tour','Admissions & Masjid Tour','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['islamic-school-enrollment','Islamic School Enrollment','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['quran-arabic-block','Quran & Arabic Block','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['family-ummah-conference','Family Ummah Conference','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['after-school-halaqa','After-School Halaqa','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['summer-ramadan-bridge','Summer Ramadan Bridge','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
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
