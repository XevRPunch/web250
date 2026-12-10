<?php
declare(strict_types=1);

// This application builds PHP code as text. It never connects to a database.
// Escape anything displayed in HTML, including the generated code itself.
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Form fields should be strings. Handle malformed array input with a useful error.
function readPostText(string $key, array &$errors): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        $errors[] = 'Please enter ordinary text in each form field.';
        return '';
    }
    return trim($value);
}

// Placeholders represent values, not table or column names.
// These classroom rules deliberately support simple MySQL identifiers only.
function validateNames(string $tableName, string $fieldList): array
{
    $pattern = '/^[A-Za-z_][A-Za-z0-9_]{0,63}$/D';

    if (preg_match($pattern, $tableName) !== 1) {
        throw new InvalidArgumentException('Table name: use 1–64 letters, numbers, or underscores, starting with a letter or underscore.');
    }
    if ($fieldList === '') {
        throw new InvalidArgumentException('Enter at least one field name. Try common_name, scientific_name.');
    }
    if (strlen($fieldList) > 512) {
        throw new InvalidArgumentException('Keep the complete field list to 512 characters or fewer.');
    }

    $fields = array_map('trim', explode(',', $fieldList));
    if (count($fields) > 12) {
        throw new InvalidArgumentException('Keep this small tool to 12 fields or fewer.');
    }

    $seen = [];
    foreach ($fields as $field) {
        // Do not silently discard empty items: a double comma may be a mistake.
        if ($field === '') {
            throw new InvalidArgumentException('A field name is missing. Remove extra commas or fill in the missing name.');
        }
        if (preg_match($pattern, $field) !== 1) {
            throw new InvalidArgumentException('Each field needs 1–64 letters, numbers, or underscores, starting with a letter or underscore.');
        }

        $comparisonName = strtolower($field);
        if (in_array($comparisonName, $seen, true)) {
            throw new InvalidArgumentException('Each field should appear only once. Check for repeated names.');
        }
        $seen[] = $comparisonName;
    }

    return $fields;
}

function generateSnippet(
    string $tableName,
    string $fieldList,
    string $operation = 'insert'
): string {
    $tableName = trim($tableName);
    $fields = validateNames($tableName, trim($fieldList));

    if (!in_array($operation, ['insert', 'select', 'update'], true)) {
        throw new InvalidArgumentException('Choose INSERT, SELECT by ID, or UPDATE.');
    }

    // Validated names are quoted as MySQL identifiers. Values use placeholders.
    $quotedFields = [];
    foreach ($fields as $field) {
        $quotedFields[] = '`' . $field . '`';
    }

    if ($operation === 'insert') {
        $placeholders = [];
        $valueLines = [];

        foreach ($fields as $field) {
            $placeholders[] = ':p_' . $field;
            $valueLines[] = "    'p_" . $field . "' => 'REPLACE_ME',";
        }

        $lines = [
            '$sql = "INSERT INTO `' . $tableName . '` ('
                . implode(', ', $quotedFields)
                . ') VALUES ('
                . implode(', ', $placeholders)
                . ')";',
            '',
            '$values = [',
            ...$valueLines,
            '];',
            '',
            '$stmt = $pdo->prepare($sql);',
            '$stmt->execute($values);',
        ];

        return implode("\n", $lines);
    }

    if ($operation === 'update') {
        foreach ($fields as $field) {
            if (strtolower($field) === 'id') {
                throw new InvalidArgumentException('For UPDATE, do not include the primary key id in the field list.');
            }
        }

        $assignments = [];
        $valueLines = [];

        foreach ($fields as $field) {
            $assignments[] = '`' . $field . '` = :p_' . $field;
            $valueLines[] = "    'p_" . $field . "' => 'REPLACE_ME',";
        }

        $valueLines[] = "    'lookup_id' => 1, // Example ID: replace with the ID to update.";

        $lines = [
            '$sql = "UPDATE `' . $tableName . '` SET '
                . implode(', ', $assignments)
                . ' WHERE `id` = :lookup_id";',
            '',
            '$values = [',
            ...$valueLines,
            '];',
            '',
            '$stmt = $pdo->prepare($sql);',
            '$stmt->execute($values);',
        ];

        return implode("\n", $lines);
    }


    // SELECT retrieves the requested columns and matches the table's id column.
    $lines = [
        '$sql = "SELECT ' . implode(', ', $quotedFields)
            . ' FROM `' . $tableName . '` WHERE `id` = :lookup_id";',
        '',
        '// Example ID: replace 1 with the ID you want to look up.',
        '$values = [\'lookup_id\' => 1];',
        '',
        '$stmt = $pdo->prepare($sql);',
        '$stmt->execute($values);',
        '$row = $stmt->fetch(PDO::FETCH_ASSOC);',
    ];

    return implode("\n", $lines);
}

