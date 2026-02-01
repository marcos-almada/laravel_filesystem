<x-main-layout>

    <div class="container mt-5">
        <div class="row">
            <div class="col">
                <p class="text-center display-3">Laboratório de FileSystem</p>

                <hr>

                <div class="d-flex gap-3 flex-wrap justify-content-center">
                    {{-- deixar acessivel o botal para varios tamanhos --}}
                    <a href="{{ route('storage.local.create') }}" class="btn btn-lg btn-primary">Criar arquivo</a>
                    <a href="{{ route('storage.local.append') }}" class="btn btn-lg btn-secondary">Adicionar conteúdo</a>
                    <a href="{{ route('storage.local.read') }}" class="btn btn-lg btn-success">Ler conteúdo</a>
                    <a href="{{ route('storage.local.read_multi') }}" class="btn btn-lg btn-info">Ler arquivo com múltiplas linhas</a>

                </div>

                <div class="d-flex gap-3 flex-wrap justify-content-center mt-5">
                    {{-- deixar acessivel o botal para varios tamanhos --}}
                    <a href="{{ route('storage.local.check_file') }}" class="btn btn-lg btn-warning">Verificar arquivo</a>
                    <a href="{{ route('storage.local.store_json') }}" class="btn btn-lg btn-primary">Armazenar arquivo</a>
                    <a href="{{ route('storage.local.read_json') }}" class="btn btn-lg btn-secondary">Ler arquivo JSON</a>
                    <a href="{{ route('storage.local.list') }}" class="btn btn-lg btn-info">Listar arquivos</a>
                </div>

                <div class="d-flex gap-3 flex-wrap justify-content-center mt-5">
                    {{-- deixar acessivel o botal para varios tamanhos --}}
                    <a href="{{ route('storage.local.delete') }}" class="btn btn-lg btn-danger">Deletar arquivo</a>
                </div>


                @if (session('retorno'))

                    <script>
                        alert("{{ session('retorno') }}");
                    </script>

                @endif



            </div>

        </div>
    </div>

</x-main-layout>
