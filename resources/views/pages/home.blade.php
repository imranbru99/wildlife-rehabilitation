@extends('layouts.app')

@section('title', 'Softwing Wildlife Care')
@section('meta_description', 'Intake guidance, cage rest, and release prep for Willamette Valley wildlife — case notes, diets, and volunteer shifts tracked so every patient has a plan.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Softwing<br>Wildlife Care</h1>
        <p>Intake guidance, cage rest, and release prep for Willamette Valley wildlife — case notes, diets, and volunteer shifts tracked so every patient has a plan.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Report an animal find</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View rehab services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Softwing provides public intake guidance, avian rehab, mammal rehab, orphan rearing protocols, release conditioning, and community education across the Willamette Valley.</p>
        <div class="grid-3">
            @foreach([
                ['intake-triage','Intake Triage','Hotline guidance before you intervene.','https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1600&q=80'],
                ['avian-rehab','Avian Rehabilitation','Cage rest through flight conditioning.','https://images.unsplash.com/photo-1484406566174-9da000fda645?auto=format&fit=crop&w=1600&q=80'],
                ['release-conditioning','Release Conditioning','Fitness and soft-release planning.','https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why callers trust Softwing</h2>
        <p class="lede">Permitted rehab with clear public guidance — when to intervene, when to leave nestlings, and how donations keep cages stocked.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Hotline triage first</h3>
                <p>We ask the right questions before anyone puts a wild animal in a box.</p>
            </div>
            <div class="panel">
                <h3>Species-aware care</h3>
                <p>Diets, enclosure types, and release criteria follow permit standards.</p>
            </div>
            <div class="panel">
                <h3>ERP-run caseload</h3>
                <p>Patients, supplies, and volunteer shifts stay visible for clinic leads.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Softwing ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>53</strong> Patients in care</div>
                    <div class="metric"><strong>$41k</strong> Pipeline</div>
                    <div class="metric"><strong>27</strong> Volunteers</div>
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
