<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>URL Shortener</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  :root { --bg:#0f172a; --card:#111827; --muted:#94a3b8; --accent:#22d3ee; --white:#fff; --ok:#10b981; --err:#ef4444; }
  *{box-sizing:border-box} body{margin:0;background:linear-gradient(135deg,#0f172a,#1f2937);color:var(--white);font:16px/1.5 system-ui,Segoe UI,Roboto,Arial}
  .wrap{max-width:1000px;margin:48px auto;padding:0 16px}
  .card{background:var(--card);border:1px solid #1f2937;border-radius:18px;box-shadow:0 20px 50px rgba(0,0,0,.35);padding:28px}
  h1{margin:0 0 6px;font-size:28px} p.sub{color:var(--muted);margin-top:0}
  form{display:grid;gap:12px;margin-top:16px}
  .row{display:grid;grid-template-columns:1fr 200px;gap:12px}
  input[type=url],input[type=text]{width:100%;padding:14px 16px;border-radius:12px;border:1px solid #253046;background:#0b1220;color:#e5e7eb;outline:none}
  input[type=url]:focus,input[type=text]:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(34,211,238,.15)}
  .hint{color:var(--muted);font-size:13px;margin-top:-4px}
  .btn{appearance:none;border:0;border-radius:12px;padding:14px 16px;background:linear-gradient(90deg,#06b6d4,#22d3ee);color:#05202a;font-weight:700;cursor:pointer}
  .btn:hover{filter:brightness(1.05)}
  .err{color:var(--err);font-size:14px;margin-top:-4px}
  .ok{color:var(--ok);font-size:14px;margin-top:8px}
  .recent{margin-top:28px}
  
  th,td{text-align:left;padding:12px 14px}
  tr{background:#0b1220;border-radius:12px}
  tr td:first-child, tr th:first-child{border-top-left-radius:12px;border-bottom-left-radius:12px}
  tr td:last-child, tr th:last-child{border-top-right-radius:12px;border-bottom-right-radius:12px}
  .copy{padding:8px 10px;border-radius:8px;border:1px solid #223040;background:#0c1729;color:#cbd5e1;cursor:pointer}
  .mono{font-family:ui-monospace,SFMono-Regular,Menlo,monospace}
  .alias{display:grid;grid-template-columns:140px 1fr;gap:10px;align-items:center}
  .footer{color:#64748b;font-size:12px;margin-top:24px;text-align:center}
</style>
</head>
<body>
<div class="wrap">
  <div class="card">
    <h1>URL Shortener</h1>
    <p class="sub">Paste a long URL, optionally set a custom alias, and get a short link.</p>

    <form method="POST" action="{{ route('shorten') }}">
      @csrf
      <div>
        <label>Long URL</label>
        <input type="url" name="original_url" placeholder="https://example.com/very/long/link?with=params"
               value="{{ old('original_url') }}" required>
        @error('original_url') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div class="alias">
        <div style="color:#9ca3af;">Custom alias (optional)</div>
        <input type="text" name="custom_alias" placeholder="my-awesome-link (4–16 chars)"
               value="{{ old('custom_alias') }}">
      </div>
      <div class="hint">Your short link will look like: <span class="mono">{{ rtrim(config('app.url'),'/') }}/<em>[alias]</em></span></div>
      @error('custom_alias') <div class="err">{{ $message }}</div> @enderror

      <div class="row">
        <div></div>
        <button class="btn" type="submit">Create Short Link</button>
      </div>

      @if (session('created'))
        <div class="ok">Short link created! Opening preview…</div>
        <script>setTimeout(()=>{},0);</script>
      @endif
    </form>

    <div class="recent">
      <h3>Recent Links</h3>
      <table>
        <thead>
          <tr><th>Short</th><th>Original</th><th>Clicks</th><th>Actions</th></tr>
        </thead>
        <tbody>
          @forelse ($recent as $item)
            <tr>
              <td class="mono">
    {{ url($item->short_code) }}
</td>

              <td style="max-width:420px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                <a href="{{ $item->original_url }}" target="_blank" style="color:#93c5fd;text-decoration:none;">
                  {{ $item->original_url }}
                </a>
              </td>
              <td>{{ $item->clicks }}</td>
              <td>
                <button class="copy" data-link="{{ url($item->short_code) }}">Copy</button>
<a class="copy" href="{{ route('preview', ['code' => $item->short_code]) }}">Preview</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" style="color:#94a3b8;">No links yet. Create your first one above.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="footer">
      Built with Laravel + MySQL. Stored mappings in DB <b>assignment.urls</b>.
    </div>
  </div>
</div>

<script>
document.addEventListener('click', function(e){
  if(e.target && e.target.classList.contains('copy')){
    const link = e.target.getAttribute('data-link');
    if (link) {
      navigator.clipboard.writeText(link).then(()=>{
        e.target.textContent = 'Copied!';
        setTimeout(()=> e.target.textContent = 'Copy', 1200);
      });
      e.preventDefault();
    }
  }
});
</script>
</body>
</html>
