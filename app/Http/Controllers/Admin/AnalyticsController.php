<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GoogleAnalyticsService;

class AnalyticsController extends Controller
{
    public function index()
    {
        $error   = null;
        $summary = $usersPerDay = $topPages = $channels = $countries = null;
        $configured = config('analytics.property_id') && config('analytics.credentials_path')
                      && file_exists(config('analytics.credentials_path'));

        if ($configured) {
            try {
                $ga          = new GoogleAnalyticsService();
                $summary     = $ga->getSummary(30);
                $usersPerDay = $ga->getUsersPerDay(30);
                $topPages    = $ga->getTopPages(10);
                $channels    = $ga->getChannels();
                $countries   = $ga->getCountries(6);
            } catch (\Exception $e) {
                $error = $e->getMessage();
            }
        }

        return view('admin.analytics.index', compact(
            'configured', 'error', 'summary', 'usersPerDay', 'topPages', 'channels', 'countries'
        ));
    }
}
