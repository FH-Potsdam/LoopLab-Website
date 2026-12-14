<?php

namespace Woven;

use Kirby\Cms\Page;
use Kirby\Exception\InvalidArgumentException;

class ValidatingPage extends Page
{
    public function update(
        array|null $input = null,
        string|null $languageCode = null,
        bool $validate = false
    ): static {
        try {
            return parent::update($input, $languageCode, $validate);
        } catch (InvalidArgumentException $e) {
            if ($e->getMessage() === 'Invalid form with errors') {
                $details = $e->getDetails();
                $messages = [];

                foreach ($details as $fieldName => $fieldError) {
                    $fieldMessages = $fieldError['message'] ?? [];

                    if (is_array($fieldMessages)) {
                        foreach ($fieldMessages as $key => $msg) {
                            if (is_string($msg)) {
                                $messages[] = $msg;
                            }
                        }
                    } elseif (is_string($fieldMessages)) {
                        $messages[] = $fieldMessages;
                    }
                }

                if (empty($messages) === false) {
                    throw new InvalidArgumentException(
                        message: implode(' | ', $messages),
                        details: $details
                    );
                }
            }

            throw $e;
        }
    }
}
