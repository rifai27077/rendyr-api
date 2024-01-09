<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImportValidator implements ToModel, WithHeadingRow, WithCalculatedFormulas, SkipsEmptyRows
{
    use Importable;

    public function model(array $row)
    {        
    }
}
