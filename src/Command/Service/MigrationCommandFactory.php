<?php

namespace FwsDoctrineCrypt\Command\Service;

use Doctrine\ORM\EntityManagerInterface;
use FwsDoctrineCrypt\Command\AbstractCommand;
use FwsDoctrineCrypt\Model\Crypt;
use FwsDoctrineCrypt\Model\EntityAttributes;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

/**
 * Creates the encrypt and decrypt commands, which share a constructor
 */
class MigrationCommandFactory
{

    /**
     * @param ContainerInterface $container
     * @param string             $requestedName
     * @return AbstractCommand
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container, string $requestedName): AbstractCommand
    {
        $config = $container->get('config');

        return new $requestedName(
            $container->get($config['doctrine-crypt']['entity_manager'] ?? EntityManagerInterface::class),
            $container->get(EntityAttributes::class),
            $container->get(Crypt::class)
        );
    }
}
