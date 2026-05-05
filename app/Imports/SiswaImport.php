<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class SiswaImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {

            // Skip baris kosong
            if (
                empty($row['nis']) ||
                empty($row['nama']) ||
                empty($row['kelas'])
            ) {
                continue;
            }

            // Cek NIS sudah ada?
            $cekSiswa = Siswa::where('nis', $row['nis'])->first();
            if ($cekSiswa) {
                continue; // skip jika duplikat
            }

            // 1️⃣ Simpan ke tabel siswas
            $siswa = Siswa::create([
                'nis'   => $row['nis'],
                'nama'  => $row['nama'],
                'kelas' => $row['kelas'],
            ]);

            // Password default
            $password = $row['password'] ?? '123456';

            // 2️⃣ Buat akun login
            User::create([
                'name'       => $row['nama'],
                'email'      => $row['nis'].'@student.local',
                'nip'        => $row['nis'], // NIS masuk nip
                'password'   => Hash::make($password),
                'pegawai_id' => null,
                'role'       => 'siswa',
            ]);
        }
    }
}
