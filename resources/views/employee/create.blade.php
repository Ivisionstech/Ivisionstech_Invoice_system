@extends('layouts.app')
@section('title')
    {{ __('messages.employee.add_employee') }}
@endsection
@section('content')
    @php $styleCss = 'style'; @endphp
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-end mb-5">
                    <h1>@yield('title')</h1>
                    <a class="btn btn-outline-primary float-end"
                        href="{{ route('clients.index') }}">{{ __('messages.common.back') }}</a>
                </div>
                <div class="col-12">
                    @include('layouts.errors')
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('employees.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row gx-10 mb-5">
                                <div class="col-lg-6">
                                    <div class="mb-5">
                                        <label for="" class="form-label">Title</label>
                                        <input type="text" name="title" class="form-control" placeholder="Title"
                                            required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-5">
                                        <label for="" class="form-label">First Name</label>
                                        <input type="text" name="first_name" class="form-control"
                                            placeholder="First Name" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-5">
                                        <label for="" class="form-label">Last Name</label>
                                        <input type="text" name="last_name" class="form-control" placeholder="Last Name"
                                            required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-5">
                                        <label for="" class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" placeholder="Email"
                                            required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-5">
                                        <label class="form-label">DOB</label>
                                        <input type="date" name="dob" class="form-control" placeholder="DOB"
                                            required>
                                    </div>
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="mb-5">
                                        <label class="form-label">Nationality</label>
                                        <select name="nationality" id="nationality" class="form-control io-select2" required
                                            data-control="select2">
                                            <option value="">Select Nationality</option>
                                            @foreach ($countries as $id => $name)
                                                <option value="{{ $name }}">
                                                    {{ $name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-5">
                                        <label for="" class="form-label">Designation</label>
                                        <input type="text" name="designation" class="form-control"
                                            placeholder="Designation" required>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-5">
                                        <label for="" class="form-label">National Issurance Number</label>
                                        <input type="text" name="national_insurance_number" class="form-control"
                                            placeholder="National Issurance Number" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-5">
                                        <label for="" class="form-label">Mobile</label>
                                        <input type="text" name="mobile" class="form-control" placeholder="Mobile"
                                            required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-5">
                                        <label for="" class="form-label">Day Time Phone</label>
                                        <input type="text" name="day_time_phone" class="form-control"
                                            placeholder="Day Time Phone" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-5">
                                        <label for="" class="form-label">Home Telepehone</label>
                                        <input type="text" name="home_telephone" class="form-control"
                                            placeholder="Home Telephone" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-5">
                                        <label for="" class="form-label">Marital Status</label>
                                        <input type="text" name="marital_status" class="form-control"
                                            placeholder="Marital Status" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="mb-5">
                                        <label class="form-label">First Address *</label>
                                        <input type="text" id="first_address" class="form-control"
                                            value="{{ old('first_address') }}" name="first_address">
                                    </div>
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="mb-5">

                                        <label class="form-label">Second Address Line </label>
                                        <input type="text" id="second_address" class="form-control"
                                            value="{{ old('second_address') }}" name="second_address">
                                    </div>
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="mb-5">

                                        <label class="form-label">Third Address Line</label>
                                        <input type="text" id="third_address" class="form-control"
                                            value="{{ old('third_address') }}" name="third_address">
                                    </div>
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="mb-5">

                                        <label class="form-label"> Town</label>
                                        <input type="text" id="town_or_city" class="form-control" name="town"
                                            value="{{ old('town') }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="mb-5">

                                        <label class="form-label"> Country </label>
                                        <input type="text" id="county" class="form-control"
                                            value="{{ old('country') }}" name="country">
                                    </div>
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="mb-5">

                                        <label class="form-label"> Postcode</label>
                                        <input type="text" id="postcode" class="form-control"
                                            value="{{ old('postcode') }}" name="postcode">
                                    </div>
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="mb-5">

                                        <label class="form-label">Profile Picture</label>
                                        <input type="file" class="form-control" name="profile">
                                    </div>
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="mb-5">

                                        <label class="form-label">Salary </label>
                                        <input type="text" class="form-control" name="salary">
                                    </div>
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="mb-5">
                                        <label class="form-label">Salary Type</label>
                                        <select name="salary_type" id="" class="form-control">
                                            <option value="">Select Salary Type</option>
                                            <option value="monthly">Monthly</option>
                                            <option value="hourly">Hourly</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="mb-5">
                                        <label class="form-label">Date of join</label>
                                        <input type="date" class="form-control" name="date_of_join">
                                    </div>
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="mb-5">
                                        <label class="form-label">Password</label>
                                        <input type="password" class="form-control" name="password">
                                    </div>
                                </div>
                                <div class="col-lg-12 ">
                                    <div class="mb-5">
                                        <label class="form-label">Notes</label>
                                        <textarea name="notes" id="notes" class="form-control" cols="30" rows="5"></textarea>
                                    </div>
                                </div>

                            </div>
                            <div class="float-end d-flex mt-5">
                                <button type="submit"
                                    class="btn btn-primary me-3">{{ __('messages.common.save') }}</button>
                                <a href="{{ route('clients.index') }}" type="reset"
                                    class="btn btn-secondary btn-active-light-primary">{{ __('messages.common.discard') }}</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- {{ Form::hidden('is_edit', false, ['id' => 'isEdit']) }}
    {{ Form::hidden('default_avatar_image_url', asset('assets/images/avatar.png'), ['id' => 'defaultAvatarImageUrl']) }}
    {{ Form::hidden('country_id', old('country_id'), ['id' => 'clientCountryId']) }}
    {{ Form::hidden('state_id', old('state_id'), ['id' => 'clientStateId']) }}
    {{ Form::hidden('city_id', old('city_id'), ['id' => 'clientCityId']) }} --}}
@endsection
{{-- @section('phone_js')
    <script>
        phoneNo = "{{ old('region_code') . old('contact') }}"
    </script>
@endsection --}}
