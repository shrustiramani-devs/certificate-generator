<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/config/config.php';

// ── Auth ──────────────────────────────────────────────────────────────────────
$authError = '';
if (isset($_POST['login'])) {
    if ($_POST['password'] === ADMIN_PASSWORD) {
        $_SESSION['logged_in'] = true;
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    $authError = 'Incorrect password.';
}
if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$loggedIn = !empty($_SESSION['logged_in']);
$competitions = array_keys(\COMPETITION_APIS);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Certificate Generator</title>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg:      #0f1117;
    --surface: #1a1d27;
    --border:  #2a2d3e;
    --accent:  #6c63ff;
    --accent2: #4ecca3;
    --text:    #e0e0e0;
    --muted:   #888;
    --danger:  #ff5c5c;
    --success: #4ecca3;
    --warn:    #ffb347;
    --radius:  10px;
  }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'Segoe UI', system-ui, sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 36px 40px;
    width: 100%;
    max-width: 560px;
  }

  .logo {
    text-align: center;
    margin-bottom: 28px;
  }
  .logo h1 {
    font-size: 22px;
    font-weight: 700;
    letter-spacing: .5px;
    background: linear-gradient(90deg, var(--accent), var(--accent2));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .logo p { color: var(--muted); font-size: 13px; margin-top: 4px; }

  label { display: block; font-size: 13px; color: var(--muted); margin-bottom: 6px; }

  input[type=password],
  input[type=text],
  select {
    width: 100%;
    background: var(--bg);
    border: 1px solid var(--border);
    color: var(--text);
    padding: 10px 14px;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
    transition: border-color .2s;
  }
  input:focus, select:focus { border-color: var(--accent); }

  .field { margin-bottom: 18px; }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 22px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: opacity .2s, transform .1s;
  }
  .btn:active { transform: scale(.98); }
  .btn-primary { background: var(--accent); color: #fff; }
  .btn-success { background: var(--accent2); color: #000; }
  .btn-ghost   { background: transparent; border: 1px solid var(--border); color: var(--text); }
  .btn:disabled { opacity: .5; cursor: not-allowed; }
  .btn-full { width: 100%; justify-content: center; }

  .error-msg { color: var(--danger); font-size: 13px; margin-top: 8px; }

  .drop-zone {
    border: 2px dashed var(--border);
    border-radius: var(--radius);
    padding: 28px;
    text-align: center;
    cursor: pointer;
    transition: border-color .2s, background .2s;
    position: relative;
  }
  .drop-zone:hover, .drop-zone.drag-over {
    border-color: var(--accent);
    background: rgba(108,99,255,.06);
  }
  .drop-zone input[type=file] {
    position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
  }
  .drop-zone .dz-icon { font-size: 32px; margin-bottom: 8px; }
  .drop-zone .dz-label { font-size: 14px; color: var(--muted); }
  .drop-zone .dz-label span { color: var(--accent); }
  .drop-zone .dz-name { font-size: 13px; color: var(--accent2); margin-top: 6px; font-weight: 600; }

  .progress-box {
    display: none;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px;
    margin-top: 20px;
    max-height: 220px;
    overflow-y: auto;
  }
  .progress-box.visible { display: block; }
  .progress-box p {
    font-size: 12px;
    color: var(--muted);
    line-height: 1.8;
    white-space: pre-wrap;
    word-break: break-word;
  }
  .progress-box p .ok   { color: var(--success); }
  .progress-box p .warn { color: var(--warn); }
  .progress-box p .err  { color: var(--danger); }

  .pbar-wrap { background: var(--border); border-radius: 99px; height: 6px; margin: 10px 0 4px; }
  .pbar      { background: linear-gradient(90deg, var(--accent), var(--accent2));
               height: 100%; border-radius: 99px; width: 0; transition: width .4s; }

  .download-box {
    display: none;
    margin-top: 16px;
    padding: 14px 16px;
    background: rgba(78,204,163,.08);
    border: 1px solid var(--accent2);
    border-radius: var(--radius);
    text-align: center;
  }
  .download-box.visible { display: block; }
  .download-box p { font-size: 13px; color: var(--accent2); margin-bottom: 10px; }

  .topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
  }
  .topbar span { font-size: 13px; color: var(--muted); }

  hr { border: none; border-top: 1px solid var(--border); margin: 20px 0; }

  .hint { font-size: 12px; color: var(--muted); margin-top: 5px; }

  /* scrollbar */
  ::-webkit-scrollbar { width: 6px; }
  ::-webkit-scrollbar-track { background: var(--bg); }
  ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }
</style>
</head>
<body>

<?php if (!$loggedIn): ?>
<!-- ═══════════════ LOGIN ═══════════════ -->
<div class="card">
  <div class="logo">
    <h1>🏆 Certificate Generator</h1>
    <p>Admin access required</p>
  </div>
  <form method="post">
    <div class="field">
      <label>Password</label>
      <input type="password" name="password" autofocus placeholder="Enter admin password">
    </div>
    <?php if ($authError): ?>
      <p class="error-msg"><?= htmlspecialchars($authError) ?></p>
    <?php endif; ?>
    <br>
    <button type="submit" name="login" class="btn btn-primary btn-full">Sign In</button>
  </form>
</div>

