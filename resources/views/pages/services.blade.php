@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tessera installs floor tile, wall tile, shower systems, backsplashes, outdoor patio tile, and large-format porcelain across San Diego County.</p>
        <div class="grid-3">
            @foreach([
                ['floor-tile','Floor Tile','https://images.unsplash.com/photo-1615876230745-1b0ee2a9d2ac?auto=format&fit=crop&w=1600&q=80'],
                ['wall-tile','Wall Tile','https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1600&q=80'],
                ['shower-system','Shower System','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80'],
                ['backsplash-tile','Backsplash','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['outdoor-patio-tile','Outdoor Patio Tile','https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1600&q=80'],
                ['large-format-porcelain','Large-Format Porcelain','https://images.unsplash.com/photo-1600210492493-0946911123ea?auto=format&fit=crop&w=1600&q=80'],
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
