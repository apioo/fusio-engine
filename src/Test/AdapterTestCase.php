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

namespace Fusio\Engine\Test;

use Fusio\Engine\ActionInterface;
use Fusio\Engine\ConfigurableInterface;
use Fusio\Engine\ConnectionInterface;
use Fusio\Engine\Form\Builder;
use Fusio\Engine\Generator;
use Fusio\Engine\Identity;
use Fusio\Engine\Payment;
use Fusio\Model\Common\FormElement;
use PHPUnit\Framework\TestCase;

/**
 * AdapterTestCase
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://www.fusio-project.org
 */
abstract class AdapterTestCase extends TestCase
{
    use EngineTestCaseTrait;

    public function testDefinition(): void
    {
        $container = $this->getContainer();

        $connections = $container->get('connections')->getServices();
        foreach ($connections as $connection) {
            $this->assertInstanceOf(ConnectionInterface::class, $connection);
        }

        $actions = $container->get('actions')->getServices();
        foreach ($actions as $action) {
            $this->assertInstanceOf(ActionInterface::class, $action);
        }

        $users = $container->get('users')->getServices();
        foreach ($users as $user) {
            $this->assertInstanceOf(Identity\ProviderInterface::class, $user);
        }

        $payments = $container->get('payments')->getServices();
        foreach ($payments as $payment) {
            $this->assertInstanceOf(Payment\ProviderInterface::class, $payment);
        }

        $generators = $container->get('generators')->getServices();
        foreach ($generators as $generator) {
            $this->assertInstanceOf(Generator\ProviderInterface::class, $generator);
        }
    }

    public function testConfigure(): void
    {
        $container = $this->getContainer();
        $elementFactory = $this->getFormElementFactory();

        $services = [
            ...$container->get('connections')->getServices(),
            ...$container->get('actions')->getServices(),
            ...$container->get('generators')->getServices(),
        ];

        foreach ($services as $service) {
            if (!$service instanceof ConfigurableInterface) {
                continue;
            }

            $builder = new Builder();
            $service->configure($builder, $elementFactory);

            $this->assertContainsOnlyInstancesOf(FormElement::class, $builder->getForm()->getElements(), $service::class);
        }
    }
}
