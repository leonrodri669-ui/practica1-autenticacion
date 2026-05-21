<?php

namespace App\Http\Controllers\Admin;

use App\Models\Audit;
use App\Http\Controllers\Controller;

class AuditController extends Controller
{
    public function index()
    {
        $audits = Audit::latest()
            ->paginate(15);

        return view(
            'admin.audits.index',
            compact('audits')
        );
    }

    public function show(Audit $audit)
    {
        return view(
            'admin.audits.show',
            compact('audit')
        );
    }
}