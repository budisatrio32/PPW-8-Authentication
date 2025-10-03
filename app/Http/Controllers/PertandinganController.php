<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use Illuminate\Http\Request;

class PertandinganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // SOAL 3: Filter berdasarkan liga
        $selectedLiga = $request->get('liga', 'all');
        
        // SOAL 5: Pencarian tim/kode pertandingan
        $q = $request->get('q', '');
        
        // Query builder untuk filter dan pencarian
        $query = Pertandingan::query();
        
        // Filter liga (SOAL 3)
        if ($selectedLiga !== 'all') {
            $query->where('liga', $selectedLiga);
        }
        
        // Pencarian tim atau kode pertandingan (SOAL 5)
        if (!empty($q)) {
            $query->where(function($subQuery) use ($q) {
                $subQuery->where('home_team', 'LIKE', '%' . $q . '%')
                        ->orWhere('away_team', 'LIKE', '%' . $q . '%')
                        ->orWhere('kode_pertandingan', 'LIKE', '%' . $q . '%');
            });
        }
        
        // Ambil data yang sudah difilter
        $data = $query->get();
        
        // SOAL 4: Statistik pertandingan
        $totalPertandingan = $data->count();
        $totalHargaSemua = $data->sum('harga_tiket');
        $hargaTertinggi = $data->max('harga_tiket');
        $hargaTerendah = $data->min('harga_tiket');
        
        // Daftar liga untuk dropdown (SOAL 3)
        $daftarLiga = Pertandingan::distinct()->pluck('liga')->toArray();
        
        return view('pertandingan', compact(
            'data',
            'selectedLiga',
            'q',
            'daftarLiga',
            'totalPertandingan',
            'totalHargaSemua',
            'hargaTertinggi',
            'hargaTerendah'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pertandingan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_pertandingan' => 'required|string|unique:pertandingan,kode_pertandingan',
            'tanggal' => 'required|date',
            'home_team' => 'required|string|max:255',
            'away_team' => 'required|string|max:255',
            'stadion' => 'required|string|max:255',
            'liga' => 'required|string|max:255',
            'musim' => 'required|string|max:255',
            'harga_tiket' => 'required|integer|min:0',
        ]);

        Pertandingan::create($request->all());

        return redirect()->route('pertandingan.index')
                        ->with('success', 'Pertandingan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pertandingan = Pertandingan::findOrFail($id);
        return view('pertandingan.edit', compact('pertandingan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $pertandingan = Pertandingan::findOrFail($id);
        
        $request->validate([
            'kode_pertandingan' => 'required|string|unique:pertandingan,kode_pertandingan,' . $id,
            'tanggal' => 'required|date',
            'home_team' => 'required|string|max:255',
            'away_team' => 'required|string|max:255',
            'stadion' => 'required|string|max:255',
            'liga' => 'required|string|max:255',
            'musim' => 'required|string|max:255',
            'harga_tiket' => 'required|integer|min:0',
        ]);

        $pertandingan->update($request->all());

        return redirect()->route('pertandingan.index')
                        ->with('success', 'Pertandingan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pertandingan = Pertandingan::findOrFail($id);
        $pertandingan->delete();

        return redirect()->route('pertandingan.index')
                        ->with('success', 'Pertandingan berhasil dihapus!');
    }
}
