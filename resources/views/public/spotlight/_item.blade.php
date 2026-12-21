<a href="{{ route('spotlight.show', $athlete) }}" class="fb-athlete">
    <span class="fb-portrait">@if($athlete->photoUrl())<img src="{{ $athlete->photoUrl() }}" alt="" loading="lazy">@else<span class="initials sm">{{ $athlete->initials() }}</span>@endif</span>
    <span>
        <span class="fb-tag {{ $athlete->category === 'talent' ? 'green' : 'gold' }}">{{ $athlete->categoryLabel() }}</span>
        <span class="a-name d-block mt-1">{{ $athlete->name }}</span>
        <span class="a-line d-block">{{ $athlete->headline }}</span>
        <span class="fb-meta">@if($athlete->game)<span>{{ $athlete->game->name }}</span>@endif<span>{{ \Illuminate\Support\Str::limit($athlete->instituteLabel(), 34) }}</span></span>
    </span>
</a>
