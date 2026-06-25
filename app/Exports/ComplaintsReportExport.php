<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ComplaintsReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;
    
    public function __construct($data)
    {
        $this->data = $data;
    }
    
    public function collection()
    {
        return $this->data['complaints'];
    }
    
    public function headings(): array
    {
        return [
            'ID',
            'Title',
            'Student Name',
            'Student Email',
            'Category',
            'Priority',
            'Status',
            'Description',
            'Assigned Admin',
            'Created At',
            'Updated At',
            'Resolution Time (Days)'
        ];
    }
    
    public function map($complaint): array
    {
        $resolutionTime = 'N/A';
        if ($complaint->status === 'resolved' && $complaint->updated_at) {
            $resolutionTime = $complaint->created_at->diffInDays($complaint->updated_at);
        }
        
        return [
            $complaint->id,
            $complaint->title,
            $complaint->student->name ?? 'N/A',
            $complaint->student->email ?? 'N/A',
            ucfirst($complaint->category),
            ucfirst($complaint->priority),
            ucwords(str_replace('_', ' ', $complaint->status)),
            strip_tags($complaint->description ?? ''),
            $complaint->assignedAdmin->name ?? 'Unassigned',
            $complaint->created_at->format('Y-m-d H:i:s'),
            $complaint->updated_at->format('Y-m-d H:i:s'),
            $resolutionTime
        ];
    }
}