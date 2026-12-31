<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MasterItemExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return MasterItem::with('kategoris')->orderBy('id')->get();
    }

		public function headings(): Array {
			return [
				'No.',
				'Kategori',
				'Item',
				'Supplier',
				'Harga',
				'Laba',
				'Harga Jual'
			];
		}

		public function map($item): Array {
			return [
				$item->kode,
				$item->kategoris->pluck('nama')->implode(', '),
				$item->nama,
				$item->supplier,
				$item->harga_beli,
				$item->laba,
				round($item->harga_beli + ($item->harga_beli * $item->laba/100))
			];
		}
}
