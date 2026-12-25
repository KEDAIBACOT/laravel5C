@props(['placeholder' => null, 'statuses' => [], 'name' => 'status', 'all' => 'Semua status'])
<form method="get" class="row g-2 mb-3">
    @if ($placeholder)
        <div class="col-sm-6 col-lg-4"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}"></div>
    @endif
    {{ $slot }}
    @if ($statuses)
        <div class="col-sm-4 col-lg-3">
            <select name="{{ $name }}" class="form-select" aria-label="{{ $all }}">
                <option value="">{{ $all }}</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(request($name) === $status)>{{ \App\Support\Format::label($status) }}</option>
                @endforeach
            </select>
        </div>
    @endif
    <div class="col-auto"><button class="btn btn-outline-secondary">Terapkan</button></div>
    @if (array_filter(request()->except('page')))
        <div class="col-auto"><a href="{{ url()->current() }}" class="btn btn-link">Hapus filter</a></div>
    @endif
</form>
