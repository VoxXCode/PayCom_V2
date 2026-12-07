<?php

namespace App\Http\Controllers;

use App\Models\Component;
use App\Models\PcBuild;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class BuilderController extends Controller
{
    public function index(Request $request): View
    {
        $dbConnected = false;
        $dbError = null;
        $groupedComponents = null;
        $recentBuilds = collect();
        $preloadedBuild = null;
        $totalComponents = 0;
        $totalBuilds = 0;

        try {
            $allComponents = Component::query()
                ->orderByRaw('CASE type WHEN "cpu" THEN 1 WHEN "motherboard" THEN 2 WHEN "ram" THEN 3 WHEN "gpu" THEN 4 WHEN "storage" THEN 5 WHEN "psu" THEN 6 WHEN "case" THEN 7 ELSE 8 END')
                ->orderBy('base_price')
                ->orderBy('id')
                ->get();

            $grouped = [];
            foreach (Component::ALLOWED_TYPES as $type) {
                $grouped[$type] = [];
            }
            foreach ($allComponents as $component) {
                $grouped[$component->type][] = $component->toBuilderPayload();
            }

            $groupedComponents = $grouped;
            $totalComponents = $allComponents->count();
            $totalBuilds = PcBuild::count();
            $recentBuilds = PcBuild::withCount('items')
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->limit(3)
                ->get();

            $loadBuildId = (int) $request->query('load_build', 0);
            if ($loadBuildId > 0) {
                $loaded = PcBuild::with('items.component')->find($loadBuildId);
                if ($loaded) {
                    $preloadedBuild = [
                        'id'         => $loaded->id,
                        'build_name' => $loaded->build_name,
                        'items'      => $loaded->itemsByCategory(),
                    ];
                }
            }

            $dbConnected = true;
        } catch (Throwable $e) {
            $dbError = $e->getMessage();
        }

        return view('builder.index', [
            'pageTitle'         => 'PayCom BLD - Custom PC Builder & Platform Perakit PC Cerdas',
            'activeNav'         => 'builder',
            'dbConnected'       => $dbConnected,
            'dbError'           => $dbError,
            'groupedComponents' => $groupedComponents,
            'recentBuilds'      => $recentBuilds,
            'preloadedBuild'    => $preloadedBuild,
            'totalComponents'   => $totalComponents,
            'totalBuilds'       => $totalBuilds,
        ]);
    }
}
