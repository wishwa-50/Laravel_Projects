<?php

namespace App\Exports\GroupLoan;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Modules\GroupLoan\app\Models\GroupMapping;
use App\Http\Resources\GroupLoanFacilitiesResource;
use Modules\GroupLoan\app\Resources\GroupLoanMappingResource;

class GroupLoanMappingExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $startDate = null;
        $endDate = null;

        if (!empty($this->request['dateTo'])) {
            $dates = explode(' to ', $this->request['dateTo']);
            if (count($dates) === 2) {
                $startDate = Carbon::parse($dates[0])->startOfDay();
                $endDate = Carbon::parse($dates[1])->endOfDay();
            }
        }

        // Retrieve data using Eloquent query
        $data = GroupMapping::with([
            'customer',
            'guarantor1',
            'guarantor2',
            'guarantor3',
            'guarantor4',
            'created_by',
            'group.center'
        ])
            ->when($this->request['branch_id'] !== 'all', function ($query) {
                $query->whereHas('customer', function ($query) {
                    $query->where('branch_id', $this->request['branch_id']);
                });
            })
            ->when(!empty($this->request['facility_code']), function ($query) {
                $query->where('facility_code', $this->request['facility_code']);
            })
            ->when(!empty($this->request['nic']), function ($query) {
                $query->whereHas('customer', function ($query) {
                    $query->where('nic', $this->request['nic']);
                });
            })
            ->when($this->request['center'] !== 'all', function ($query) {
                $query->whereHas('group.center', function ($query) {
                    $query->where('id', $this->request['center']);
                });
            })
            ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                $query->whereHas('customer', function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                });
            })
            ->get();

        $mappedData = GroupLoanMappingResource::collection($data)->toArray(request());

        return new Collection($mappedData);
    }

    /**
     * Define the headings for the CSV file.
     */
    public function headings(): array
    {
        return [
            'Group NO',
            'Center Name',
            'Facility Code',
            'Customer NIC',
            'Customer Name',
            'First Guarantor NIC',
            'First Guarantor',
            'Second Guarantor NIC',
            'Second Guarantor',
            'Third Guarantor NIC',
            'Third Guarantor',
            'Fourth Guarantor NIC',
            'Fourth Guarantor',
        ];
    }
}
