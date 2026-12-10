<?php
/*
 * Fusio - Self-Hosted API Management for Builders.
 * For the current version and information visit <https://www.fusio-project.org/>
 *
 * Copyright (c) Christoph Kappestein <christoph.kappestein@gmail.com>
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace Fusio\Engine\Action;

use Stringable;

/**
 * A problem which was found while validating the config of an action
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://www.fusio-project.org
 */
final readonly class Violation implements Stringable
{
    /**
     * @param string $message A message which describes the problem, it should also explain how to fix it
     * @param string|null $field The config field which contains the problem, i.e. "code"
     * @param int|null $line The line inside the field value, if the field contains i.e. code
     */
    public function __construct(
        private string $message,
        private ?string $field = null,
        private ?int $line = null,
        private Severity $severity = Severity::ERROR,
    ) {
    }

    public function getSeverity(): Severity
    {
        return $this->severity;
    }

    public function isError(): bool
    {
        return $this->severity === Severity::ERROR;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getField(): ?string
    {
        return $this->field;
    }

    public function getLine(): ?int
    {
        return $this->line;
    }

    public function __toString(): string
    {
        $prefix = '';
        if ($this->field !== null) {
            $prefix.= $this->field;
        }

        if ($this->line !== null) {
            $prefix.= ($prefix !== '' ? ' ' : '') . 'line ' . $this->line;
        }

        $message = $this->severity === Severity::WARNING ? 'Warning: ' . $this->message : $this->message;

        return ($prefix !== '' ? '[' . $prefix . '] ' : '') . $message;
    }
}
