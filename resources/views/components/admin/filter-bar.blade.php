<div class="card border-0 shadow-sm mb-4 filter-bar">
    <div class="card-body p-3">
        <form action="" method="GET" class="row g-3 align-items-center">
            <!-- Search -->
            <div class="col-md-4 col-xl-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="{{ $searchPlaceholder ?? 'Search...' }}" value="{{ request('search') }}">
                </div>
            </div>
            
            {{ $filters ?? '' }}

            <!-- Actions -->
            <div class="col-md-auto ms-auto d-flex gap-2">
                <a href="{{ url()->current() }}" class="btn btn-sm btn-light border">Reset</a>
                <button type="submit" class="btn btn-sm btn-primary px-3">Apply</button>
            </div>
        </form>
    </div>
</div>
