<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ReplyPilot — AI Support Inbox</title>
<style>
    body { font-family: system-ui, sans-serif; background: #0f172a; color: #e2e8f0;
           margin: 0; padding: 40px 16px; }
    .wrap { max-width: 760px; margin: 0 auto; }
    h1 { margin: 0 0 4px; font-size: 34px; }
    .sub { color: #94a3b8; margin: 0 0 28px; }
    form, .card { background: #1e293b; border: 1px solid #334155; border-radius: 12px;
                  padding: 20px; margin-bottom: 24px; }
    label { display: block; font-size: 13px; color: #94a3b8; margin: 12px 0 6px; }
    input, textarea { width: 100%; box-sizing: border-box; background: #0f172a;
        border: 1px solid #475569; border-radius: 8px; color: #f1f5f9;
        padding: 10px 12px; font-size: 15px; }
    button { margin-top: 16px; background: #38bdf8; color: #082f49; border: 0;
        font-weight: 700; font-size: 15px; padding: 11px 22px; border-radius: 8px;
        cursor: pointer; }
    .badge { display: inline-block; padding: 2px 10px; border-radius: 999px;
        font-size: 12px; font-weight: 700; background: #f59e0b; color: #451a03; }
    .badge.low { background: #22c55e; color: #052e16; }
    .badge.high { background: #ef4444; color: #450a0a; }
    .meta { color: #94a3b8; font-size: 14px; margin-bottom: 10px; }
    .reply { font-size: 16px; line-height: 1.55; white-space: pre-wrap; margin: 0; }
    ul { list-style: none; padding: 0; }
    li { padding: 10px 0; border-bottom: 1px solid #1e293b; color: #cbd5e1; }
    li b { color: #f1f5f9; }
</style>
</head>
<body>
<div class="wrap">
    <h1>ReplyPilot</h1>
    <p class="sub">AI support inbox — Laravel AI SDK + a free local model (Ollama)</p>

    <form method="POST" action="/drafts">
        @csrf
        <label for="customer">Customer name</label>
        <input id="customer" name="customer" required maxlength="80">
        <label for="message">Customer message</label>
        <textarea id="message" name="message" rows="4" required maxlength="2000"></textarea>
        <button type="submit">Draft my reply</button>
    </form>

    @if ($drafts->count())
        @php($latest = $drafts->first())
        <div class="card">
            <div class="meta">
                <span class="badge {{ $latest->priority }}">{{ strtoupper($latest->priority) }}</span>
                sentiment: <b>{{ $latest->sentiment }}</b> · for {{ $latest->customer }}
            </div>
            <p class="reply">{{ $latest->reply }}</p>
        </div>

        <h2>All drafts</h2>
        <ul>
            @foreach ($drafts as $draft)
                <li><b>{{ $draft->customer }}</b> — {{ $draft->sentiment }} /
                    {{ $draft->priority }} · {{ $draft->created_at->diffForHumans() }}</li>
            @endforeach
        </ul>
    @endif
</div>
</body>
</html>
