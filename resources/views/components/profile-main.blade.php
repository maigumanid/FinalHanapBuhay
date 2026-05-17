@push('styles')
    @vite('resources/css/profile-main.css')
    @vite('resources/css/profile-modals.css')
@endpush

<div class="profile-main-container">

    <div class="profile-heading">
        <div>
            <h1>Profile</h1>
            <p>View all your profile details here.</p>
        </div>
        <a href="#" data-bs-toggle="modal" data-bs-target="#editProfileModal">
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
            Edit Profile
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <hr style="color:#9B9B9B;">

    <div class="middle">
        <div class="first-container">
            <span class="span1">{{ $worker->name }}</span>
            <span class="span2">Worker</span>
            <img src="{{ $worker->profile_photo ? asset('storage/' . $worker->profile_photo) : asset('images/profile.png') }}"
                 alt="profile photo" style="width:80px;height:80px;border-radius:50%;object-fit:cover;">
        </div>
        <div class="personal-information">
            <span class="profile-headers">Personal Information</span>
            <div class="email-number">
                <div>
                    <span class="span-top">Email Address</span>
                    <span class="span-below">{{ $worker->email }}</span>
                </div>
                <div>
                    <span class="span-top">Phone Number</span>
                    <span class="span-below">{{ $workerProfile?->phone ?? '—' }}</span>
                </div>
            </div>
            <div class="country-city">
                <div>
                    <span class="span-top">Country</span>
                    <span class="span-below">Philippines</span>
                </div>
                <div>
                    <span class="span-top">City/State</span>
                    <span class="span-below">{{ $workerProfile?->city ?? '—' }}</span>
                </div>
            </div>
            <div class="barangay-postal">
                <div>
                    <span class="span-top">Address</span>
                    <span class="span-below">{{ $workerProfile?->address ?? '—' }}</span>
                </div>
                @if($workerProfile?->category?->name)
                <div>
                    <span class="span-top">Specialty</span>
                    <span class="span-below">{{ $workerProfile->category->name }}</span>
                </div>
                @endif
            </div>
            <div class="experience-rating">
                <div>
                    <span class="span-top">Bio</span>
                    <span class="span-below">{{ $workerProfile?->bio ?? '—' }}</span>
                </div>
                <div>
                    <span class="span-top">Ratings</span>
                    <span class="span-below">{{ number_format($workerProfile?->average_rating ?? 0, 1) }} / 5
                        ({{ $workerProfile?->total_reviews ?? 0 }} reviews)</span>
                </div>
            </div>
        </div>
        <div class="profile-actions-card">
            <span class="profile-actions-title">Account</span>
            <a href="#" data-bs-toggle="modal" data-bs-target="#changePassModal" class="profile-action-btn">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Change Password
            </a>
            <div class="profile-stat-row">
                <div class="profile-stat">
                    <span class="profile-stat-value">{{ number_format($workerProfile?->average_rating ?? 0, 1) }}</span>
                    <span class="profile-stat-label">Avg Rating</span>
                </div>
                <div class="profile-stat">
                    <span class="profile-stat-value">{{ $workerProfile?->total_reviews ?? 0 }}</span>
                    <span class="profile-stat-label">Reviews</span>
                </div>
            </div>
        </div>
    </div>

    <div class="lower">
        <div class="lower-head">
            <span>Services</span>
            <a href="#" data-bs-toggle="modal" data-bs-target="#addServiceModal">
                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14m7-7H5"/></svg>
                Add Service
            </a>
        </div>

        @forelse($services as $service)
            @php
                $svcStatusClass = match($service->status ?? 'pending') {
                    'approved' => 'svc-badge-approved',
                    'rejected' => 'svc-badge-rejected',
                    default    => 'svc-badge-pending',
                };
                $svcStatusLabel = match($service->status ?? 'pending') {
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                    default    => 'Pending Review',
                };
            @endphp
            <div class="service-container">
                <div class="service-info">
                    <div class="service-card-top">
                        <h2 class="service-title">{{ $service->title }}</h2>
                        <span class="svc-badge {{ $svcStatusClass }}">{{ $svcStatusLabel }}</span>
                    </div>
                    @if($service->category?->name)
                        <span class="svc-category">{{ $service->category->name }}</span>
                    @endif
                    @if($service->description)
                        <p class="svc-description">{{ $service->description }}</p>
                    @endif
                    @if($service->status === 'rejected' && $service->rejection_reason)
                        <div class="svc-rejection-notice">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <span>{{ $service->rejection_reason }}</span>
                        </div>
                    @endif
                    <div class="identity-container">
                        <div class="identity">₱{{ number_format($service->price, 0) }} / {{ $service->price_type }}</div>
                        @php $svcRating = $service->service_rating; $svcRvCount = $service->service_review_count; @endphp
                        @if($svcRvCount > 0)
                        <div class="identity svc-rating-chip">
                            <svg width="11" height="11" viewBox="0 0 20 20" fill="#F59E0B"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            {{ number_format($svcRating, 1) }} <span style="font-weight:400;opacity:.7;">({{ $svcRvCount }})</span>
                        </div>
                        @endif
                    </div>
                    <div class="svc-actions">
                        <button type="button" class="svc-btn svc-btn-edit edit-service-btn"
                                data-id="{{ $service->id }}"
                                data-title="{{ $service->title }}"
                                data-description="{{ $service->description ?? '' }}"
                                data-price="{{ $service->price }}"
                                data-price-type="{{ $service->price_type }}"
                                data-category-id="{{ $service->category_id ?? '' }}">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('worker.services.destroy', $service) }}"
                              onsubmit="return confirm('Remove this service?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="svc-btn svc-btn-remove">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="svc-empty">
                <svg width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p>No services yet. Click <strong>add</strong> to create your first listing.</p>
            </div>
        @endforelse
    </div>

    {{-- Reviews Section --}}
