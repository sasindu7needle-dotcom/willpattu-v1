@extends('layout')
@section('title', $page['title'])
@section('description', $page['intro'])
@section('content')
@php
    $pageHeroImages = [
        'stay' => 'images/page-stay-standard-tent.webp',
        'safaris' => 'images/page-safaris-morning.webp',
        'dining' => 'images/page-dining-sri-lankan-table.webp',
        'experiences' => 'images/page-experiences-kitesurfing.webp',
        'wildlife' => 'images/page-wildlife-leopard.webp',
        'offers' => 'images/page-offers-couples.webp',
    ];
    $pageContentImages = [
        'stay' => ['images/page-stay-standard-tent.webp', 'images/page-stay-family-tent.webp'],
        'safaris' => ['images/page-safaris-morning.webp', 'images/page-safaris-evening.webp', 'images/page-safaris-full-day.webp', 'images/page-safaris-private.webp'],
        'dining' => ['images/page-dining-sri-lankan-table.webp', 'images/page-dining-breakfast.webp', 'images/page-dining-evening.webp'],
        'wildlife' => ['images/page-wildlife-leopard.webp', 'images/page-wildlife-sloth-bear.webp', 'images/page-wildlife-elephants-deer.webp', 'images/page-wildlife-birdlife.webp', 'images/page-wildlife-crocodile.webp', 'images/page-wildlife-villus.webp'],
        'offers' => ['images/page-offers-safari.webp', 'images/page-offers-couples.webp', 'images/page-offers-family.webp', 'images/page-offers-long-stay.webp'],
    ];
    $experienceImages = [
        'Yoga' => 'images/page-experiences-yoga.webp',
        'Wilpattu National Park' => 'images/page-experiences-wilpattu.webp',
        'Snorkelling & Scuba Diving' => 'images/page-experiences-snorkelling-diving.webp',
        'Pelagic Birds' => 'images/page-experiences-pelagic-birds.webp',
        'Nature Walk to See the Loris' => 'images/page-experiences-loris-walk.webp',
        'Massage Therapy Treatment' => 'images/page-experiences-massage.webp',
        'Lagoon & Mangrove Boat Safari' => 'images/page-experiences-mangrove-safari.webp',
        'Kitesurfing' => 'images/page-experiences-kitesurfing.webp',
        'Kayaking & Stand-Up Paddleboarding' => 'images/page-experiences-kayaking-sup.webp',
        'Kalpitiya Dutch Fort' => 'images/page-experiences-dutch-fort.webp',
        'Jet Skiing' => 'images/page-experiences-jet-skiing.webp',
        'Dolphin & Whale Watching' => 'images/page-experiences-dolphin-whale-watching.webp',
        'Cycling' => 'images/page-experiences-cycling.webp',
    ];
    $defaultHeroImage = 'images/Makara_resorts_alankuda_beach_excursion_wilpattu_'.$page['image'].'.jpg';
