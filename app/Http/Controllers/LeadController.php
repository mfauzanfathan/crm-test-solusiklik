<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Lead;

class LeadController extends Controller
{
    public function index(Request $request)
{
    $user = auth()->user();

    $query = Lead::query();

    if ($user->role != 'superadmin') {
        $query->where('division_id', $user->division_id);
    }

    if ($request->sort == 'name_asc') {
        $query->orderBy('name', 'asc');
    } elseif ($request->sort == 'name_desc') {
        $query->orderBy('name', 'desc');
    } else {
        $query->latest();
    }

    $leads = $query->get();

    return view('leads.index', compact('leads'));
}

    public function create()
    {
        return view('leads.create');
    }

    public function store(Request $request)
{
    Lead::create([
        'division_id' => auth()->user()->division_id,
        'user_id' => auth()->id(),

        'name' => $request->name,
        'whatsapp' => $request->whatsapp,
        'email' => $request->email,
        'institution' => $request->institution,
        'domicile' => $request->domicile,
        'needs' => $request->needs,
        'status' => 'New',
    ]);

    return redirect()->route('leads.index')
        ->with('success', 'Lead berhasil ditambahkan');
}

    public function edit($id)
    {
        $lead = Lead::findOrFail($id);

        return view('leads.edit', compact('lead'));
    }

    public function update(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        $lead->update([

            'name' => $request->name,

            'whatsapp' => $request->whatsapp,

            'email' => $request->email,

            'institution' => $request->institution,

            'domicile' => $request->domicile,

            'needs' => $request->needs,

            'status' => $request->status,

            'lead_source' => $request->lead_source,
        ]);

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead berhasil diupdate');
    }

    public function destroy($id)
    {
        Lead::findOrFail($id)->delete();

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead berhasil dihapus');
    }

    public function importCsv(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,txt'
    ]);

    $file = $request->file('file');
    $handle = fopen($file->getPathname(), 'r');

    fgetcsv($handle);

    while (($row = fgetcsv($handle)) !== false) {

        if (count($row) < 7) continue;

        Lead::create([
            'division_id' => auth()->user()->division_id,
            

            'name'        => trim($row[1]),
            'whatsapp'    => trim($row[2]),
            'email'       => trim($row[3]),
            'institution' => trim($row[4]),
            'domicile'    => trim($row[5]),
            'needs'       => trim($row[6]),

            'lead_source' => 'import',
            'status'      => 'New',
        ]);
    }

    fclose($handle);

    return redirect()->route('leads.index')
        ->with('success', 'Import CSV berhasil!');
}
public function kanban()
{
    $leads = Lead::all();

    return view('leads.kanban', compact('leads'));
}

public function updateStatus(Request $request)
{
    $lead = Lead::findOrFail($request->id);

    $lead->update([
        'status' => $request->status
    ]);

    return response()->json(['success' => true]);
}

}