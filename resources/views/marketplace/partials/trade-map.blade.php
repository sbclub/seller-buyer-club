{{-- Drawing of India with sports goods centres and buyer cities. An illustration, not a record of shipments. --}}
@php
    // Latitude and longitude to drawing units; the outline and the cities share it.
    $project = fn (float $lat, float $lon): array => [round(($lon - 68) * 17 + 14, 1), round((37.4 - $lat) * 19 + 10, 1)];

    // Simplified, with the northern border as on the Survey of India map.
    $outline = [[37, 74.6], [36.6, 75.6], [35.9, 76.2], [35.6, 77.8], [35.9, 79.4], [34.6, 80.2], [33.2, 79.2], [32.5, 79], [31, 79.2], [30.3, 81], [28.8, 80.3], [27.5, 83.2], [26.5, 85.5], [26.5, 88], [28, 88.2], [27.2, 89], [26.8, 92], [28, 92.5], [29.3, 95.5], [28.2, 97.3], [27, 97], [24, 94.5], [22, 93],
        [23.5, 91.5], [25.2, 89.8], [22.6, 88.8], [21.5, 87], [19.5, 85], [17, 82.3], [15.5, 80.2], [13, 80.3], [10.5, 79.8], [8.1, 77.5], [10, 76.2], [12.5, 74.9],
        [15.5, 73.8], [18.9, 72.8], [20.8, 72.9], [21, 70], [22.5, 68.9], [23.6, 68.4], [24.3, 71], [25.5, 70.2], [27.5, 70.5], [29.5, 73.4], [31, 74.5], [32.5, 74.8], [33.2, 73.7], [34.5, 73.5], [35.6, 72.7], [36.7, 73]];

    // [latitude, longitude, sports goods centre, label on the left]
    $cities = [
        'Jalandhar' => [31.33, 75.58, true, true], 'Ludhiana' => [30.9, 75.85, true, false], 'Meerut' => [28.98, 77.7, true, false], 'Delhi' => [28.61, 77.21, false, true],
        'Jaipur' => [26.91, 75.79, false, true], 'Ahmedabad' => [23.02, 72.57, false, true], 'Mumbai' => [19.08, 72.88, false, true], 'Pune' => [18.52, 73.86, false, false],
        'Hyderabad' => [17.39, 78.49, false, false], 'Bengaluru' => [12.97, 77.59, false, true], 'Chennai' => [13.08, 80.27, false, false], 'Kolkata' => [22.57, 88.36, false, false],
        'Lucknow' => [26.85, 80.95, false, false], 'Kochi' => [9.93, 76.27, false, true],
    ];

    $routes = [['Jalandhar', 'Mumbai'], ['Jalandhar', 'Bengaluru'], ['Ludhiana', 'Chennai'], ['Meerut', 'Kolkata'], ['Ludhiana', 'Ahmedabad'], ['Meerut', 'Hyderabad'], ['Jalandhar', 'Pune'], ['Meerut', 'Kochi'], ['Ludhiana', 'Lucknow'], ['Jalandhar', 'Jaipur']];
@endphp
<svg class="ed-map" viewBox="0 0 520 580" role="img" aria-label="Illustration of India: goods from Jalandhar, Ludhiana and Meerut reaching cities across the country">
    <defs>
        <linearGradient id="ed-route" x1="0" x2="1"><stop offset="0" stop-color="#f3842d"/><stop offset="1" stop-color="#2dd4bf"/></linearGradient>
        <pattern id="ed-dots" width="11" height="11" patternUnits="userSpaceOnUse"><circle cx="5.5" cy="5.5" r="1.7" fill="#fff" fill-opacity=".17"/></pattern>
    </defs>
    <polygon fill="url(#ed-dots)" points="{{ collect($outline)->map(fn ($point) => implode(',', $project(...$point)))->join(' ') }}"/>
    <g data-routes>
        @foreach($routes as [$from, $to])
            @php
                [$x1, $y1] = $project($cities[$from][0], $cities[$from][1]);
                [$x2, $y2] = $project($cities[$to][0], $cities[$to][1]);
                $curve = [($x1 + $x2) / 2 - ($y2 - $y1) * 0.25, ($y1 + $y2) / 2 + ($x2 - $x1) * 0.25];
            @endphp
            <path class="ed-map__route" style="--i:{{ $loop->index }}" pathLength="1" d="M{{ $x1 }},{{ $y1 }} Q{{ round($curve[0], 1) }},{{ round($curve[1], 1) }} {{ $x2 }},{{ $y2 }}"/>
        @endforeach
    </g>
    @foreach($cities as $name => [$lat, $lon, $isHub, $labelLeft])
        @php([$x, $y] = $project($lat, $lon))
        @if($isHub)<circle class="ed-map__pulse" style="--d:{{ $loop->index * 0.5 }}s" cx="{{ $x }}" cy="{{ $y }}" r="5"/>@endif
        <circle @class(['ed-map__city', 'is-hub' => $isHub]) cx="{{ $x }}" cy="{{ $y }}" r="{{ $isHub ? 5.5 : 3.6 }}"/>
        <text x="{{ $labelLeft ? $x - 9 : $x + 9 }}" y="{{ $y + 4 }}" @if($labelLeft) text-anchor="end" @endif>{{ $name }}</text>
    @endforeach
</svg>
