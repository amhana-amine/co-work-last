@props(['icon', 'size' => 'text-lg'])

<span {{ $attributes->merge(['class' => $size]) }}>
    @switch($icon)
        @case('wifi') 📶 @break
        @case('coffee') ☕ @break
        @case('projector') 📽️ @break
        @case('parking') 🚗 @break
        @case('printer') 🖨️ @break
        @case('phone') 📞 @break
        @case('whiteboard') 📋 @break
        @case('snowflake') ❄️ @break
        @case('sun') ☀️ @break
        @case('speaker') 🔊 @break
        @case('star') ⭐ @break
        @case('shield') 🛡️ @break
        @case('clock') 🕐 @break
        @case('camera') 📷 @break
        @case('kitchen') 🍽️ @break
        @case('tv') 📺 @break
        @case('microphone') 🎤 @break
        @case('computer') 💻 @break
        @case('chair') 🪑 @break
        @case('plant') 🌱 @break
        @case('car') 🚗 @break
        @default ⭐
    @endswitch
</span>
