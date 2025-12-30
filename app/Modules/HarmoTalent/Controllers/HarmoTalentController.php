<?php

namespace App\Modules\HarmoTalent\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modules\Instansi\Models\Instansi;

class HarmoTalentController extends Controller
{
    public function tampilan()
    {
        return view('harmotalent'); 
    }

    public function showResult(Request $request)
    {
        // 1. Ambil Semua Parameter
        $bakat = $request->query('bakat');
        $kategori = $request->query('kategori');
        $sort = $request->query('sort'); // <-- Parameter Baru

        // 2. Query Dasar
        $query = Instansi::where('status', 'approved')
                         ->where('bakat', $bakat);

        // 3. Filter Kategori (TK/Daycare)
        if ($kategori === 'TK') {
            $query->where('jenis', 'TK/PG');
        } elseif ($kategori === 'Daycare') {
            $query->where('jenis', 'Daycare');
        }

        // 4. Logika Sorting (Termurah)
        if ($sort === 'termurah') {
            $query->orderBy('biaya_pendaftaran', 'asc'); // asc = kecil ke besar
        } else {
            // Default sorting (opsional, misalnya ID terbaru)
            $query->orderBy('id', 'desc');
        }

        // 5. Eksekusi Data
        $instansi = $query->get();
        $instansiJson = $instansi->toJson();

        // Kirim semua variabel ke View (termasuk $sort)
        return view('wali.result_talent', compact('instansiJson', 'bakat', 'kategori', 'sort'));
    }
}