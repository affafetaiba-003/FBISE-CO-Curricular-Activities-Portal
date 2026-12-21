{{-- Floating support chat. Behaviour lives in resources/js/support-chat.js --}}
<button type="button" class="fb-chat-launch" data-chat-launch aria-controls="fbChat" aria-expanded="false">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>
    <span class="label">Need help?</span><span class="dot" aria-hidden="true"></span>
</button>

<section class="fb-chat" id="fbChat" role="dialog" aria-modal="false" aria-labelledby="fbChatTitle" aria-hidden="true"
         data-chat
         data-faq="{{ route('support.faq') }}"
         data-start="{{ route('support.start') }}"
         data-thread="{{ url('support/chat') }}"
         data-name="{{ auth()->user()?->name }}"
         data-email="{{ auth()->user()?->email }}"
         data-type="{{ auth()->user()?->isInstitute() ? 'institute' : '' }}">
    <div class="fb-chat-head">
        <div>
            <div class="t" id="fbChatTitle">Sports Help Desk</div>
            <div class="s">FBISE Sports Directorate · replies during office hours</div>
        </div>
        <button type="button" class="close" data-chat-close aria-label="Close chat">&times;</button>
    </div>
    <div class="fb-chat-body" data-chat-body aria-live="polite">
        <div class="fb-msg bot">Assalam o Alaikum! 👋 Ask anything about trials, eligibility, nominations or events. I'll show answers from our FAQs straight away, and you can send your question to the Sports Directorate team if you need a person.</div>
    </div>
    <div class="fb-chat-foot">
        <form data-chat-form>
            <label for="fbChatInput" class="visually-hidden">Your message</label>
            <textarea id="fbChatInput" class="form-control" rows="1" maxlength="1500" placeholder="Type your question…" data-chat-input></textarea>
            <button class="btn btn-primary btn-sm" data-no-loading="1">Send</button>
        </form>
    </div>
</section>
