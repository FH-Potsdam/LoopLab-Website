<?php
    $assetManager->add('css', 'assets/css/molecules/dropdown.css');
    $label = $label ?? '';
    $placeholder = $placeholder ?? 'Bitte auswählen';
    $value = $value ?? '';
    $options = $options ?? [];
    $showLabel = $showLabel ?? true;
    $name = $name ?? 'dropdown-' . uniqid();
    $state = $state ?? 'default';
    $hasValue = $state === 'filled' || !empty($value);
    $selectId = esc($name, 'attr');
?>

<div class="dropdown">
    <?php if ($showLabel) : ?>
        <label class="dropdown-label" for="<?= $selectId ?>">
            <?= esc($label) ?>
        </label>
    <?php endif ?>
    <div class="dropdown-field">
        <select class="dropdown-select" name="<?= $selectId ?>" id="<?= $selectId ?>" required>
            <option value="" <?= $hasValue ? '' : 'selected' ?> disabled hidden><?= esc($placeholder) ?></option>
            <?php foreach ($options as $optionValue => $optionLabel) : ?>
                <option value="<?= esc($optionValue, 'attr') ?>" <?= $value === $optionValue ? 'selected' : '' ?>>
                    <?= esc($optionLabel) ?>
                </option>
            <?php endforeach ?>
        </select>
        <span class="dropdown-icon">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3 5L6 8L9 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
    </div>
</div>
