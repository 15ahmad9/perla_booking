<?php
function panel_start(string $title, string $pageStyles = ''): void
{
    $r = role();
    $prefix = $r === 'admin' ? 'admin' : 'provider';
?>
    <!doctype html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title><?= e($title) ?> | Perla</title>
        <link rel="stylesheet" href="<?= e(url('css/' . $prefix . '_style.css')) ?>?v=<?= filemtime(__DIR__ . '/../css/admin_style.css') ?>"><?php if ($pageStyles !== ''): ?><style>
                <?= $pageStyles ?>
            </style><?php endif; ?>
    </head>

    <body class="panel-body">
        <div class="<?= $prefix ?>-container"><?php include __DIR__ . '/../' . $prefix . '/' . $prefix . '_sidebar.php'; ?><div class="<?= $prefix === 'admin' ? 'main-content' : 'provider-main' ?>"><?php include __DIR__ . '/../' . $prefix . '/' . $prefix . '_header.php'; ?><div class="panel-page-heading">
                    <h1><?= e($title) ?></h1>
                </div><?php
                    }
                    function panel_end(): void
                    {
                        echo '</div></div></body></html>';
                    }
                    function table_view(array $rows, array $columns, ?string $edit = null, ?string $delete = null): void
                    {
                        ?><div class="table-wrap">
                    <table class="<?= role() === 'provider' ? 'provider-table' : 'styled-table' ?>">
                        <thead>
                            <tr><?php foreach ($columns as $label): ?><th><?= e($label) ?></th><?php endforeach; ?><?php if ($edit || $delete): ?><th>Actions</th><?php endif; ?></tr>
                        </thead>
                        <tbody><?php foreach ($rows as $row): ?><tr><?php foreach ($columns as $key => $label): ?><td><?php if ($key === 'status'): ?><span class="booking-status status-<?= e($row[$key] ?? '') ?>"><?= e(ucfirst($row[$key] ?? '')) ?></span><?php elseif ($key === 'category'): ?><?= e(['women' => "Women's Salon", 'clinic' => 'Beauty Clinic', 'female_salon' => "Women's Salon", 'beauty_clinic' => 'Beauty Clinic'][$row[$key] ?? ''] ?? ($row[$key] ?? '')) ?><?php else: ?><?= e($row[$key] ?? '') ?><?php endif; ?></td><?php endforeach; ?><?php if ($edit || $delete): ?><td class="table-actions"><?php if ($edit): ?><a class="action-edit" href="<?= e($edit . '?id=' . $row['id']) ?>">Edit</a><?php endif; ?><?php if ($delete): ?> <a class="action-delete" href="<?= e($delete . '?id=' . $row['id']) ?>">Delete</a><?php endif; ?></td><?php endif; ?></tr><?php endforeach; ?></tbody>
                    </table>
                </div><?php if (!$rows): ?><div class="panel-empty">No records yet.</div><?php endif;
                                                                                }
                                                                                function field($name, $label, $value = '', $type = 'text', $required = true): void
                                                                                { ?><label><?= e($label) ?><input type="<?= e($type) ?>" name="<?= e($name) ?>" value="<?= e($value) ?>" <?= $required ? 'required' : '' ?> <?= $type === 'number' ? 'step="0.01" min="0"' : '' ?>></label><?php }
                                                                                                                                                                                                                                                                        function select_field($name, $label, $options, $value = ''): void
                                                                                                                                                                                                                                                                        { ?><label><?= e($label) ?><select name="<?= e($name) ?>" required>
                        <option value="">Select...</option><?php foreach ($options as $k => $v): ?><option value="<?= e($k) ?>" <?= (string)$value === (string)$k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
                    </select></label><?php }
