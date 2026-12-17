@props(['size' => 36])

<img src="{{ asset('images/logo-light.png') }}"
     alt="{{ config('app.name', 'VeriFix') }} Logo"
     class="bt-logo-light object-fit-contain flex-shrink-0"
     style="width: {{ $size }}px; height: {{ $size }}px;">
<img src="{{ asset('images/logo-dark.png') }}"
     alt="{{ config('app.name', 'VeriFix') }} Logo"
     class="bt-logo-dark object-fit-contain flex-shrink-0"
     style="width: {{ $size }}px; height: {{ $size }}px;">
