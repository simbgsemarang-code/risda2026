<?php
$tabs = [
    'jumlah' => ['Jumlah', ['Irigasi', 'Saluran Pembuang', 'Drainase Perkotaan'], 'jumlah'],
    'panjang' => ['Panjang (m)', ['Irigasi', 'Saluran Pembuang', 'Drainase Perkotaan'], 'panjang'],
    'bangunan' => ['Bangunan', ['Bendung', 'Pelengkap Irigasi', 'Pelengkap Pembuang'], 'jumlah'],
    'airbaku' => ['Air Baku', ['Air Baku'], 'jumlah'],
];
$format = static fn ($value, $metric) => number_format((float) $value, $metric === 'panjang' ? 2 : 0, ',', '.');
?>
<main class="container py-5">
    <h1 class="text-center text-success mb-4">Statistik</h1>
    <div class="bg-white rounded shadow-sm p-4">
        <label for="stat-uptd" class="form-label fw-bold">Wilayah UPTD</label>
        <select id="stat-uptd" class="form-select mb-4" onchange="window.location.href=this.value">
            <option value="<?= esc(site_url('Welcome/statistik/all/no'), 'attr') ?>">Semua UPTD</option>
            <?php foreach ($regions as $region): $name = (string) $region['uptd']; ?>
                <option value="<?= esc(site_url('Welcome/statistik/' . rawurlencode($name) . '/no'), 'attr') ?>" <?= $uptd === $name ? 'selected' : '' ?>><?= esc($name) ?></option>
            <?php endforeach; ?>
        </select>
        <ul class="nav nav-tabs mb-4" role="tablist">
            <?php foreach ($tabs as $id => [$title]): ?>
                <li class="nav-item"><button class="nav-link <?= $id === 'jumlah' ? 'active' : '' ?>" id="tab-<?= esc($id) ?>" data-bs-toggle="tab" data-bs-target="#panel-<?= esc($id) ?>" type="button" role="tab" aria-controls="panel-<?= esc($id) ?>" aria-selected="<?= $id === 'jumlah' ? 'true' : 'false' ?>"><?= esc($title) ?></button></li>
            <?php endforeach; ?>
        </ul>
        <div class="tab-content">
            <?php foreach ($tabs as $id => [$title, $labels, $metric]): ?>
            <section class="tab-pane fade <?= $id === 'jumlah' ? 'show active' : '' ?>" id="panel-<?= esc($id) ?>" role="tabpanel" aria-labelledby="tab-<?= esc($id) ?>">
                <h2 class="h4 text-center text-success mb-4">Statistik <?= esc($title) ?></h2>
                <div class="row g-4">
                    <?php foreach ($labels as $label): $rows = $stats[$label]; $max = max(array_merge([1], array_map(static fn ($r) => (float) ($r[$metric] ?? 0), $rows))); ?>
                    <section class="col-lg-4"><div class="border rounded p-3 h-100">
                        <h3 class="h5"><?= esc($label) ?></h3>
                        <?php foreach ($rows as $row): $value = (float) ($row[$metric] ?? 0); ?>
                        <div class="small mt-2 d-flex justify-content-between"><span><?= esc(trim((string) ($row['kondisi'] ?? '')) ?: 'Belum ada data') ?></span><strong><?= $format($value, $metric) ?></strong></div>
                        <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="<?= esc((string) $max, 'attr') ?>" aria-valuenow="<?= esc((string) $value, 'attr') ?>"><div class="progress-bar bg-success" style="width:<?= (float) (100 * $value / $max) ?>%"></div></div>
                        <?php endforeach; ?>
                        <?php if ($rows === []): ?><p class="text-muted">Tidak ada data.</p><?php endif; ?>
                    </div></section>
                    <?php endforeach; ?>
                </div>
                <?php foreach (['UPTD', 'Kecamatan'] as $region): ?>
                <h3 class="h5 text-center text-success mt-5 mb-3"><?= esc($title) ?> per <?= esc($region) ?></h3>
                <div class="row g-4">
                    <?php foreach ($labels as $label): ?>
                    <section class="col-lg-4"><div class="border rounded p-3 h-100"><h4 class="h6"><?= esc($label) ?></h4>
                        <div class="table-responsive"><table class="table table-sm table-striped"><thead><tr><th><?= esc($region) ?></th><th class="text-end"><?= esc($title) ?></th></tr></thead><tbody>
                        <?php foreach (($grouped[$label][$region] ?? []) as $name => $data): ?>
                            <tr><td><details><summary><?= esc($name) ?></summary><table class="table table-sm mt-2 mb-0"><tbody>
                                <?php foreach ($data['children'] as $child => $childData): ?><tr><td><?= esc($child) ?></td><td class="text-end"><?= $format($childData[$metric] ?? 0, $metric) ?></td></tr><?php endforeach; ?>
                            </tbody></table></details></td><td class="text-end"><?= $format($data[$metric], $metric) ?></td></tr>
                        <?php endforeach; ?>
                        </tbody></table></div>
                    </div></section>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            </section>
            <?php endforeach; ?>
        </div>
    </div>
</main>
