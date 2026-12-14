<?php
    $assetManager->add('css', 'assets/css/molecules/text-input.css');
    $label = $label ?? '';
    $placeholder = $placeholder ?? '';
    $value = $value ?? '';
    $showLabel = $showLabel ?? true;
    $name = $name ?? 'text-input-' . uniqid();
    $type = $type ?? 'text';
    $required = $required ?? false;
    $inputId = esc($name, 'attr');
?>

<div class="text-input">
    <?php if ($showLabel) : ?>
        <label class="text-input-label" for="<?= $inputId ?>">
            <?= esc($label) ?>
        </label>
    <?php endif ?>
    <div class="text-input-field">
        <input
            class="text-input-element"
            type="<?= esc($type, 'attr') ?>"
            name="<?= $inputId ?>"
            id="<?= $inputId ?>"
            placeholder="<?= esc($placeholder, 'attr') ?>"
            value="<?= esc($value, 'attr') ?>"
            <?= $required ? 'required' : '' ?>
        >
    </div>
</div>
