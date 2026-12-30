<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Hgabka\UserBundle\Entity\AbstractAdminUser;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'backend_user')]
class User extends AbstractAdminUser
{
}
