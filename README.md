# Electricity Calculator (PHP)

A simple electricity calculator written in plain (vanilla) PHP with Bootstrap 4.
It calculates power, energy and the total charge per hour and per day based on
the voltage, current and current rate entered by the user.

## Formulas

| Value | Formula |
|---|---|
| Power (W) | Voltage (V) × Current (A) |
| Energy (kWh) | Power (W) × Hour ÷ 1000 |
| Total (RM) | Energy (kWh) × (Current rate (sen/kWh) ÷ 100) |

Note: the assignment brief writes energy as `Power * Hour * 1000`. Power is in
watts, so it is divided by 1000 to convert Wh to kWh. This matches the example
in `calculater.pdf` (19 V × 3.24 A = 61.56 W = 0.06156 kW).

## Example

Input: Voltage 19 V, Current 3.24 A, Current rate 21.80 sen/kWh

| Hour | Energy (kWh) | Total (RM) |
|---|---|---|
| 1 | 0.06156 | 0.01 |
| 2 | 0.12312 | 0.03 |
| 3 | 0.18468 | 0.04 |
| 24 | 1.47744 | 0.32 |

## Project structure

```
index.php      Form, validation and results page (Bootstrap 4)
functions.php  Calculation functions (power, energy, total, hourly breakdown)
```

## How to run

Requires PHP 7.4 or later.

```bash
php -S localhost:8000
```

Then open http://localhost:8000 in your browser.

You can also place the folder inside `htdocs` (XAMPP) or `www` (Laragon) and open
it from `http://localhost/electricity-calculator`.

## Features

- Input validation (required, numeric, greater than 0) with Bootstrap error messages
- Power and rate summary
- Energy and total charge per hour and per day
- Hourly table from hour 1 to 24
- Output escaped with `htmlspecialchars` to prevent XSS
