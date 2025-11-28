<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        //try {
        $file = $request->file('file');

        // Load Excel file
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();

        // Convert to CSV
        $csvPath = storage_path('app/temp_import.csv');
        $csvFile = fopen($csvPath, 'w');

        $isFirstRow = true;
        foreach ($sheet->getRowIterator() as $row) {
            if ($isFirstRow) {
                $isFirstRow = false;
                continue; // Skip header row
            }

            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);

            $rowData = [];
            foreach ($cellIterator as $cell) {
                $rowData[] = $cell->getValue();
            }

            fputcsv($csvFile, $rowData);
        }

        fclose($csvFile);

        // Create temporary table and load data
        DB::statement("
                CREATE TEMPORARY TABLE temp_import (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    first_name VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                    last_name VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                    second_last_name VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                    phone_number VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                    street VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                    exterior_number VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                    interior_number VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                    neighborhood VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                    postal_code VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
                ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
            ");

        // Load data from CSV
        $csvPathEscaped = addslashes($csvPath);
        DB::statement("
                LOAD DATA LOCAL INFILE '{$csvPathEscaped}'
                INTO TABLE temp_import
                FIELDS TERMINATED BY ',' 
                ENCLOSED BY '\"'
                LINES TERMINATED BY '\\n'
                (first_name, last_name, second_last_name, phone_number, street, exterior_number, interior_number, neighborhood, postal_code)
            ");

        // Call stored procedure to process data
        DB::statement('CALL sp_process_massive_load()');

        // Clean up
        unlink($csvPath);

        return response()->json(['message' => 'Data imported successfully']);
        //
        //      } catch (\Exception $e) {
        //  return response()->json(['message' => 'Import failed', 'error' => $e->getMessage()], 500);
        //}
    }
}
