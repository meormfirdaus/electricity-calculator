<?php
/**
 * Electricity calculator functions.
 *
 * Power (W)    = Voltage (V) * Current (A)
 * Energy (kWh) = Power (W) * Hour / 1000
 * Total (RM)   = Energy (kWh) * (Current rate (sen/kWh) / 100)
 */

/**
 * Calculate power in watts.
 */
function calculatePower(float $voltage, float $current): float
{
    return $voltage * $current;
}

/**
 * Calculate energy in kWh for a number of hours.
 */
function calculateEnergy(float $powerWatt, float $hours): float
{
    return $powerWatt * $hours / 1000;
}

/**
 * Convert the current rate from sen/kWh to RM/kWh.
 */
function rateToRinggit(float $rateSen): float
{
    return $rateSen / 100;
}

/**
 * Calculate the total charge in RM.
 */
function calculateTotal(float $energyKwh, float $rateSen): float
{
    return $energyKwh * rateToRinggit($rateSen);
}

/**
 * Build the hourly breakdown for one day (hour 1 to 24).
 *
 * @return array<int, array{hour:int, energy:float, total:float}>
 */
function calculateHourlyRates(float $voltage, float $current, float $rateSen, int $hours = 24): array
{
    $power = calculatePower($voltage, $current);
    $rows = [];

    for ($hour = 1; $hour <= $hours; $hour++) {
        $energy = calculateEnergy($power, $hour);
        $rows[] = [
            'hour'   => $hour,
            'energy' => $energy,
            'total'  => calculateTotal($energy, $rateSen),
        ];
    }

    return $rows;
}

/**
 * Validate one numeric form input. Returns an error message, or null if valid.
 */
function validateInput(?string $value, string $label): ?string
{
    if ($value === null || trim($value) === '') {
        return "$label is required.";
    }
    if (!is_numeric($value)) {
        return "$label must be a number.";
    }
    if ((float) $value <= 0) {
        return "$label must be greater than 0.";
    }
    return null;
}
