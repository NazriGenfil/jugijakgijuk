<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\Locomotive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CoachController extends Controller
{
    public function index(Request $request)
    {
        $term = '%'.trim($request->string('q')).'%';
        $rows = Coach::with('locomotive')->where('code', 'like', $term)->orWhere('class', 'like', $term)
            ->orWhereHas('locomotive', fn ($q) => $q->where('code', 'like', $term)->orWhere('name', 'like', $term))
            ->orderBy('id')->paginate(15)->withQueryString();

        return view('staff.master.index', ['type' => 'gerbong', 'title' => 'Gerbong & Kursi', 'rows' => $rows,
            'nextCode' => Coach::nextCode(), 'columns' => ['Kode Gerbong', 'Nomor', 'Kapasitas', 'Kelas', 'Lokomotif', 'Fasilitas'],
            'text' => 'Atur gerbong, fasilitas, dan ketersediaan kursi.', 'trains' => Locomotive::orderBy('code')->get()]);
    }

    public function store(Request $request)
    {
        return $this->update($request, new Coach);
    }

    public function update(Request $request, Coach $coach)
    {
        $data = $request->validate([
            'locomotive_id' => 'required|integer|exists:locomotives,id',
            'number' => ['required', 'integer', 'between:1,65535', Rule::unique('coaches')->where('locomotive_id', $request->integer('locomotive_id'))->ignore($coach)],
            'capacity' => 'required|integer|between:1,65535',
            'class' => ['required', Rule::in(config('booking.classes'))],
            'facilities' => 'sometimes|array',
            'facilities.*' => ['distinct', Rule::in(config('booking.facilities'))],
        ], ['number.unique' => 'Nomor gerbong sudah dipakai pada lokomotif ini.']);
        DB::transaction(function () use ($data, $coach) {
            $record = $coach->exists ? Coach::lockForUpdate()->findOrFail($coach->id) : $coach;
            $record->fill($data + ['facilities' => []]);
            if ($record->exists && $record->isDirty(['locomotive_id', 'number', 'capacity']) && $record->seats()->exists()) {
                throw ValidationException::withMessages(['number' => 'Lokomotif, nomor dan kapasitas gerbong yang sudah dipesan tidak dapat diubah.']);
            }
            $record->save();
        });

        return back()->with('success', 'Data gerbong berhasil disimpan');
    }

    public function destroy(Coach $coach)
    {
        if ($coach->seats()->exists()) {
            return back()->withErrors(['coach' => 'Gerbong sudah digunakan dalam transaksi.']);
        }
        $coach->delete();

        return to_route('staff.gerbong.index')->with('success','Gerbong berhasil dihapus');
    }
}
