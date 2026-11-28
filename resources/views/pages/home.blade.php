@extends('layouts.app')

@section('title', 'Tessera Tile Works')
@section('meta_description', 'San Diego tile for floors, showers, and backsplashes — layout lines, waterproofing notes, and ERP-tracked mortars from demo to grout cure.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Tessera<br>Tile Works</h1>
        <p>San Diego tile for floors, showers, and backsplashes — layout lines, waterproofing notes, and ERP-tracked mortars from demo to grout cure.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a tile estimate</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View tile services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tessera installs floor tile, wall tile, shower systems, backsplashes, outdoor patio tile, and large-format porcelain across San Diego County.</p>
        <div class="grid-3">
            @foreach([
                ['floor-tile','Floor Tile','Flatness-checked floors with movement joints.','https://images.unsplash.com/photo-1615876230745-1b0ee2a9d2ac?auto=format&fit=crop&w=1600&q=80'],
                ['shower-system','Shower System','Documented pans before tile.','https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1600&q=80'],
                ['large-format-porcelain','Large-Format Porcelain','Leveling systems for big panels.','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why San Diego remodels hire Tessera</h2>
        <p class="lede">Setters who plan movement joints and shower pans before the first thinset bag opens.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Layout before thinset</h3>
                <p>Dry layouts and photos so cuts land on purpose.</p>
            </div>
            <div class="panel">
                <h3>Wet-area discipline</h3>
                <p>Shower pans and membranes documented before tile.</p>
            </div>
            <div class="panel">
                <h3>ERP-run installs</h3>
                <p>Tile SKUs, mortar days, and cure windows on one job card.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Tessera ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>17</strong> Open rooms</div>
                    <div class="metric"><strong>$124k</strong> Pipeline</div>
                    <div class="metric"><strong>58</strong> Carton lots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
