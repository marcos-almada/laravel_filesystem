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

                {{-- delete --}}
                <div class="gap-3 flex-wrap justify-content-center mt-5 border p-3">
                    {{-- deixar acessivel o botal para varios tamanhos --}}
                    DELETAR ARQUIVO<br>
                    @foreach ($files as $file)
                        <div class="row border mb-1">
                            <div class="col d-flex justify-content-between align-items-center">
                                <p >{{ $file }}</p>
                                <a href="{{ route('storage.local.delete', ['filename' => basename($file)]) }}" class="btn btn-sm btn-danger">Deletar</a>
                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="gap-3 flex-wrap justify-content-center mt-5 p-5">
                    {{-- deixar acessivel o botal para varios tamanhos --}}
                    <a href="{{ route('storage.local.create_folder') }}" class="btn btn-lg btn-primary">Criar pasta</a>
                    <a href="{{ route('storage.local.delete_folder') }}" class="btn btn-lg btn-secondary">Deletar pasta</a>
                    <a href="{{ route('storage.local.list_files_metadata') }}" class="btn btn-lg btn-info">Listar metadados</a>
                </div>

                <div class="text-center gap-3 flex-wrap justify-content-center mt-5 border p-3 mb-5">
                    {{-- deixar acessivel o botal para varios tamanhos --}}
                    <strong>Download Arquivos</strong><br>
                    @foreach ($files as $file)
                        <div class="row border mb-1">
                            <div class="col d-flex justify-content-between align-items-center">
                                <p >{{ $file }}</p>
                                <a href="{{ route('storage.local.list_for_download', ['filename' => basename($file)]) }}" class="btn btn-sm btn-primary">Baixar</a>
                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="gap-3 flex-wrap justify-content-center mt-5 border p-3 mb-5">
                    {{-- deixar acessivel o botal para varios tamanhos --}}
                    <h3 class="text-center">Upload de Arquivo</h3>
                    <form action="{{ route('storage.local.upload') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-3 align-items-center">
                        @csrf
                        <input type="file" name="file" id="file" class="form-control w-50">
                        @error('file')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-lg btn-primary">Enviar</button>
                    </form>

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
