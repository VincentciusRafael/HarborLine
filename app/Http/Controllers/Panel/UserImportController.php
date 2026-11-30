<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ImportUsersRequest;
use App\Jobs\ProcessUserImport;
use App\Models\UserImport;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserImportController extends Controller
{
    public function store(ImportUsersRequest $request): RedirectResponse
    {
        $path = $request->file('file')->store('imports', 'local');

        $import = UserImport::create([
            'imported_by' => $request->user()->id,
            'original_filename' => $request->file('file')->getClientOriginalName(),
            'status' => 'pending',
        ]);

        ProcessUserImport::dispatch($import->id, $path);

        return redirect()->route('panel.users.imports.show', $import)
            ->with('status', trans('users.import_queued'));
    }

    public function show(UserImport $import): View
    {
        return view('panel.users.import-report', ['import' => $import->load('rows')]);
    }
}
