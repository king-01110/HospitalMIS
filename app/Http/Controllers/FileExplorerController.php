<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FileExplorerController extends Controller
{
    public function index()
    {
        $files = File::files(public_path());
        return view('files', compact('files'));
    }

    public function explore(Request $request)
    {
        $path = $request->input('path', public_path());
        $files = File::files($path);
        $directories = File::directories($path);

        return response()->json(['files' => $files, 'directories' => $directories]);
    }
}

