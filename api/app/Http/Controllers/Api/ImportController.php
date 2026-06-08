<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Imports\BooksImport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function import(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        $import = new BooksImport();
        Excel::import($import, $request->file('file'));

        return response()->json([
            'message'  => 'Import completed.',
            'imported' => $import->importedCount,
            'failed'   => count($import->failures),
            'errors'   => $import->failures,
        ]);
    }
}
