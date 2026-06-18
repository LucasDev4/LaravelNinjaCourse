<x-layout>
    <h2>Ninjas atualmente disponiveis</h2>
    @if ($ola === "hello")
        <p>Oi esta dentro do if</p>
    @endif

    <ul>
        @foreach ($ninjas as $ninja)
            <li>
               <x-card href="/ninjas/{{ $ninja['id'] }}" :highlight="$ninja['skill'] >= 120">
                <h3>{{ $ninja['name'] }}</h3>
               </x-card>
            </li>
        @endforeach
    </ul>

</x-layout>