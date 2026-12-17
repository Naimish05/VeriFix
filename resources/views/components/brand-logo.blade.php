@props(['size' => 36])

<img src="{{ asset('images/logo-light.png') }}"
     alt="{{ config('app.name', 'VeriFix') }} Logo"
     class="bt-logo-light rounded-3 object-fit-cover shadow-sm flex-shrink-0"
     style="width: {{ $size }}px; height: {{ $size }}px;">
<img src="{{ asset('images/logo-dark.png') }}"
     alt="{{ config('app.name', 'VeriFix') }} Logo"
     class="bt-logo-dark rounded-3 object-fit-cover shadow-sm flex-shrink-0"
     style="width: {{ $size }}px; height: {{ $size }}px;">
