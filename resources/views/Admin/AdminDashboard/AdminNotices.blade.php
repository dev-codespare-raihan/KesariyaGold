@extends('layouts.AdminDashboard')
@section('title', 'Manage Notices')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">Notice Board Management</h2>
        <p class="mb-0">Create, edit, and manage announcements for the User Panel.</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('Admin.AdminNewNoticeCreateForm') }}" class="btn btn-sm btn-primary d-inline-flex align-items-center shadow-sm">
            <i class="fas fa-plus me-2"></i> Publish New Notice
        </a>
    </div>
</div>

<!-- Notices Grid -->
<div class="row">
    @forelse($notices as $notice)
        <div class="col-12 col-md-6 col-xl-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <!-- Card Header: Title & Actions -->
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-start pt-4 pb-0">
                    <h3 class="h6 fw-bold mb-0 text-gray-900" style="max-width: 85%;">
                        {{ \Illuminate\Support\Str::limit($notice->title, 45) }}
                    </h3>
                    
                    <div class="dropdown">
                        <!-- Triple Dot Trigger Button -->
                        <button class="btn btn-sm btn-link text-gray-500 m-0 p-0" type="button" id="noticeDropdown{{ $notice->id }}" data-bs-toggle="dropdown" aria-expanded="false" data-bs-boundary="window">
                            <i class="fas fa-ellipsis-v fs-6"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <ul class="dropdown-menu dropdown-menu-end py-2 shadow border-0" aria-labelledby="noticeDropdown{{ $notice->id }}">
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="#" data-bs-toggle="modal" data-bs-target="#viewNoticeModal{{ $notice->id }}">
                                    <i class="fas fa-eye text-info me-3"></i> View Details
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="{{ route('Admin.AdminNoticeEditForm', $notice) }}">
                                    <i class="fas fa-edit text-warning me-3"></i> Edit Notice
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-2"></li>
                            <li>
                                <form action="{{ route('Admin.AdminNoticeDelete', $notice) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this notice?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item d-flex align-items-center text-danger">
                                        <i class="fas fa-tr ash-alt me-3"></i> Delete
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Card Body: Content Preview & Dates -->
                <div class="card-body pt-3 pb-2">
                    <!-- Text Preview (Strips HTML tags to prevent layout breaking) -->
                    <p class="text-muted small mb-3">
                        {{ \Illuminate\Support\Str::limit(strip_tags($notice->content), 90) }}
                    </p>
                    
                    <div class="d-flex flex-column gap-2 small text-muted">
                        <div>
                            <i class="fas fa-calendar-alt me-2 text-gray-400"></i> Published: <span class="fw-bold text-gray-800">{{ $notice->created_at->format('d M, Y') }}</span>
                        </div>
                        <div>
                            <i class="fas fa-stopwatch me-2 text-gray-400"></i> Expires: 
                            @if($notice->expires_at)
                                @if($notice->expires_at->isPast())
                                    <span class="text-danger fw-bold">Expired</span> <span class="text-xs">({{ $notice->expires_at->format('d M') }})</span>
                                @else
                                    <span class="fw-bold text-gray-800">{{ $notice->expires_at->format('d M, Y h:i A') }}</span>
                                @endif
                            @else
                                <em class="text-gray-500">Never</em>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Card Footer: Status & Read More -->
                <div class="card-footer bg-white border-top border-gray-100 d-flex align-items-center justify-content-between py-3">
                    <div>
                        @if($notice->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-gray-500" data-bs-toggle="modal" data-bs-target="#viewNoticeModal{{ $notice->id }}">
                        Read Full
                    </button>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <div class="card border-0 shadow-sm p-5 d-flex flex-column align-items-center justify-content-center">
                <i class="fas fa-bullhorn fa-4x mb-3 text-gray-300"></i>
                <h5 class="fw-bold text-gray-600">No notices published yet.</h5>
                <p class="text-muted mb-4">Keep your users informed. Click the button below to create your first announcement.</p>
                <a href="{{ route('Admin.AdminNewNoticeCreateForm') }}" class="btn btn-dark px-4">
                    <i class="fas fa-plus me-2"></i> Create Notice
                </a>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($notices->hasPages())
    <div class="d-flex justify-content-center mt-4 mb-4">
        {{ $notices->links('pagination::bootstrap-5') }}
    </div>
@endif

<!-- ============================================== -->
<!-- VIEW NOTICE MODALS (Rendered outside the grid) -->
<!-- ============================================== -->
@foreach($notices as $notice)
    <div class="modal fade" id="viewNoticeModal{{ $notice->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-bottom bg-light">
                    <h5 class="modal-title fw-bold text-primary">
                        <i class="fas fa-bullhorn me-2 text-muted"></i> {{ $notice->title }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-white" style="font-size: 1.05rem; line-height: 1.6;">
                    {!! $notice->content !!}
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary btn-sm fw-bold px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection