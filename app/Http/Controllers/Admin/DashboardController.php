<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProjectStatus;
use App\Enums\QuoteRequestStatus;
use App\Enums\QuoteStatus;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Quote;
use App\Models\QuoteRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord de l'administration.
     */
    public function index(): View{
        $u = auth()->user();
        $d = [];

        if ($u->can('view_quote_request')) {
            $d['newRequests']    = QuoteRequest::where('status', QuoteRequestStatus::Nouvelle)->count();
            $d['recentRequests'] = QuoteRequest::with(['client', 'service'])->latest()->limit(5)->get();
        }

        if ($u->can('view_quote')) {
            $sent = Quote::where('status', QuoteStatus::Envoye);

            $d['pendingQuotes']  = (clone $sent)->count();
            $d['pendingAmount']  = (clone $sent)->sum('total');
            
            $d['acceptedMonth']  = Quote::where('status', QuoteStatus::Accepte)
                ->where('accepted_at', '>=', now()->startOfMonth())
                ->sum('total');
                
            $d['expiringQuotes'] = (clone $sent)->with('client')
                ->whereBetween('valid_until', [today(), today()->addDays(7)])
                ->orderBy('valid_until')
                ->limit(5)
                ->get();
        }

        if ($u->can('view_project')) {
            $active = Project::whereNotIn('status', [ProjectStatus::Termine, ProjectStatus::Annule]);

            $d['activeProjects'] = (clone $active)->count();
            $d['lateProjects']   = (clone $active)->where('planned_end_date', '<', today())->count();
            
            $d['projects']       = (clone $active)->with(['client', 'manager'])
                ->orderByRaw('planned_end_date is null, planned_end_date')
                ->limit(6)
                ->get();
        }

        if ($u->can('view_contact_message')) {
            $d['unreadMessages'] = ContactMessage::whereNull('read_at')->count();
        }

        if ($u->can('view_client')) {
            $d['totalClients'] = Client::count();
        }
        return view('admin.dashboard', $d);
    }
}