<?php

namespace App\Http\Controllers;

use App\Models\ElectionPeriod;
use App\Models\ElectionVote;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ElectionVoteController extends Controller
{
    public function index()
    {
        $period = ElectionPeriod::where('is_active', true)
            ->with(['candidates.programs'])
            ->first();

        $alreadyVoted = false;
        if ($period) {
            $alreadyVoted = $period->votes()->where('voter_id', auth()->id())->exists();
        }

        return view('evote.index', compact('period', 'alreadyVoted'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'candidate_id' => 'required|uuid',
            'period_id' => 'required|uuid',
        ]);

        $period = ElectionPeriod::where('id', $request->period_id)
            ->where('is_active', true)
            ->first();

        if (! $period) {
            return back()->with('error', 'Periode pemilihan tidak ditemukan atau tidak aktif.');
        }

        if ($period->status !== 'ongoing') {
            return back()->with('error', 'Pemilihan saat ini tidak sedang berlangsung.');
        }

        $candidate = $period->candidates()->where('id', $request->candidate_id)->where('is_active', true)->first();

        if (! $candidate) {
            return back()->with('error', 'Paslon tidak valid.');
        }

        if ($period->votes()->where('voter_id', auth()->id())->exists()) {
            return back()->with('error', 'Anda sudah memberikan suara pada pemilihan ini.');
        }

        try {
            DB::transaction(function () use ($period, $candidate, $request) {
                ElectionVote::create([
                    'id' => Str::uuid(),
                    'election_period_id' => $period->id,
                    'candidate_id' => $candidate->id,
                    'voter_id' => auth()->id(),
                    'voter_role' => auth()->user()->role,
                    'ip_address' => $request->ip(),
                    'user_agent' => substr($request->userAgent() ?? '', 0, 255),
                    'voted_at' => now(),
                ]);
            });
        } catch (QueryException $e) {
            throw $e;
        }

        return redirect()->route('evote.index')->with('success', 'Suara Anda berhasil disimpan. Terima kasih telah berpartisipasi!');
    }

    public function results(Request $request)
    {
        $periods = ElectionPeriod::orderByDesc('start_datetime')->get();

        $periodId = $request->query('period') ?? ElectionPeriod::where('is_active', true)->value('id') ?? $periods->first()?->id;

        $period = $periods->firstWhere('id', $periodId);

        $candidates = collect();
        $votesByRole = collect();
        $totalVotes = 0;
        $winner = null;

        if ($period) {
            $counts = ElectionVote::where('election_period_id', $period->id)
                ->selectRaw('candidate_id, COUNT(*) as total')
                ->groupBy('candidate_id')
                ->pluck('total', 'candidate_id');

            $candidates = $period->candidates()->with('programs')->get()->map(function ($candidate) use ($counts) {
                $candidate->total_votes = (int) $counts->get($candidate->id, 0);

                return $candidate;
            })->sortByDesc('total_votes')->values();

            $totalVotes = $counts->sum();

            $candidates->each(function ($candidate) use ($totalVotes) {
                $candidate->percentage = $totalVotes > 0 ? round(($candidate->total_votes / $totalVotes) * 100, 1) : 0;
            });

            $winner = $candidates->sortByDesc('total_votes')->first();
            if ($winner && $winner->total_votes === 0) {
                $winner = null;
            }

            $votesByRole = ElectionVote::where('election_period_id', $period->id)
                ->selectRaw('voter_role, COUNT(*) as total')
                ->groupBy('voter_role')
                ->orderByDesc('total')
                ->get();
        }

        return view('evote.results', compact('periods', 'period', 'candidates', 'totalVotes', 'votesByRole', 'winner'));
    }

    public function history()
    {
        $periods = ElectionPeriod::with(['candidates.programs'])->orderByDesc('start_datetime')->get();

        $history = $periods->map(function ($period) {
            $counts = ElectionVote::where('election_period_id', $period->id)
                ->selectRaw('candidate_id, COUNT(*) as total')
                ->groupBy('candidate_id')
                ->pluck('total', 'candidate_id');

            $candidates = $period->candidates->map(function ($candidate) use ($counts) {
                $candidate->total_votes = (int) $counts->get($candidate->id, 0);

                return $candidate;
            })->sortByDesc('total_votes')->values();

            $totalVotes = $counts->sum();

            $candidates->each(function ($candidate) use ($totalVotes) {
                $candidate->percentage = $totalVotes > 0 ? round(($candidate->total_votes / $totalVotes) * 100, 1) : 0;
            });

            $winner = $candidates->sortByDesc('total_votes')->first();
            if ($winner && $winner->total_votes === 0) {
                $winner = null;
            }

            $period->result_candidates = $candidates;
            $period->result_total_votes = $totalVotes;
            $period->result_winner = $winner;

            return $period;
        });

        return view('evote.history', compact('history'));
    }
}
