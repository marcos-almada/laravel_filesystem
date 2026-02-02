<x-main-layout>

    <div class="container">
        <p class="text-center display-4 mt-5">Listagem de Metadados dos Arquivos</p>
        <hr>

        <div class="row">
            <div class="col">
                @foreach ($files as $file)
                    <div class="col-12 card-p-2">
                        <ul>
                            <li>Nome: {{ $file['name'] }}</li>
                            <li>Tamanho: {{ $file['size'] }} bytes</li>
                            <li>Última modificação: {{ $file['last_modified'] }}</li>
                            <li>URL: <a href="{{ Storage::url($file['name']) }}" target="_blank">{{ Storage::url($file['name']) }}</a></li>
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</x-main-layout>