@if(isset($reviews) && $reviews->count() > 0)
<div class="lower" style="margin-top:24px;">
    <div class="lower-head">
        <span>Reviews <span style="font-weight:400;color:#9CA3AF;font-size:13px;">({{ $workerProfile?->total_reviews ?? 0 }} total · {{ number_format($workerProfile?->average_rating ?? 0, 1) }}★ avg)</span></span>
    </div>
    @foreach($reviews as $review)
        <div class="pm-review-card">
            <div class="pm-review-top">
                <img src="{{ $review->client?->profile_photo ? asset('storage/'.$review->client->profile_photo) : asset('images/profile.png') }}"
                     alt="" class="pm-review-avatar">
                <div class="pm-review-meta">
                    <div class="pm-review-name-row">
                        <span class="pm-review-name">{{ $review->client?->name ?? 'Client' }}</span>
                        <span class="pm-review-stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                        <span class="pm-review-date">{{ $review->created_at->format('M j, Y') }}</span>
                    </div>
                    @if($review->service)
                        <span class="pm-review-service">
                            <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            {{ $review->service->title }}
                        </span>
                    @endif
                </div>
            </div>
            @if($review->comment)
                <p class="pm-review-comment">"{{ $review->comment }}"</p>
            @endif
        </div>
    @endforeach
</div>
@endif

</div>{{-- /profile-main-container --}}

{{-- Edit Profile Modal --}}
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog pm-dialog">
        <div class="modal-content pm-content">
            <div class="pm-header">
                <h5 class="pm-title">Edit Profile</h5>
                <button type="button" class="pm-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('worker.profile.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="pm-body">
                    <div class="pm-photo-row">
                        @if($worker->profile_photo)
                            <img class="pm-photo-avatar" src="{{ asset('storage/' . $worker->profile_photo) }}" alt="">
                        @else
                            <div class="pm-photo-initial">{{ strtoupper(substr($worker->name, 0, 1)) }}</div>
                        @endif
                        <div>
                            <div class="pm-field" style="margin-bottom:0;">
                                <label class="pm-label">Profile Photo</label>
                                <input type="file" name="profile_photo" class="pm-input" accept="image/*">
                            </div>
                            <p class="pm-photo-hint">JPG, PNG up to 2MB</p>
                        </div>
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Full Name</label>
                        <input type="text" name="name" class="pm-input" value="{{ old('name', $worker->name) }}" required>
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Bio <span class="pm-opt">(optional)</span></label>
                        <textarea name="bio" class="pm-textarea" rows="3" placeholder="Tell clients about yourself...">{{ old('bio', $workerProfile?->bio) }}</textarea>
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Phone <span class="pm-opt">(optional)</span></label>
                        <input type="tel" name="phone" class="pm-input" value="{{ old('phone', $workerProfile?->phone) }}" placeholder="+63 9XX XXX XXXX">
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">City</label>
                        <input type="text" name="city" class="pm-input" value="{{ old('city', $workerProfile?->city) }}" placeholder="e.g. Tagum City">
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Address <span class="pm-opt">(optional)</span></label>
                        <input type="text" name="address" class="pm-input" value="{{ old('address', $workerProfile?->address) }}" placeholder="Street, Barangay">
                    </div>
                </div>
                <div class="pm-footer">
                    <button type="button" class="pm-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="pm-btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add Service Modal --}}
