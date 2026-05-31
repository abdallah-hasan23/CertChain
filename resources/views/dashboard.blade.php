@extends('layouts.main-dashboard')
@section('title', 'CertChain - Dashboard')
    
@section('content')
    
    <!-- STAT CARDS -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-top">
          <div class="stat-icon" style="background:var(--blue-50);color:var(--blue-600);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M7 9h10M7 13h6"/><circle cx="17" cy="18" r="2.5"/></svg>
          </div>
          <span class="stat-delta delta-pos">+8.2%</span>
        </div>
        <div class="stat-label">Total Certificates</div>
        <div class="stat-value">12,847</div>
      </div>
      <div class="stat-card">
        <div class="stat-top">
          <div class="stat-icon" style="background:var(--emerald-50);color:var(--emerald-600);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
          </div>
          <span class="stat-delta delta-pos">+12.4%</span>
        </div>
        <div class="stat-label">Verified</div>
        <div class="stat-value">11,206</div>
      </div>
      <div class="stat-card">
        <div class="stat-top">
          <div class="stat-icon" style="background:var(--amber-50);color:var(--amber-600);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
          </div>
          <span class="stat-delta delta-neg">−3.1%</span>
        </div>
        <div class="stat-label">Pending</div>
        <div class="stat-value">184</div>
      </div>
      <div class="stat-card">
        <div class="stat-top">
          <div class="stat-icon" style="background:var(--slate-100);color:var(--slate-600);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 7.5 12 12 3 7.5M12 12v9.5M21 7.5v9L12 21l-9-4.5v-9L12 3l9 4.5z"/></svg>
          </div>
          <span class="stat-delta delta-pos">+8.0%</span>
        </div>
        <div class="stat-label">Blockchain Tx</div>
        <div class="stat-value">12,663</div>
      </div>
    </div>

    <!-- MID GRID -->
    <div class="mid-grid">
      <!-- Chart -->
      <div class="card">
        <div class="card-body">
          <div class="card-head">
            <div>
              <div class="card-title">Issuance Activity</div>
              <div class="card-sub">Certificates submitted to chain · last 30 days</div>
            </div>
            <div class="time-tabs">
              <button class="time-tab" onclick="setTab(this)">7D</button>
              <button class="time-tab active" onclick="setTab(this)">30D</button>
              <button class="time-tab" onclick="setTab(this)">90D</button>
            </div>
          </div>
          <svg viewBox="0 0 660 180" style="width:100%;height:180px;">
            <defs>
              <linearGradient id="barG" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#2563EB" stop-opacity=".95"/>
                <stop offset="100%" stop-color="#2563EB" stop-opacity=".55"/>
              </linearGradient>
            </defs>
            <line x1="0" y1="40" x2="660" y2="40" stroke="#F1F5F9" stroke-width="1"/>
            <line x1="0" y1="80" x2="660" y2="80" stroke="#F1F5F9" stroke-width="1"/>
            <line x1="0" y1="120" x2="660" y2="120" stroke="#F1F5F9" stroke-width="1"/>
            <line x1="0" y1="160" x2="660" y2="160" stroke="#F1F5F9" stroke-width="1"/>
            <script type="text/javascript">/* bars drawn by JS */</script>
            <g id="bars"></g>
          </svg>
          <div style="display:flex;justify-content:space-between;margin-top:6px;font-size:11px;color:var(--text-4);">
            <span>Apr 7</span><span>Apr 14</span><span>Apr 21</span><span>Apr 28</span><span>May 5</span>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="card">
        <div class="card-body">
          <div class="card-title" style="margin-bottom:14px;">Quick Actions</div>
          <a class="qa-primary" href="add-certificate.html">
            <div class="qa-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
            </div>
            <div class="qa-text">
              <div class="qa-title">Add Certificate</div>
              <div class="qa-desc">Issue a new credential</div>
            </div>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
          </a>
          <a class="qa-secondary" href="verify.html">
            <div class="qa-sec-icon" style="background:var(--emerald-50);color:var(--emerald-600);">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
            </div>
            <div class="qa-text">
              <div style="font-weight:600;font-size:14px;color:var(--text-1);">Verify Certificate</div>
              <div style="font-size:12px;color:var(--text-3);">Check authenticity</div>
            </div>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--text-4)" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
          </a>
          <div class="qa-metrics">
            <div class="qa-metric-row"><span class="qa-metric-label">Avg confirmation</span><span class="qa-metric-val">2.4s</span></div>
            <div class="qa-metric-row"><span class="qa-metric-label">Gas this month</span><span class="qa-metric-val">0.847 ETH</span></div>
          </div>
        </div>
      </div>
    </div>

    <!-- TABLE -->
    <div class="card table-card">
      <div class="table-head-row">
        <div>
          <div class="card-title">Recent Certificates</div>
          <div class="card-sub" style="margin-top:2px;">Latest 6 issuances across departments</div>
        </div>
        <div style="display:flex;gap:8px;">
          <button class="btn btn-ghost btn-sm">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 5h18l-7 9v6l-4-2v-4L3 5z"/></svg>
            Filter
          </button>
          <button class="btn btn-secondary btn-sm">
            View all
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
          </button>
        </div>
      </div>
      <table>
        <thead>
          <tr>
            <th>Certificate ID</th><th>Student</th><th>Degree</th><th>Issued</th><th>Status</th><th></th>
          </tr>
        </thead>
        <tbody id="cert-table-body"></tbody>
      </table>
    </div>

@endsection
