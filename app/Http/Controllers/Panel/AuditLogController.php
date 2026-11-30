<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Spatie\Activitylog\Models\Activity;

class AuditLogController extends Controller
{
    public function index(): View
    {
        $activities = Activity::query()
            ->with(['causer', 'subject'])
            ->latest()
            ->paginate(25);

        return view('panel.audit-log.index', ['activities' => $activities]);
    }
}
