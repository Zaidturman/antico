<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سجل الدوام — Antico</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800;900&family=Tajawal:wght@400;500;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --ink: #14171c;
            --panel: #1c2129;
            --panel-2: #232a34;
            --line: #333c49;
            --text: #ece7db;
            --muted: #8b93a1;
            --brass: #c9a03d;
            --brass-dim: #7a6427;
            --teal: #3e6e71;
            --stamp: #b5483f;
            --radius: 14px;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--ink);
            background-image:
                radial-gradient(circle at 15% 8%, rgba(201, 160, 61, 0.06), transparent 40%),
                radial-gradient(circle at 90% 85%, rgba(62, 110, 113, 0.08), transparent 45%);
            color: var(--text);
            font-family: 'Tajawal', sans-serif;
            min-height: 100vh;
            padding-bottom: 40px;
        }

        h1,
        h2,
        h3,
        .display {
            font-family: 'Cairo', sans-serif;
        }

        .tabular {
            font-variant-numeric: tabular-nums;
        }

        .topbar {
            padding: 22px 18px 14px;
            text-align: center;
        }

        .topbar .brand {
            font-family: 'Cairo', sans-serif;
            font-weight: 900;
            font-size: 22px;
            letter-spacing: .5px;
            color: var(--brass);
        }

        .topbar .brand span {
            color: var(--text);
            font-weight: 600;
            font-size: 14px;
            display: block;
            margin-top: 2px;
            opacity: .7;
        }

        .tabs {
            display: flex;
            max-width: 480px;
            margin: 16px auto 0;
            padding: 0 16px;
            gap: 8px;
        }

        .tab-btn {
            flex: 1;
            padding: 11px 6px;
            background: var(--panel);
            border: 1px solid var(--line);
            color: var(--muted);
            border-radius: 10px;
            font-family: 'Tajawal', sans-serif;
            font-weight: 700;
            font-size: 14.5px;
            cursor: pointer;
            transition: .18s;
        }

        .tab-btn.active {
            background: var(--brass);
            color: #20180a;
            border-color: var(--brass);
        }

        .view {
            max-width: 480px;
            margin: 0 auto;
            padding: 18px 16px 10px;
            display: none;
        }

        .view.active {
            display: block;
        }

        .timecard {
            position: relative;
            background: linear-gradient(180deg, var(--panel), var(--panel-2));
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 22px 20px 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .35);
        }

        .timecard::before {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            height: 14px;
            background-image: radial-gradient(circle, var(--ink) 3.5px, transparent 3.6px);
            background-size: 20px 14px;
            background-position: 10px 0;
        }

        .tc-date-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 10px;
            padding-bottom: 14px;
            border-bottom: 1px dashed var(--line);
        }

        .tc-date-row .dayname {
            font-size: 15px;
            color: var(--brass);
            font-weight: 700;
        }

        .tc-date-row .fulldate {
            font-size: 13px;
            color: var(--muted);
            margin-top: 2px;
        }

        .tc-date-row .hours-preview {
            font-family: 'Cairo', sans-serif;
            font-weight: 900;
            font-size: 28px;
            color: var(--text);
            text-align: left;
        }

        .tc-date-row .hours-preview small {
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
            display: block;
            text-align: left;
        }

        .stamp {
            position: absolute;
            top: 58px;
            left: 50%;
            transform: translateX(-50%) rotate(-14deg);
            border: 3px solid var(--stamp);
            color: var(--stamp);
            font-family: 'Cairo', sans-serif;
            font-weight: 900;
            font-size: 26px;
            padding: 6px 22px;
            border-radius: 8px;
            opacity: .88;
            letter-spacing: 2px;
            pointer-events: none;
            display: none;
        }

        .mode-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            margin: 16px 0 6px;
        }

        .mode-btn {
            padding: 9px 2px;
            font-size: 12.5px;
            font-family: 'Tajawal', sans-serif;
            font-weight: 700;
            background: var(--ink);
            border: 1px solid var(--line);
            color: var(--muted);
            border-radius: 8px;
            cursor: pointer;
            transition: .15s;
        }

        .mode-btn.active {
            background: var(--teal);
            border-color: var(--teal);
            color: #eef7f7;
        }

        .mode-btn.active[data-mode="off"] {
            background: var(--stamp);
            border-color: var(--stamp);
        }

        .shift-block {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            display: none;
        }

        .shift-block.show {
            display: block;
        }

        .shift-title {
            font-size: 13.5px;
            color: var(--brass);
            font-weight: 700;
            margin-bottom: 10px;
        }

        .field-row {
            display: flex;
            gap: 10px;
        }

        .field {
            flex: 1;
        }

        .field label {
            display: block;
            font-size: 11.5px;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .field input[type="time"] {
            width: 100%;
            background: var(--ink);
            border: 1px solid var(--line);
            color: var(--text);
            padding: 10px 8px;
            border-radius: 8px;
            font-family: 'Tajawal', sans-serif;
            font-size: 15px;
            font-variant-numeric: tabular-nums;
            direction: ltr;
            text-align: center;
        }

        .field input[type="time"]:focus {
            outline: 2px solid var(--brass);
            border-color: var(--brass);
        }

        .field.hidden {
            display: none;
        }

        .shift-hours {
            font-size: 12px;
            color: var(--muted);
            margin-top: 6px;
            text-align: left;
        }

        .save-btn {
            width: 100%;
            margin-top: 20px;
            padding: 13px;
            background: var(--brass);
            color: #20180a;
            border: none;
            border-radius: 10px;
            font-family: 'Cairo', sans-serif;
            font-weight: 800;
            font-size: 15px;
            cursor: pointer;
        }

        .save-btn:active {
            transform: translateY(1px);
        }

        .save-toast {
            text-align: center;
            font-size: 12.5px;
            color: var(--teal);
            margin-top: 10px;
            height: 14px;
            opacity: 0;
            transition: opacity .3s;
        }

        .save-toast.show {
            opacity: 1;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 16px;
            margin-bottom: 14px;
        }

        .card h3 {
            margin: 0 0 12px;
            font-size: 14.5px;
            color: var(--brass);
            font-weight: 700;
        }

        .wage-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .wage-row input {
            flex: 1;
            background: var(--ink);
            border: 1px solid var(--line);
            color: var(--text);
            padding: 10px;
            border-radius: 8px;
            font-size: 15px;
            font-family: 'Tajawal', sans-serif;
        }

        .wage-row span {
            color: var(--muted);
            font-size: 13px;
        }

        .month-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .month-nav button {
            background: var(--panel-2);
            border: 1px solid var(--line);
            color: var(--text);
            width: 34px;
            height: 34px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .month-nav .label {
            font-family: 'Cairo', sans-serif;
            font-weight: 800;
            font-size: 16px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 14px;
        }

        .stat {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 12px;
            text-align: center;
        }

        .stat .num {
            font-family: 'Cairo', sans-serif;
            font-weight: 900;
            font-size: 20px;
            color: var(--brass);
        }

        .stat .lbl {
            font-size: 11px;
            color: var(--muted);
            margin-top: 2px;
        }

        .ledger {
            border: 1px solid var(--line);
            border-radius: var(--radius);
            overflow: hidden;
        }

        .ledger-row {
            display: grid;
            grid-template-columns: 52px 1fr 60px;
            align-items: center;
            padding: 10px 12px;
            border-bottom: 1px solid var(--line);
            background: var(--panel);
            cursor: pointer;
            font-size: 13px;
        }

        .ledger-row:last-child {
            border-bottom: none;
        }

        .ledger-row:nth-child(even) {
            background: var(--panel-2);
        }

        .ledger-row.today-row {
            outline: 1px solid var(--brass);
            outline-offset: -1px;
        }

        .ledger-row .d {
            color: var(--muted);
            font-size: 11.5px;
        }

        .ledger-row .d b {
            display: block;
            color: var(--text);
            font-size: 14px;
            font-family: 'Cairo', sans-serif;
        }

        .ledger-row .mid .times {
            font-size: 12px;
            color: var(--text);
            font-variant-numeric: tabular-nums;
        }

        .ledger-row .mid .off-tag {
            color: var(--stamp);
            font-weight: 700;
            font-size: 12.5px;
        }

        .ledger-row .h {
            text-align: left;
            font-family: 'Cairo', sans-serif;
            font-weight: 800;
            font-size: 14px;
            color: var(--brass);
        }

        .ledger-row .h small {
            display: block;
            font-family: 'Tajawal', sans-serif;
            font-weight: 400;
            font-size: 10px;
            color: var(--muted);
        }

        .export-btn {
            width: 100%;
            margin-top: 14px;
            padding: 11px;
            background: transparent;
            border: 1px solid var(--brass-dim);
            color: var(--brass);
            border-radius: 10px;
            font-family: 'Tajawal', sans-serif;
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .6);
            display: none;
            align-items: flex-end;
            justify-content: center;
            z-index: 50;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-sheet {
            width: 100%;
            max-width: 480px;
            background: var(--ink);
            border-radius: 18px 18px 0 0;
            max-height: 88vh;
            overflow-y: auto;
            padding: 16px 16px 22px;
            border-top: 1px solid var(--line);
        }

        .modal-sheet .close-x {
            display: block;
            width: 36px;
            height: 4px;
            background: var(--line);
            border-radius: 2px;
            margin: 0 auto 14px;
            border: none;
            cursor: pointer;
        }

        @media (prefers-reduced-motion:reduce) {
            * {
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="topbar">
        <div class="brand">Antico<span>سجل ساعات الدوام</span></div>
    </div>

    <div class="tabs">
        <button class="tab-btn active" data-tab="today">اليوم</button>
        <button class="tab-btn" data-tab="history">السجل والتقرير</button>
    </div>

    <!-- ===== TODAY VIEW ===== -->
    <div class="view active" id="view-today">
        <div class="timecard" id="timecard">
            <div class="stamp" id="stamp">عطلة</div>
            <div class="tc-date-row">
                <div>
                    <div class="dayname" id="tc-dayname">—</div>
                    <div class="fulldate" id="tc-fulldate">—</div>
                </div>
                <div class="hours-preview tabular" id="tc-hours">٠٫٠<small>ساعة اليوم</small></div>
            </div>

            <div class="mode-row" id="mode-row">
                <button class="mode-btn" data-mode="off">عطلة</button>
                <button class="mode-btn" data-mode="morning">صباحي</button>
                <button class="mode-btn" data-mode="evening">مسائي</button>
                <button class="mode-btn" data-mode="both">صباحي ومسائي</button>
            </div>

            <div class="shift-block" id="block-morning">
                <div class="shift-title">الشفت الصباحي</div>
                <div class="field-row">
                    <div class="field">
                        <label>وقت البدء</label>
                        <input type="time" id="m-start">
                    </div>
                    <div class="field hidden" id="m-end-field">
                        <label>وقت الانتهاء</label>
                        <input type="time" id="m-end">
                    </div>
                </div>
                <div class="shift-hours" id="m-hours"></div>
            </div>

            <div class="shift-block" id="block-evening">
                <div class="shift-title">الشفت المسائي</div>
                <div class="field-row">
                    <div class="field">
                        <label>وقت البدء</label>
                        <input type="time" id="e-start">
                    </div>
                    <div class="field hidden" id="e-end-field">
                        <label>وقت الانتهاء</label>
                        <input type="time" id="e-end">
                    </div>
                </div>
                <div class="shift-hours" id="e-hours"></div>
            </div>

            <button class="save-btn" id="save-today-btn">حفظ اليوم</button>
            <div class="save-toast" id="save-toast">تم الحفظ ✓</div>
        </div>
    </div>

    <!-- ===== HISTORY VIEW ===== -->
    <div class="view" id="view-history">
        <div class="card">
            <h3>أجر الساعة</h3>
            <div class="wage-row">
                <input type="number" id="wage-input" placeholder="0" min="0" step="0.01">
                <span>لكل ساعة</span>
            </div>
        </div>

        <div class="month-nav">
            <button id="prev-month">‹</button>
            <div class="label" id="month-label">—</div>
            <button id="next-month">›</button>
        </div>

        <!-- ===== بطاقة الدفع الجديدة ===== -->
        <div class="card" id="payroll-card">
            <h3>حالة الدفع لهذا الشهر</h3>
            <div style="display:flex; align-items:center; gap:15px; flex-wrap:wrap;">
                <label style="display:flex; align-items:center; gap:6px; cursor:pointer; font-size:14px;">
                    <input type="checkbox" id="is-paid-checkbox"> ✅ تم الدفع
                </label>
                <div style="display:flex; align-items:center; gap:6px;">
                    <span style="color:var(--muted); font-size:13px;">المبلغ المقبوض:</span>
                    <input type="number" id="amount-received-input" placeholder="0.00" min="0" step="0.01"
                        style="width:130px; background:var(--ink); border:1px solid var(--line); color:var(--text); padding:8px; border-radius:8px; font-size:14px;">
                    <span style="color:var(--muted); font-size:13px;">ج.م</span>
                </div>
                <button id="save-payroll-btn" class="save-btn"
                    style="width:auto; padding:8px 24px; margin-top:0; font-size:13px;">حفظ</button>
            </div>
            <div id="payroll-toast"
                style="color:var(--teal); font-size:12px; margin-top:8px; opacity:0; transition:opacity .3s;">تم حفظ
                حالة الدفع ✓</div>
        </div>

        <div class="summary-grid">
            <div class="stat">
                <div class="num tabular" id="s-hours">٠</div>
                <div class="lbl">إجمالي الساعات</div>
            </div>
            <div class="stat">
                <div class="num tabular" id="s-salary">٠</div>
                <div class="lbl">إجمالي الأجر</div>
            </div>
            <div class="stat">
                <div class="num tabular" id="s-workdays">٠</div>
                <div class="lbl">أيام عمل</div>
            </div>
            <div class="stat">
                <div class="num tabular" id="s-offdays">٠</div>
                <div class="lbl">أيام عطلة</div>
            </div>
        </div>

        <div class="ledger" id="ledger"></div>

        <button class="export-btn" id="export-btn">تصدير تقرير الشهر (CSV)</button>
    </div>

    <!-- ===== EDIT MODAL ===== -->
    <div class="modal-overlay" id="modal-overlay">
        <div class="modal-sheet">
            <button class="close-x" id="modal-close"></button>
            <div class="timecard" id="modal-timecard" style="box-shadow:none;">
                <div class="stamp" id="modal-stamp">عطلة</div>
                <div class="tc-date-row">
                    <div>
                        <div class="dayname" id="modal-dayname">—</div>
                        <div class="fulldate" id="modal-fulldate">—</div>
                    </div>
                    <div class="hours-preview tabular" id="modal-hours">٠٫٠<small>ساعة</small></div>
                </div>
                <div class="mode-row" id="modal-mode-row">
                    <button class="mode-btn" data-mode="off">عطلة</button>
                    <button class="mode-btn" data-mode="morning">صباحي</button>
                    <button class="mode-btn" data-mode="evening">مسائي</button>
                    <button class="mode-btn" data-mode="both">صباحي ومسائي</button>
                </div>
                <div class="shift-block" id="modal-block-morning">
                    <div class="shift-title">الشفت الصباحي</div>
                    <div class="field-row">
                        <div class="field"><label>وقت البدء</label><input type="time" id="modal-m-start"></div>
                        <div class="field hidden" id="modal-m-end-field"><label>وقت الانتهاء</label><input
                                type="time" id="modal-m-end"></div>
                    </div>
                    <div class="shift-hours" id="modal-m-hours"></div>
                </div>
                <div class="shift-block" id="modal-block-evening">
                    <div class="shift-title">الشفت المسائي</div>
                    <div class="field-row">
                        <div class="field"><label>وقت البدء</label><input type="time" id="modal-e-start"></div>
                        <div class="field hidden" id="modal-e-end-field"><label>وقت الانتهاء</label><input
                                type="time" id="modal-e-end"></div>
                    </div>
                    <div class="shift-hours" id="modal-e-hours"></div>
                </div>
                <button class="save-btn" id="modal-save-btn">حفظ التعديل</button>
            </div>
        </div>
    </div>

    <script>
        "use strict";

        // ====== تعريف API_BASE كمتغير عمومي ======
        // غيّر الرابط حسب عنوان الخادم الفعلي (يفضل HTTPS بعد تفعيل SSL)
        const API_BASE = 'https://zaid-70004.wasmer.app/api'; // غيّر إلى https:// بعد تفعيل SSL

        // ====== Helpers ======
        function pad(n) {
            return n < 10 ? "0" + n : "" + n;
        }

        function toKey(d) {
            return d.getFullYear() + "-" + pad(d.getMonth() + 1) + "-" + pad(d.getDate());
        }

        function fmtNum(n) {
            var r = Math.round(n * 100) / 100;
            return (r % 1 === 0) ? String(r) : r.toFixed(2).replace(/0$/, "");
        }

        function timeToMinutes(t) {
            if (!t) return null;
            var parts = t.split(":");
            return parseInt(parts[0], 10) * 60 + parseInt(parts[1], 10);
        }

        function diffHours(start, end) {
            var a = timeToMinutes(start),
                b = timeToMinutes(end);
            if (a === null || b === null) return 0;
            var diff = b - a;
            if (diff < 0) diff += 24 * 60;
            return diff / 60;
        }

        var DAY_NAMES = ["الأحد", "الإثنين", "الثلاثاء", "الأربعاء", "الخميس", "الجمعة", "السبت"];
        var MONTH_NAMES = ["يناير", "فبراير", "مارس", "أبريل", "مايو", "يونيو", "يوليو", "أغسطس", "سبتمبر", "أكتوبر",
            "نوفمبر", "ديسمبر"
        ];

        // ====== API functions ======
        let allDays = {};
        let currentSummary = null;
        let currentMonthYear = {
            year: 0,
            month: 0
        };

        async function fetchMonthData(year, month) {
            const url = `${API_BASE}/work-days?year=${year}&month=${month}`;
            const res = await fetch(url);
            if (!res.ok) throw new Error('فشل جلب بيانات الشهر');
            const data = await res.json();
            const days = data.days;
            const summary = data.summary;
            const newDays = {};
            for (let date in days) {
                let entry = days[date];
                newDays[date] = {
                    mode: entry.mode,
                    mStart: entry.m_start,
                    mEnd: entry.m_end,
                    eStart: entry.e_start,
                    eEnd: entry.e_end
                };
            }
            allDays = newDays;
            currentSummary = summary;
            currentMonthYear = {
                year,
                month
            };
            return {
                days: newDays,
                summary
            };
        }

        async function saveDay(date, entry) {
            const payload = {
                mode: entry.mode,
                m_start: entry.mStart || null,
                m_end: entry.mEnd || null,
                e_start: entry.eStart || null,
                e_end: entry.eEnd || null
            };
            const url = `${API_BASE}/work-days/${date}`;
            const res = await fetch(url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            if (!res.ok) throw new Error('فشل حفظ اليوم');
            allDays[date] = {
                mode: entry.mode,
                mStart: entry.mStart,
                mEnd: entry.mEnd,
                eStart: entry.eStart,
                eEnd: entry.eEnd
            };
            if (currentMonthYear.year && currentMonthYear.month) {
                await fetchMonthData(currentMonthYear.year, currentMonthYear.month);
            }
        }

        async function fetchWage() {
            const res = await fetch(`${API_BASE}/settings`);
            if (!res.ok) throw new Error('فشل جلب الأجر');
            const data = await res.json();
            return data.hourly_wage || 0;
        }

        async function updateWage(wage) {
            const res = await fetch(`${API_BASE}/settings`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    hourly_wage: wage
                })
            });
            if (!res.ok) throw new Error('فشل تحديث الأجر');
        }

        // ====== PAYROLL APIs ======
        async function fetchPayroll(year, month) {
            const res = await fetch(`${API_BASE}/payroll/${year}/${month}`);
            if (!res.ok) throw new Error('فشل جلب حالة الدفع');
            return await res.json();
        }

        async function savePayroll(year, month, isPaid, amountReceived) {
            const res = await fetch(`${API_BASE}/payroll/${year}/${month}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    is_paid: isPaid,
                    amount_received: amountReceived ? parseFloat(amountReceived) : null
                })
            });
            if (!res.ok) throw new Error('فشل حفظ حالة الدفع');
            return await res.json();
        }

        // ====== Form Controller (today & modal) ======
        function FormController(prefix) {
            var p = prefix ? prefix + "-" : "";
            var el = function(id) {
                return document.getElementById(p + id);
            };
            var self = this;
            self.mode = "off";
            self.date = null;

            var modeRow = document.getElementById(p ? "modal-mode-row" : "mode-row");
            var blockM = el("block-morning");
            var blockE = el("block-evening");
            var stampEl = document.getElementById(p ? "modal-stamp" : "stamp");
            var hoursEl = document.getElementById(p ? "modal-hours" : "tc-hours");
            var dayNameEl = document.getElementById(p ? "modal-dayname" : "tc-dayname");
            var fullDateEl = document.getElementById(p ? "modal-fulldate" : "tc-fulldate");

            var mStart = el("m-start"),
                mEnd = el("m-end"),
                mEndField = el("m-end-field"),
                mHours = el("m-hours");
            var eStart = el("e-start"),
                eEnd = el("e-end"),
                eEndField = el("e-end-field"),
                eHours = el("e-hours");

            function setMode(mode) {
                self.mode = mode;
                Array.prototype.forEach.call(modeRow.querySelectorAll(".mode-btn"), function(btn) {
                    btn.classList.toggle("active", btn.dataset.mode === mode);
                });
                blockM.classList.toggle("show", mode === "morning" || mode === "both");
                blockE.classList.toggle("show", mode === "evening" || mode === "both");
                stampEl.style.display = mode === "off" ? "block" : "none";
                refreshTotal();
            }

            modeRow.addEventListener("click", function(ev) {
                var btn = ev.target.closest(".mode-btn");
                if (!btn) return;
                setMode(btn.dataset.mode);
            });

            function wireShift(startInput, endInput, endField, hoursLabel) {
                startInput.addEventListener("input", function() {
                    endField.classList.toggle("hidden", !startInput.value);
                    if (!startInput.value) {
                        endInput.value = "";
                    }
                    refreshShift(startInput, endInput, hoursLabel);
                    refreshTotal();
                });
                endInput.addEventListener("input", function() {
                    refreshShift(startInput, endInput, hoursLabel);
                    refreshTotal();
                });
            }

            function refreshShift(startInput, endInput, hoursLabel) {
                if (startInput.value && endInput.value) {
                    var h = diffHours(startInput.value, endInput.value);
                    hoursLabel.textContent = h > 0 ? (fmtNum(h) + " ساعة") : "تحقق من الأوقات";
                } else {
                    hoursLabel.textContent = "";
                }
            }
            wireShift(mStart, mEnd, mEndField, mHours);
            wireShift(eStart, eEnd, eEndField, eHours);

            function refreshTotal() {
                var total = 0;
                if (self.mode === "morning" || self.mode === "both") {
                    if (mStart.value && mEnd.value) total += diffHours(mStart.value, mEnd.value);
                }
                if (self.mode === "evening" || self.mode === "both") {
                    if (eStart.value && eEnd.value) total += diffHours(eStart.value, eEnd.value);
                }
                hoursEl.innerHTML = fmtNum(total) + '<small>ساعة ' + (p ? "" : "اليوم") + '</small>';
            }

            self.loadDate = async function(date) {
                self.date = date;
                dayNameEl.textContent = DAY_NAMES[date.getDay()];
                fullDateEl.textContent = date.getDate() + " " + MONTH_NAMES[date.getMonth()] + " " + date
                    .getFullYear();

                const key = toKey(date);
                const year = date.getFullYear();
                const month = date.getMonth() + 1;
                if (!allDays[key] && (currentMonthYear.year !== year || currentMonthYear.month !== month)) {
                    await fetchMonthData(year, month);
                }
                let entry = allDays[key] || null;

                mStart.value = "";
                mEnd.value = "";
                eStart.value = "";
                eEnd.value = "";
                mEndField.classList.add("hidden");
                eEndField.classList.add("hidden");
                mHours.textContent = "";
                eHours.textContent = "";

                if (entry && entry.mode && entry.mode !== "off") {
                    if (entry.mStart) {
                        mStart.value = entry.mStart;
                        mEndField.classList.remove("hidden");
                    }
                    if (entry.mEnd) mEnd.value = entry.mEnd;
                    if (entry.eStart) {
                        eStart.value = entry.eStart;
                        eEndField.classList.remove("hidden");
                    }
                    if (entry.eEnd) eEnd.value = entry.eEnd;
                    refreshShift(mStart, mEnd, mHours);
                    refreshShift(eStart, eEnd, eHours);
                    setMode(entry.mode);
                } else {
                    setMode("off");
                }
            };

            self.getEntry = function() {
                return {
                    mode: self.mode,
                    mStart: mStart.value || null,
                    mEnd: mEnd.value || null,
                    eStart: eStart.value || null,
                    eEnd: eEnd.value || null
                };
            };

            return self;
        }

        // ====== INSTANCES ======
        var todayForm = new FormController("");
        var modalForm = new FormController("modal");

        // ====== TABS ======
        var tabBtns = document.querySelectorAll(".tab-btn");
        var views = {
            today: document.getElementById("view-today"),
            history: document.getElementById("view-history")
        };
        tabBtns.forEach(function(btn) {
            btn.addEventListener("click", function() {
                tabBtns.forEach(function(b) {
                    b.classList.remove("active");
                });
                btn.classList.add("active");
                Object.keys(views).forEach(function(k) {
                    views[k].classList.toggle("active", k === btn.dataset.tab);
                });
                if (btn.dataset.tab === "history") renderHistory();
            });
        });

        // ====== TODAY ======
        var TODAY = new Date();

        document.getElementById("save-today-btn").addEventListener("click", async function() {
            try {
                const entry = todayForm.getEntry();
                await saveDay(toKey(TODAY), entry);
                await todayForm.loadDate(TODAY);
                var toast = document.getElementById("save-toast");
                toast.classList.add("show");
                setTimeout(function() {
                    toast.classList.remove("show");
                }, 1600);
                if (currentMonthYear.year === TODAY.getFullYear() && currentMonthYear.month === TODAY
                    .getMonth() + 1) {
                    renderHistory();
                }
            } catch (e) {
                alert("حدث خطأ: " + e.message);
            }
        });

        // ====== HISTORY ======
        var viewMonth = new Date(TODAY.getFullYear(), TODAY.getMonth(), 1);
        var wageInput = document.getElementById("wage-input");

        // تحميل الأجر من الخادم
        (async function initWage() {
            try {
                const wage = await fetchWage();
                wageInput.value = wage || "";
            } catch (e) {
                console.error(e);
            }
        })();

        wageInput.addEventListener("input", async function() {
            try {
                const val = parseFloat(this.value);
                if (!isNaN(val)) {
                    await updateWage(val);
                }
            } catch (e) {
                alert("فشل تحديث الأجر: " + e.message);
            }
        });

        document.getElementById("prev-month").addEventListener("click", function() {
            viewMonth.setMonth(viewMonth.getMonth() - 1);
            renderHistory();
        });
        document.getElementById("next-month").addEventListener("click", function() {
            viewMonth.setMonth(viewMonth.getMonth() + 1);
            renderHistory();
        });

        async function renderHistory() {
            const year = viewMonth.getFullYear();
            const month = viewMonth.getMonth() + 1;
            document.getElementById("month-label").textContent = MONTH_NAMES[viewMonth.getMonth()] + " " + viewMonth
                .getFullYear();

            // جلب حالة الدفع لهذا الشهر
            try {
                const payrollData = await fetchPayroll(year, month);
                const isPaidCheckbox = document.getElementById('is-paid-checkbox');
                const amountInput = document.getElementById('amount-received-input');
                isPaidCheckbox.checked = payrollData.is_paid || false;
                amountInput.value = payrollData.amount_received || '';
            } catch (e) {
                console.warn('فشل جلب بيانات الدفع:', e);
            }

            try {
                await fetchMonthData(year, month);
                const summary = currentSummary;
                document.getElementById("s-hours").textContent = fmtNum(summary.total_hours);
                document.getElementById("s-salary").textContent = fmtNum(summary.total_salary);
                document.getElementById("s-workdays").textContent = summary.work_days;
                document.getElementById("s-offdays").textContent = summary.off_days;

                const ledger = document.getElementById("ledger");
                ledger.innerHTML = "";
                const daysInMonth = new Date(year, month, 0).getDate();
                for (var d = 1; d <= daysInMonth; d++) {
                    var date = new Date(year, month - 1, d);
                    var key = toKey(date);
                    var entry = allDays[key] || null;
                    var hours = entry ? computeEntryHours(entry) : 0;
                    var isOff = !entry || !entry.mode || entry.mode === "off";

                    var row = document.createElement("div");
                    row.className = "ledger-row" + (key === toKey(TODAY) ? " today-row" : "");
                    row.dataset.key = key;

                    var timesHtml;
                    if (isOff) {
                        timesHtml = '<span class="off-tag">عطلة</span>';
                    } else {
                        var parts = [];
                        if (entry.mStart && entry.mEnd) parts.push('<span class="times">' + entry.mStart + '–' + entry
                            .mEnd + '</span>');
                        if (entry.eStart && entry.eEnd) parts.push('<span class="times">' + entry.eStart + '–' + entry
                            .eEnd + '</span>');
                        timesHtml = parts.length ? parts.join(' <span style="color:var(--muted)">+</span> ') :
                            '<span class="off-tag">عطلة</span>';
                    }

                    row.innerHTML =
                        '<div class="d">' + DAY_NAMES[date.getDay()].slice(0, 3) + '<b>' + d + '</b></div>' +
                        '<div class="mid">' + timesHtml + '</div>' +
                        '<div class="h">' + (hours > 0 ? fmtNum(hours) : "٠") + '<small>' + (summary.hourly_wage > 0 &&
                            hours > 0 ? fmtNum(hours * summary.hourly_wage) : "") + '</small></div>';

                    row.addEventListener("click", function() {
                        var parts = this.dataset.key.split("-").map(Number);
                        openModal(new Date(parts[0], parts[1] - 1, parts[2]));
                    });
                    ledger.appendChild(row);
                }
            } catch (e) {
                alert("فشل تحميل التاريخ: " + e.message);
            }
        }

        function computeEntryHours(entry) {
            if (!entry || entry.mode === "off" || !entry.mode) return 0;
            var total = 0;
            if ((entry.mode === "morning" || entry.mode === "both") && entry.mStart && entry.mEnd) {
                total += diffHours(entry.mStart, entry.mEnd);
            }
            if ((entry.mode === "evening" || entry.mode === "both") && entry.eStart && entry.eEnd) {
                total += diffHours(entry.eStart, entry.eEnd);
            }
            return total;
        }

        // ====== EDIT MODAL ======
        var overlay = document.getElementById("modal-overlay");
        var currentModalDate = null;

        async function openModal(date) {
            currentModalDate = date;
            await modalForm.loadDate(date);
            overlay.classList.add("show");
        }

        function closeModal() {
            overlay.classList.remove("show");
        }
        document.getElementById("modal-close").addEventListener("click", closeModal);
        overlay.addEventListener("click", function(ev) {
            if (ev.target === overlay) closeModal();
        });

        document.getElementById("modal-save-btn").addEventListener("click", async function() {
            try {
                const entry = modalForm.getEntry();
                await saveDay(toKey(currentModalDate), entry);
                closeModal();
                if (toKey(currentModalDate) === toKey(TODAY)) {
                    await todayForm.loadDate(TODAY);
                }
                if (currentMonthYear.year === currentModalDate.getFullYear() && currentMonthYear.month ===
                    currentModalDate.getMonth() + 1) {
                    renderHistory();
                }
            } catch (e) {
                alert("حدث خطأ: " + e.message);
            }
        });

        // ====== SAVE PAYROLL ======
        document.getElementById('save-payroll-btn').addEventListener('click', async function() {
            try {
                const year = viewMonth.getFullYear();
                const month = viewMonth.getMonth() + 1;
                const isPaid = document.getElementById('is-paid-checkbox').checked;
                const amount = document.getElementById('amount-received-input').value;

                await savePayroll(year, month, isPaid, amount);

                const toast = document.getElementById('payroll-toast');
                toast.style.opacity = '1';
                setTimeout(() => {
                    toast.style.opacity = '0';
                }, 2000);
            } catch (e) {
                alert('حدث خطأ في حفظ الدفع: ' + e.message);
            }
        });

        // ====== EXPORT CSV ======
        document.getElementById("export-btn").addEventListener("click", function() {
            const year = viewMonth.getFullYear();
            const month = viewMonth.getMonth() + 1;
            const daysInMonth = new Date(year, month, 0).getDate();
            const wage = currentSummary ? currentSummary.hourly_wage : 0;
            var rows = [
                ["اليوم", "التاريخ", "بدء صباحي", "انتهاء صباحي", "بدء مسائي", "انتهاء مسائي", "الحالة",
                    "الساعات", "الأجر"
                ]
            ];
            var totalHours = 0;
            for (var d = 1; d <= daysInMonth; d++) {
                var date = new Date(year, month - 1, d);
                var key = toKey(date);
                var entry = allDays[key] || null;
                var hours = entry ? computeEntryHours(entry) : 0;
                totalHours += hours;
                var isOff = !entry || !entry.mode || entry.mode === "off";
                rows.push([
                    DAY_NAMES[date.getDay()], key,
                    entry && entry.mStart || "", entry && entry.mEnd || "",
                    entry && entry.eStart || "", entry && entry.eEnd || "",
                    isOff ? "عطلة" : "دوام",
                    hours > 0 ? fmtNum(hours) : "0",
                    hours > 0 ? fmtNum(hours * wage) : "0"
                ]);
            }
            rows.push([]);
            rows.push(["الإجمالي", "", "", "", "", "", "", fmtNum(totalHours), fmtNum(totalHours * wage)]);

            var csv = "\uFEFF" + rows.map(function(r) {
                return r.map(function(c) {
                    return '"' + String(c).replace(/"/g, '""') + '"';
                }).join(",");
            }).join("\n");

            var blob = new Blob([csv], {
                type: "text/csv;charset=utf-8;"
            });
            var url = URL.createObjectURL(blob);
            var a = document.createElement("a");
            a.href = url;
            a.download = "antico-hours-" + MONTH_NAMES[month - 1] + "-" + year + ".csv";
            a.click();
            URL.revokeObjectURL(url);
        });

        // ====== INIT ======
        (async function init() {
            try {
                await fetchMonthData(TODAY.getFullYear(), TODAY.getMonth() + 1);
                await todayForm.loadDate(TODAY);
                await renderHistory();
            } catch (e) {
                console.error("خطأ في التهيئة:", e);
                alert("فشل تحميل البيانات من الخادم. تأكد من اتصال الإنترنت ومسار API.");
            }
        })();
    </script>
</body>

</html>
