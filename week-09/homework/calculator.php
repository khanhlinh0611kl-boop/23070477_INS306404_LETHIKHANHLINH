<?php


session_start();
error_reporting(E_ALL);
ini_set('display_errors', '0'); // Do not expose raw PHP errors or stack traces to users

// ---------------------------------------------------------------------------
// Custom Exception Classes
// ---------------------------------------------------------------------------
class DivisionByZeroException extends Exception {}
class InvalidOperatorException extends Exception {}
class InvalidInputException extends Exception {}

// ---------------------------------------------------------------------------
// Error Logging Helper
// Format: [YYYY-MM-DD HH:MM:SS] ExceptionType: message | Input: "a op b" | IP: user_ip
// ---------------------------------------------------------------------------
function logCalculatorError(string $exceptionType, string $message, string $rawInput): void
{
    $logFile   = __DIR__ . '/calculator_errors.log';
    $timestamp = date('Y-m-d H:i:s');
    $ip        = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $safeInput = str_replace(["\r", "\n"], ' ', $rawInput);

    $entry = sprintf(
        "[%s] %s: %s | Input: \"%s\" | IP: %s%s",
        $timestamp,
        $exceptionType,
        $message,
        $safeInput,
        $ip,
        PHP_EOL
    );

    file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
}

// ---------------------------------------------------------------------------
// Session History Initialization
// ---------------------------------------------------------------------------
if (!isset($_SESSION['calc_history']) || !is_array($_SESSION['calc_history'])) {
    $_SESSION['calc_history'] = [];
}

// Sticky form defaults
$num1Input = '';
$num2Input = '';
$operator  = '+';

$feedbackType = ''; // 'success' | 'error' | 'warning'
$feedbackText = '';
$allowedOps   = ['+', '-', '*', '/', '%', '**'];

// ---------------------------------------------------------------------------
// Handle POST Request
// ---------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = filter_input(INPUT_POST, 'action', FILTER_UNSAFE_RAW) ?? 'calculate';

    if ($action === 'clear_history') {
        $_SESSION['calc_history'] = [];
        $feedbackType = 'warning';
        $feedbackText = 'Calculation history has been cleared.';
    } else {
        $num1Input = trim((string) (filter_input(INPUT_POST, 'num1', FILTER_UNSAFE_RAW) ?? ''));
        $num2Input = trim((string) (filter_input(INPUT_POST, 'num2', FILTER_UNSAFE_RAW) ?? ''));
        $operator  = trim((string) (filter_input(INPUT_POST, 'operator', FILTER_UNSAFE_RAW) ?? ''));
        $rawExpr   = "{$num1Input} {$operator} {$num2Input}";

        try {
            // 1. Validate numeric inputs
            if ($num1Input === '' || $num2Input === '' || !is_numeric($num1Input) || !is_numeric($num2Input)) {
                throw new InvalidInputException(
                    'Please enter valid numeric values for both the first and second numbers.'
                );
            }

            // 2. Validate operator
            if (!in_array($operator, $allowedOps, true)) {
                throw new InvalidOperatorException(
                    'Unsupported operator selected. Please choose one of: +, -, *, /, %, **.'
                );
            }

            $a = (float) $num1Input;
            $b = (float) $num2Input;

            // 3. Perform calculation
            switch ($operator) {
                case '+':
                    $rawResult = $a + $b;
                    break;
                case '-':
                    $rawResult = $a - $b;
                    break;
                case '*':
                    $rawResult = $a * $b;
                    break;
                case '/':
                    if ($b == 0.0) {
                        throw new DivisionByZeroException(
                            'Cannot divide by zero. Please enter a non-zero second number.'
                        );
                    }
                    $rawResult = $a / $b;
                    break;
                case '%':
                    if ($b == 0.0) {
                        throw new DivisionByZeroException(
                            'Cannot perform modulo by zero. Please enter a non-zero second number.'
                        );
                    }
                    $rawResult = fmod($a, $b);
                    break;
                case '**':
                    $rawResult = $a ** $b;
                    break;
                default:
                    throw new InvalidOperatorException('Unsupported operator.');
            }

            // 4. Detect overflow / NaN
            if (is_infinite($rawResult) || is_nan($rawResult)) {
                throw new OverflowException(
                    'The result exceeds PHP numeric limits (overflow or undefined value). Please use smaller numbers.'
                );
            }

            // Format result: 4 decimals for division, integer-style for other ops (fallback if decimal)
            if ($operator === '/') {
                $formattedResult = number_format($rawResult, 4, '.', '');
            } elseif (floor($rawResult) == $rawResult) {
                $formattedResult = (string) (int) $rawResult;
            } else {
                $formattedResult = rtrim(rtrim(number_format($rawResult, 4, '.', ''), '0'), '.');
            }

            $expression = "{$num1Input} {$operator} {$num2Input}";
            $fullOutput = "{$expression} = {$formattedResult}";

            // Store newest first in session history
            array_unshift($_SESSION['calc_history'], [
                'expression' => $expression,
                'result'     => $formattedResult,
                'timestamp'  => date('Y-m-d H:i:s'),
            ]);

            $feedbackType = 'success';
            $feedbackText = $fullOutput;
        } catch (InvalidInputException $e) {
            logCalculatorError('InvalidInputException', $e->getMessage(), $rawExpr);
            $feedbackType = 'error';
            $feedbackText = 'Input Error: ' . $e->getMessage();
        } catch (InvalidOperatorException $e) {
            logCalculatorError('InvalidOperatorException', $e->getMessage(), $rawExpr);
            $feedbackType = 'error';
            $feedbackText = 'Operator Error: ' . $e->getMessage();
        } catch (DivisionByZeroException $e) {
            logCalculatorError('DivisionByZeroException', $e->getMessage(), $rawExpr);
            $feedbackType = 'error';
            $feedbackText = 'Math Error: ' . $e->getMessage();
        } catch (OverflowException $e) {
            logCalculatorError('OverflowException', $e->getMessage(), $rawExpr);
            $feedbackType = 'error';
            $feedbackText = 'Overflow Error: ' . $e->getMessage();
        } catch (Throwable $e) {
            logCalculatorError(get_class($e), $e->getMessage(), $rawExpr);
            $feedbackType = 'error';
            $feedbackText = 'An unexpected error occurred. Please check your input and try again.';
        }
    }
}

$history = $_SESSION['calc_history'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Robust Calculator - INS3064</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f4f6f8;
            color: #1f2937;
            padding: 32px 16px;
        }

        .container {
            max-width: 680px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        }

        h1 {
            font-size: 1.5rem;
            margin-bottom: 6px;
            color: #111827;
        }

        .subtitle {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 110px 1fr;
            gap: 12px;
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: #374151;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 1rem;
            background: #fff;
        }

        input[type="text"]:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        button {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #1f2937;
        }

        .btn-secondary:hover {
            background: #d1d5db;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-weight: 500;
            border-left: 4px solid;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border-color: #10b981;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border-color: #ef4444;
        }

        .alert-warning {
            background: #fffbeb;
            color: #92400e;
            border-color: #f59e0b;
        }

        h2 {
            font-size: 1.15rem;
            margin-bottom: 10px;
            color: #111827;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }

        th,
        td {
            text-align: left;
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #f9fafb;
            color: #374151;
            font-weight: 600;
        }

        .empty {
            color: #6b7280;
            font-style: italic;
            font-size: 0.9rem;
        }

        @media (max-width: 560px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>PHP Calculator</h1>
        <p class="subtitle">Custom exceptions, error logging, and session-based calculation history.</p>

        <form method="POST" action="calculator.php" novalidate>
            <div class="form-grid">
                <div>
                    <label for="num1">First Number</label>
                    <input
                        type="text"
                        id="num1"
                        name="num1"
                        placeholder="e.g. 10"
                        value="<?php echo htmlspecialchars($num1Input, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div>
                    <label for="operator">Operator</label>
                    <select id="operator" name="operator">
                        <?php foreach ($allowedOps as $op): ?>
                            <option
                                value="<?php echo htmlspecialchars($op, ENT_QUOTES, 'UTF-8'); ?>"
                                <?php echo ($operator === $op) ? 'selected' : ''; ?>><?php echo htmlspecialchars($op, ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="num2">Second Number</label>
                    <input
                        type="text"
                        id="num2"
                        name="num2"
                        placeholder="e.g. 3"
                        value="<?php echo htmlspecialchars($num2Input, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
            </div>
            <div class="actions">
                <button type="submit" name="action" value="calculate" class="btn-primary">Calculate</button>
                <button type="submit" name="action" value="clear_history" class="btn-secondary">Clear History</button>
            </div>
        </form>

        <?php if ($feedbackText !== ''): ?>
            <div class="alert alert-<?php echo htmlspecialchars($feedbackType, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars($feedbackText, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <h2>Calculation History (Newest First)</h2>
        <?php if (empty($history)): ?>
            <p class="empty">No calculations recorded in this session yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Expression</th>
                        <th>Result</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['expression'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($item['result'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($item['timestamp'], ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>

</html>
