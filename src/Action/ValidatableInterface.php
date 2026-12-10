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

use Fusio\Engine\ParametersInterface;

/**
 * If an action implements this interface the config is validated before the action gets created or updated. This
 * allows an action to detect problems in the config (i.e. syntax errors in code) before it gets stored, instead of
 * failing at runtime
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://www.fusio-project.org
 */
interface ValidatableInterface
{
    /**
     * Validates the provided config and returns a list of violations, an empty list means that the config is valid.
     * Violations with the error severity block creating or updating the action
     *
     * @return list<Violation>
     */
    public function validate(ParametersInterface $config): array;
}
