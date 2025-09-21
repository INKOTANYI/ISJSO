@extends('layouts.user')

@section('title', 'Edit Profile')

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">Edit Your Profile</h3>
            </div>

            <div class="card-body">
                <!-- Progress bar -->
                <div class="progress mb-4">
                    <div id="form-progress" class="progress-bar bg-success" style="width: 0%">0%</div>
                </div>

                <form id="profile-form" action="{{ route('user.information.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- PERSONAL INFO -->
                    <h4 class="text-primary mt-3">Personal Information</h4>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Email</label>
                            <input type="email" value="{{ $user->email }}" class="form-control" disabled>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Phone</label>
                            <input type="text" value="{{ $user->phone }}" class="form-control" disabled>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>First Name</label>
                            <input type="text" name="fname" value="{{ old('fname', optional($userInfo)->fname) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Last Name</label>
                            <input type="text" name="lname" value="{{ old('lname', optional($userInfo)->lname) }}" class="form-control" required>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Address</label>
                            <input type="text" name="address" value="{{ old('address', optional($userInfo)->address) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Gender</label>
                            <select name="gender" class="form-control" required>
                                <option value="">-- Select Gender --</option>
                                <option value="male" {{ optional($userInfo)->gender == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ optional($userInfo)->gender == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ optional($userInfo)->gender == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Date of Birth</label>
                            <input type="date" name="date_of_birth" 
                                   value="{{ old('date_of_birth', optional($userInfo)->date_of_birth) }}" 
                                   class="form-control" required>
                        </div>
                    </div>

                    <!-- LOCATION -->
                    <h4 class="text-primary mt-4">Location</h4>
                    <hr>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Province</label>
                            <select name="province_id" id="province_id" class="form-control" required>
                                <option value="">-- Select Province --</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->id }}" {{ optional($userInfo)->province_id == $province->id ? 'selected' : '' }}>
                                        {{ $province->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>District</label>
                            <select name="district_id" id="district_id" class="form-control" required>
                                <option value="">-- Select District --</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}" {{ optional($userInfo)->district_id == $district->id ? 'selected' : '' }}>
                                        {{ $district->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Sector</label>
                            <select name="sector_id" id="sector_id" class="form-control" required>
                                <option value="">-- Select Sector --</option>
                                @foreach($sectors as $sector)
                                    <option value="{{ $sector->id }}" {{ optional($userInfo)->sector_id == $sector->id ? 'selected' : '' }}>
                                        {{ $sector->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- EDUCATION -->
                    <h4 class="text-primary mt-4">Education</h4>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Department</label>
                            <select name="department_id" class="form-control" required>
                                <option value="">-- Select Department --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ optional($userInfo)->department_id == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Graduation Date</label>
                            <input type="date" name="graduation_date" 
                                   value="{{ old('graduation_date', optional($userInfo)->graduation_date) }}" 
                                   class="form-control" required max="{{ now()->toDateString() }}">
                        </div>
                    </div>

                    <!-- DOCUMENTS -->
                    <h4 class="text-primary mt-4">Documents</h4>
                    <hr>
                    <div class="form-group">
                        <label>Upload CV</label>
                        <input type="file" name="cv_path" class="form-control" {{ optional($userInfo)->cv_path ? '' : 'required' }}>
                        @if(optional($userInfo)->cv_path)
                            <a href="{{ asset('storage/' . $userInfo->cv_path) }}" target="_blank" class="small d-block mt-1">View current CV</a>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Upload Degree</label>
                        <input type="file" name="degree_path" class="form-control" {{ optional($userInfo)->degree_path ? '' : 'required' }}>
                        @if(optional($userInfo)->degree_path)
                            <a href="{{ asset('storage/' . $userInfo->degree_path) }}" target="_blank" class="small d-block mt-1">View current Degree</a>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Upload NIDA/Passport</label>
                        <input type="file" name="nida_or_passport_path" class="form-control" {{ optional($userInfo)->nida_or_passport_path ? '' : 'required' }}>
                        @if(optional($userInfo)->nida_or_passport_path)
                            <a href="{{ asset('storage/' . $userInfo->nida_or_passport_path) }}" target="_blank" class="small d-block mt-1">View current file</a>
                        @endif
                    </div>

                    <!-- EXPERIENCE -->
                    <h4 class="text-primary mt-4">Experience</h4>
                    <hr>
                    <div class="form-group">
                        <label>Work Experience (Years)</label>
                        <input type="number" name="experience_years" value="{{ old('experience_years', optional($userInfo)->experience_years) }}" class="form-control" readonly>
                        <small class="text-muted">Calculated automatically from graduation date</small>
                    </div>

                    <!-- Submit -->
                    <div class="card-footer text-right">
                        <button id="btn-save" type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Save Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal for alerts -->
<div class="modal fade" id="alertModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-gradient-primary text-white">
        <h5 class="modal-title"><i class="fas fa-bell"></i> Notification</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="alertModalBody" style="font-size: 1.1rem;"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const dobInput = document.querySelector('input[name="date_of_birth"]');
    const graduationInput = document.querySelector('input[name="graduation_date"]');
    const experienceInput = document.querySelector('input[name="experience_years"]');
    const today = new Date().toISOString().split('T')[0];

    // Graduation date cannot be future
    graduationInput.setAttribute("max", today);

    // Calculate experience automatically
    graduationInput.addEventListener("change", () => {
        if (graduationInput.value) {
            const gradDate = new Date(graduationInput.value);
            const now = new Date();
            let years = now.getFullYear() - gradDate.getFullYear();
            if (
                now.getMonth() < gradDate.getMonth() || 
                (now.getMonth() === gradDate.getMonth() && now.getDate() < gradDate.getDate())
            ) {
                years--;
            }
            experienceInput.value = years >= 0 ? years : 0;
        }
    });

    // Validate DOB: must be 18+
    dobInput.addEventListener("change", () => {
        if (dobInput.value) {
            const dob = new Date(dobInput.value);
            const minDob = new Date();
            minDob.setFullYear(minDob.getFullYear() - 18);

            if (dob > minDob) {
                dobInput.value = "";
                showAlert("danger", "You must be at least 18 years old.");
            }
        }
    });

    // Modal alert function
    function showAlert(type, message) {
        const modalBody = document.getElementById('alertModalBody');
        modalBody.innerHTML = `<div class="alert alert-${type} mb-0">${message}</div>`;
        const modal = new bootstrap.Modal(document.getElementById('alertModal'));
        modal.show();
    }
});
</script>
@endpush
