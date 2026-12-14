<?php
// Usage: php run.php <project_root> <plan.json> <outdir> <budget_units> <max_calls>
// Runs Semrush reports through App\Services\Seo\SemrushService (budget guard + usage log).
[$_, $root, $planFile, $outDir, $budget, $maxCalls] = $argv;
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$svc = App\Services\Seo\SemrushService::make()->budget((int) $budget, (int) $maxCalls);
$plan = json_decode(file_get_contents($planFile), true);
@mkdir($outDir, 0777, true);
foreach ($plan as $item) {
    try {
        $res = $svc->report($item['report'], $item['params']);
        file_put_contents("$outDir/{$item['id']}.json", json_encode(['id' => $item['id']] + $res, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        printf("%-28s rows=%-4d units=%s cached=%s no_data=%s\n", $item['id'], count($res['rows']), var_export($res['units'], true), $res['cached'] ? 'y' : 'n', $res['no_data'] ? 'y' : 'n');
    } catch (Throwable $e) {
        printf("%-28s STOP %s: %s\n", $item['id'], get_class($e), $e->getMessage());
        break;
    }
}
$u = $svc->usage();
unset($u['log']);
echo json_encode($u), "\n";
