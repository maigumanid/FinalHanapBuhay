@extends('layouts.admin')

@section('title', 'Reported Profiles — Hanap Buhay')

@push('styles')
    @vite('resources/css/admin_report_profile.css')
@endpush

@section('content')
<div class="rp-page">

    {{-- Page header --}}
    <div class="rp-header">
        <div>
            <h1 class="rp-title">Reported Profiles</h1>
            <p class="rp-sub">Review and take action on user reports.</p>
        </div>
        <select class="rp-filter-select" onchange="window.location=this.value">
            <option value="{{ route('admin.reports') }}" {{ !request('status') ? 'selected' : '' }}>All Reports</option>
            <option value="{{ route('admin.reports', ['status' => 'pending']) }}" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="{{ route('admin.reports', ['status' => 'resolved']) }}" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
            <option value="{{ route('admin.reports', ['status' => 'dismissed']) }}" {{ request('status') === 'dismissed' ? 'selected' : '' }}>Dismissed</option>
        </select>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom:16px;border-radius:10px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="rp-body">
        {{-- Stats sidebar --}}
        <div class="rp-stats">
            <div class="rp-stat rp-stat-pending">
                <span class="rp-stat-val">{{ $reportStats['pending'] }}</span>
                <span class="rp-stat-lbl">Pending</span>
            </div>
            <div class="rp-stat rp-stat-resolved">
                <span class="rp-stat-val">{{ $reportStats['resolved'] }}</span>
                <span class="rp-stat-lbl">Resolved</span>
            </div>
            <div class="rp-stat rp-stat-dismissed">
                <span class="rp-stat-val">{{ $reportStats['dismissed'] }}</span>
                <span class="rp-stat-lbl">Dismissed</span>
            </div>
            <div class="rp-stat">
                <span class="rp-stat-val">{{ $reportStats['total'] }}</span>
                <span class="rp-stat-lbl">Total</span>
            </div>
        </div>

        {{-- Reports table --}}
        <div class="rp-table-wrap">
            <table class="rp-table">
                <thead>
                    <tr>
                        <th>Reporter</th>
                        <th>Respondent</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            <td class="td-name">{{ $report->reporter?->name ?? '—' }}</td>
                            <td>{{ $report->reported?->name ?? '—' }}</td>
                            <td class="td-reason">{{ $report->reason }}</td>
                            <td>
                                @php
                                    $rpBadge = match($report->status) {
                                        'resolved'  => 'rp-badge-resolved',
                                        'dismissed' => 'rp-badge-dismissed',
                                        default     => 'rp-badge-pending',
                                    };
                                @endphp
                                <span class="rp-badge {{ $rpBadge }}">{{ ucfirst($report->status) }}</span>
                            </td>
                            <td class="td-muted">{{ $report->created_at->format('M j, Y') }}</td>
                            <td>
                                @if($report->status === 'pending')
                                    <button class="rp-view-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#view-modal-{{ $report->id }}">
                                        Review
                                    </button>
                                @else
                                    <span class="td-muted" style="font-size:12px;">{{ ucfirst($report->status) }}</span>
                                @endif
                            </td>
                        </tr>

                        {{-- Report Details Modal --}}
                        <div class="modal fade" id="view-modal-{{ $report->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rp-modal-content">
                                    <div class="rp-modal-header">
                                        <div>
                                            <h5 class="rp-modal-title">Report Details</h5>
                                            <p class="rp-modal-sub">Review the report and choose an action.</p>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="rp-modal-body">
                                        {{-- Parties --}}
                                        <div class="rp-parties">
                                            <div class="rp-party">
                                                <span class="rp-party-label">Reporter</span>
                                                <div class="rp-party-info">
                                                    <img src="{{ asset('images/profile.png') }}" alt="" class="rp-party-avatar">
                                                    <div>
                                                        <span class="rp-party-name">{{ $report->reporter?->name ?? '—' }}</span>
                                                        <span class="rp-party-role">{{ ucfirst($report->reporter?->role ?? '') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="rp-party-arrow">→</div>
                                            <div class="rp-party">
                                                <span class="rp-party-label">Respondent</span>
                                                <div class="rp-party-info">
                                                    <img src="{{ asset('images/profile.png') }}" alt="" class="rp-party-avatar">
                                                    <div>
                                                        <span class="rp-party-name">{{ $report->reported?->name ?? '—' }}</span>
                                                        <span class="rp-party-role">{{ ucfirst($report->reported?->role ?? '') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Report details --}}
                                        <div class="rp-detail-section">
                                            <span class="rp-detail-heading">Report Details</span>
                                            <div class="rp-detail-row">
                                                <span class="rp-detail-label">Reason</span>
                                                <span class="rp-detail-value">{{ $report->reason }}</span>
                                            </div>
                                            @if($report->description)
                                                <div class="rp-detail-row">
                                                    <span class="rp-detail-label">Description</span>
                                                    <span class="rp-detail-value rp-description">{{ $report->description }}</span>
                                                </div>
                                            @endif
                                            <div class="rp-detail-row">
                                                <span class="rp-detail-label">Filed</span>
                                                <span class="rp-detail-value">{{ $report->created_at->format('F j, Y \a\t g:i a') }}</span>
                                            </div>
                                        </div>

                                        {{-- Admin action --}}
                                        <form method="POST" action="{{ route('admin.reports.resolve', $report) }}">
                                            @csrf
                                            <div class="rp-action-section">
                                                <span class="rp-detail-heading">Take Action</span>
                                                <select name="action" class="rp-action-select" required>
                                                    <option value="">Select an action…</option>
                                                    <option value="warn">Issue Warning to Respondent</option>
                                                    <option value="suspend">Suspend Respondent</option>
                                                    <option value="dismiss">Dismiss Report</option>
                                                </select>
                                            </div>
                                            <div class="rp-modal-footer">
                                                <button type="button" class="rp-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="rp-btn-submit">Submit Action</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="rp-empty">No reports found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
