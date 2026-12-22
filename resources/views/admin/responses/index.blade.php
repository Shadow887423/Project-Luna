@extends('layouts.admin')

@section('title', 'Submitted Responses — Project Luna Admin')

@section('content')
    <section class="admin-panel" aria-labelledby="responses-heading">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; flex-wrap: wrap;">
            <div>
                <h1 id="responses-heading" class="letter-title" style="margin: 0 0 0.25rem; font-size: 1.85rem;">
                    Submitted Responses
                </h1>
                <p style="margin: 0; color: rgba(232, 217, 240, 0.72); font-size: 0.88rem;">
                    Private archive of recipient responses.
                </p>
            </div>

            <div class="admin-nav">
                <a
                    href="{{ route('admin.responses.index') }}"
                    class="admin-nav-link {{ $activeFilter === null ? 'admin-nav-link--active' : '' }}"
                >
                    All
                </a>
                @foreach ($responseOptions as $key => $label)
                    <a
                        href="{{ route('admin.responses.index', ['response' => $key]) }}"
                        class="admin-nav-link {{ $activeFilter === $key ? 'admin-nav-link--active' : '' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        @if (session('status'))
            <div class="luna-alert" role="status" style="margin-bottom: 1.25rem; border-color: rgba(167, 243, 208, 0.35); background: rgba(16, 185, 129, 0.12); color: #D1FAE5;">
                {{ session('status') }}
            </div>
        @endif

        @if ($responses->isEmpty())
            <p style="margin: 0; color: rgba(232, 217, 240, 0.72);">
                No responses found for this selection.
            </p>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Response Type</th>
                            <th>Confession</th>
                            <th>Optional Message</th>
                            <th>Submitted At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($responses as $item)
                            <tr>
                                <td>
                                    <span class="luna-badge luna-badge--{{ $item->response }}">
                                        {{ $item->response_label }}
                                    </span>
                                </td>
                                <td>{{ $item->confession?->title ?? 'Unknown' }}</td>
                                <td>
                                    @if ($item->optional_message)
                                        {{ \Illuminate\Support\Str::limit($item->optional_message, 95) }}
                                    @else
                                        <span style="color: rgba(232, 217, 240, 0.45);">—</span>
                                    @endif
                                </td>
                                <td>{{ $item->created_at?->format('M j, Y g:i A') }}</td>
                                <td>
                                    <a href="{{ route('admin.responses.show', $item->id) }}" class="luna-btn-ghost">
                                        Read Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($responses->hasPages())
                <div style="margin-top: 1.25rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
                    @if ($responses->onFirstPage())
                        <span class="luna-btn-ghost" style="opacity: 0.45; cursor: default;">Previous</span>
                    @else
                        <a href="{{ $responses->previousPageUrl() }}" class="luna-btn-ghost">Previous</a>
                    @endif

                    <span style="font-size: 0.85rem; color: rgba(232, 217, 240, 0.75);">
                        Page {{ $responses->currentPage() }} of {{ $responses->lastPage() }}
                    </span>

                    @if ($responses->hasMorePages())
                        <a href="{{ $responses->nextPageUrl() }}" class="luna-btn-ghost">Next</a>
                    @else
                        <span class="luna-btn-ghost" style="opacity: 0.45; cursor: default;">Next</span>
                    @endif
                </div>
            @endif
        @endif
    </section>
@endsection
