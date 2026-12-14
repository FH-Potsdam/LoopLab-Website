<?php

$kirbyRoot = dirname(__DIR__, 3) . '/kirby';
$definition = require $kirbyRoot . '/config/fields/structure.php';

$definition['validations']['structure'] = function ($value) {
	if (empty($value) === true) {
		return true;
	}

	$values = \Kirby\Toolkit\A::wrap($value);

	foreach ($values as $index => $value) {
		$form = $this->form();
		$form->fill(input: $value);
		$fieldErrors = [];

		foreach ($form->fields() as $field) {
			$errors = $field->errors();

			if (empty($errors) === false) {
				$fieldName = $field->label() ?? \Kirby\Toolkit\Str::ucfirst($field->name());
				$fieldErrors[] = $fieldName . ': ' . implode(', ', $errors);
			}
		}

		if (empty($fieldErrors) === false) {
			throw new \Kirby\Exception\InvalidArgumentException(
				message: 'Row ' . ($index + 1) . ' → ' . implode('; ', $fieldErrors)
			);
		}
	}

	return true;
};

return $definition;
