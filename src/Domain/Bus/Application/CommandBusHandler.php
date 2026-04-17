<?php

namespace AsyncAmazonJp\Domain\Bus\Application;

use AsyncAmazonJp\Domain\Bus\Command\Command;
use AsyncAmazonJp\Domain\Bus\Command\CommandBus;
use AsyncAmazonJp\Domain\Bus\Command\CommandHandler;

/**
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 * @copyright Copyright (c) 2023, Bits Americas S.A.S
 * @date 10/24/2023
 * @version 1.0.0
 */
class CommandBusHandler implements CommandBus
{

    private \WeakMap $handlers;

    public function __construct() {
        $this->handlers = new \WeakMap();
    }

    public function subscribe(Command $command) {
        if ($this->handlers->offsetExists($command)) {
            $this->handlers[] = $command;
        }
    }

    public function dispatch(Command $command): void
    {
        if (!isset($this->handlers[$command::class])) {
            throw new \RuntimeException("No handler registered for " . $command::class);
        }

        /** @var CommandHandler $handler */
        $handler = $this->handlers[$command::class];
        dd($handler);
       // $handler->__invoke($command);
    }

}
