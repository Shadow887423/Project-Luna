@extends('layouts.admin')

@section('title', 'Response Details — Project Luna Admin')

@section('content')
    <section class="admin-panel" aria-labelledby="response-detail-heading">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
            <div>
                <span class="luna-badge luna-badge--{{ $responseItem->response }}" style="margin-bottom: 0.65rem;">
                    {{ $responseItem->response_label }}
                </span>
                <h1 id="response-detail-heading" class="letter-title" style="margin: 0;">
                    Response #{{ $responseItem->id }}
                </h1>
            </div>

            <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                <form
                    method="POST"
                    action="{{ route('admin.responses.destroy', $responseItem->id) }}"
                    style="margin: 0;"
                    onsubmit="return confirm('Delete this response so the confession can accept a new reply?');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="luna-btn-ghost" style="border-color: rgba(244, 114, 148, 0.45); color: #F9A8BE;">
                        Delete Response
                    </button>
                </form>

                <a href="{{ route('admin.responses.index') }}" class="luna-btn-ghost">
                    &larr; Back to Responses
                </a>
            </div>
        </div>

        <div style="display: grid; gap: 1.25rem;">
            <div class="admin-stat-card">
                <div class="admin-stat-label">Related Confession</div>
                <div style="margin-top: 0.35rem; color: var(--luna-petal-white); font-size: 1.05rem;">
                    {{ $responseItem->confession?->title ?? 'Unknown Confession' }}
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-label">Optional Personal Message</div>
                @if ($responseItem->optional_message)
                    <p style="margin: 0.55rem 0 0; color: var(--luna-petal-white); white-space: pre-wrap; line-height: 1.75;">{{ $responseItem->optional_message }}</p>
                @else
                    <p style="margin: 0.55rem 0 0; color: rgba(232, 217, 240, 0.55); font-style: italic;">
                        No optional message was written.
                    </p>
                @endif
            </div>

            <div class="admin-stats-grid" style="margin-bottom: 0;">
                <div class="admin-stat-card">
                    <div class="admin-stat-label">Submitted At</div>
                    <div style="margin-top: 0.4rem; color: var(--luna-petal-white);">
                        {{ $responseItem->created_at?->format('F j, Y \a\t g:i A') }}
                    </div>
                </div>
                <div class="admin-stat-card">
                    <div class="admin-stat-label">Last Updated</div>
                    <div style="margin-top: 0.4rem; color: var(--luna-petal-white);">
                        {{ $responseItem->updated_at?->format('F j, Y \a\t g:i A') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