<?php else: ?>
<!-- ═══════════════ MAIN TOOL ═══════════════ -->
<div class="card">

  <div class="topbar">
    <div class="logo" style="text-align:left;margin:0;">
      <h1 style="font-size:18px;">🏆 Certificate Generator</h1>
    </div>
    <form method="post" style="margin:0;">
      <button type="submit" name="logout" class="btn btn-ghost" style="padding:7px 14px;font-size:12px;">Sign out</button>
    </form>
  </div>

  <hr>

  <!-- Competition selector -->
  <div class="field">
    <label>Competition</label>
    <select id="competition">
      <option value="">— Select competition —</option>
      <?php foreach ($competitions as $c): ?>
        <option value="<?= $c ?>"><?= $c ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- WordPress path (where certificate .php templates live) -->
  <div class="field">
    <label>WordPress Certificate Directory (absolute path on server)</label>
    <input type="text" id="wpPath" placeholder="/var/www/html/wp-content/plugins/cert-generator">
    <p class="hint">The folder that contains IDA-gold-certificate.php, opal-winner.php, etc.</p>
  </div>

  <!-- CSV upload -->
  <div class="field">
    <label>Attendee CSV</label>
    <div class="drop-zone" id="dropZone">
      <input type="file" id="csvFile" accept=".csv">
      <div class="dz-icon">📄</div>
      <div class="dz-label">Drag & drop CSV or <span>browse</span></div>
      <div class="dz-name" id="dzName"></div>
    </div>
    <p class="hint">Required columns: <strong>Name</strong>, <strong>Email</strong>, <strong>Entry ID</strong> (IDs can be comma-separated)</p>
  </div>

  <!-- Generate button -->
  <button class="btn btn-primary btn-full" id="generateBtn" onclick="startGeneration()">
    ⚙️ Generate Certificates
  </button>

  <!-- Progress -->
  <div class="pbar-wrap" id="pbarWrap" style="display:none;">
    <div class="pbar" id="pbar"></div>
  </div>
  <div class="progress-box" id="progressBox">
    <p id="progressLog"></p>
  </div>

  <!-- Download -->
  <div class="download-box" id="downloadBox">
    <p>✅ All done! Your package is ready.</p>
    <a id="downloadLink" href="#" class="btn btn-success">⬇ Download ZIP</a>
  </div>

</div><!-- .card -->

<script>
// Drop-zone UX
const dz    = document.getElementById('dropZone');
const input = document.getElementById('csvFile');
const dzName = document.getElementById('dzName');

input.addEventListener('change', () => {
  if (input.files[0]) dzName.textContent = input.files[0].name;
});
dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('drag-over'); });
dz.addEventListener('dragleave', () => dz.classList.remove('drag-over'));
dz.addEventListener('drop', e => {
  e.preventDefault();
  dz.classList.remove('drag-over');
  if (e.dataTransfer.files[0]) {
    const dt = new DataTransfer();
    dt.items.add(e.dataTransfer.files[0]);
    input.files = dt.files;
    dzName.textContent = e.dataTransfer.files[0].name;
  }
});

function log(msg, cls = '') {
  const el = document.getElementById('progressLog');
  el.innerHTML += `<span class="${cls}">${escHtml(msg)}</span>\n`;
  document.getElementById('progressBox').scrollTop = 9999;
}
function escHtml(s) {
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

function startGeneration() {
  const comp   = document.getElementById('competition').value;
  const wpPath = document.getElementById('wpPath').value.trim();
  const file   = input.files[0];

  if (!comp)   return alert('Please select a competition.');
  if (!wpPath) return alert('Please enter the WordPress certificate directory path.');
  if (!file)   return alert('Please upload a CSV file.');

  // Reset UI
  document.getElementById('progressLog').innerHTML = '';
  document.getElementById('progressBox').classList.add('visible');
  document.getElementById('pbarWrap').style.display = 'block';
  document.getElementById('downloadBox').classList.remove('visible');
  document.getElementById('generateBtn').disabled = true;

  const formData = new FormData();
  formData.append('action',      'process');
  formData.append('competition', comp);
  formData.append('wp_path',     wpPath);
  formData.append('csv',         file);

  // Use fetch + ReadableStream for SSE with POST body
  fetch('process.php', { method: 'POST', body: formData })
    .then(res => {
      if (!res.ok) throw new Error('Server error ' + res.status);
      const reader = res.body.getReader();
      const decoder = new TextDecoder();
      let buffer = '';
      let dots = 0;

      function pump() {
        reader.read().then(({ done, value }) => {
          if (done) {
            document.getElementById('generateBtn').disabled = false;
            return;
          }
          buffer += decoder.decode(value, { stream: true });
          const parts = buffer.split('\n\n');
          buffer = parts.pop(); // keep incomplete chunk

          for (const part of parts) {
            const eventLine = part.match(/^event: (.+)$/m);
            const dataLine  = part.match(/^data: (.+)$/m);
            if (!eventLine || !dataLine) continue;

            const evt  = eventLine[1].trim();
            const data = JSON.parse(dataLine[1]);

            if (evt === 'progress') {
              log(data, 'ok');
              dots = Math.min(dots + 3, 95);
              document.getElementById('pbar').style.width = dots + '%';
            } else if (evt === 'done') {
              log('✅ Complete!', 'ok');
              document.getElementById('pbar').style.width = '100%';
              document.getElementById('downloadLink').href =
                'process.php?action=download&file=' + encodeURIComponent(data);
              document.getElementById('downloadBox').classList.add('visible');
              document.getElementById('generateBtn').disabled = false;
            } else if (evt === 'error') {
              log('❌ ' + data, 'err');
              document.getElementById('generateBtn').disabled = false;
            }
          }
          pump();
        });
      }
      pump();
    })
    .catch(err => {
      log('❌ ' + err.message, 'err');
      document.getElementById('generateBtn').disabled = false;
    });
}
</script>

<?php endif; ?>
</body>
</html>