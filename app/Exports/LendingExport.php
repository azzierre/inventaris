<?php
 
namespace App\Exports;
 
use App\Models\Lending;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
 
class LendingExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Ambil data dengan relasi agar tidak lambat (Eager Loading)
        return Lending::with(['item', 'user'])->get();
    }
 
    // Menentukan Header Excel
    public function headings(): array
    {
        return [
            'Item',
            'Total',
            'Borrower Name', // Diperjelas
            'Ket.',
            'Date',
            'Return Date',
            'Returned To',   // TAMBAHAN KOLOM BARU
            'Edited By',
        ];
    }
 
    // Mapping data sesuai kolom agar dinamis dan memproses rules tanggal
    public function map($lending): array
    {
        return [
            $lending->item->name ?? 'Item Deleted',
            $lending->total,
            $lending->name,
            $lending->notes ?? '-',
            $lending->date->format('M d, Y'),
            $lending->is_returned ? $lending->updated_at->format('M d, Y') : ' - ',
            
            // TAMBAHAN: Tampilkan nama jika sudah kembali, jika belum kasih strip (-)
            $lending->is_returned ? ($lending->returned_to ?? 'Unknown') : ' - ', 
            
            $lending->user->name ?? 'System',
        ];
    }
}