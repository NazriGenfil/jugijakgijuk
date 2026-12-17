<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Locomotive;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocomotiveController extends Controller
{
    public function index(Request $request)
    {
        $term = '%'.trim($request->string('q')).'%';
        $rows = Locomotive::where('code', 'like', $term)->orWhere('name', 'like', $term)->orWhere('type', 'like', $term)
            ->orderBy('id')->paginate(15)->withQueryString();

        return view('staff.master.index', ['type' => 'lokomotif', 'title' => 'Lokomotif', 'rows' => $rows,
            'nextCode' => Locomotive::nextCode(), 'columns' => ['ID Lokomotif', 'Nama Lokomotif', 'Jenis'],
            'text' => 'Kelola armada lokomotif yang beroperasi.']);
    }

    public function store(Request $request)
    {
        return $this->update($request, new Locomotive);
    }

    public function update(Request $request, Locomotive $locomotive)
    {
        $locomotive->fill($request->validate([
            'name' => 'required|string|max:100', 'type' => ['required', Rule::in(config('booking.types'))],
        ]))->save();

        return back()->with('success', 'Data lokomotif berhasil disimpan');
    }

    public function destroy(Locomotive $locomotive)
    {
        if ($locomotive->coaches()->exists() || $locomotive->schedules()->exists()) {
            return back()->withErrors(['name' => 'Lokomotif masih digunakan oleh gerbong atau jadwal.']);
        }
        $locomotive->delete();

        return to_route('staff.lokomotif.index')->with('success', 'Lokomotif berhasil dihapus');
    }
}
