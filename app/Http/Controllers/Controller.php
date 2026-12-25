<?php

namespace App\Http\Controllers;

abstract class Controller
{
    // Jalankan aksi, tampilkan pesan kalau aturan bisnis dilanggar
    protected function coba(callable $aksi, string $pesan)
    {
        try {
            $aksi();
        } catch (\DomainException $e) {
            return back()->withErrors($e->getMessage())->withInput();
        }

        return redirect()->to(url()->previousPath())->with('sukses', $pesan);
    }
}
