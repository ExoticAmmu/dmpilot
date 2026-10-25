<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Automation;
use App\Models\Lead;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    public function index(Request $request): Response
    {
        /** @var Workspace $workspace */
        $workspace = $request->user()->currentWorkspace();

        $query = Lead::with(['automation', 'contact', 'instagramAccount'])
            ->where('workspace_id', $workspace->id);

        if ($request->filled('automation_id')) {
            $query->where('automation_id', $request->query('automation_id'));
        }

        if ($request->filled('search')) {
            $search = (string) $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('contact', function ($cq) use ($search) {
                        $cq->where('username', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        $leads = $query->latest()->paginate(25)->withQueryString();

        $automations = Automation::whereIn('instagram_account_id', $workspace->instagramAccounts()->pluck('id'))
            ->get(['id', 'name']);

        return Inertia::render('App/Contacts/Index', [
            'leads' => $leads,
            'automations' => $automations,
            'filters' => $request->only(['automation_id', 'search']),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        /** @var Workspace $workspace */
        $workspace = $request->user()->currentWorkspace();

        $query = Lead::with(['automation', 'contact', 'instagramAccount'])
            ->where('workspace_id', $workspace->id);

        if ($request->filled('automation_id')) {
            $query->where('automation_id', $request->query('automation_id'));
        }

        $filename = 'leads_'.now()->format('Y-m-d_His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Email', 'Phone', 'IG Username', 'IG Name', 'Automation', 'Account', 'Consented At', 'Consent Text']);

            $query->chunk(500, function ($leads) use ($handle) {
                foreach ($leads as $lead) {
                    fputcsv($handle, [
                        $lead->id,
                        $lead->email ?? '',
                        $lead->phone ?? '',
                        $lead->contact?->username ?? '',
                        $lead->contact?->name ?? '',
                        $lead->automation?->name ?? '',
                        $lead->instagramAccount?->username ?? '',
                        $lead->consented_at ? $lead->consented_at->toIso8601String() : '',
                        $lead->consent_text ?? '',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
