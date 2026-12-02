<?php

namespace App\Exports;

use App\Models\Plant;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Collection; // <-- ADDED THIS

class PlantsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    // ADDED ": Collection" HERE
    public function collection(): Collection
    {
        $query = Plant::where('user_id', Auth::id());

        if (!empty($this->filters['category'])) {
            $query->where('category', $this->filters['category']);
        }
        if (!empty($this->filters['stock_status'])) {
            $query->where('stock_status', $this->filters['stock_status']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return ['ID', 'Plant Name', 'Category', 'Unit Price (PHP)', 'Stock Status', 'Description'];
    }

    public function map($plant): array
    {
        return [
            $plant->id,
            $plant->name,
            ucfirst($plant->category),
            $plant->unit_price,
            ucfirst($plant->stock_status),
            $plant->description,
        ];
    }
}