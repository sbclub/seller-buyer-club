<div class="card border-0 shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-modern table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    @if(isset($selectable) && $selectable)
                    <th style="width: 40px; padding-left: 1.25rem;">
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                        </div>
                    </th>
                    @endif
                    {{ $header }}
                </tr>
            </thead>
            <tbody>
                {{ $slot }}
            </tbody>
        </table>
    </div>
    @if(isset($pagination))
    <div class="card-footer bg-white border-top px-3 py-3">
        {{ $pagination }}
    </div>
    @endif
</div>
