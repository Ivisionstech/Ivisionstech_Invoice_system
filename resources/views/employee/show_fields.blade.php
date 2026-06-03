<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-xxl-5 col-12">
                <div class="d-sm-flex align-items-center mb-5 mb-xxl-0 text-center text-sm-start">
                    <div class="image image-circle image-small">
                        @if ($employee->profile)
                            <img src="{{ asset('storage/' . $employee->profile) }}" alt="Employee Profile Picture"
                                class="object-fit-cover">
                        @else
                            <img src="{{ asset('assets/images/avatar.png') }}" alt="Employee Profile Picture"
                                class="object-fit-cover">
                        @endif
                    </div>
                    <div class="ms-0
                                ms-md-10 mt-5 mt-sm-0">
                        <h2>{{ $employee->first_name }} {{ $employee->last_name }}</h2>
                        <a href="mailto:{{ $employee->email }}" class="text-gray-600 text-decoration-none fs-4">
                            {{ $employee->email }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt-7 overflow-hidden">
    <ul class="nav nav-tabs mb-5 pb-1 overflow-auto flex-nowrap text-nowrap" id="myTab" role="tablist">
        <li class="nav-item position-relative me-7 mb-3" role="presentation">
            <button class="nav-link tab-link active p-0" id="overview-tab" data-bs-toggle="tab"
                data-bs-target="#overview" type="button" role="tab" aria-controls="overview" aria-selected="true">
                {{ __('messages.invoice.overview') }}
            </button>
        </li>
        <li class="nav-item position-relative me-7 mb-3" role="presentation">
            <button class="nav-link tab-link p-0" id="invoices-tab" data-bs-toggle="tab" data-bs-target="#invoices"
                type="button" role="tab" aria-controls="invoices" aria-selected="false">
                {{ __('messages.invoices') }}
            </button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name" class="pb-2 fs-4 text-gray-600">{{ __('messages.user.full_name') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->fullName()) ? $employee->fullName() : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name" class="pb-2 fs-4 text-gray-600">{{ __('messages.user.email') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->email) ? $employee->email : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name" class="pb-2 fs-4 text-gray-600">{{ __('messages.user.dob') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty(Carbon\Carbon::parse($employee->dob)) ? Carbon\Carbon::parse($employee->dob)->format('d-m-Y') : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.nationality') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->nationality) ? $employee->nationality : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.designation') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->designation) ? $employee->designation : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.national_issurance_number') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->national_insurance_number) ? $employee->national_insurance_number : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name" class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.mobile') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->mobile) ? $employee->mobile : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.day_time_phone') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->day_time_phone) ? $employee->day_time_phone : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.home_telephone') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->home_telephone) ? $employee->home_telephone : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.marital_status') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->marital_status) ? $employee->marital_status : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.first_address') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->first_address) ? $employee->first_address : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.second_address') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->second_address) ? $employee->second_address : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.third_address') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->third_address) ? $employee->third_address : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name" class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.town') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->town) ? $employee->town : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.third_address') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->third_address) ? $employee->third_address : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.postcode') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->postcode) ? $employee->postcode : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.salary_type') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->salary_type) ? $employee->salary_type : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.date_of_join') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty(Carbon\Carbon::parse($employee->date_of_join)) ? Carbon\Carbon::parse($employee->date_of_join)->format('d-m-Y') : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-md-10 mb-5">
                            <label for="name" class="pb-2 fs-4 text-gray-600">{{ __('messages.employee.note') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->note) ? $employee->note : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6 d-flex flex-column mb-sm-0 mb-5">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.common.created_at') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->created_at) ? $employee->created_at->diffForHumans() : __('messages.common.n/a') }}</span>
                        </div>
                        @php
                            $clientUpdateTime = $employee->updated_at;
                            $userUpdateTime = $employee->updated_at;
                            $updateTime = max($clientUpdateTime, $userUpdateTime);
                        @endphp
                        <div class="col-sm-6 d-flex flex-column">
                            <label for="name"
                                class="pb-2 fs-4 text-gray-600">{{ __('messages.common.updated_at') }}
                                :</label>
                            <span
                                class="fs-4 text-gray-800">{{ !empty($employee->updated_at) ? $updateTime->diffForHumans() : __('messages.common.n/a') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" name="active-tab" id="clientActiveTab" value="{{ $activeTab }}">
        {{-- <div class="tab-pane fade" id="invoices" role="tabpanel" aria-labelledby="invoices-tab">
            @include('clients.invoice.index')
        </div> --}}

    </div>
</div>
