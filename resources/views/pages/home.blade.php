@extends('layouts.app')

@section('title', 'Clearvista Optometry')
@section('meta_description', 'Portland optometry with thorough eye exams, precise contact fittings, and optical orders tracked from frame pick to dispense.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clearvista<br>Optometry</h1>
        <p>Portland optometry with thorough eye exams, precise contact fittings, and optical orders tracked from frame pick to dispense.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an eye exam</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View optometry services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearvista covers comprehensive exams, contact fittings, pediatric screening visits, dry-eye consults, optical dispensing, and Rx renewals across Portland Metro.</p>
        <div class="grid-3">
            @foreach([
                ['comprehensive-eye-exam','Comprehensive Exam','Full exam with clear findings.','https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1600&q=80'],
                ['contact-lens-fitting','Contact Fitting','Trials with comfort follow-ups.','https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=1600&q=80'],
                ['optical-dispense','Optical Dispense','Frames and lens orders tracked.','https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland chooses Clearvista</h2>
        <p class="lede">We explain findings without rushing, fit contacts carefully, and keep Rx and optical orders on one clinic record.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Unhurried exams</h3>
                <p>Retina checks and refraction get the time they need — not a conveyor belt.</p>
            </div>
            <div class="panel">
                <h3>Contact fittings done right</h3>
                <p>Trials and follow-ups are scheduled so comfort is verified before you buy a year supply.</p>
            </div>
            <div class="panel">
                <h3>ERP-run optical</h3>
                <p>Frame inventory, lens orders, and invoices live in Filament for the whole team.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clearvista ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19</strong> Open exams</div>
                    <div class="metric"><strong>$112k</strong> Pipeline</div>
                    <div class="metric"><strong>86</strong> Frame SKUs</div>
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
