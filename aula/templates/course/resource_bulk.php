<?php defined('AULA') || exit;
$params = $base['parent_id'] ? ['parent_id' => $base['parent_id']] : ['section_id' => $base['section_id']];
$accept = implode(',', array_map(fn($e) => '.' . $e, $extensions));
?>
<div class="page-head">
    <div>
        <p class="kicker"><span class="res-icon res-icon-file res-icon-sm"><?= icon('file-circle-plus') ?></span> Varios archivos</p>
        <h1 class="page-title">Subir varios archivos</h1>
        <p class="muted">Elige todos los archivos de una vez: se crea un contenido por cada uno, con su tipo según el archivo (PDF, audio, vídeo, paquete SCORM o descarga) y el título tomado del nombre. Después puedes cambiarles el título u ordenarlos como siempre.</p>
    </div>
</div>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<form method="post" action="<?= e(url('resource/bulk', $params)) ?>" enctype="multipart/form-data" class="form card form-wide">
    <?= csrf_field() ?>

    <?= upload_field('files', 'Archivos', $accept, true, true,
        'Puedes elegirlos todos de golpe (o arrastrarlos aquí). Se añaden por orden de nombre. PDF, audio, vídeo, imágenes, Word, PowerPoint, Excel, ZIP y paquetes SCORM, hasta '
        . setting('max_upload_mb', 300) . ' MB cada uno.') ?>

    <div class="field-row">
        <div class="field">
            <label for="location">Dónde van</label>
            <select id="location" name="location">
                <?php foreach ($locations as $loc):
                    $here = $loc['section_id'] === (int)$base['section_id'] && $loc['parent_id'] === (int)$base['parent_id'];
                    ?>
                    <option value="<?= $loc['section_id'] ?>:<?= $loc['parent_id'] ?>" <?= $here ? 'selected' : '' ?>><?= str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $loc['depth']) ?><?= $loc['parent_id'] ? '📁 ' : '' ?><?= e($loc['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field field-check">
            <label class="check"><input type="checkbox" name="visible" value="1" checked> Visibles para el alumnado</label>
        </div>
    </div>

    <div class="btn-row">
        <button type="submit" class="btn btn-primary"><?= icon('check') ?> Subir y añadir</button>
        <a class="btn btn-ghost" href="<?= url('course', ['id' => $course['id']]) ?><?= $base['parent_id'] ? '#r' . (int)$base['parent_id'] : '#s' . (int)$base['section_id'] ?>">Cancelar</a>
    </div>
</form>