<div class="modal fade" id="addServiceModal" tabindex="-1">
    <div class="modal-dialog pm-dialog">
        <div class="modal-content pm-content">
            <div class="pm-header">
                <h5 class="pm-title">Add Service</h5>
                <button type="button" class="pm-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('worker.services.store') }}">
                @csrf
                <div class="pm-body">
                    <div class="pm-field">
                        <label class="pm-label">Category</label>
                        <select name="category_id" class="pm-select" required>
                            <option value="">Select category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Service Title</label>
                        <input type="text" name="title" class="pm-input" placeholder="e.g. Plumbing Repair" required>
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Description <span class="pm-opt">(optional)</span></label>
                        <textarea name="description" class="pm-textarea" rows="3" placeholder="What does this service include?"></textarea>
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Price (₱)</label>
                        <input type="number" name="price" class="pm-input" min="0" step="0.01" placeholder="0.00" required>
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Price Type</label>
                        <select name="price_type" class="pm-select" required>
                            <option value="fixed">Fixed</option>
                            <option value="hourly">Hourly</option>
                            <option value="negotiable">Negotiable</option>
                        </select>
                    </div>
                </div>
                <div class="pm-footer">
                    <button type="button" class="pm-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="pm-btn-primary">Add Service</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Service Modal --}}
<div class="modal fade" id="editServiceModal" tabindex="-1">
    <div class="modal-dialog pm-dialog">
        <div class="modal-content pm-content">
            <div class="pm-header">
                <h5 class="pm-title">Edit Service</h5>
                <button type="button" class="pm-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <form method="POST" id="editServiceForm" action="">
                @csrf
                @method('PUT')
                <div class="pm-body">
                    <div class="pm-notice">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Editing a service will resubmit it for admin review.
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Category</label>
                        <select name="category_id" id="edit-category" class="pm-select" required>
                            <option value="">Select category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Service Title</label>
                        <input type="text" name="title" id="edit-title" class="pm-input" required>
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Description <span class="pm-opt">(optional)</span></label>
                        <textarea name="description" id="edit-description" class="pm-textarea" rows="3"></textarea>
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Price (₱)</label>
                        <input type="number" name="price" id="edit-price" class="pm-input" min="0" step="0.01" required>
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Price Type</label>
                        <select name="price_type" id="edit-price-type" class="pm-select" required>
                            <option value="fixed">Fixed</option>
                            <option value="hourly">Hourly</option>
                            <option value="negotiable">Negotiable</option>
                        </select>
                    </div>
                </div>
                <div class="pm-footer">
                    <button type="button" class="pm-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="pm-btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Change Password Modal --}}
<div class="modal fade" id="changePassModal" tabindex="-1">
    <div class="modal-dialog pm-dialog">
        <div class="modal-content pm-content">
            <div class="pm-header">
                <h5 class="pm-title">Change Password</h5>
                <button type="button" class="pm-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('worker.profile.password') }}">
                @csrf
                <div class="pm-body">
                    <div class="pm-field">
                        <label class="pm-label">New Password</label>
                        <input type="password" name="password" class="pm-input" required placeholder="Min. 8 characters">
                    </div>
                    <div class="pm-field">
                        <label class="pm-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="pm-input" required placeholder="Re-enter new password">
                    </div>
                </div>
                <div class="pm-footer">
                    <button type="button" class="pm-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="pm-btn-primary">Change Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.edit-service-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id          = this.dataset.id;
            var title       = this.dataset.title;
            var description = this.dataset.description;
            var price       = this.dataset.price;
            var priceType   = this.dataset.priceType;
            var categoryId  = this.dataset.categoryId;

            document.getElementById('editServiceForm').action = '/worker/services/' + id;
            document.getElementById('edit-title').value       = title;
            document.getElementById('edit-description').value = description;
            document.getElementById('edit-price').value       = price;
            document.getElementById('edit-price-type').value  = priceType;

            var catSelect = document.getElementById('edit-category');
            for (var i = 0; i < catSelect.options.length; i++) {
                catSelect.options[i].selected = catSelect.options[i].value === categoryId;
            }

            var modal = new bootstrap.Modal(document.getElementById('editServiceModal'));
            modal.show();
        });
    });
</script>
@endpush
