@props(['animated' => false])

@php
    $parts = [
        [ 'shape' => 'M0 232.8L37 227.8V101.6L35.1 0H0V232.8Z', 'shadow' => [ 'from' => ['80%', '0%'], 'to' => ['50%', '100%'], 'start' => 1, 'time' => 0.5 ] ],
        [ 'shape' => 'M52 167.8L89 162.8V101.6L87.1 0H52V232.8Z', 'shadow' => [ 'from' => ['60%', '0%'], 'to' => ['50%', '100%'], 'start' => 0, 'time' => 0, 'stays' => true ] ],
        [ 'shape' => 'M104 232.8L141 227.8V101.6L139.1 0H104V232.8Z', 'shadow' => [ 'from' => ['70%', '0%'], 'to' => ['50%', '100%'], 'start' => 1, 'time' => 1.5 ] ],
        [ 'shape' => 'M255.1 171.6V208.2L153.6 215.8V178.5L255.1 171.6Z', 'motion' => 'from-right', 'start' => 0.8, 'time' => 0.15, 'shadow' => [ 'from' => ['0%', '50%'], 'to' => ['100%', '50%'], 'start' => 0.8, 'time' => 0.8, 'isBox' => true ] ],
        [ 'shape' => 'M239.9 85.2V121.2L153.6 121.5V85.6L239.9 85.2Z', 'motion' => 'grow', 'start' => 1.07, 'time' => 0.18 ],
        [ 'shape' => 'M190.1 213.1L153.6 215.8V0H190.1V213.1Z', 'motion' => 'rise', 'start' => 0.91, 'time' => 0.1, 'shadow' => [ 'from' => ['50%', '0%'], 'to' => ['50%', '40%'], 'start' => 0.8, 'time' => 0.8 ] ],
        [ 'shape' => 'M255 0H153.6V36.4H255V0Z', 'motion' => 'grow', 'start' => 1.01, 'time' => 0.06 ],
        [ 'shape' => 'M317 0V204.6L353.4 203.2V0H317Z', 'motion' => 'drop', 'start' => 1.18, 'time' => 0.25, 'shadow' => [ 'from' => ['50%', '0%'], 'to' => ['50%', '100%'], 'start' => 1.43, 'time' => 0.82 ] ],
        [ 'shape' => 'M391.7 0H278.7V36.4H391.7V0Z', 'motion' => 'grow', 'start' => 1.08, 'time' => 0.1 ],
        [ 'shape' => 'M501 84H415V120H501V84Z', 'motion' => 'grow', 'start' => 1.46, 'time' => 0.15 ],
        [ 'shape' => 'M414.8 0V202.2H451.8V0H414.8Z', 'motion' => 'drop', 'start' => 1.28, 'time' => 0.33, 'shadow' => [ 'from' => ['50%', '0%'], 'to' => ['50%', '40%'], 'start' => 1.61, 'time' => 0.86 ] ],
        [ 'shape' => 'M516.8 0H414.8V36.4H516.8V0Z', 'motion' => 'grow', 'start' => 1.18, 'time' => 0.15 ],
        [ 'shape' => 'M540.5 0H576.9V205.9L540.5 204.1V0Z', 'motion' => 'drop', 'start' => 1.33, 'time' => 0.22, 'shadow' => [ 'from' => ['50%', '100%'], 'to' => ['50%', '0%'], 'start' => 1.63, 'time' => 0.83 ] ],
        [ 'shape' => 'M540.5 167.5L639.5 173.1V209.1L540.5 204.1V167.5Z', 'motion' => 'from-left', 'start' => 1.53, 'time' => 0.1 ],
        [ 'shape' => 'M669.2 0H705.7V214.3L669.2 211.2V0Z', 'motion' => 'rise', 'start' => 1.63, 'time' => 0.18 ],
        [ 'shape' => 'M737 0L825.1 227.2L866.8 232.8L776.5 0H737Z', 'motion' => 'from-top', 'start' => 1.81, 'time' => 0.53, 'shadow' => [ 'from' => ['0%', '10%'], 'to' => ['80%', '100%'], 'start' => 1.7, 'time' => 1.3, 'isBox' => true, 'isMiddle' => true ] ],
        [ 'shape' => 'M733.1 216.8L771.5 220.8L866.8 0H826.7L733.1 216.8Z', 'motion' => 'from-bottom', 'start' => 1.7, 'time' => 0.63 ],
    ];
    $id = 'logo-'.Str::random(6).'-';
@endphp

<svg role="img" aria-label="Metflix" viewBox="0 0 867 233" {{ $attributes }}>
    @foreach ($parts as $index => $part)
        @php($shadow = $part['shadow'] ?? null)
        <g @class(['logo-'.($part['motion'] ?? '') => $animated && isset($part['motion'])]) style="--start: {{ $part['start'] ?? 0 }}s; --time: {{ $part['time'] ?? 0 }}s">
            <path d="{{ $part['shape'] }}" fill="#e50914" />
            @if ($shadow && ($animated || isset($shadow['stays'])))
                <linearGradient id="{{ $id.$index }}" x1="{{ $shadow['from'][0] }}" y1="{{ $shadow['from'][1] }}" x2="{{ $shadow['to'][0] }}" y2="{{ $shadow['to'][1] }}" gradientUnits="{{ isset($shadow['isBox']) ? 'objectBoundingBox' : 'userSpaceOnUse' }}">
                    <stop offset="0%" stop-opacity="{{ isset($shadow['isMiddle']) ? 0 : 0.6 }}" />
                    @isset($shadow['isMiddle'])
                        <stop offset="50%" stop-opacity="0.6" />
                    @endisset
                    <stop offset="100%" stop-opacity="0" />
                </linearGradient>
                <path d="{{ $part['shape'] }}" fill="url(#{{ $id.$index }})" @class(['logo-shadow' => ! isset($shadow['stays'])]) style="--start: {{ $shadow['start'] }}s; --time: {{ $shadow['time'] }}s" />
            @endif
        </g>
    @endforeach
</svg>
