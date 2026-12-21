@extends('layouts.dashboard')
@section('title', 'Chat with '.$chat->name)
@section('header', 'Chat with '.$chat->name)
@section('actions')
    <form method="POST" action="{{ route('admin.support.close', $chat) }}" class="d-inline">@csrf
        <button class="btn btn-sm btn-outline-secondary">{{ $chat->status === 'open' ? 'Close conversation' : 'Re-open' }}</button></form>
    <a href="{{ route('admin.support.index') }}" class="btn btn-sm btn-link">All chats</a>
@endsection
@section('content')
<p class="small text-muted">{{ $chat->visitorTypeLabel() }} @if($chat->email) · {{ $chat->email }} @endif · started {{ $chat->created_at->format('d M Y, h:i A') }} · {{ ucfirst($chat->status) }}</p>
<div class="panel">
    <div class="panel-body" id="adminThread" style="max-height: 60vh; overflow-y: auto"
         data-poll="{{ route('admin.support.poll', $chat) }}" data-last="{{ $chat->messages->max('id') ?? 0 }}">
        @foreach($chat->messages as $m)
            <div class="thread-msg @if($m->sender === 'staff') mine @endif">
                <div class="small text-muted mb-1">{{ $m->sender === 'staff' ? ($m->author?->name ?? 'Staff') : $chat->name }} · {{ $m->created_at->format('d M, h:i A') }}</div>
                <div class="letter-body">{{ $m->body }}</div>
            </div>
        @endforeach
    </div>
    <form method="POST" action="{{ route('admin.support.reply', $chat) }}" class="border-top p-3" id="adminReply">
        @csrf
        <label for="replyBox" class="form-label">Your reply</label>
        <textarea id="replyBox" name="message" rows="3" class="form-control mb-2" required maxlength="2000" placeholder="Write a clear, friendly answer…"></textarea>
        <button class="btn btn-primary btn-sm" data-no-loading="1">Send reply</button>
    </form>
</div>
@endsection
@push('scripts')
<script>
(() => {
    const box = document.getElementById('adminThread');
    const form = document.getElementById('adminReply');
    const esc = (s) => s.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const scroll = () => { box.scrollTop = box.scrollHeight; };
    scroll();
    const poll = async () => {
        try {
            const r = await fetch(box.dataset.poll + '?after=' + box.dataset.last, { headers: { Accept: 'application/json' } });
            const d = await r.json();
            d.messages.forEach((m) => {
                box.insertAdjacentHTML('beforeend', `<div class="thread-msg ${m.from === 'staff' ? 'mine' : ''}"><div class="small text-muted mb-1">${esc(m.name)} · ${esc(m.time)}</div><div class="letter-body">${esc(m.body)}</div></div>`);
                box.dataset.last = m.id;
            });
            if (d.messages.length) scroll();
        } catch (e) { /* network blip: try again next tick */ }
    };
    setInterval(poll, 5000);
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(form);
        const btn = form.querySelector('button');
        btn.disabled = true;
        try {
            await fetch(form.action, { method: 'POST', body: fd, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': fd.get('_token') } });
            form.reset();
            await poll();
        } finally { btn.disabled = false; btn.textContent = 'Send reply'; }
    });
})();
</script>
@endpush
