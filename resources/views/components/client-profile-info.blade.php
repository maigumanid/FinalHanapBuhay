@push('styles')
    @vite('resources/css/client-profile.css')
    @vite('resources/css/client-home-modals.css')
@endpush

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin:16px 32px 0;border-radius:10px;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin:16px 32px 0;border-radius:10px;">
        {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="profile-page">
    {{-- Left: avatar + name card --}}
    <div class="custom-profile">
        <img class="profile-img"
             src="{{ $client->profile_photo ? asset('storage/' . $client->profile_photo) : asset('images/profile.png') }}"
             alt="profile photo">
        <p class="profile-name">{{ $client->name }}</p>
        <p class="profile-email">{{ $client->email }}</p>
    </div>

    {{-- Right: profile details --}}
    <div class="custom-input">
        <p class="section-title">Profile Details</p>
        <form>
            <div class="profile-field">
                <label>Full name</label>
                <input type="text" value="{{ $client->name }}" readonly>
            </div>
            <div class="profile-field">
                <label>Email address</label>
                <input type="email" value="{{ $client->email }}" readonly>
            </div>
            <div class="profile-field">
                <label>Phone number</label>
                <input type="tel" value="{{ $client->phone ?? '—' }}" readonly>
            </div>
            <div class="profile-field">
                <label>Address</label>
                <input type="text" value="{{ $client->address ?? '—' }}" readonly>
            </div>
            <div class="custom-btn">
                <button class="btn-1 btn" type="button" data-bs-toggle="modal" data-bs-target="#updateprof">Edit Profile</button>
                <button class="btn-2" type="button" data-bs-toggle="modal" data-bs-target="#changepass">Change Password</button>
            </div>
        </form>
    </div>
</div>

{{-- Update Profile Modal --}}
<div class="modal fade" id="updateprof" tabindex="-1">
    <div class="modal-dialog" id="updateprofile">
        <div class="modal-content">
            <div class="modal-header" id="changepassheader">
                <h1 class="modal-title" id="h1changepass">Update Profile</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('client.profile.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" id="modal-pass-container">
                    <div class="profile-container">
                        <img class="imges"
                             src="{{ $client->profile_photo ? asset('storage/' . $client->profile_photo) : asset('images/profile.png') }}"
                             alt="">
                    </div>
                    <div class="modalpasswords">
                        <label for="modal-photo">Profile Photo</label>
                        <input type="file" name="profile_photo" id="modal-photo" class="form-control" accept="image/*">
                    </div>
                    <div class="modalpasswords">
                        <label for="modal-fullname">Full name</label>
                        <input type="text" name="name" id="modal-fullname"
                               value="{{ old('name', $client->name) }}" required>
                    </div>
                    <div class="modalpasswords">
                        <label for="modal-email">Email Address</label>
                        <input type="email" name="email" id="modal-email"
                               value="{{ old('email', $client->email) }}" required>
                    </div>
                    <div class="modalpasswords">
                        <label for="modal-phone">Phone Number</label>
                        <input type="tel" name="phone" id="modal-phone"
                               value="{{ old('phone', $client->phone ?? '') }}">
                    </div>
                    <div class="modalpasswords">
                        <label for="modal-address">Address</label>
                        <input type="text" name="address" id="modal-address"
                               value="{{ old('address', $client->address ?? '') }}">
                    </div>
                </div>
                <div class="button-reset-update">
                    <button type="reset" class="modal-reset">Reset</button>
                    <button type="submit" class="modal-update">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Change Password Modal --}}
<div class="modal fade" id="changepass" tabindex="-1">
    <div class="modal-dialog" id="changepassword">
        <div class="modal-content">
            <div class="modal-header" id="changepassheader">
                <h1 class="modal-title" id="h1changepass">Change Password</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('client.profile.password') }}">
                @csrf
                <div class="modal-body" id="modal-pass-container">
                    <div class="modalpasswords">
                        <label for="new-password">New Password</label>
                        <input type="password" name="password" id="new-password" required>
                    </div>
                    <div class="modalpasswords">
                        <label for="confirm-password">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="confirm-password" required>
                    </div>
                </div>
                <div class="button-reset-update">
                    <button type="reset" class="modal-reset">Reset</button>
                    <button type="submit" class="modal-update">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