@endphp
<section class="page-hero"><img src="{{ asset($pageHeroImages[$slug] ?? $defaultHeroImage) }}" alt="{{ $page['kicker'] }} in Wilpattu" fetchpriority="high"><div class="hero-shade"></div><div class="container"><a class="breadcrumb" href="{{ route('home') }}">Home / {{ $page['kicker'] }}</a><span class="eyebrow">{{ $page['kicker'] }}</span><h1>{{ $page['title'] }}</h1><p>{{ $page['intro'] }}</p></div></section>
<div class="container page-content">
@if($slug === 'contact')
@php($contactContent = $page['settings'] ?? config('content.pages.contact.settings'))
<link rel="stylesheet" href="{{ asset('css/booking.css') }}">
@if(session('success'))<div class="notice success" role="status">{{ session('success') }}@if(session('whatsapp_url'))<p>WhatsApp should open with your message ready. Press send there to reach our team.</p><a class="button green" href="{{ session('whatsapp_url') }}" data-whatsapp-redirect>Open WhatsApp</a>@endif</div>@endif
@if($errors->any())<div class="notice error" role="alert"><strong>Please check your enquiry.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<section class="contact-booking" id="book"><span class="eyebrow">BOOK YOUR STAY</span><h2>Check dates and book online.</h2><p>Choose your dates to see available tents and prices at Dolphin Beach Resort. You pay at the property.</p>@include('booking.search-form')</section>
<div class="contact-grid"><aside><span class="eyebrow">{{ $contactContent['eyebrow'] }}</span><h2>{!! nl2br(e($contactContent['heading'])) !!}</h2><p>{{ $contactContent['supporting_text'] }}</p><span class="eyebrow">{{ $contactContent['reservations_label'] }}</span>@if(config('park.phone'))<p><a href="tel:{{ config('park.phone') }}">{{ config('park.phone') }}</a></p>@endif @if(config('park.email'))<p><a href="mailto:{{ config('park.email') }}">{{ config('park.email') }}</a></p>@endif<p class="muted">{{ $contactContent['availability_note'] }}</p></aside><form method="POST" action="{{ route('enquire') }}">@csrf
<div class="form-grid"><label>Your name *<input name="name" autocomplete="name" maxlength="120" required value="{{ old('name') }}"></label><label>Email address *<input type="email" name="email" autocomplete="email" maxlength="254" required value="{{ old('email') }}"></label><label>Phone number<input name="phone" type="tel" autocomplete="tel" maxlength="30" value="{{ old('phone') }}"></label></div><label>Your message *<textarea name="message" rows="5" minlength="10" maxlength="5000" required placeholder="Tell us about your plans, traveller ages and any special requests…">{{ old('message', request('message')) }}</textarea></label><div class="honeypot" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div><label class="checkbox"><input type="checkbox" name="consent" value="1" required @checked(old('consent'))> I agree to be contacted about this enquiry and to the storage of the details I provide.</label><button class="button gold" type="submit">{{ config('park.whatsapp') ? 'Send enquiry on WhatsApp' : 'Send your enquiry' }}</button><p class="muted">{{ $contactContent['submission_note'] }}</p></form></div>
@elseif($slug === 'gallery')
@php($galleryFilters = collect($page['items'])->pluck('meta')->filter()->unique()->values())
<div class="gallery-filters" role="group" aria-label="Filter photographs"><button data-filter="All" aria-pressed="true">All</button>@foreach($galleryFilters as $filter)<button data-filter="{{ $filter }}" aria-pressed="false">{{ $filter }}</button>@endforeach</div><div class="gallery-grid">@foreach($page['items'] as $item)<button class="gallery-item" data-category="{{ $item['meta'] }}" data-caption="{{ $item['title'] }}"><img src="{{ asset('images/Makara_resorts_alankuda_beach_excursion_wilpattu_'.$item['image'].'.jpg') }}" alt="{{ $item['text'] }}" loading="lazy"><span>{{ $item['title'] }}</span></button>@endforeach</div>@if(empty($page['items']))<p class="muted">Gallery photographs will be added soon.</p>@endif
@elseif($slug === 'faq')
<div class="faq-list">@foreach($page['items'] as $item)<details><summary>{{ $item['title'] }} <span>+</span></summary><p>{{ $item['text'] }}</p></details>@endforeach</div>
@elseif($slug === 'journal')
<div class="three-grid">@foreach(config('content.articles') as $key=>$article)<a class="editorial-card" href="{{ route('article',$key) }}"><img src="{{ asset('images/Makara_resorts_alankuda_beach_excursion_wilpattu_'.$article['image'].'.jpg') }}" alt="Wilpattu natural landscape"><span class="eyebrow">FIELD NOTES</span><h3>{{ $article['title'] }}</h3><span class="text-link">Read the story</span></a>@endforeach</div>
@elseif($slug === 'experiences')
@php($experienceGroups = collect($page['items'])->groupBy(fn (array $item): string => $item['category'] ?? 'dolphin-beach'))
<div class="gallery-filters" role="group" aria-label="Filter experiences by location"><button data-filter="All" aria-pressed="true">All</button>@foreach(config('park.experience_categories') as $category => $label)@if($experienceGroups->has($category))<button data-filter="{{ $category }}" aria-pressed="false">{{ $label }}</button>@endif @endforeach</div>
@foreach(config('park.experience_categories') as $category => $label)
@if($experienceGroups->has($category))
<section class="experience-group" data-category="{{ $category }}" aria-labelledby="experiences-{{ $category }}"><div class="experience-group-heading"><span class="eyebrow">{{ $category === 'wilpattu' ? 'IN AND AROUND THE PARK' : 'AT THE RESORT AND KALPITIYA' }}</span><h2 id="experiences-{{ $category }}">{{ $label }}</h2></div>
<div class="content-grid">@foreach($experienceGroups[$category] as $item)<article class="content-card"><img src="{{ asset($experienceImages[$item['title']] ?? 'images/Makara_resorts_alankuda_beach_excursion_wilpattu_'.$item['image'].'.jpg') }}" alt="{{ $item['title'] }}" loading="lazy"><div class="content-card-copy"><span class="eyebrow">{{ $item['meta'] }}</span><h3>{{ $item['title'] }}</h3><p>{{ $item['text'] }}</p><a class="text-link" href="{{ route('page', ['slug' => 'contact', 'interest' => $item['title']]) }}">Check availability</a></div></article>@endforeach</div></section>
@endif
@endforeach
@else
<div class="content-grid">@foreach($page['items'] as $item)@php($defaultContentImage = 'images/Makara_resorts_alankuda_beach_excursion_wilpattu_'.$item['image'].'.jpg')<article class="content-card">@if(in_array($slug,['stay','safaris','wildlife','dining','offers','guest-stories']))<img src="{{ asset($pageContentImages[$slug][$loop->index] ?? $defaultContentImage) }}" alt="{{ $item['title'] }}" loading="lazy">@endif<div class="content-card-copy"><span class="eyebrow">{{ $item['meta'] }}</span><h2>{{ $item['title'] }}</h2><p>{{ $item['text'] }}</p>@if(in_array($slug,['stay','safaris','dining','offers']))<a class="text-link" href="{{ ($slug === 'stay' ? route('booking.create') : route('page',['slug'=>'contact','interest'=>$item['title']])) }}">{{ $slug==='offers' ? 'Enquire about this escape' : 'Check availability' }}</a>@endif</div></article>@endforeach</div>
@if(in_array($slug,['stay','dining']))<p class="muted">Confirm current room details, facilities and dining arrangements with reservations.</p>@endif
@if($slug === 'getting-here')<iframe class="map" title="Map of Wilpattu National Park" src="https://maps.google.com/maps?q=Wilpattu%20National%20Park%20Sri%20Lanka&t=&z=10&ie=UTF8&iwloc=&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe><a class="button gold" href="{{ route('page',['slug'=>'contact','category'=>'Private Transfer']) }}">Request a private transfer</a>@endif
@if(in_array($slug,['wildlife','about','plan-your-stay','getting-here']))<p class="source-note">Destination background adapted from the <a href="{{ config('park.source') }}" target="_blank" rel="noopener">Dolphin Beach Resort Wilpattu Adventure</a>. Confirm current park conditions before travel.</p>@endif
@endif
</div>
@endsection
