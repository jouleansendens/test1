<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\PesertaMagangModel;
use App\Models\DokumenModel;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $peserta = PesertaMagangModel::with('dokumen')->where('id_user', $user->id)->first();

        $uploaded_documents = $peserta ? $peserta->dokumen : collect();

        return view('Public.User.profile', compact('user', 'peserta', 'uploaded_documents'));
    }

    public function updateDocuments(Request $request)
    {
        $user = Auth::user();
        $peserta = PesertaMagangModel::where('id_user', $user->id)->first();

        if (!$peserta) {
            Alert::error('Gagal', 'Data peserta tidak ditemukan. Silakan lengkapi pendaftaran magang terlebih dahulu.');
            return redirect()->back();
        }

        $documentTypes = [
            'cv'          => 'CV',
            'ktp'         => 'KTP',
            'ktm'         => 'KTM',
            'transkrip'   => 'Transkrip Nilai',
            'portofolio'  => 'Portofolio',
            'rekomendasi' => 'Surat Rekomendasi',
            'rapor'       => 'Rapor',
            'sertifikat'  => 'Sertifikat',
        ];

        $uploadCount = 0;

        foreach ($documentTypes as $inputName => $dbValue) {
            if ($request->hasFile($inputName)) {
                
                $request->validate([
                    $inputName => 'mimes:pdf,jpg,jpeg,png|max:2048',
                ], [
                    "$inputName.mimes" => "Format dokumen $dbValue harus PDF, JPG, atau PNG.",
                    "$inputName.max" => "Ukuran dokumen $dbValue maksimal 2MB.",
                ]);

                $file = $request->file($inputName);

                $existingDoc = DokumenModel::where('id_peserta', $peserta->id)
                                ->where('jenis_dokumen', $dbValue)
                                ->first();

                if ($existingDoc) {
                    if (Storage::disk('public')->exists($existingDoc->file_path)) {
                        Storage::disk('public')->delete($existingDoc->file_path);
                    }
                    $existingDoc->delete();
                }

                $filename = time() . '_' . $inputName . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('dokumen/' . $peserta->id, $filename, 'public');

                DokumenModel::create([
                    'id_peserta'     => $peserta->id,
                    'jenis_dokumen'  => $dbValue,
                    'file_path'      => $path,
                    'user_input'     => $user->id
                ]);

                $uploadCount++;
            }
        }

        if ($uploadCount > 0) {
            Alert::success('Berhasil', "$uploadCount dokumen berhasil diperbarui!");
        } else {
            Alert::info('Info', 'Tidak ada dokumen baru yang dipilih.');
        }

        return redirect()->back();
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'          => 'required|string|max:100',
            'email'         => 'required|email|max:100|unique:users,email,' . $user->id,
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
        ]);

        $user->update([
            'name'          => $request->name,
            'email'         => $request->email,
            'telepon'       => $request->phone,
            'alamat'        => $request->address,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        Alert::success('Berhasil', 'Profil berhasil diperbarui!');
        return redirect()->back();
    }

    /**
     * Menangani pergantian password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini harus diisi.',
            'password.required'         => 'Password baru harus diisi.',
            'password.min'              => 'Password baru minimal 8 karakter.',
            'password.confirmed'        => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        Alert::success('Berhasil', 'Password berhasil diubah!');
        return redirect()->back();
    }
}