<?php

namespace App\Http\Livewire;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class EmployeeTable extends LivewireTableComponent
{
    protected $model = Employee::class;

    protected string $tableName = 'employees';

    // for table header button
    public $showButtonOnHeader = true;

    public $buttonComponent = 'employee.components.add-button';

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('created_at', 'desc');
        $this->setQueryStringStatus(false);

        $this->setThAttributes(function (Column $column) {
            if ($column->getField() == 'id') {
                return [
                    'style' => 'width:9%;text-align:center',
                ];
            }

            return [];
        });

        $this->setTdAttributes(function (Column $column, $row, $columnIndex, $rowIndex) {
            if ($column->getField() === 'first_name') {
                return [
                    'class' => 'w-50',
                ];
            }

            return [];
        });
    }

    public function columns(): array
    {
        return [
            Column::make(__('messages.employee.name'), 'first_name')
                ->searchable(function (Builder $query, $direction) {
                    $query->whereRaw("TRIM(CONCAT(first_name,' ',last_name,' ')) like '%{$direction}%'");
                })
                ->sortable()
                               ->view('employee.components.full_name'),

            Column::make(__('messages.employee.designation'), 'designation')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.employee.mobile'), 'mobile')
                ->searchable()
                ->sortable(),
           Column::make(__('messages.employee.salary_type'), 'salary_type')
    ->sortable()
    ->format(function ($value, $row, Column $column) {

        $color = $value === 'hourly' ? 'primary' : 'success';

        return '<span class="badge bg-' . $color . '">' . ucfirst($value) . '</span>';
    })
    ->html(), // VERY IMPORTANT

            Column::make(__('messages.employee.salary'), 'salary')
                ->searchable()
                ->sortable()
                ->format(function ($value, $row, Column $column) {
                    return '£' . number_format($value, 2);
                }),
            Column::make(__('messages.common.action'), 'id')
                ->format(function ($value, $row, Column $column) {
                    return view('livewire.action-button')->with([
                        'editRoute' => route('employees.edit', $row->uuid),
                        'dataId' => $row->uuid,
                        'editClass' => 'employee-edit-btn',
                        'deleteClass' => 'employee-delete-btn',
                    ]);
                }),
        ];
    }

   public function builder(): Builder
{
    return Employee::query()->select('employees.*');
}


    public function resetPageTable()
    {
        $this->customResetPage('employeesPage');
    }
}
