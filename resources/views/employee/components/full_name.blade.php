<div class="d-flex align-items-center">
    <div class="symbol symbol-circle symbol-50px overflow-hidden me-2">
        <a href="{{ route('clients.show', $row->id) }}">
            <div class="image image-circle image-mini me-2">
                @if ($row->profile)
                    <img src="{{ asset('storage') . $row->profile }}" alt="" class="user-img" width="50px"
                        height="50px">
                @else
                    <img src="{{ asset('images/avatar.png') }}" alt="" class="user-img" width="50px"
                        height="50px">
                @endif
            </div>
        </a>
    </div>
    {{-- @dd($row); --}}
    <div class="d-flex flex-column">
        <a href="{{ route('employees.show', $row->uuid) }}" class="mb-1 text-decoration-none">{{ $row->first_name }}</a>
        <span>{{ $row->email }}</span>
    </div>
</div>
