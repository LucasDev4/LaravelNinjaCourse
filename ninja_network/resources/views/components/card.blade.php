@props(['highlight' => false])

<div @class(["highlight" => $highlight, "card"])>
    {{ $slot }}
    <a {{ $attributes }} class="btn">Detalhes da visualização</a>
</div>