$tableName = 'birds';
$fieldList = 'common_name, scientific_name';
$operation = 'insert';
$snippet = '';
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $tableName = readPostText('table_name', $errors);
    $fieldList = readPostText('fields', $errors);
    $operation = readPostText('operation', $errors);

    if ($errors === []) {
        try {
            $snippet = generateSnippet($tableName, $fieldList, $operation);
        } catch (InvalidArgumentException $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    // Invalid input leaves the snippet empty so prior output cannot linger.
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PDO Snippet Generator</title>
</head>
<body>
<main>
    <h1>PDO Snippet Generator</h1>
    <p>Enter a table, its fields, and an operation to generate a PHP/PDO snippet.</p>
    <p>This tool displays code as text. It does not connect to MySQL or change any records. Generated snippets need your existing <code>$pdo</code> connection and matching table fields before use.</p>

    <?php if ($errors !== []): ?>
        <div role="alert">
            <strong>One small fix:</strong>
            <ul>
                <?php foreach (array_unique($errors) as $error): ?>
                    <li><?= h($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php">
        <p>
            <label for="table-name">Table name</label><br>
            <input id="table-name" name="table_name" size="32" value="<?= h($tableName) ?>" maxlength="64" required aria-describedby="name-help"><br>
            <small id="name-help">Use letters, numbers, and underscores; start with a letter or underscore. Maximum 64 characters.</small>
        </p>

        <p>
            <label for="fields">Field names, separated by commas</label><br>
            <input id="fields" name="fields" size="60" value="<?= h($fieldList) ?>" maxlength="512" required aria-describedby="field-help"><br>
            <small id="field-help">Try common_name, scientific_name. You may include id. Maximum 12 fields and 512 characters total.</small>
        </p>

        <p>
            <label for="operation">Operation</label><br>
            <select id="operation" name="operation">
                <option value="insert"<?= $operation === 'insert' ? ' selected' : '' ?>>INSERT</option>
                <option value="select"<?= $operation === 'select' ? ' selected' : '' ?>>SELECT by ID</option>
                <option value="update"<?= $operation === 'update' ? ' selected' : '' ?>>UPDATE</option>
            </select>
        </p>

        <div>
            <button type="submit">Generate code</button>
            <a href="index.php">Reset example</a>
        </div>
    </form>

    <h2>Your snippet</h2>
    <p>
        <label for="generated-code">Generated PHP code</label><br>
        <textarea id="generated-code" rows="15" cols="90" readonly spellcheck="false" placeholder="Your generated code will appear here."><?= h($snippet) ?></textarea>
    </p>
    <p>
        <button type="button" id="copy-code">Copy code</button>
        <span id="copy-status" role="status" aria-live="polite"></span>
    </p>

    <p><small>Paste the snippet inside an existing PHP block. Replace example values before using it.</small></p>
</main>

<script>
const copyButton = document.getElementById('copy-code');
const codeOutput = document.getElementById('generated-code');
const copyStatus = document.getElementById('copy-status');

copyButton.addEventListener('click', async () => {
    copyStatus.textContent = '';

    if (codeOutput.value === '') {
        copyStatus.textContent = 'There is no generated code to copy.';
        return;
    }

    try {
        await navigator.clipboard.writeText(codeOutput.value);
        copyStatus.textContent = 'Code copied.';
    } catch (error) {
        codeOutput.focus();
        codeOutput.select();
        copyStatus.textContent = 'Press Ctrl+C or Command+C to copy.';
    }
});
</script>
</body>
</html>
