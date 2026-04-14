<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HasilTindakan extends Controller
{
    //
    public function create($reservasi_id)
    {
        $reservasi = DataReservasi::with('pasien')->findOrFail($reservasi_id);

        // Pastikan hanya reservasi yang sudah 'check_in' yang bisa diisi hasilnya
        if ($reservasi->status !== 'check_in') {
            return redirect()->back()->with('error', 'Pasien belum melakukan check-in.');
        }

        return view('admin.hasil_tindakan.create', compact('reservasi'));
    }

    /**
     * Menyimpan data hasil tindakan
     */
    public function store(Request $request)
    {
        $request->validate([
            'reservasi_id' => 'required|exists:data_reservasis,id',
            'jenis_treatment' => 'required|string',
            'diagnosa_dokter' => 'required',
            // Tambahkan validasi lain sesuai kebutuhan
        ]);

        // Gunakan Database Transaction agar data aman (Atomic)
        DB::beginTransaction();

        try {
            $reservasi = DataReservasi::findOrFail($request->reservasi_id);

            // 1. Simpan ke tabel hasil_tindakans (Model: HasilTindakan)
            HasilTindakan::create([
                'reservasi_id' => $reservasi->id,
                'pasien_id'    => $reservasi->pasien_id,
                'dokter_id'    => $reservasi->dokter_id,
                'jenis_treatment' => $request->jenis_treatment,
                'diagnosa_dokter' => $request->diagnosa_dokter,
                'parameter_alat'  => $request->parameter_alat,
                'bahan_digunakan' => $request->bahan_digunakan,
                'reaksi_pasca_tindakan' => $request->reaksi,
                // Foto bisa dihandle dengan $request->file('...')->store('...')
            ]);

            // 2. Update status reservasi menjadi checkout
            $reservasi->update(['status' => 'checkout']);

            DB::commit();
            return redirect()->route('reservasi.index')->with('success', 'Tindakan selesai dan pasien telah checkout.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
