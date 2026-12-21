@extends('layouts.public')
@section('title', 'Athlete Spotlight')
@section('content')
<div class="fb-page-head">
    <div class="container">
        <div class="fb-crumbs"><a href="{{ route('home') }}">Home</a> / Athlete Spotlight</div>
        <h1>Athlete Spotlight</h1>
        <p>Record-breakers, champions and rising talent from FBISE affiliated schools and colleges — and the training, teamwork and early mornings behind their results.</p>
    </div>
</div>
<section class="fb-section">
    <div class="container">
        <form method="GET" class="fb-filters">
            <div class="f-group">
                <span class="f-label">Show</span>
                <a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}" class="fb-chip @if(!request('category')) active @endif">Everyone</a>
                @foreach(\App\Models\Athlete::CATEGORIES as $k => $v)
                    <a href="{{ request()->fullUrlWithQuery(['category' => $k, 'page' => null]) }}" class="fb-chip @if(request('category') === $k) active @endif">{{ $v }}s</a>
                @endforeach
            </div>
            @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
            <div class="f-group">
                <label class="f-label" for="sg">Sport</label>
                <select id="sg" name="game" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach($games as $g)<option value="{{ $g->id }}" @selected(request('game') == $g->id)>{{ $g->name }}</option>@endforeach
                </select>
            </div>
            <div class="f-group">
                <label class="f-label" for="sr">Region</label>
                <select id="sr" name="region" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach($regions as $r)<option @selected(request('region') === $r)>{{ $r }}</option>@endforeach
                </select>
            </div>
            <noscript><button class="btn btn-sm btn-outline-primary">Apply</button></noscript>
        </form>

        @if($athletes->isEmpty())
            <p class="fb-empty">No profiles match these filters yet. Every season brings new names — check back after the next tournament.</p>
        @else
            <div class="fb-athletes">
                @foreach($athletes as $a)
                    @include('public.spotlight._item', ['athlete' => $a])
                @endforeach
            </div>
            <div class="mt-4">{{ $athletes->links() }}</div>
        @endif

        <p class="fb-quote-note mt-5 mb-0">Profiles are published only with written consent from the student and their parent or guardian, given through their institute. Institutes can nominate a student for the Spotlight by contacting the Sports Directorate.</p>
    </div>
</section>
@endsection
