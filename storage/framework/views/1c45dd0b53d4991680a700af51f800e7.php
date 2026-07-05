<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>CertChain — Verify Certificate Authenticity</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue-50: #EFF5FF;
            --blue-100: #DBE7FE;
            --blue-200: #BFD3FE;
            --blue-500: #3B7DF7;
            --blue-600: #2563EB;
            --blue-700: #1D4ED8;
            --emerald-50: #ECFDF5;
            --emerald-100: #D1FAE5;
            --emerald-500: #10B981;
            --emerald-600: #059669;
            --emerald-700: #047857;
            --amber-50: #FFFBEB;
            --amber-100: #FEF3C7;
            --amber-500: #F59E0B;
            --amber-600: #D97706;
            --rose-50: #FFF1F2;
            --rose-100: #FFE4E6;
            --rose-500: #F43F5E;
            --rose-600: #E11D48;
            --slate-50: #F8FAFC;
            --slate-100: #F1F5F9;
            --slate-150: #E8EDF3;
            --slate-200: #E2E8F0;
            --slate-300: #CBD5E1;
            --slate-400: #94A3B8;
            --slate-500: #64748B;
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-900: #0F172A;
            --bg: #F6F8FB;
            --surface: #FFFFFF;
            --border: #E6EBF2;
            --border-strong: #D6DEE9;
            --text-1: #0F172A;
            --text-2: #475569;
            --text-3: #64748B;
            --text-4: #94A3B8;
            --radius: 12px;
            --radius-lg: 16px;
            --shadow-xs: 0 1px 2px rgba(15, 23, 42, .04);
            --shadow-sm: 0 1px 3px rgba(15, 23, 42, .06), 0 1px 2px rgba(15, 23, 42, .04);
            --shadow-md: 0 4px 12px rgba(15, 23, 42, .08), 0 1px 2px rgba(15, 23, 42, .04);
            --font: 'Inter', -apple-system, sans-serif;
            --display: 'Playfair Display', Georgia, serif;
            --mono: 'JetBrains Mono', monospace;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text-1);
            -webkit-font-smoothing: antialiased;
            letter-spacing: -.005em;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── HEADER ── */
        header {
            height: 64px;
            background: rgba(246, 248, 251, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 40px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            color: var(--text-1);
        }

        .header-brand-name {
            font-weight: 700;
            font-size: 16px;
            letter-spacing: -0.02em;
        }

        .back-home {
            margin-left: auto;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-2);
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 8px;
            transition: all .15s;
        }

        .back-home:hover {
            background: var(--slate-100);
            color: var(--text-1);
        }

        /* ── CONTAINER ── */
        .container {
            flex: 1;
            padding: 48px 24px 64px;
            display: flex;
            justify-content: center;
        }

        .verify-inner {
            width: 100%;
            max-width: 680px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .verify-hero {
            text-align: center;
            padding-bottom: 8px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 13px;
            background: var(--blue-50);
            color: var(--blue-700);
            border: 1px solid var(--blue-100);
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .hero-heading {
            font-family: var(--display);
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            font-weight: 700;
            letter-spacing: -.03em;
            margin-bottom: 10px;
        }

        .hero-sub {
            font-size: 14.5px;
            color: var(--text-3);
            line-height: 1.65;
            max-width: 540px;
            margin: 0 auto;
        }

        /* ── CARD ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .card-body {
            padding: 24px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-2);
        }

        .field-hint {
            font-size: 12px;
            color: var(--text-3);
            margin-top: 4px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-4);
        }

        .verify-input {
            width: 100%;
            height: 48px;
            padding: 0 14px 0 42px;
            background: var(--surface);
            border: 1.5px solid var(--border-strong);
            border-radius: var(--radius);
            font-family: var(--font);
            font-size: 14px;
            color: var(--text-1);
            outline: none;
            transition: all .15s;
        }

        .verify-input:focus {
            border-color: var(--blue-500);
            box-shadow: 0 0 0 4px rgba(59, 125, 247, .1);
        }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 38px;
            padding: 0 14px;
            border-radius: var(--radius);
            font-family: var(--font);
            font-size: 13.5px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all .15s;
            letter-spacing: -.01em;
            white-space: nowrap;
        }

        .btn-block {
            width: 100%;
        }

        .btn-primary {
            background: var(--blue-600);
            color: #fff;
            box-shadow: 0 1px 0 rgba(255, 255, 255, .12) inset, 0 2px 4px rgba(37, 99, 235, .2);
        }

        .btn-primary:hover {
            background: var(--blue-700);
        }

        .btn-secondary {
            background: var(--surface);
            color: var(--text-1);
            border: 1px solid var(--border-strong);
            box-shadow: var(--shadow-xs);
        }

        .btn-secondary:hover {
            background: var(--slate-50);
        }

        .btn-sm {
            height: 32px;
            padding: 0 12px;
            font-size: 12.5px;
            border-radius: 8px;
        }

        .btn[disabled] {
            opacity: .68;
            cursor: not-allowed;
        }

        /* ── LOADING SPINNER ── */
        .spinner-wrap {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 20px 0;
        }

        .spinner-wrap.show {
            display: flex;
        }

        .spinner {
            width: 22px;
            height: 22px;
            border: 2.5px solid var(--blue-100);
            border-top-color: var(--blue-600);
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg)
            }
        }

        /* ── RESULTS ── */
        .result {
            display: none;
        }

        .result.show {
            display: block;
        }

        .result-header {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }

        .result-header.valid {
            background: linear-gradient(90deg, #ECFDF5, #FFFFFF);
        }

        .result-header.invalid {
            background: linear-gradient(90deg, #FFF1F2, #FFFFFF);
        }

        .result-header.unavailable {
            background: linear-gradient(90deg, #FFFBEB, #FFFFFF);
        }

        .result-icon {
            width: 44px;
            height: 44px;
            border-radius: 99px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .result-icon.valid {
            background: var(--emerald-500);
            color: #fff;
        }

        .result-icon.invalid {
            background: var(--rose-500);
            color: #fff;
        }

        .result-icon.unavailable {
            background: var(--amber-500);
            color: #fff;
        }

        .result-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .result-title.valid {
            color: var(--emerald-700);
        }

        .result-title.invalid {
            color: var(--rose-600);
        }

        .result-title.unavailable {
            color: var(--amber-600);
        }

        .result-subtitle {
            font-size: 13px;
            color: var(--text-2);
            line-height: 1.5;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 24px;
            padding: 0 10px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-success {
            background: var(--emerald-50);
            color: var(--emerald-700);
        }

        .badge-error {
            background: var(--rose-50);
            color: var(--rose-600);
        }

        .badge-warning {
            background: var(--amber-50);
            color: var(--amber-600);
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 99px;
            background: currentColor;
        }

        .result-body {
            padding: 22px 24px 24px;
        }

        .trust-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px 24px;
        }

        .trust-item {
            min-width: 0;
        }

        .trust-key {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-4);
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .trust-val {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-1);
            overflow-wrap: anywhere;
        }

        .trust-val.muted {
            font-weight: 500;
            color: var(--text-2);
        }

        .proof-details {
            margin-top: 20px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--slate-50);
        }

        .proof-details summary {
            cursor: pointer;
            padding: 13px 14px;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-1);
        }

        .proof-body {
            border-top: 1px solid var(--border);
            padding: 14px;
            display: grid;
            gap: 12px;
        }

        .proof-row {
            display: grid;
            grid-template-columns: 150px minmax(0, 1fr);
            gap: 12px;
            font-size: 12px;
        }

        .proof-label {
            font-weight: 700;
            color: var(--text-4);
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .proof-value {
            font-family: var(--mono);
            color: var(--text-2);
            overflow-wrap: anywhere;
        }

        .action-row {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .verify-note {
            font-size: 12px;
            color: var(--text-3);
            line-height: 1.5;
            margin-top: 12px;
        }

        .warning-box {
            font-size: 12px;
            color: var(--text-3);
            line-height: 1.6;
            margin-top: 12px;
            padding: 12px 14px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            border-radius: 10px;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        @media (max-width: 640px) {
            .trust-grid {
                grid-template-columns: 1fr;
            }

            .proof-row {
                grid-template-columns: 1fr;
                gap: 4px;
            }

            .result-header {
                padding: 18px;
            }

            .result-body {
                padding: 18px;
            }
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header>
        <a href="/" class="header-brand">
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="32" height="32" rx="8" fill="#EFF5FF"/>
                <path d="M16 4L6 8.5v7.5c0 6.3 4.3 10.9 10 11.5 5.7-.6 10-5.2 10-11.5V8.5L16 4z" stroke="#2563EB" stroke-width="1.8" stroke-linejoin="round" fill="#DBE7FE"/>
                <path d="M12 16l3 3 5-5" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="header-brand-name">CertChain</span>
        </a>
        <a href="/" class="back-home">← Back to home</a>
    </header>

    <!-- CONTENT CONTAINER -->
    <div class="container">
        <div class="verify-inner">

            <div class="verify-hero">
                <div class="hero-badge">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6l8-3z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                    Public authenticity check
                </div>
                <h1 class="hero-heading">Verify a certificate</h1>
                <p class="hero-sub">Enter a certificate ID or student ID below to instantly check its registry record and smart contract state on the blockchain.</p>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="field" style="margin-bottom:20px;">
                        <label class="field-label" for="cert-id-input">Certificate ID or Student ID</label>
                        <div class="input-wrap">
                            <span class="input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="14" rx="2"/>
                                    <path d="M7 9h10M7 13h6"/>
                                </svg>
                            </span>
                            <input class="verify-input" id="cert-id-input" autocomplete="off" placeholder="UCAS-2026-XXXX or Student ID"/>
                        </div>
                        <span class="field-hint">Use the certificate ID shown on the document. Proof fingerprints can also be checked directly.</span>
                    </div>

                    <button type="button" class="btn btn-primary btn-block" id="verify-btn" style="height:48px;font-size:15px;border-radius:14px;" onclick="doVerify()">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6l8-3z"/>
                            <path d="M9 12l2 2 4-4"/>
                        </svg>
                        Check authenticity
                    </button>
                    <p class="verify-note">CertChain queries the live blockchain smart contract to verify credentials with cryptographic certainty.</p>
                </div>
            </div>

            <!-- SPINNER -->
            <div class="spinner-wrap" id="loading" role="status" aria-live="polite">
                <div class="spinner" aria-hidden="true"></div>
                <span style="font-size:14px;color:var(--text-2);">Querying the live blockchain registry...</span>
            </div>

            <div id="verification-status" class="sr-only" aria-live="polite"></div>

            <!-- RESULT: VALID -->
            <div class="card result" id="result-valid" data-result-state="valid">
                <div class="result-header valid">
                    <div class="result-icon valid" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <path d="M20 6 9 17l-5-5"/>
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div class="result-title valid">Valid certificate</div>
                        <div class="result-subtitle">Matches Ethereum Sepolia smart contract and local records.</div>
                    </div>
                    <span class="badge badge-success"><span class="badge-dot"></span>Valid</span>
                </div>
                <div class="result-body">
                    <div class="trust-grid">
                        <div class="trust-item"><div class="trust-key">Student name</div><div class="trust-val" id="valid-student"></div></div>
                        <div class="trust-item"><div class="trust-key">Issuer</div><div class="trust-val" id="valid-issuer"></div></div>
                        <div class="trust-item"><div class="trust-key">Certificate status</div><div class="trust-val" id="valid-status"></div></div>
                        <div class="trust-item"><div class="trust-key">Checked at</div><div class="trust-val muted" id="valid-checked-at"></div></div>
                        <div class="trust-item"><div class="trust-key">Source</div><div class="trust-val muted" id="valid-source"></div></div>
                        <div class="trust-item"><div class="trust-key">Certificate ID</div><div class="trust-val" id="valid-cert-id"></div></div>
                    </div>
                    <details class="proof-details">
                        <summary>Proof details</summary>
                        <div class="proof-body">
                            <div class="proof-row"><div class="proof-label">Record fingerprint</div><div class="proof-value" id="valid-proof-fingerprint"></div></div>
                            <div class="proof-row"><div class="proof-label">Proof source</div><div class="proof-value" id="valid-proof-source"></div></div>
                        </div>
                    </details>
                </div>
            </div>

            <!-- RESULT: INVALID -->
            <div class="card result" id="result-invalid" data-result-state="invalid">
                <div class="result-header invalid">
                    <div class="result-icon invalid" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div class="result-title invalid">Invalid certificate</div>
                        <div class="result-subtitle" id="invalid-reason">No official record matched this identifier.</div>
                    </div>
                    <span class="badge badge-error"><span class="badge-dot"></span>Invalid</span>
                </div>
                <div class="result-body">
                    <div class="trust-grid">
                        <div class="trust-item"><div class="trust-key">Certificate ID checked</div><div class="trust-val" id="invalid-cert-id"></div></div>
                        <div class="trust-item"><div class="trust-key">Certificate status</div><div class="trust-val">No matching issued record</div></div>
                        <div class="trust-item"><div class="trust-key">Checked at</div><div class="trust-val muted" id="invalid-checked-at"></div></div>
                        <div class="trust-item"><div class="trust-key">Source</div><div class="trust-val muted" id="invalid-source"></div></div>
                    </div>
                    <details class="proof-details">
                        <summary>Proof details</summary>
                        <div class="proof-body">
                            <div class="proof-row"><div class="proof-label">Submitted value</div><div class="proof-value" id="invalid-proof-fingerprint"></div></div>
                            <div class="proof-row"><div class="proof-label">Result source</div><div class="proof-value" id="invalid-proof-source"></div></div>
                        </div>
                    </details>
                </div>
            </div>

            <!-- RESULT: UNAVAILABLE -->
            <div class="card result" id="result-unavailable" data-result-state="unavailable">
                <div class="result-header unavailable">
                    <div class="result-icon unavailable" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.6">
                            <path d="M12 9v4M12 17h.01"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div class="result-title unavailable">Unable to verify</div>
                        <div class="result-subtitle" id="unavailable-reason">The verification service is temporarily unavailable.</div>
                    </div>
                    <span class="badge badge-warning"><span class="badge-dot"></span>Unable</span>
                </div>
                <div class="result-body">
                    <div class="trust-grid">
                        <div class="trust-item"><div class="trust-key">Certificate ID checked</div><div class="trust-val" id="unavailable-cert-id"></div></div>
                        <div class="trust-item"><div class="trust-key">Certificate status</div><div class="trust-val">Not confirmed</div></div>
                        <div class="trust-item"><div class="trust-key">Checked at</div><div class="trust-val muted" id="unavailable-checked-at"></div></div>
                        <div class="trust-item"><div class="trust-key">Source</div><div class="trust-val muted" id="unavailable-source"></div></div>
                    </div>
                    <div class="action-row">
                        <button type="button" class="btn btn-primary" onclick="doVerify()">Try again</button>
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('cert-id-input').focus()">Re-enter ID</button>
                    </div>
                </div>
            </div>

            <div class="warning-box">
                Always make sure this page is opened from the official CertChain verification domain.
                A QR code is only a shortcut to the verification page; the actual trust comes from the official system record and proof fingerprint.
            </div>

        </div>
    </div>

    <!-- AJAX LOGIC -->
    <script>
        const verifyEndpoint = "<?php echo e(route('public.verify.check')); ?>";

        function getQueryParam(name) {
            return new URLSearchParams(window.location.search).get(name);
        }

        function formatCheckTime(date = new Date()) {
            return new Intl.DateTimeFormat(undefined, {
                year: 'numeric',
                month: 'short',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit'
            }).format(date);
        }

        function setText(id, value, fallback = 'Not provided') {
            const el = document.getElementById(id);
            if (!el) return;
            el.textContent = value || fallback;
        }

        function readPath(obj, paths) {
            for (const path of paths) {
                const value = path.split('.').reduce((acc, key) => acc && acc[key], obj);
                if (value !== undefined && value !== null && value !== '') return value;
            }
            return '';
        }

        function hideResults() {
            document.querySelectorAll('.result').forEach(result => result.classList.remove('show'));
            document.getElementById('loading').classList.remove('show');
        }

        function announce(message) {
            setText('verification-status', message, '');
        }

        function setBusy(isBusy) {
            const btn = document.getElementById('verify-btn');
            btn.disabled = isBusy;
            btn.setAttribute('aria-busy', isBusy ? 'true' : 'false');
        }

        function showResult(id, announcement) {
            hideResults();
            document.getElementById(id).classList.add('show');
            announce(announcement);
        }

        function normalizeData(data, identifier) {
            const checkedAt = readPath(data, ['checked_at', 'verified_at', 'timestamp']) || formatCheckTime();
            return {
                certificateId: readPath(data, ['certificate_id', 'certificate.id', 'id']) || identifier,
                student: readPath(data, ['student.name', 'student_name', 'studentName', 'name']) || 'Confirmed by issuing record',
                issuer: readPath(data, ['issuer.name', 'issued_by', 'issuer', 'institution', 'university']) || 'Official issuing institution',
                status: readPath(data, ['certificate.status', 'status', 'certificate_status']) || 'Issued',
                checkedAt,
                source: readPath(data, ['source', 'verification_source']) || 'CertChain verification service',
                proofFingerprint: readPath(data, ['proof_fingerprint', 'keccak256_hash', 'hash', 'tx_hash', 'transaction_hash']) || identifier,
                message: readPath(data, ['message', 'reason', 'error'])
            };
        }

        function renderValid(data, identifier) {
            const normalized = normalizeData(data, identifier);
            setText('valid-student', normalized.student);
            setText('valid-issuer', normalized.issuer);
            setText('valid-status', normalized.status);
            setText('valid-checked-at', normalized.checkedAt);
            setText('valid-source', normalized.source);
            setText('valid-cert-id', normalized.certificateId);
            setText('valid-proof-fingerprint', normalized.proofFingerprint);
            setText('valid-proof-source', normalized.source);
            showResult('result-valid', 'Valid certificate. Official record matched.');
        }

        function renderInvalid(data, identifier) {
            const normalized = normalizeData(data || {}, identifier);
            setText('invalid-reason', normalized.message || 'This ID does not match an issued certificate record.', '');
            setText('invalid-cert-id', normalized.certificateId);
            setText('invalid-checked-at', normalized.checkedAt);
            setText('invalid-source', normalized.source || 'CertChain verification service');
            setText('invalid-proof-fingerprint', normalized.proofFingerprint);
            setText('invalid-proof-source', normalized.source || 'Official record lookup');
            showResult('result-invalid', 'Invalid certificate. No official record matched.');
        }

        function renderUnavailable(identifier, reason) {
            const checkedAt = formatCheckTime();
            setText('unavailable-reason', reason || 'The verification service did not return a confirmed result. No authenticity decision was made.', '');
            setText('unavailable-cert-id', identifier);
            setText('unavailable-checked-at', checkedAt);
            showResult('result-unavailable', 'Unable to verify. No authenticity decision was made.');
        }

        async function doVerify() {
            const input = document.getElementById('cert-id-input');
            const identifier = input.value.trim();

            if (!identifier) {
                input.focus();
                announce('Please enter a certificate ID before checking authenticity.');
                return;
            }

            hideResults();
            document.getElementById('loading').classList.add('show');
            setBusy(true);
            announce('Checking the official certificate record.');

            try {
                const response = await fetch(verifyEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({ identifier })
                });

                if (!response.ok) {
                    throw new Error('The verification service is not available right now.');
                }

                const data = await response.json();

                if (data.valid === true || data.status === 'valid') {
                    renderValid(data, identifier);
                } else if (data.valid === false || data.status === 'invalid') {
                    renderInvalid(data, identifier);
                } else {
                    renderUnavailable(identifier, 'The verification service responded, but did not confirm a valid or invalid result.');
                }
            } catch (error) {
                renderUnavailable(identifier, error.message || 'We could not reach the verification service. Try again or ask the issuing office to confirm the record.');
            } finally {
                document.getElementById('loading').classList.remove('show');
                setBusy(false);
            }
        }

        function initVerifyFromQuery() {
            const queryParam = getQueryParam('identifier') || getQueryParam('hash') || getQueryParam('q');
            if (!queryParam) return;

            document.getElementById('cert-id-input').value = queryParam;
            doVerify();
        }

        document.getElementById('cert-id-input').addEventListener('keydown', e => {
            if (e.key === 'Enter') doVerify();
        });

        document.addEventListener('DOMContentLoaded', () => {
            const serverIdentifier = <?php echo json_encode($identifier ?? null, 15, 512) ?>;
            if (serverIdentifier) {
                document.getElementById('cert-id-input').value = serverIdentifier;
                doVerify();
            } else {
                initVerifyFromQuery();
            }
        });
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\certchain11\CertChain\CertChain\CertChain\resources\views/public/verify-certificate.blade.php ENDPATH**/ ?>