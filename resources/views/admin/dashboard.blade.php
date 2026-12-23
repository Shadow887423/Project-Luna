@extends('layouts.admin')

@section('title', 'Dashboard — Project Luna Admin')

@section('content')
    <section
        aria-labelledby="dashboard-title"
        data-live-dashboard
        data-live-url="{{ route('admin.dashboard.live') }}"
    >
        <div style="margin-bottom: 1.35rem; display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
            <div>
                <h1 id="dashboard-title" class="letter-title" style="margin-bottom: 0.25rem;">
                    Moonlight Overview
                </h1>
                <p style="margin: 0; color: rgba(232, 217, 240, 0.75); font-size: 0.92rem;">
                    Signed in as <strong>{{ Auth::guard('admin')->user()->username }}</strong>
                </p>
            </div>

            <div
                style="display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.35rem 0.78rem; border-radius: 9999px; border: 1px solid rgba(167, 243, 208, 0.32); background: rgba(16, 185, 129, 0.1); color: #A7F3D0; font-size: 0.78rem;"
                data-live-indicator
                aria-live="polite"
            >
                <span style="width: 7px; height: 7px; border-radius: 50%; background: #34D399; box-shadow: 0 0 8px #34D399; display: inline-block;" aria-hidden="true"></span>
                <span data-live-status>Live &middot; Auto-updating</span>
            </div>
        </div>

        @if (session('status'))
            <div class="luna-alert" role="status" style="margin-bottom: 1.25rem; border-color: rgba(167, 243, 208, 0.35); background: rgba(16, 185, 129, 0.12); color: #D1FAE5;">
                {{ session('status') }}
            </div>
        @endif

        <div class="admin-stats-grid">
            <article class="admin-stat-card">
                <div class="admin-stat-label">Total Confessions</div>
                <div class="admin-stat-value" data-stat="total_confessions">{{ $stats['total_confessions'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Total Responses</div>
                <div class="admin-stat-value" data-stat="total_responses">{{ $stats['total_responses'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Accepted</div>
                <div class="admin-stat-value" data-stat="accepted_responses">{{ $stats['accepted_responses'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Declined</div>
                <div class="admin-stat-value" data-stat="declined_responses">{{ $stats['declined_responses'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Needs Time</div>
                <div class="admin-stat-value" data-stat="need_time_responses">{{ $stats['need_time_responses'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Link Opens</div>
                <div class="admin-stat-value" data-visit-stat="total_opens">{{ $visitStats['total_opens'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Letter Opens</div>
                <div class="admin-stat-value" data-visit-stat="letter_opens">{{ $visitStats['letter_opens'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Unique Visitors</div>
                <div class="admin-stat-value" data-visit-stat="unique_visitors">{{ $visitStats['unique_visitors'] }}</div>
            </article>
        </div>

        <div class="admin-panel" style="margin-bottom: 1.5rem;">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; flex-wrap: wrap;">
                <div>
                    <h2 class="response-heading" style="margin: 0 0 0.25rem; font-size: 1.5rem;">
                        Link Opens &amp; Activity
                    </h2>
                    <p style="margin: 0; color: rgba(232, 217, 240, 0.72); font-size: 0.86rem;" data-last-open-text>
                        @if ($visitStats['last_open'])
                            Last opened <strong>{{ $visitStats['last_open']->opened_at?->diffForHumans() }}</strong>
                            ({{ $visitStats['last_open']->page_label }} &middot; {{ $visitStats['last_open']->opened_at?->copy()->timezone($displayTimezone)->format('M j, Y g:i A') }}).
                        @else
                            No visitor opens recorded yet. Preview bots and your own signed-in admin visits are ignored.
                        @endif
                    </p>
                </div>

                <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                    <span class="luna-badge" style="border-color: {{ $webhookConfigured ? 'rgba(167, 243, 208, 0.4)' : 'rgba(232, 217, 240, 0.22)' }}; color: {{ $webhookConfigured ? '#A7F3D0' : 'rgba(232, 217, 240, 0.68)' }};">
                        {{ $webhookConfigured ? 'Webhook Alerts On' : 'Webhook Alerts Off' }}
                    </span>

                    <form
                        method="POST"
                        action="{{ route('admin.visits.clear') }}"
                        style="margin: 0; {{ $recentVisits->isEmpty() ? 'display: none;' : '' }}"
                        data-clear-visits-form
                        onsubmit="return confirm('Clear all recorded link opens?');"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="luna-btn-ghost" style="border-color: rgba(244, 114, 148, 0.45); color: #F9A8BE;">
                            Clear History
                        </button>
                    </form>
                </div>
            </div>

            <div data-visits-container>
                @if ($recentVisits->isEmpty())
                    <p style="margin: 0; color: rgba(232, 217, 240, 0.72);">
                        Waiting for someone to open the link&hellip;
                    </p>
                @else
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Page</th>
                                    <th>Device</th>
                                    <th>Browser</th>
                                    <th>Source</th>
                                    <th>Opened At ({{ $displayTimezone === 'Asia/Manila' ? 'PHT' : $displayTimezone }})</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentVisits as $visit)
                                    <tr>
                                        <td>
                                            <span class="luna-badge {{ $visit->page === \App\Models\LinkVisit::PAGE_CONFESSION ? 'luna-badge--yes' : '' }}">
                                                {{ $visit->page_label }}
                                            </span>
                                        </td>
                                        <td>{{ $visit->device_type ?? 'Unknown' }}</td>
                                        <td>{{ $visit->browser ?? 'Unknown' }}</td>
                                        <td>{{ $visit->referrer_host ?? 'Direct' }}</td>
                                        <td>
                                            {{ $visit->opened_at?->copy()->timezone($displayTimezone)->format('M j, Y g:i A') }}
                                            <span style="color: rgba(232, 217, 240, 0.5); font-size: 0.8rem;">
                                                ({{ $visit->opened_at?->diffForHumans() }})
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="admin-panel">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; flex-wrap: wrap;">
                <h2 class="response-heading" style="margin: 0; font-size: 1.5rem;">
                    Recent Responses
                </h2>
                <a href="{{ route('admin.responses.index') }}" class="luna-btn-ghost">
                    View All Responses
                </a>
            </div>

            <div data-responses-container>
                @if ($recentResponses->isEmpty())
                    <p style="margin: 0; color: rgba(232, 217, 240, 0.72);">
                        No recipient responses have been submitted yet.
                    </p>
                @else
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Response</th>
                                    <th>Confession</th>
                                    <th>Optional Message</th>
                                    <th>Submitted</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentResponses as $item)
                                    <tr>
                                        <td>
                                            <span class="luna-badge luna-badge--{{ $item->response }}">
                                                {{ $item->response_label }}
                                            </span>
                                        </td>
                                        <td>{{ $item->confession?->title ?? 'Unknown' }}</td>
                                        <td>
                                            @if ($item->optional_message)
                                                {{ \Illuminate\Support\Str::limit($item->optional_message, 80) }}
                                            @else
                                                <span style="color: rgba(232, 217, 240, 0.45);">No message left</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->created_at?->format('M j, Y g:i A') }}</td>
                                        <td>
                                            <a href="{{ route('admin.responses.show', $item->id) }}" class="luna-btn-ghost">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <script>
        (() => {
            const root = document.querySelector('[data-live-dashboard]');
            if (!root) return;

            const liveUrl = root.dataset.liveUrl;
            const statusEl = root.querySelector('[data-live-status]');
            const lastOpenEl = root.querySelector('[data-last-open-text]');
            const clearForm = root.querySelector('[data-clear-visits-form]');
            const visitsContainer = root.querySelector('[data-visits-container]');
            const responsesContainer = root.querySelector('[data-responses-container]');

            const makeEl = (tag, className, text) => {
                const el = document.createElement(tag);
                if (className) el.className = className;
                if (text !== undefined && text !== null) el.textContent = String(text);
                return el;
            };

            const renderVisits = (visits, tzLabel) => {
                visitsContainer.replaceChildren();
                if (!visits || visits.length === 0) {
                    const p = makeEl('p', null, 'Waiting for someone to open the link…');
                    p.style.margin = '0';
                    p.style.color = 'rgba(232, 217, 240, 0.72)';
                    visitsContainer.appendChild(p);
                    if (clearForm) clearForm.style.display = 'none';
                    return;
                }

                if (clearForm) clearForm.style.display = '';
                const wrap = makeEl('div', 'admin-table-wrap');
                const table = makeEl('table', 'admin-table');
                const thead = document.createElement('thead');
                const hRow = document.createElement('tr');
                ['Page', 'Device', 'Browser', 'Source', `Opened At (${tzLabel})`].forEach((h) => {
                    hRow.appendChild(makeEl('th', null, h));
                });
                thead.appendChild(hRow);
                table.appendChild(thead);

                const tbody = document.createElement('tbody');
                visits.forEach((v) => {
                    const tr = document.createElement('tr');

                    const pageTd = document.createElement('td');
                    const badgeClass = v.page === 'confession' ? 'luna-badge luna-badge--yes' : 'luna-badge';
                    pageTd.appendChild(makeEl('span', badgeClass, v.page_label));
                    tr.appendChild(pageTd);

                    tr.appendChild(makeEl('td', null, v.device_type));
                    tr.appendChild(makeEl('td', null, v.browser));
                    tr.appendChild(makeEl('td', null, v.referrer_host));

                    const timeTd = document.createElement('td');
                    timeTd.appendChild(document.createTextNode(`${v.opened_at_formatted} `));
                    const rel = makeEl('span', null, `(${v.opened_at_human})`);
                    rel.style.color = 'rgba(232, 217, 240, 0.5)';
                    rel.style.fontSize = '0.8rem';
                    timeTd.appendChild(rel);
                    tr.appendChild(timeTd);

                    tbody.appendChild(tr);
                });

                table.appendChild(tbody);
                wrap.appendChild(table);
                visitsContainer.appendChild(wrap);
            };

            const renderResponses = (responses) => {
                responsesContainer.replaceChildren();
                if (!responses || responses.length === 0) {
                    const p = makeEl('p', null, 'No recipient responses have been submitted yet.');
                    p.style.margin = '0';
                    p.style.color = 'rgba(232, 217, 240, 0.72)';
                    responsesContainer.appendChild(p);
                    return;
                }

                const wrap = makeEl('div', 'admin-table-wrap');
                const table = makeEl('table', 'admin-table');
                const thead = document.createElement('thead');
                const hRow = document.createElement('tr');
                ['Response', 'Confession', 'Optional Message', 'Submitted', 'Details'].forEach((h) => {
                    hRow.appendChild(makeEl('th', null, h));
                });
                thead.appendChild(hRow);
                table.appendChild(thead);

                const tbody = document.createElement('tbody');
                responses.forEach((item) => {
                    const tr = document.createElement('tr');

                    const badgeTd = document.createElement('td');
                    badgeTd.appendChild(makeEl('span', `luna-badge luna-badge--${item.response}`, item.response_label));
                    tr.appendChild(badgeTd);

                    tr.appendChild(makeEl('td', null, item.confession_title));

                    const msgTd = document.createElement('td');
                    if (item.optional_message_preview) {
                        msgTd.textContent = item.optional_message_preview;
                    } else {
                        const empty = makeEl('span', null, 'No message left');
                        empty.style.color = 'rgba(232, 217, 240, 0.45)';
                        msgTd.appendChild(empty);
                    }
                    tr.appendChild(msgTd);

                    tr.appendChild(makeEl('td', null, item.created_at_formatted));

                    const actionTd = document.createElement('td');
                    const link = makeEl('a', 'luna-btn-ghost', 'View');
                    link.href = item.detail_url;
                    actionTd.appendChild(link);
                    tr.appendChild(actionTd);

                    tbody.appendChild(tr);
                });

                table.appendChild(tbody);
                wrap.appendChild(table);
                responsesContainer.appendChild(wrap);
            };

            let timer = null;
            let inFlight = false;

            const poll = async () => {
                if (inFlight || document.visibilityState !== 'visible') return;
                inFlight = true;

                try {
                    const res = await fetch(liveUrl, {
                        credentials: 'same-origin',
                        headers: { Accept: 'application/json' },
                    });

                    if (res.status === 401) {
                        if (timer) clearInterval(timer);
                        if (statusEl) statusEl.textContent = 'Session expired';
                        return;
                    }

                    if (!res.ok) return;

                    const data = await res.json();

                    Object.entries(data.stats || {}).forEach(([key, val]) => {
                        const el = root.querySelector(`[data-stat="${key}"]`);
                        if (el) el.textContent = String(val);
                    });

                    ['total_opens', 'letter_opens', 'unique_visitors'].forEach((key) => {
                        const el = root.querySelector(`[data-visit-stat="${key}"]`);
                        if (el && data.visit_stats) el.textContent = String(data.visit_stats[key]);
                    });

                    if (lastOpenEl && data.visit_stats) {
                        lastOpenEl.replaceChildren();
                        const lo = data.visit_stats.last_open;
                        if (lo) {
                            lastOpenEl.appendChild(document.createTextNode('Last opened '));
                            lastOpenEl.appendChild(makeEl('strong', null, lo.opened_at_human));
                            lastOpenEl.appendChild(document.createTextNode(` (${lo.page_label} · ${lo.opened_at_formatted}).`));
                        } else {
                            lastOpenEl.textContent = 'No visitor opens recorded yet. Preview bots and your own signed-in admin visits are ignored.';
                        }
                    }

                    renderVisits(data.recent_visits, data.tz_label || 'PHT');
                    renderResponses(data.recent_responses);

                    if (statusEl && data.updated_at) {
                        statusEl.textContent = `Live · Updated ${data.updated_at}`;
                    }
                } catch {
                    if (statusEl) statusEl.textContent = 'Live · Reconnecting…';
                } finally {
                    inFlight = false;
                }
            };

            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') poll();
            });

            timer = setInterval(poll, 5000);
        })();
    </script>
@endsection
