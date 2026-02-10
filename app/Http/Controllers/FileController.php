<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Routing\Route;
use Illuminate\Support\Str;

class FileController extends Controller
{
    //
    public function index() {
        return view('home')->with('files', $this->listFiles());


    }

    public function storageLocalCreate() {

        // Criar arquivo no storage/app - local disk privado
        // Storage::put('file1.txt', 'Conteudo do arquivo 1');

        // Criar arquivo no storage/app/public - public disk publico
        Storage::disk('public')->put('file2.txt', 'Conteudo do arquivo 2');

        return "Arquivo criado com sucesso!";
    }

    public function storageLocalAppend() {

        // Storage::append('file3.txt', Str::random(100));

        // Adicionar conteudo ao arquivo no storage/app/public - public disk publico
        Storage::disk('public')->append('file4.txt', Str::random(100));

        return redirect()->route('home');
    }

    public function storageLocalRead() {

        // $content = Storage::get('file1.txt');

        $content = Storage::disk('public')->get('file2.txt');

        return $content;
    }

    public function storageLocalReadMulti() {

        // $files = Storage::files('');

        $lines = Storage::get('file3.txt');

        $lines = explode(PHP_EOL, $lines);

        foreach($lines as $line) {
            echo $line . "<br>";
        }
    }

    public function storageLocalCheckFile() {

        // $exists = Storage::exists('file1.txt');

        $exists = Storage::disk('public')->exists('file2.txt');

        if($exists) {
            echo "O arquivo existe!";
        } else {
            echo "O arquivo nao existe!";
        }

        echo "<br>";

        if(Storage::missing('file11.txt')) {
            echo "O arquivo nao existe!";
        } else {
            echo "O arquivo existe!";
        }
    }

    public function storeJSON() {
        $data = [
            [
                'nome' => 'Joao',
                'email' => 'joao.silva@example.com',
                'idade' => 25,
                'cidade' => 'Sao Paulo'
            ],
            [
                'nome' => 'Maria',
                'email' => 'maria.souza@example.com',
                'idade' => 30,
                'cidade' => 'Rio de Janeiro'
            ],
            [
                'nome' => 'Pedro',
                'email' => 'pedro.santos@example.com',
                'idade' => 28,
                'cidade' => 'Belo Horizonte'
            ]
        ];

        Storage::put('users.json', json_encode($data));

        return redirect()->route('home')->with('retorno', 'Arquivo JSON criado com sucesso!');
    }

    public function readJSON() {

        $data = Storage::json('users.json');

        foreach($data as $user) {
            echo "Nome: " . $user['nome'] . "<br>";
            echo "Email: " . $user['email'] . "<br>";
            echo "Idade: " . $user['idade'] . "<br>";
            echo "Cidade: " . $user['cidade'] . "<br>";
            echo "<hr>";
        }

    }

    public function listFiles() {

        $files = Storage::disk('public')->files();
        // pegar todos do storange /app
        // $files = Storage::allFiles('');

        // foreach($files as $file) {
        //     echo $file . "<br>";
        // }

        return $files;

    }

    public function deleteFile($filename) {

        Storage::disk('public')->delete($filename);

        // delete all files in public disk
        // $files = Storage::disk('public')->files();
        // Storage::disk('public')->delete($files);

        return redirect()->route('home')->with('retorno', 'Arquivo deletado com sucesso!');
    }

    //folder operations
    public function createFolder() {
        Storage::disk('public')->makeDirectory('nova_pasta');
        return redirect()->route('home')->with('retorno', 'Pasta criada com sucesso!');
    }

    public function deleteFolder() {
        Storage::disk('public')->deleteDirectory('nova_pasta');
        return redirect()->route('home')->with('retorno', 'Pasta deletada com sucesso!');
    }

    // metadata operations
    public function listFilesMetadata() {
        $list_files = Storage::allFiles();

        $files = [];

        foreach($list_files as $file) {
            $files[] = [
                'name' => $file,
                'size' => Storage::size($file),
                'last_modified' => date('d/m/Y H:i:s', Storage::lastModified($file)),
                'mime_type' => Storage::mimeType($file),
            ];
        }

        return view('list-files-metadata')->with('files', $files);


    }

    public function listFilesForDownload() {
        $list_files = Storage::disk('public')->files();
        // $list_files = Storage::allFiles();

        $files = [];

        foreach($list_files as $file) {
            $files[] = [
                'name' => $file,
                'size' => Storage::disk('public')->size($file),
                'file_url' => basename($file),
            ];
        }

        return view('list-files-download')->with('files', $files);
    }

    public function uploadFile(Request $request) {
        $request->validate([
            'file' => 'required|file|mimes:png,jpg,pdf|max:2048',
        ],
        [
            'file.required' => 'O arquivo é obrigatório.',
            'file.file' => 'O campo deve ser um arquivo.',
            'file.mimes' => 'O arquivo deve ser do tipo: png, jpg, pdf.',
            'file.max' => 'O arquivo não pode ser maior que 2MB.',
        ]);

        // solução para salvar o arquivo na pasta storange/app/uploads

        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();

        $file->storeAs('uploads', $filename);

        return redirect()->route('home')->with('retorno', 'Arquivo enviado com sucesso!');
    }

}

