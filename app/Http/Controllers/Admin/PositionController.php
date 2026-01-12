<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\PositionsDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Position\CreatePositionRequest;
use App\Http\Requests\Admin\Position\UpdatePositionRequest;
use App\Models\Position;
use App\Services\PositionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use RealRashid\SweetAlert\Facades\Alert;

class PositionController extends Controller
{

    public function __construct(
        protected PositionService $positionService
    )
    {}

    public function index(PositionsDataTable $dataTable)
    {
        return $dataTable->render("pages.positions.index");
    }

    public function create()
    {
        return view('pages.positions.create');
    }

    /**
     * Store a newly created resource in storage.
     * @throws \Throwable
     */
    public function store(CreatePositionRequest $request): \Illuminate\Http\RedirectResponse
    {
        $this->positionService->create($request->validated());

        Alert::success("Sukses", "Berhasil Menambahkan Jabatan baru");

        return redirect()
            ->route('admin.positions.index')
            ->with('success', 'Jabatan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Position $position)
    {
        return view('pages.positions.edit', compact('position'));
    }

    /**
     * Update the specified resource in storage.
     * @throws \Throwable
     */
    public function update(UpdatePositionRequest $request, Position $position): \Illuminate\Http\RedirectResponse
    {
        $this->positionService->update($position->id, $request->validated());
        Alert::success("Sukses", "Berhasil mengupdate Jabatan");
        return redirect()
            ->route('admin.positions.index')
            ->with('success', 'Jabatan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * @throws \Throwable
     */
    public function destroy(Position $position): \Illuminate\Http\RedirectResponse
    {
        $this->positionService->delete($position->id);

        return redirect()
            ->route('admin.positions.index')
            ->with('success', 'Jabatan berhasil dihapus.');
    }

    public function printPdf()
    {
        $positions = Position::orderBy('name')->get();

        $pdf = Pdf::loadView('pages.positions.partials.pdf', [
            'positions' => $positions,
        ])->setPaper('A4', 'landscape');

        return $pdf->stream('Data_Jabatan.pdf', [
            'Attachment' => false, // buka di browser
        ]);
    }

    public function chart()
    {
        return view("pages.positions.partials.chart");
    }

    public function chartData(): JsonResponse
    {
        $positions = Position::orderBy('name')
            ->get(['name', 'base_salary']);

        return response()->json([
            'labels' => $positions->pluck('name'),
            'values' => $positions->pluck('base_salary'),
        ]);
    }

    public function exportExcel()
    {
        $positions = Position::all();

        return view("pages.positions.partials.excel", compact("positions"));
    }
}
