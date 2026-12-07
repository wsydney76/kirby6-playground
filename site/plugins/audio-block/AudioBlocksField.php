<?php

namespace Cookbook\AudioBlock;

use Kirby\Exception\InvalidArgumentException;
use Kirby\Form\Field\BlocksField;
use Kirby\Toolkit\I18n;

class AudioBlocksField extends BlocksField
{
    public function validations(): array
    {
        $validations = parent::validations();
        $validateBlocks = $validations['blocks'];

        $validations['blocks'] = function (array $blocks) use ($validateBlocks): bool {
            try {
                return $validateBlocks($blocks);
            } catch (InvalidArgumentException $exception) {
                if ($exception->getKey() !== 'error.blocks.validation') {
                    throw $exception;
                }

                $index = $exception->getData()['index'];
                $block = array_values($blocks)[$index - 1];

                if ($block['type'] !== 'audio') {
                    throw $exception;
                }

                $form = $this->form($this->fieldset('audio')->fields())->fill($block['content']);
                $messages = [];

                foreach ($form->errors() as $name => $field) {
                    foreach ($field['message'] as $rule => $message) {
                        if ($rule === 'audiobackgroundcontrast') {
                            $ratio = audioBackgroundContrastRatio($form->fields()->field($name)->value());

                            if ($ratio !== null) {
                                $message = I18n::template('error.audio-block.background-contrast', [
                                    'ratio' => round($ratio, 2) < 4.5
                                        ? number_format($ratio, 2, '.', '')
                                        : (string) $ratio,
                                ]);
                            }
                        }

                        $messages[] = $rule === 'required'
                            ? I18n::template('error.audio-block.required', ['field' => $field['label']])
                            : $field['label'] . ': ' . $message;
                    }
                }

                throw new InvalidArgumentException(
                    key: 'audio-block.validation',
                    data: ['index' => $index, 'errors' => implode(' ', $messages)],
                    previous: $exception
                );
            }
        };

        return $validations;
    }
}
