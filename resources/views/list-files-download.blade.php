<x-main-layout>

    <div class="container">
        <p class="text-center display-4 mt-5">Listagem de Arquivos para Download</p>
        <hr>

        <div class="row">
            <div class="col">
                @foreach ($files as $file)
                    <div class="col-12 card-p-2">
                        <ul>
                            <li>Nome: {{ $file['name'] }}</li>
                            <li>Tamanho: {{ $file['size'] }} bytes</li>
                            <li>Download: <a href="{{ route('storage.local.download', ['file' => $file['name']]) }}">Baixar</a></li>
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</x-main-layout>
