<?php

namespace Woven;

use Kirby\Exception\InvalidArgumentException;
use Kirby\Form\Field\BlocksField;
use Throwable;

class BetterBlocksField extends BlocksField
{
	public function type(): string
	{
		return 'blocks';
	}

	public function validations(): array
	{
		$validations = parent::validations();

		$validations['blocks'] = function ($value) {
				if ($this->min && count($value) < $this->min) {
					throw new InvalidArgumentException(
						key: match ($this->min) {
							1       => 'blocks.min.singular',
							default => 'blocks.min.plural'
						},
						data: ['min' => $this->min]
					);
				}

				if ($this->max && count($value) > $this->max) {
					throw new InvalidArgumentException(
						key: match ($this->max) {
							1       => 'blocks.max.singular',
							default => 'blocks.max.plural'
						},
						data: ['max' => $this->max]
					);
				}

				$forms  = [];
				$index  = 0;

				foreach ($value as $block) {
					$index++;
					$type = $block['type'];
					unset($fieldset);

					if (isset($forms[$type]) === false) {
						try {
							$fieldset     = $this->fieldset($type);
							$fields       = $fieldset->fields() ?? [];
							$forms[$type] = $this->form($fields);
						} catch (Throwable) {
							continue;
						}
					}

					$fieldset ??= $this->fieldset($type);
					$form = $forms[$type]->reset()->fill($block['content']);

					foreach ($form->fields() as $field) {
						$errors = $field->errors();

						if (count($errors) > 0) {
							$detailMessages = [];

							foreach ($errors as $key => $message) {
								$detailMessages[] = is_string($message)
									? $message
									: (is_array($message)
										? implode(', ', $message)
										: json_encode($message)
									);
							}

							throw new InvalidArgumentException(
								message: 'Error in Block № ' . $index . ' (' . $fieldset->name() . ') → ' . $field->label() . ' → ' . implode('; ', $detailMessages)
							);
						}
					}
				}

				return true;
			};
			return $validations;
	}
}
