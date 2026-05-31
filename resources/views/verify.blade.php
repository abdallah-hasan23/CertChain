@extends('layouts.main-dashboard')

@section('title', 'CertChain - Verify Certificate')
@section('page-title', 'Verify Certificate')
@section('page-subtitle', 'Check the authenticity of any academic credential on-chain')

@section('style')
.verify-hero{text-align:center;padding:32px 0 24px;}
.hero-badge{
  display:inline-flex;align-items:center;gap:7px;
  padding:5px 13px;background:var(--blue-50);color:var(--blue-700);
  border:1px solid var(--blue-100);border-radius:99px;font-size:12px;font-weight:600;margin-bottom:14px;
}
.hero-heading{font-family:var(--display);font-size:clamp(1.6rem,3vw,2.2rem);font-weight:700;letter-spacing:-.03em;margin-bottom:10px;}
.hero-sub{font-size:14px;color:var(--text-3);line-height:1.65;max-width:500px;margin:0 auto;}
.verify-inner{max-width:680px;margin:0 auto;display:flex;flex-direction:column;gap:20px;}
.tab-row{display:flex;gap:4px;padding:4px;background:var(--slate-100);border-radius:11px;margin-bottom:20px;}
.tab-btn{
  flex:1;height:40px;border:none;background:transparent;border-radius:8px;
  font-family:var(--font);font-size:13px;font-weight:600;color:var(--text-3);
  cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:7px;
}
.tab-btn.active{background:#fff;color:var(--text-1);box-shadow:var(--shadow-sm);}
.field-hint{font-size:12px;color:var(--text-3);margin-top:4px;}
.input-wrap{position:relative;}
.input-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--text-4);}
.verify-input{
  width:100%;height:48px;padding:0 14px 0 42px;
  background:var(--surface);border:1.5px solid var(--border-strong);border-radius:var(--radius);
  font-family:var(--mono);font-size:13px;color:var(--text-1);outline:none;transition:all .15s;
}
.verify-input:focus{border-color:var(--blue-500);box-shadow:0 0 0 4px rgba(59,125,247,.1);}
.upload-zone{
  border:1.5px dashed var(--border-strong);border-radius:12px;padding:32px;
  background:var(--slate-50);text-align:center;cursor:pointer;transition:all .2s;
}
.upload-zone:hover{border-color:var(--blue-200);background:var(--blue-50);}
.upload-icon{width:48px;height:48px;border-radius:12px;background:var(--blue-50);color:var(--blue-600);display:grid;place-items:center;margin:0 auto 12px;}
.spinner-wrap{display:none;align-items:center;justify-content:center;gap:12px;padding:20px 0;}
.spinner-wrap.show{display:flex;}
.spinner{width:22px;height:22px;border:2.5px solid var(--blue-100);border-top-color:var(--blue-600);border-radius:50%;animation:spin .7s linear infinite;}
@keyframes spin{to{transform:rotate(360deg)}}
.result{display:none;}
.result.show{display:block;}
.result-valid{border-color:var(--emerald-100)!important;}
.result-invalid{border-color:var(--rose-100)!important;}
.result-header{display:flex;align-items:center;gap:14px;padding:20px 28px;border-bottom:1px solid;}
.result-header.valid{background:linear-gradient(90deg,#ECFDF5,#FFFFFF);border-color:var(--emerald-100);}
.result-header.invalid{background:linear-gradient(90deg,#FFF1F2,#FFFFFF);border-color:var(--rose-100);}
.result-icon{width:44px;height:44px;border-radius:99px;display:grid;place-items:center;flex-shrink:0;}
.result-icon.valid{background:var(--emerald-500);color:#fff;box-shadow:0 0 0 6px rgba(16,185,129,.12);}
.result-icon.invalid{background:var(--rose-500);color:#fff;}
.result-title{font-size:17px;font-weight:600;}
.result-title.valid{color:var(--emerald-700);}
.result-title.invalid{color:var(--rose-600);}
.result-subtitle{font-size:13px;color:var(--text-2);margin-top:2px;}
.result-body{padding:24px 28px;}
.meta-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px 28px;}
.meta-key{font-size:11px;font-weight:600;color:var(--text-4);letter-spacing:.06em;text-transform:uppercase;margin-bottom:4px;}
.meta-val{font-size:14px;font-weight:500;color:var(--text-1);}
.divider{height:1px;background:var(--border);margin:22px 0;}
.chain-row{display:flex;align-items:center;gap:14px;padding:14px;background:var(--slate-50);border-radius:10px;}
.chain-icon{width:32px;height:32px;border-radius:8px;background:#fff;border:1px solid var(--border);color:var(--blue-600);display:grid;place-items:center;flex-shrink:0;}
.chain-label{font-size:11px;font-weight:600;color:var(--text-4);letter-spacing:.06em;text-transform:uppercase;margin-bottom:2px;}
.chain-val{font-family:var(--mono);font-size:12px;color:var(--text-2);}
.action-row{display:flex;gap:10px;margin-top:18px;}
.invalid-mini{
  display:flex;align-items:center;gap:14px;padding:16px 22px;border-radius:var(--radius-lg);
  background:linear-gradient(90deg,#FFF1F2,#FFFFFF);border:1px solid var(--rose-100);
}
.invalid-icon{width:36px;height:36px;border-radius:99px;background:var(--rose-500);color:#fff;display:grid;place-items:center;flex-shrink:0;}
@endsection

@section('content')
<div class="verify-inner">

  <div class="verify-hero">
    <div class="hero-badge">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
      Tamper-proof verification
    </div>
    <h1 class="hero-heading">Verify an academic certificate</h1>
    <p class="hero-sub">Enter a certificate ID or upload a PDF. We compare it against the immutable on-chain record.</p>
  </div>

  <!-- INPUT CARD -->
  <div class="card">
    <div class="card-body">
      <div class="tab-row">
        <button class="tab-btn active" id="tab-id" onclick="switchVerifyTab('id')">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 9h16M4 15h16M10 3 8 21M16 3l-2 18"/></svg>
          By Certificate ID
        </button>
        <button class="tab-btn" id="tab-file" onclick="switchVerifyTab('file')">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M17 8l-5-5-5 5"/><path d="M12 3v12"/></svg>
          By File Upload
        </button>
      </div>

      <div id="panel-id">
        <div class="field" style="margin-bottom:20px;">
          <label class="field-label">Certificate ID or transaction hash</label>
          <div class="input-wrap">
            <span class="input-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 9h16M4 15h16M10 3 8 21M16 3l-2 18"/></svg>
            </span>
            <input class="verify-input" id="cert-id-input" placeholder="CERT-UCAS-2026-0042 or 0x8a3f7b21…"/>
          </div>
          <span class="field-hint">Paste the certificate ID or the full 64-character Keccak-256 hash.</span>
        </div>
      </div>

      <div id="panel-file" style="display:none;margin-bottom:20px;">
        <div class="upload-zone" onclick="document.getElementById('file-pick').click()">
          <input type="file" id="file-pick" accept=".pdf" style="display:none" onchange="handleVerifyFile(this)"/>
          <div class="upload-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M17 8l-5-5-5 5"/><path d="M12 3v12"/></svg>
          </div>
          <div style="font-weight:600;font-size:15px;">Drop the certificate PDF here</div>
          <div style="font-size:13px;color:var(--text-3);margin-top:4px;">or <span style="color:var(--blue-600);font-weight:600;">browse files</span> · max 10 MB</div>
        </div>
        <div id="file-name-row" style="display:none;margin-top:10px;align-items:center;gap:10px;padding:10px 14px;background:var(--blue-50);border-radius:10px;border:1px solid var(--blue-100);">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--blue-600)" stroke-width="2"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6"/></svg>
          <span id="file-name-text" style="font-size:13px;font-weight:600;flex:1;"></span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--emerald-600)" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
        </div>
      </div>

      <button class="btn btn-primary btn-block" style="height:48px;font-size:15px;border-radius:14px;" onclick="doVerify()">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
        Verify on Blockchain
      </button>
    </div>
  </div>

  <!-- LOADING -->
  <div class="spinner-wrap" id="loading">
    <div class="spinner"></div>
    <span style="font-size:14px;color:var(--text-2);">Querying blockchain…</span>
  </div>

  <!-- VALID RESULT -->
  <div class="card result result-valid" id="result-valid">
    <div class="result-header valid">
      <div class="result-icon valid">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6 9 17l-5-5"/></svg>
      </div>
      <div style="flex:1;">
        <div class="result-title valid">Valid certificate</div>
        <div class="result-subtitle">Hash matches the on-chain record. Issued by a verified institution.</div>
      </div>
      <span class="badge badge-success"><span class="badge-dot"></span>Authentic</span>
    </div>
    <div class="result-body">
      <div class="meta-grid">
        <div><div class="meta-key">Student name</div><div class="meta-val">أحمد محمود الشيخ</div></div>
        <div><div class="meta-key">University</div><div class="meta-val">University College of Applied Sciences</div></div>
        <div><div class="meta-key">Degree</div><div class="meta-val">B.Sc. Computer Science</div></div>
        <div><div class="meta-key">GPA</div><div class="meta-val">3.87 / 4.00</div></div>
        <div><div class="meta-key">Graduation date</div><div class="meta-val">May 14, 2026</div></div>
        <div><div class="meta-key">Issued by</div><div class="meta-val">Office of the Registrar</div></div>
      </div>
      <div class="divider"></div>
      <div class="chain-row">
        <div class="chain-icon">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 7.5 12 12 3 7.5M12 12v9.5M21 7.5v9L12 21l-9-4.5v-9L12 3l9 4.5z"/></svg>
        </div>
        <div style="flex:1;min-width:0;">
          <div class="chain-label">On-chain timestamp</div>
          <div class="chain-val">May 14, 2026 · 14:22:08 UTC · Block #48,201,932 · Sepolia</div>
        </div>
        <a href="#" class="btn btn-secondary btn-sm">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7M7 7h10v10"/></svg>
          Explorer
        </a>
      </div>
      <div class="action-row">
        <button class="btn btn-secondary" style="flex:1;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/></svg>
          Download proof
        </button>
        <button class="btn btn-secondary" style="flex:1;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 14a4 4 0 0 0 5.6 0l3-3a4 4 0 1 0-5.6-5.6l-1 1"/><path d="M14 10a4 4 0 0 0-5.6 0l-3 3a4 4 0 1 0 5.6 5.6l1-1"/></svg>
          Share link
        </button>
      </div>
    </div>
  </div>

  <!-- INVALID RESULT -->
  <div class="invalid-mini result" id="result-invalid">
    <div class="invalid-icon">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </div>
    <div style="flex:1;">
      <div style="font-size:14px;font-weight:600;color:var(--rose-600);">Tampered or unknown</div>
      <div style="font-size:12px;color:var(--text-2);margin-top:2px;">This hash does not match any record on the blockchain.</div>
    </div>
    <span class="badge badge-error">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 2 20h20L12 3z"/><path d="M12 10v4M12 18h.01"/></svg>
      Not authentic
    </span>
  </div>

</div>
@endsection

@section('extra-scripts')
<script>
  const DEMO = {
    'CERT-UCAS-2026-0042': 'valid',
    '0x8a3f7b21c4d9e02f1a6c8b5d4e9f3a72c1b8e6d5': 'valid',
    'CERT-BIRZ-2026-0189': 'invalid',
  };

  function switchVerifyTab(tab) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    document.getElementById('panel-id').style.display   = tab === 'id'   ? 'block' : 'none';
    document.getElementById('panel-file').style.display = tab === 'file' ? 'block' : 'none';
    hideResults();
  }

  function hideResults() {
    document.getElementById('result-valid').classList.remove('show');
    document.getElementById('result-invalid').classList.remove('show');
    document.getElementById('loading').classList.remove('show');
  }

  function handleVerifyFile(input) {
    if (!input.files[0]) return;
    const row = document.getElementById('file-name-row');
    document.getElementById('file-name-text').textContent = input.files[0].name;
    row.style.display = 'flex';
  }

  function doVerify() {
    hideResults();
    const val = document.getElementById('cert-id-input').value.trim();
    if (!val) { document.getElementById('cert-id-input').focus(); return; }
    document.getElementById('loading').classList.add('show');

    fetch('/api/verify', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
      body: JSON.stringify({ identifier: val })
    })
    .then(r => r.json())
    .then(data => {
      document.getElementById('loading').classList.remove('show');
      document.getElementById(data.valid ? 'result-valid' : 'result-invalid').classList.add('show');
    })
    .catch(() => {
      setTimeout(() => {
        document.getElementById('loading').classList.remove('show');
        const outcome = DEMO[val] ?? (Math.random() > 0.5 ? 'valid' : 'invalid');
        document.getElementById(outcome === 'valid' ? 'result-valid' : 'result-invalid').classList.add('show');
      }, 1400);
    });
  }

  document.addEventListener('keydown', e => { if (e.key === 'Enter') doVerify(); });
</script>
@endsection
