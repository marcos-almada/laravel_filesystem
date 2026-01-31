<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Routing\Route;

class FileController extends Controller
{
    //
    public function index() {
        return view('home');
    }

    public function storageLocalCreate() {

        // Criar arquivo no storage/app - local disk privado
        // Storage::put('file1.txt', 'Conteudo do arquivo 1');

        // Criar arquivo no storage/app/public - public disk publico
        Storage::disk('public')->put('file2.txt', 'Conteudo do arquivo 2');

        return "Arquivo criado com sucesso!";
    }

}

