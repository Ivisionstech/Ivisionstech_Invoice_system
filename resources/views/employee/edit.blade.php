@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
    <div class="container-fluid">
        @include('flash::message')

        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Edit Employee</h1>
            <a class="btn btn-outline-primary" href="{{ route('employees.index') }}">Back</a>
        </div>

        @include('layouts.errors')

        <div class="card">
            <div class="card-body">
                <form action="{{ route('employees.update', $employee->uuid) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row gx-10 mb-5">

                        {{-- Title --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control"
                                value="{{ old('title', $employee->title) }}" required>
                        </div>

                        {{-- First Name --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-control"
                                value="{{ old('first_name', $employee->first_name) }}" required>
                        </div>

                        {{-- Last Name --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control"
                                value="{{ old('last_name', $employee->last_name) }}" required>
                        </div>

                        {{-- Email --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $employee->email) }}" required>
                        </div>

                        {{-- DOB --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">DOB</label>
                            <input type="date" name="dob" class="form-control"
                                value="{{ old('dob', $employee->dob) }}" required>
                        </div>

                        {{-- Nationality --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Nationality</label>
                            <select name="nationality" class="form-control" required>
                                <option value="">Select Nationality</option>
                                @foreach ($countries as $name)
                                    <option value="{{ $name }}"
                                        {{ old('nationality', $employee->nationality) == $name ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Designation --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Designation</label>
                            <input type="text" name="designation" class="form-control"
                                value="{{ old('designation', $employee->designation) }}">
                        </div>

                        {{-- National Insurance --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">National Insurance Number</label>
                            <input type="text" name="national_insurance_number" class="form-control"
                                value="{{ old('national_insurance_number', $employee->national_insurance_number) }}">
                        </div>

                        {{-- Mobile --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Mobile</label>
                            <input type="text" name="mobile" class="form-control"
                                value="{{ old('mobile', $employee->mobile) }}">
                        </div>

                        {{-- Day Time Phone --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Day Time Phone</label>
                            <input type="text" name="day_time_phone" class="form-control"
                                value="{{ old('day_time_phone', $employee->day_time_phone) }}">
                        </div>

                        {{-- Home Telephone --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Home Telephone</label>
                            <input type="text" name="home_telephone" class="form-control"
                                value="{{ old('home_telephone', $employee->home_telephone) }}">
                        </div>

                        {{-- Marital Status --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Marital Status</label>
                            <input type="text" name="marital_status" class="form-control"
                                value="{{ old('marital_status', $employee->marital_status) }}">
                        </div>

                        {{-- Address Fields --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">First Address</label>
                            <input type="text" name="first_address" class="form-control"
                                value="{{ old('first_address', $employee->first_address) }}">
                        </div>

                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Second Address</label>
                            <input type="text" name="second_address" class="form-control"
                                value="{{ old('second_address', $employee->second_address) }}">
                        </div>

                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Third Address</label>
                            <input type="text" name="third_address" class="form-control"
                                value="{{ old('third_address', $employee->third_address) }}">
                        </div>

                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Town</label>
                            <input type="text" name="town" class="form-control"
                                value="{{ old('town', $employee->town) }}">
                        </div>

                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Country</label>
                            <input type="text" name="country" class="form-control"
                                value="{{ old('country', $employee->country) }}">
                        </div>

                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Postcode</label>
                            <input type="text" name="postcode" class="form-control"
                                value="{{ old('postcode', $employee->postcode) }}">
                        </div>

                        {{-- Profile --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Profile Picture</label>
                            <input type="file" name="profile" class="form-control">
                        </div>

                        {{-- Salary --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Salary</label>
                            <input type="text" name="salary" class="form-control"
                                value="{{ old('salary', $employee->salary) }}">
                        </div>

                        {{-- Salary Type --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Salary Type</label>
                            <select name="salary_type" class="form-control">
                                <option value="">Select</option>
                                <option value="monthly" {{ $employee->salary_type == 'monthly' ? 'selected' : '' }}>
                                    Monthly</option>
                                <option value="hourly" {{ $employee->salary_type == 'hourly' ? 'selected' : '' }}>Hourly
                                </option>
                            </select>
                        </div>

                        {{-- Date of Join --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Date of Join</label>
                            <input type="date" name="date_of_join" class="form-control"
                                value="{{ old('date_of_join', $employee->date_of_join) }}">
                        </div>

                        {{-- Password --}}
                        <div class="col-lg-6 mb-5">
                            <label class="form-label">Password (leave blank)</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        {{-- Notes --}}
                        <div class="col-lg-12 mb-5">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="4">{{ old('notes', $employee->note) }}</textarea>
                        </div>

                    </div>

                    <div class="float-end">
                        <button class="btn btn-primary">Update</button>
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
