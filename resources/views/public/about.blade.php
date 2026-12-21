@extends('layouts.public')
@section('title', 'About')
@section('content')
<div class="fb-page-head">
    <div class="container">
        <div class="fb-crumbs"><a href="{{ route('home') }}">Home</a> / About</div>
        <h1>About FBISE Sports</h1>
        <p>The Sports Directorate of the Federal Board of Intermediate and Secondary Education organises and coordinates sports for FBISE affiliated schools and colleges.</p>
    </div>
</div>
<section class="fb-section">
    <div class="container">
        <div class="fb-prose">
            <p>This portal replaces paper correspondence between FBISE and institutes. Invitation letters for each sport are published online, institutes reply through standard digital forms, and FBISE reviews nominations and announces selections through the same system — so students hear about trials sooner and nobody misses a deadline because a letter was lost.</p>

            <h2>How it works</h2>
            <ol class="fb-journey mt-3">
                <li><span class="j-year">1</span><div class="j-body"><div class="j-title">FBISE publishes an invitation</div><div class="j-detail">for a sport, with eligibility rules and a reply deadline.</div></div></li>
                <li><span class="j-year">2</span><div class="j-body"><div class="j-title">Institutes are notified</div><div class="j-detail">in their portal inbox and by email.</div></div></li>
                <li><span class="j-year">3</span><div class="j-body"><div class="j-title">Institutes reply</div><div class="j-detail">confirming participation or nominating a team from their player register.</div></div></li>
                <li><span class="j-year">4</span><div class="j-body"><div class="j-title">FBISE reviews and selects</div><div class="j-detail">approving, returning for correction, or selecting teams and players.</div></div></li>
                <li><span class="j-year">5</span><div class="j-body"><div class="j-title">Letters are issued online</div><div class="j-detail">acknowledgement receipts and selection letters, ready to download.</div></div></li>
            </ol>

            <h2 id="privacy">Privacy policy</h2>
            <p>Student information entered by institutes (names, dates of birth, registration numbers and photographs) is used only for sports eligibility and selection. It is visible only to the institute that entered it and to authorised FBISE administrators. Athlete Spotlight stories are published only with written consent from the student and parent or guardian.</p>

            <h2 id="terms">Terms &amp; conditions</h2>
            <p>Institutes are responsible for the accuracy of the information they submit. Submissions made through the portal are treated as official correspondence with FBISE. Account holders must keep their login details confidential.</p>
            <p class="small text-muted">Final policy wording to be provided by FBISE.</p>
        </div>
    </div>
</section>
@endsection
