<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;

class MediaController extends Controller
{
    // Servir un fichier média (public ou privé selon les permissions)
    public function serve($filename)
    {
        $path = 'public/media/' . $filename;
        
        if (!Storage::exists($path)) {
            return response()->json(['error' => 'Fichier non trouvé'], 404);
        }

        return Storage::download($path);
    }
}
