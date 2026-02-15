<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\GuruImport;
use App\Imports\SiswaImport;
use App\Imports\TempatImport;
use App\Imports\PenempatanImport;

class ImportController extends Controller
{
    // =============================
    // 📄 HALAMAN IMPORT
    // =============================

    public function index()
    {
        return view('admin.import.index');
    }

    // =============================
    // 📥 IMPORT DATA EXCEL
    // =============================

    public function importGuru(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:2048'
        ]);

        try {
            $import = new GuruImport();
            Excel::import($import, $request->file('file'));

            $successCount = $import->getSuccessCount();
            $failedCount  = $import->getFailedCount();
            $errors       = $import->getErrors();

            if ($successCount == 0 && $failedCount == 0) {
                return redirect()->route('guru.index') // ✅ sesuai ::resource('guru')
                    ->with('import_empty', 'File Excel kosong atau tidak ada data yang valid untuk diimport');
            }

            if ($successCount > 0) {
                if ($failedCount > 0) {
                    return redirect()->route('guru.index')
                        ->with('import_success', $successCount)
                        ->with('import_failed', $failedCount)
                        ->with('import_errors', $errors);
                }

                return redirect()->route('guru.index')
                    ->with('import_success', $successCount);
            }

            return redirect()->route('guru.index')
                ->with('import_failed', $failedCount)
                ->with('import_errors', $errors);

        } catch (\Exception $e) {
            return redirect()->route('guru.index')
                ->with('import_empty', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function importSiswa(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:2048'
        ]);

        try {
            $import = new SiswaImport();
            Excel::import($import, $request->file('file'));

            $successCount = $import->getSuccessCount();
            $failedCount  = $import->getFailedCount();
            $errors       = $import->getErrors();

            if ($successCount == 0 && $failedCount == 0) {
                return redirect()->route('siswa.index') // ✅ sesuai Route::resource('siswa')
                    ->with('import_empty', 'File Excel kosong atau tidak ada data yang valid untuk diimport');
            }

            if ($successCount > 0) {
                if ($failedCount > 0) {
                    return redirect()->route('siswa.index')
                        ->with('import_success', $successCount)
                        ->with('import_failed', $failedCount)
                        ->with('import_errors', $errors);
                }

                return redirect()->route('siswa.index')
                    ->with('import_success', $successCount);
            }

            return redirect()->route('siswa.index')
                ->with('import_failed', $failedCount)
                ->with('import_errors', $errors);

        } catch (\Exception $e) {
            return redirect()->route('siswa.index')
                ->with('import_empty', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function importTempat(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:2048'
        ]);

        try {
            $import = new TempatImport();
            Excel::import($import, $request->file('file'));

            $successCount = $import->getSuccessCount();
            $failedCount  = $import->getFailedCount();
            $errors       = $import->getErrors();

            if ($successCount == 0 && $failedCount == 0) {
                return redirect()->route('tempat.index') // ✅ sesuai Route::resource('tempat')
                    ->with('import_empty', 'File Excel kosong atau tidak ada data yang valid untuk diimport');
            }

            if ($successCount > 0) {
                if ($failedCount > 0) {
                    return redirect()->route('tempat.index')
                        ->with('import_success', $successCount)
                        ->with('import_failed', $failedCount)
                        ->with('import_errors', $errors);
                }

                return redirect()->route('tempat.index')
                    ->with('import_success', $successCount);
            }

            return redirect()->route('tempat.index')
                ->with('import_failed', $failedCount)
                ->with('import_errors', $errors);

        } catch (\Exception $e) {
            return redirect()->route('tempat.index')
                ->with('import_empty', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function importPenempatan(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:2048'
        ]);

        try {
            $import = new PenempatanImport();
            Excel::import($import, $request->file('file'));

            $successCount = $import->getSuccessCount();
            $failedCount  = $import->getFailedCount();
            $errors       = $import->getErrors();

            if ($successCount == 0 && $failedCount == 0) {
                return redirect()->route('admin.penempatan.index') // ✅ sesuai nama manual di web.php
                    ->with('import_empty', 'File Excel kosong atau tidak ada data yang valid untuk diimport');
            }

            if ($successCount > 0) {
                if ($failedCount > 0) {
                    return redirect()->route('admin.penempatan.index')
                        ->with('import_success', $successCount)
                        ->with('import_failed', $failedCount)
                        ->with('import_errors', $errors);
                }

                return redirect()->route('admin.penempatan.index')
                    ->with('import_success', $successCount);
            }

            return redirect()->route('admin.penempatan.index')
                ->with('import_failed', $failedCount)
                ->with('import_errors', $errors);

        } catch (\Exception $e) {
            return redirect()->route('admin.penempatan.index')
                ->with('import_empty', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // =============================
    // 📄 TEMPLATE DOWNLOAD
    // =============================

    public function templateGuru()
    {
        $file = storage_path('app/templates/template_guru.xlsx');

        if (!file_exists($file)) {
            return back()->with('error', 'Template file tidak ditemukan');
        }

        return response()->download($file);
    }

    public function templateSiswa()
    {
        $file = storage_path('app/templates/template_siswa.xlsx');

        if (!file_exists($file)) {
            return back()->with('error', 'Template file tidak ditemukan');
        }

        return response()->download($file);
    }

    public function templateTempat()
    {
        $file = storage_path('app/templates/template_tempat.xlsx');

        if (!file_exists($file)) {
            return back()->with('error', 'Template file tidak ditemukan');
        }

        return response()->download($file);
    }

    public function templatePenempatan()
    {
        $file = storage_path('app/templates/template_penempatan.xlsx');

        if (!file_exists($file)) {
            return back()->with('error', 'Template file tidak ditemukan');
        }

        return response()->download($file);
    }
}