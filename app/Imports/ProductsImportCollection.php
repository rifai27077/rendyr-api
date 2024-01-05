<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImportCollection implements ToCollection, WithHeadingRow, WithCalculatedFormulas, SkipsEmptyRows
{
    use Importable;    

    public function collection(Collection $collection)
    {
        
    }
}
