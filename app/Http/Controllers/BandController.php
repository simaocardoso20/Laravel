<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BandController extends Controller
{

   public function index()
{
    // Trazer todas as bandas
    $bands = DB::table('bands')->get();

    // Trazer os álbuns + contar
    $bandsWithAlbums = $bands->map(function($band) {
        $band->albums = DB::table('albums')
            ->where('band_id', $band->id)
            ->get();

        // contador de álbuns
        $band->albums_count = $band->albums->count();

        return $band;
    });

    return view('bands.index', ['bands' => $bandsWithAlbums]);
}



public function create()
{
    // Apenas retorna a view de criação
    return view('bands.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'album_name' => 'required|string|max:255',
        'release_date' => 'required|date',
        'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    // Criar a banda
    $bandId = DB::table('bands')->insertGetId([
        'name' => $request->name,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Fazer upload da imagem do álbum
    $imagePath = null;
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images/albums'), $filename);
        $imagePath = 'images/albums/' . $filename;
    }

    // Criar o álbum associado
    DB::table('albums')->insert([
        'name' => $request->album_name,
        'release_date' => $request->release_date,
        'image' => $imagePath,
        'band_id' => $bandId,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->route('bands.index')->with('success', 'Band and album created successfully!');
}


public function show($id)
{
    $band = DB::table('bands')->where('id', $id)->first();

    if (!$band) {
        return redirect()->route('bands.index')->with('error', 'Band not found.');
    }

    $albums = DB::table('albums')->where('band_id', $id)->get();

    return view('bands.show', compact('band', 'albums'));
}


    public function edit($id)
    {
        // Lógica para mostrar o formulário de edição de banda
        $band = DB:: table('bands')->where('id', $id)->first();
        return view('bands.edit', compact('band'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    $data = [
        'name' => $request->name,
        'updated_at' => now(),
    ];

    // Se o utilizador enviou uma nova imagem, faz upload
    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('images/bands'), $filename);
        $data['photo'] = 'images/bands/' . $filename;
    }

    DB::table('bands')->where('id', $id)->update($data);

    return redirect()->route('bands.index')
                     ->with('success', 'Band updated successfully.');
}


    public function destroy($id)
    {
        // Lógica para apagar uma banda específica
        DB:: table('bands')->where('id', $id)->delete();

        return redirect()->route('bands.index')
                         ->with('success', 'Band deleted successfully.');
    }
}
