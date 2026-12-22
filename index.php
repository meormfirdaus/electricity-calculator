<?php
require_once __DIR__ . '/functions.php';

$voltage = $_POST['voltage'] ?? '';
$current = $_POST['current'] ?? '';
$rate    = $_POST['rate'] ?? '';

$errors  = [];
$results = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['voltage' => 'Voltage', 'current' => 'Current', 'rate' => 'Current rate'] as $field => $label) {
        $error = validateInput($_POST[$field] ?? null, $label);
        if ($error !== null) {
            $errors[$field] = $error;
        }
    }

    if (empty($errors)) {
        $v = (float) $voltage;
        $a = (float) $current;
        $r = (float) $rate;

        $powerWatt = calculatePower($v, $a);
        $hourly    = calculateHourlyRates($v, $a, $r);
        $perDay    = end($hourly);

        $results = [
            'power_kw'     => $powerWatt / 1000,
            'rate_rm'      => rateToRinggit($r),
            'hour_energy'  => $hourly[0]['energy'],
            'hour_total'   => $hourly[0]['total'],
            'day_energy'   => $perDay['energy'],
            'day_total'    => $perDay['total'],
            'hourly'       => $hourly,
        ];
    }
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Electricity Calculator</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 720px;">
    <h1 class="mb-4">Calculate</h1>

    <form method="post" novalidate class="card card-body shadow-sm mb-4">
        <div class="form-group">
            <label for="voltage">Voltage</label>
            <input type="number" step="any" min="0" class="form-control <?= isset($errors['voltage']) ? 'is-invalid' : '' ?>"
                   id="voltage" name="voltage" value="<?= e($voltage) ?>" required>
            <small class="form-text text-muted">Voltage (V)</small>
            <?php if (isset($errors['voltage'])): ?><div class="invalid-feedback"><?= e($errors['voltage']) ?></div><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="current">Current</label>
            <input type="number" step="any" min="0" class="form-control <?= isset($errors['current']) ? 'is-invalid' : '' ?>"
                   id="current" name="current" value="<?= e($current) ?>" required>
            <small class="form-text text-muted">Ampere (A)</small>
            <?php if (isset($errors['current'])): ?><div class="invalid-feedback"><?= e($errors['current']) ?></div><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="rate">Current Rate</label>
            <input type="number" step="any" min="0" class="form-control <?= isset($errors['rate']) ? 'is-invalid' : '' ?>"
                   id="rate" name="rate" value="<?= e($rate) ?>" required>
            <small class="form-text text-muted">sen/kWh</small>
            <?php if (isset($errors['rate'])): ?><div class="invalid-feedback"><?= e($errors['rate']) ?></div><?php endif; ?>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-outline-primary">calculate</button>
        </div>
    </form>

    <?php if ($results !== null): ?>
        <div class="card border-info mb-4">
            <div class="card-body text-primary font-weight-bold">
                <p class="mb-2">POWER : <?= e(round($results['power_kw'], 5)) ?> kW</p>
                <p class="mb-0">RATE : <?= e(round($results['rate_rm'], 3)) ?> RM</p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-sm-6 mb-3 mb-sm-0">
                <div class="card card-body">
                    <h6 class="text-muted mb-2">Per hour</h6>
                    <div>Energy: <strong><?= e(round($results['hour_energy'], 5)) ?> kWh</strong></div>
                    <div>Total: <strong>RM <?= e(number_format($results['hour_total'], 2)) ?></strong></div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="card card-body">
                    <h6 class="text-muted mb-2">Per day (24 hours)</h6>
                    <div>Energy: <strong><?= e(round($results['day_energy'], 5)) ?> kWh</strong></div>
                    <div>Total: <strong>RM <?= e(number_format($results['day_total'], 2)) ?></strong></div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped bg-white">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Hour</th>
                    <th>Energy (kWh)</th>
                    <th>TOTAL (RM)</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($results['hourly'] as $i => $row): ?>
                    <tr>
                        <th scope="row"><?= $i + 1 ?></th>
                        <td><?= e($row['hour']) ?></td>
                        <td><?= e(round($row['energy'], 5)) ?></td>
                        <td><?= e(number_format($row['total'], 2)) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
