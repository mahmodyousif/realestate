<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


class ProjectsExport implements FromCollection , WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Project::select('name' , 'floors', 'total_units' , 'aria_range', 'location')->get();
    }

    public function headings(): array
    {
        return [
            'Name',
            'Floors',
            'Total Units' , 
            'Aria Range' , 
            'Location' , 
        ];
    }
}
