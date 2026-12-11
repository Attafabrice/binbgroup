<?php

namespace App\Http\Controllers\Client;

use App\Enums\ProjectStatus;
use App\Enums\QuoteRequestStatus;
use App\Enums\QuoteStatus;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord de l'espace client.
     */
    public function index(): View{
        $client = auth()->user()->client ?? abort(403, 'Aucune fiche client rattachée à ce compte.');

        $projects = fn () => $client->projects()
            ->whereNotIn('status', [ProjectStatus::Termine, ProjectStatus::Annule]);

        $toReview = fn () => $client->quotes()
            ->where('status', QuoteStatus::Envoye)
            ->whereNotNull('sent_at')
            ->where(fn ($q) => $q->whereNull('valid_until')->orWhere('valid_until', '>=', today()));

        $openRequests = fn () => $client->quoteRequests()
            ->whereIn('status', [QuoteRequestStatus::Nouvelle, QuoteRequestStatus::EnCours]);

        return view('client.dashboard', [
            'client'         => $client,
            'projectsCount'  => $projects()->count(),
            'requestsCount'  => $openRequests()->count(),
            'quotesCount'    => $toReview()->count(),
            'projects'       => $projects()->with('service')->latest()->limit(3)->get(),
            'quotesToReview' => $toReview()->orderBy('valid_until')->limit(3)->get(),
            'recentRequests' => $client->quoteRequests()->with('service')->latest()->limit(3)->get(),
        ]);
    }
}