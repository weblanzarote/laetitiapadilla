<?php defined('AULA') || exit;
/** Desplegable «Añadir contenido» con los tipos. Variables: $label, $params (section_id o parent_id), $types. */
?>
<details class="add-menu">
    <summary><?= icon('plus') ?> <?= e($label) ?></summary>
    <div class="type-grid">
        <?php foreach ($types as $t): ?>
            <a class="type-card" href="<?= url('resource/edit', $params + ['type' => $t->id()]) ?>">
                <span class="res-icon res-icon-<?= e($t->id()) ?>"><?= icon($t->icon()) ?></span>
                <strong><?= e($t->label()) ?></strong>
                <small><?= e($t->help()) ?></small>
            </a>
        <?php endforeach; ?>
        <a class="type-card type-card-bulk" href="<?= url('resource/bulk', $params) ?>">
            <span class="res-icon res-icon-bulk"><?= icon('file-circle-plus') ?></span>
            <strong>Subir varios archivos</strong>
            <small>Varios PDF, audios, imágenes… de una vez: se crea un contenido por archivo.</small>
        </a>
    </div>
</details>
