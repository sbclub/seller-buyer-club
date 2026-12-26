{{-- Shared by the admin profile page and the buyer / supplier account page. Expects $user. --}}
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5 mb-3">Your details</h2>
                <form method="POST" action="{{ route('account.profile.update') }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="profile_name">Name</label>
                        <input class="form-control @error('name') is-invalid @enderror" id="profile_name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="profile_phone">Phone</label>
                        <input class="form-control @error('phone') is-invalid @enderror" id="profile_phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" autocomplete="tel" pattern="{{ \App\Rules\PhoneNumber::HTML_PATTERN }}" title="{{ \App\Rules\PhoneNumber::HINT }}">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="profile_email">Sign-in email</label>
                        <input class="form-control" id="profile_email" value="{{ $user->email }}" disabled>
                        <div class="form-text">Ask the SBC team to change this address.</div>
                    </div>
                    <button class="btn btn-primary">Save details</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100" id="password-form">
            <div class="card-body">
                <h2 class="h5 mb-3">Change password</h2>
                <form method="POST" action="{{ route('account.password.update') }}">
                    @csrf @method('PUT')
                    @foreach(['current_password' => ['Current password', 'current-password'], 'password' => ['New password', 'new-password'], 'password_confirmation' => ['Repeat new password', 'new-password']] as $field => [$label, $autocomplete])
                        <div class="mb-3">
                            <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                            <input class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" type="password" autocomplete="{{ $autocomplete }}" required>
                            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                    <button class="btn btn-primary">Change password</button>
                </form>
            </div>
        </div>
    </div>
</div>
