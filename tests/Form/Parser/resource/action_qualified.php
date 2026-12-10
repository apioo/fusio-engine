<?php

use Fusio\Engine;
use Fusio\Engine\Form\Attribute\Action;
use Fusio\Engine\Form\Attribute\Agent;
use Fusio\Engine\Form\Attribute\Checkbox;
use Fusio\Engine\Form\Attribute\Collection;
use Fusio\Engine\Form\Attribute\Connection;
use Fusio\Engine\Form\Attribute\Input;
use Fusio\Engine\Form\Attribute\Map;
use Fusio\Engine\Form\Attribute\Select;
use Fusio\Engine\Form\Attribute\TextArea;
use Fusio\Engine\Form\Attribute\TypeAPI;
use Fusio\Engine\Form\Attribute\TypeSchema;
use Fusio\Worker;
use Psr\Log\LoggerInterface;

return
#[Action('action', 'Action', 'Action description')]
#[Agent('agent', 'Agent', 'Agent description')]
#[Checkbox('checkbox', 'Checkbox', 'Checkbox description')]
#[Collection('collection', 'Collection', 'text', 'Collection description')]
#[Connection('connection', 'Connection', 'Connection description')]
#[Input('input', 'Input', 'text', 'Input description')]
#[Map('map', 'Map', 'text', 'Map description')]
#[Select('select', 'Select', ['foo' => 'Foo', 'bar' => 'Bar'], 'Select description')]
#[TextArea('textarea', 'TextArea', 'json', 'TextArea description')]
#[TypeAPI('typeapi', 'TypeAPI', 'TypeAPI description')]
#[TypeSchema('typeschema', 'TypeSchema', 'TypeSchema description')]
function(Worker\ExecuteRequest $request, Worker\ExecuteContext $context, Engine\ConnectorInterface $connector, Engine\Response\FactoryInterface $response, Engine\DispatcherInterface $dispatcher, LoggerInterface $logger) {

};
