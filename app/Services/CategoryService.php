<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryService
{
    public function getDropdownCategory(Request $request)
    {
        $search = $request->query('search');
        $limit = $request->query('limit') ?? 10;

        $query = Category::select(['kode_kategori', 'nama_kategori'])
            ->searchByNameAndCode($search);

        return $query->simplePaginate($limit);
    }
}
