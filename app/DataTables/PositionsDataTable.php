<?php

namespace App\DataTables;

use App\Models\Position;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class PositionsDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Position> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('action', fn ($position) =>
                view("pages.positions.partials.action", ['id' => $position->id])
            )
            ->editColumn('base_salary', fn ($row) => number_format($row->base_salary, 0, ',', '.'))
            ->editColumn('position_allowance', fn ($row) => number_format($row->position_allowance, 0, ',', '.'))
            ->editColumn('meal_allowance', fn ($row) => number_format($row->meal_allowance, 0, ',', '.'))
            ->setRowId('id')
            ->rawColumns(['actions']);
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Position>
     */
    public function query(Position $model): QueryBuilder
    {
        return $model->newQuery()->select([
            'id',
            'name',
            'base_salary',
            'position_allowance',
            'meal_allowance'
        ]);
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('positions-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->orderBy(1)
            ->autoWidth(false)
            ->selectStyleSingle()
                    ->buttons([
                        Button::make('excel'),
            Button::make('csv'),
            Button::make('pdf'),
            Button::make('print'),
            Button::make('reset'),
            Button::make('reload')
                    ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('No')
                ->width(60)
                ->addClass('text-center')
                ->searchable(false)
                ->orderable(false),

            Column::make('name')
                ->title('Nama Jabatan'),

            Column::make('base_salary')
                ->title('Gaji Pokok')
                ->addClass('text-right'),

            Column::make('position_allowance')
                ->title('Tunjangan Jabatan')
                ->addClass('text-right'),

            Column::make('meal_allowance')
                ->title('Uang Makan')
                ->addClass('text-right'),

            Column::computed('action')
                ->title('Aksi')
                ->width(200)
                ->addClass("text-center action-column")
                ->exportable(false)
                ->printable(false)
                ->width(200)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Positions_' . date('YmdHis');
    }
}
