<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Short Link Preview</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  :root {
    --bg: #0f172a;
    --card: #111827;
    --muted: #94a3b8;
    --accent: #22d3ee;
    --white: #fff;
  }

  body {
    margin: 0;
    background: linear-gradient(135deg, #0f172a, #1f2937);
    color: var(--white);
    font: 16px/1.5 system-ui, Segoe UI, Roboto, Arial;
  }

  .wrap {
    max-width: 1000px;
    margin: 48px auto;
    padding: 0 16px;
  }

  .card {
    background: var(--card);
    border: 1px solid #1f2937;
    border-radius: 18px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, .35);
    padding: 28px;
  }

  h1 {
    margin: 0 0 6px;
    font-size: 24px;
    font-weight: 700;
  }

  .muted {
    color: var(--muted);
    font-size: 14px;
  }

  .mono {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    background: #0c1729;
    padding: 10px 14px;
    border-radius: 8px;
    word-break: break-all;
  }

  /* Copy button */
  .copy {
    margin-top: 6px;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid #223040;
    background: #0c1729;
    color: #cbd5e1;
    cursor: pointer;
    font-size: 14px;
    text-align: center;
    transition: background 0.15s ease;
  }
  .copy:hover {
    background: #122032;
  }

  /* Long destination URL */
  /* Long destination URL */
.destination {
  margin-top: 18px;
  font-size: 14px;
  color: var(--white);
  word-break: break-word;
  line-height: 1.4;
  max-height: 60px;          /* limit height */
  overflow-y: auto;          /* scroll if too long */
  padding-right: 6px;        /* space for scrollbar */
}


  /* Stats line */
  .stats {
    margin-top: 8px;
    font-size: 12px;
    color: var(--muted);
  }

  /* Buttons */
  .btn {
    margin-left:100px;
    display: block;
    width: 80%;
    margin-top: 14px;
    appearance: none;
    border: 0;
    border-radius: 12px;
    padding: 14px;
    background: linear-gradient(90deg, #06b6d4, #22d3ee);
    color: #05202a;
    font-weight: 700;
    text-align: center;
    text-decoration: none;
    transition: filter 0.15s ease;
  }
  .btn:hover {
    filter: brightness(1.05);
  }
</style>

</head>
<body>
<div class="wrap">
  <div class="card">
    <h2>Short Link Ready</h2>
    <div class="row">
      <div>Short URL</div>
      <div class="mono" id="short">{{ url($url->short_code) }}</div>
<button class="copy" data-link="{{ url($url->short_code) }}">Copy</button>

    <div class="row" style="margin-top:16px;">
      <div>Destination</div>
      <div><a style="color:#93c5fd" href="{{ $url->original_url }}" target="_blank">{{ $url->original_url }}</a></div>
    </div>
    <div class="row" style="margin-top:16px;">
      <div class="muted">Clicks: {{ $url->clicks }} | Last accessed: {{ $url->last_accessed_at ?? '—' }}</div>
    </div>
    <a class="btn" href="{{ url('/') }}">Create another</a>
    <a class="btn" href="{{ url($url->short_code) }}" target="_blank">Open</a>

  </div>
</div>

<script>
document.addEventListener('click', function(e){
  if(e.target && e.target.classList.contains('copy')){
    const link = e.target.getAttribute('data-link');
    if (link) {
      navigator.clipboard.writeText(link);
      e.target.textContent = 'Copied!';
      setTimeout(()=> e.target.textContent = 'Copy', 1200);
      e.preventDefault();
    }
  }
});
</script>
</body>
</html>
