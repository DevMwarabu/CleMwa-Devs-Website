<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;

/**
 * Public, read-only list of the projects marked for the personal portfolio
 * (mwarabu.clemwadevelopers.com). The portfolio fetches it when it rebuilds.
 */
class PortfolioFeedController extends Controller
{
    public function __invoke()
    {
        $projects = Project::onPortfolio()->whereNotNull('slug')->get();

        return response()
            ->json(['data' => $projects->map->toPortfolioItem()->values()])
            ->header('Cache-Control', 'public, max-age=60');
    }
}
