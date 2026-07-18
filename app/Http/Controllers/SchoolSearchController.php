<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\Request;

class SchoolSearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q   = trim((string) $request->get('q', ''));
        $all = $request->boolean('all');

        return cache()->remember('schools.search.'.($all ? 'all' : 'q.'.md5($q)), 300, function () use ($q, $all) {
            $query = School::active()->with('district.regency.province')->orderBy('name');

            if (!$all && $q !== '') {
                $query->where('name', 'like', "%$q%");
            }
            if (!$all) {
                $query->limit(30);
            }

            return $query->get()->map(fn ($s) => [
                'id'   => $s->id,
                'name' => $s->name,
                'meta' => trim(
                    ($s->district?->name ? $s->district->name.', ' : '').
                    ($s->district?->regency?->name ? $s->district->regency->name.', ' : '').
                    ($s->district?->regency?->province?->name ?? '')
                , ', '),
            ])->values();
        });
    }
}
