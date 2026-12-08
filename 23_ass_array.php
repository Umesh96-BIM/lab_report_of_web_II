<!-- 
// Q23: Associative array displayed in an HTML table -->
<?php
$info = [
    'name'    => 'Ram Bahadur',
    'address' => 'Lalitpur',
    'email'   => 'info@ram.com',
    'phone'   => 98454545,
    'website' => 'www.ram.com'
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Person Information</title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px 14px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h2>Person Information</h2>
    <table>
        <tr><th>Field</th><th>Value</th></tr>
        <?php foreach ($info as $key => $value): ?>
        <tr>
            <td><?php echo htmlspecialchars(ucfirst($key)); ?></td>
            <td><?php echo htmlspecialchars((string)$value); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>