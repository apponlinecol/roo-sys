<style>
    .chart-wrapper {
        width: 100%;
        max-width: 100%;
        display: block;
        margin-left: auto;
        margin-right: auto;
        text-align: center;
    }

    .chart-wrapper canvas {
        width: 100%;
        max-width: 100%;
        height: auto;
        display: inline-block;
    }

    /* ✅ Solo para gráficos de tipo pie o doughnut */
    @media (min-width: 768px) {
        .chart-wrapper {
            max-width: 80%;
        }

        /* ✅ Si es gráfico de pastel (pie/doughnut), al 50% */
        .chart-wrapper.is-pie {
            max-width: 45%;
        }
    }
</style>
<?php
$report = ControllerGeneral::ctrRecord('single', 'reports', ['name' => $routes[1]]);
if (!$report) {
    include_once '404.php';
    return;
}

$params = [];
if (isset($report['filter']) && $report['filter'] == 2 && !empty($routes[2]) && !empty($routes[3])) {
    $dates = [$routes[2], $routes[3]];
    sort($dates);
    $startDate = $dates[0] . ' 00:00:00';
    $endDate = date("Y-m-d", strtotime($dates[1] . " +1 days")) . ' 00:00:00';
    $params['created >='] = $startDate;
    $params['created <'] = $endDate;
}

$data = ControllerGeneral::ctrDataTableDynamic($routes[1], $params);
$graphic = !empty($report['graphic']);
$graphic_type = $report['graphic_type'] ?? 'bar';
$graphic_theme = $report['theme'];

ob_start();
?>

<div class="page">

    <div class="alert bg-color text-white p-1 mb-1 shadow-sm">
        <b>Reporte <?= htmlspecialchars($routes[1] ?? '') ?></b>
    </div>

    <div class="card">
        <div class="card-body pb-0">
            <?php if ($report['filter'] == 2): ?>
                <div class="col-md-3 offset-md-9 pb-4">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white">
                                <i class="far fa-calendar-alt text-primary"></i>
                            </span>
                        </div>
                        <input type="text" class="form-control float-right" id="dRBetween">
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($graphic): ?>
                <?php $themes = ['default','pastel','vibrant','ocean','earth','metro','mint','sunset','tropical','cyberpunk','solar','glacier','forest','neon','soft','royal','lava','berry','grayscale','autumn']; ?>
                <div class="row mb-3">
                    <div class="col-12 d-flex justify-content-end">
                        <div class="col-12 col-md-1">
                            <div class="field mb-1"> 
                                <select class="form-control text-sm w-100" id="selTheme">
                                    <?php foreach ($themes as $theme): ?>
                                        <option value="<?= $theme ?>" <?= ($theme === $graphic_theme) ? 'selected' : '' ?>>
                                            <?= ucfirst($theme) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <i class="fat fas fa-palette" data-bs-toggle="tooltip" data-bs-placement="left" title="Tema"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="chart-wrapper mb-4">
                    <canvas id="chartReport"></canvas>
                </div>
            <?php endif; ?>




            <div class="card p-2">
                <div class="table-responsive">
                    <?php if (!empty($data['header']) && is_array($data['header'])): ?>
                        <table class="table dt-responsive table-sm text-sm" id="tblReportsDynamic">
                            <thead class="text-center">
                                <?php foreach ($data['header'] as $header): ?>
                                    <th><?= htmlspecialchars($header) ?></th>
                                <?php endforeach; ?>
                            </thead>
                            <tbody>
                                <?php if (!empty($data['data']) && is_array($data['data'])): ?>
                                    <?php foreach ($data['data'] as $row): ?>
                                        <tr>
                                            <?php foreach ($data['header'] as $header): ?>
                                                <td><?= htmlspecialchars((string)($row[$header] ?? '')) ?></td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="<?= count($data['header']) ?>" class="text-center text-muted">No data available</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-info text-center">Reporte en proceso...</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const params = <?= json_encode($params) ?>,
        graphic = <?= json_encode($graphic) ?>,
        graphicType = "<?= htmlspecialchars($graphic_type) ?>",
        graphicTheme = "<?= htmlspecialchars($graphic_theme) ?>",
        report = "<?= htmlspecialchars($routes[1]) ?>";
    idr = "<?= htmlspecialchars($report['id']) ?>";
</script>

<?php echo ob_get_clean(); ?>