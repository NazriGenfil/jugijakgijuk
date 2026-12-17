<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StationController extends Controller
{
    public function index(Request $request)
    {
        $term = '%'.trim($request->string('q')).'%';
        $rows = Station::where('code', 'like', $term)->orWhere('name', 'like', $term)
            ->orderBy('id')->paginate(15)->withQueryString();

        return view('staff.master.index', ['type' => 'stasiun', 'title' => 'Stasiun', 'rows' => $rows,
            'nextCode' => Station::nextCode(), 'columns' => ['ID Stasiun', 'Nama Stasiun'],
            'text' => 'Kelola stasiun yang tersedia dalam rute perjalanan.']);
    }

    public function store(Request $request)
    {
        return $this->update($request, new Station);
    }

    public function update(Request $request, Station $station)
    {
        $station->fill($request->validate(['name' => ['required', 'string', 'max:100', Rule::unique('stations')->ignore($station)]]))->save();

        return back()->with('success', 'Data stasiun berhasil disimpan');
    }

    public function destroy(Station $station)
    {
        if ($station->inUse()) {
            return back()->withErrors(['name' => 'Stasiun masih digunakan oleh jadwal.']);
        }
        $station->delete();

        return to_route('staff.stasiun.index')->with('success', 'Stasiun berhasil dihapus');
    }
}
