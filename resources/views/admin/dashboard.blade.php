@extends('layouts.admin')

@section('title', 'Dashboard — Project Luna Admin')

@section('content')
    <section aria-labelledby="dashboard-title">
        <div style="margin-bottom: 1.35rem;">
            <h1 id="dashboard-title" class="letter-title" style="margin-bottom: 0.25rem;">
                Moonlight Overview
            </h1>
            <p style="margin: 0; color: rgba(232, 217, 240, 0.75); font-size: 0.92rem;">
                Signed in as <strong>{{ Auth::guard('admin')->user()->username }}</strong>
            </p>
        </div>

        @if (session('status'))
            <div class="luna-alert" role="status" style="margin-bottom: 1.25rem; border-color: rgba(167, 243, 208, 0.35); background: rgba(16, 185, 129, 0.12); color: #D1FAE5;">
                {{ session('status') }}
            </div>
        @endif

        <div class="admin-stats-grid">
            <article class="admin-stat-card">
                <div class="admin-stat-label">Total Confessions</div>
                <div class="admin-stat-value">{{ $stats['total_confessions'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Total Responses</div>
                <div class="admin-stat-value">{{ $stats['total_responses'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Accepted</div>
                <div class="admin-stat-value">{{ $stats['accepted_responses'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Declined</div>
                <div class="admin-stat-value">{{ $stats['declined_responses'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Needs Time</div>
                <div class="admin-stat-value">{{ $stats['need_time_responses'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Link Opens</div>
                <div class="admin-stat-value">{{ $visitStats['total_opens'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Letter Opens</div>
                <div class="admin-stat-value">{{ $visitStats['letter_opens'] }}</div>
            </article>

            <article class="admin-stat-card">
                <div class="admin-stat-label">Unique Visitors</div>
                <div class="admin-stat-value">{{ $visitStats['unique_visitors'] }}</div>
            </article>
        </div>

        <div class="admin-panel" style="margin-bottom: 1.5rem;">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; flex-wrap: wrap;">
                <div>
                    <h2 class="response-heading" style="margin: 0 0 0.25rem; font-size: 1.5rem;">
                        Link Opens &amp; Activity
                    </h2>
                    <p style="margin: 0; color: rgba(232, 217, 240, 0.72); font-size: 0.86rem;">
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

                    @if ($recentVisits->isNotEmpty())
                        <form
                            method="POST"
                            action="{{ route('admin.visits.clear') }}"
                            style="margin: 0;"
                            onsubmit="return confirm('Clear all recorded link opens?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="luna-btn-ghost" style="border-color: rgba(244, 114, 148, 0.45); color: #F9A8BE;">
                                Clear History
                            </button>
                        </form>
                    @endif
                </div>
            </div>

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

        <div class="admin-panel">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; flex-wrap: wrap;">
                <h2 class="response-heading" style="margin: 0; font-size: 1.5rem;">
                    Recent Responses
                </h2>
                <a href="{{ route('admin.responses.index') }}" class="luna-btn-ghost">
                    View All Responses
                </a>
            </div>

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
    </section>
@endsection
