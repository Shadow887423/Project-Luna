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
