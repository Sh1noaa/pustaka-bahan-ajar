@props(['class' => 'w-32 h-32'])

<img
    src="{{ asset('images/art/roles-clay-3d.jpg') }}"
    alt="Ilustrasi 3D peran User dan Admin"
    width="360"
    height="360"
    {{ $attributes->merge(['class' => "$class object-contain mix-blend-multiply select-none"]) }}
>
