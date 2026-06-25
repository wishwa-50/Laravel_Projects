<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class CustomerExport implements FromCollection, WithHeadings
{
    protected $request;
    protected $model;
    protected $resourceClass;

    public function __construct($request, $model, $resourceClass)
    {
        $this->request = $request;
        $this->model = $model;
        $this->resourceClass = $resourceClass;
    }

    public function collection()
    {
        $startDate = null;
        $endDate = null;
        if (!empty($this->request['dateTo'])) {
            $dates = explode(' to ', $this->request['dateTo']);
            if (count($dates) === 2) {
                $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                $endDate = Carbon::parse($dates[1])->endOfDay()->format('Y-m-d');
            }
        }
        $data = $this->model::with('customer.branch', 'customer.title', 'customer.city.district', 'customer.gsd', 'customer.city', 'created_by', 'customer.family_details.center')
            ->when(!empty($this->request['facility_code']), function ($query) {
                if (is_array($this->request['facility_code'])) {
                    $query->whereIn('facility_code', $this->request['facility_code']);
                } else {
                    $query->where('facility_code', $this->request['facility_code']);
                }
            })
            ->when(isset($this->request['branch_id']) && $this->request['branch_id'] != 'all', function ($query) {
                $query->whereHas('customer', function ($query) {
                    if (is_array($this->request['branch_id'])) {
                        $query->whereIn('branch_id', $this->request['branch_id']);
                    } else {
                        $query->where('branch_id', $this->request['branch_id']);
                    }
                });
            })
            ->when(!empty($this->request['nic']), function ($query) {
                $query->whereHas('customer', function ($query) {
                    if (is_array($this->request['nic'])) {
                        $query->whereIn('nic', $this->request['nic']);
                    } else {
                        $query->where('nic', $this->request['nic']);
                    }
                });
            })
            ->when($this->request['center'] != 'all', function ($query) {
                $query->whereHas('customer.family_details.center', function ($query) {
                    $query->where('id', $this->request['center']);
                });
            })
            ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                $query->whereHas('customer', function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                });
            })
            ->get()
            ->unique('customer.id');

        return new Collection($this->resourceClass::collection($data));
    }
    public function headings(): array
    {
        return [
            'Branch Name',
            'Center Name',
            'Province Name',
            'District Name',
            'City Name',
            'Postal Code',
            'G S Division Name',
            'Title',
            'Code',
            'NIC',
            'Full Name',
            'Name with Initial',
            'Gender',
            'Date of Birth',
            'Religion',
            'Nationality',
            'Permanent Address',
            'Residential Address',
            'Marital Status',
            'Mobile No',
            'Land Line',
            'Status',
            'Joining Fee',
            'Joining Date',
        ];
    }
}
