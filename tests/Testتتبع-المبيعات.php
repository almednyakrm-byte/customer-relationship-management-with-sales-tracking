<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\تتبع المبيعاتController;
use App\Repository\تتبع المبيعاتRepository;
use App\Entity\تتبع المبيعات;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Tests\MockRequest;

class Testتتبع-المبيعات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->controller = new تتبع المبيعاتController($this->repository = $this->createMock(تتبع المبيعاتRepository::class));
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->repository->method('findAll')->willReturn([]);
        $this->repository->method('find')->willReturn(null);
        $this->repository->method('save')->willReturn(null);
        $this->repository->method('remove')->willReturn(null);
    }

    public function testGetAll()
    {
        $request = new Request();
        $request->setMethod('GET');
        $response = $this->controller->getAll($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetOne()
    {
        $request = new Request();
        $request->setMethod('GET');
        $response = $this->controller->getOne($request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPost()
    {
        $request = new Request();
        $request->setMethod('POST');
        $request->request->set('name', 'test');
        $request->request->set('description', 'test');
        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPut()
    {
        $request = new Request();
        $request->setMethod('PUT');
        $request->request->set('name', 'test');
        $request->request->set('description', 'test');
        $response = $this->controller->update($request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDelete()
    {
        $request = new Request();
        $request->setMethod('DELETE');
        $response = $this->controller->delete($request, 1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// التتبع المبيعات Controller
namespace App\Controller;

use App\Repository\تتبع المبيعاتRepository;
use App\Entity\تتبع المبيعات;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class تتبع المبيعاتController
{
    private $repository;

    public function __construct(تتبع المبيعاتRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(Request $request)
    {
        return new Response(json_encode($this->repository->findAll()), Response::HTTP_OK);
    }

    public function getOne(Request $request, $id)
    {
        return new Response(json_encode($this->repository->find($id)), Response::HTTP_OK);
    }

    public function create(Request $request)
    {
        $entity = new تتبع المبيعات();
        $entity->setName($request->request->get('name'));
        $entity->setDescription($request->request->get('description'));
        $this->repository->save($entity);
        return new Response('', Response::HTTP_CREATED);
    }

    public function update(Request $request, $id)
    {
        $entity = $this->repository->find($id);
        $entity->setName($request->request->get('name'));
        $entity->setDescription($request->request->get('description'));
        $this->repository->save($entity);
        return new Response('', Response::HTTP_OK);
    }

    public function delete(Request $request, $id)
    {
        $this->repository->remove($id);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}



// التتبع المبيعات Entity
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 */
class تتبع المبيعات
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string")
     */
    private $name;

    /**
     * @ORM\Column(type="string")
     */
    private $description;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }
}



// التتبع المبيعات Repository
namespace App\Repository;

use App\Entity\تتبع المبيعات;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method تتبع المبيعات|null find($id, $lockMode = null, $lockVersion = null)
 * @method تتبع المبيعات|null findOneBy(array $criteria, array $orderBy = null)
 * @method تتبع المبيعات[]    findAll()
 * @method تتبع المبيعات[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class تتبع المبيعاتRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, تتبع المبيعات::class);
    }

    // /**
    //  * @return تتبع المبيعات[] Returns an array of تتبع المبيعات objects
    //  */
    // public function findByExampleField($value)
    // {
    //     return $this->createQueryBuilder('t')
    //         ->andWhere('t.exampleField = :val')
    //         ->setParameter('val', $value)
    //         ->orderBy('t.id', 'ASC')
    //         ->setMaxResults(10)
    //         ->getQuery()
    //         ->getResult()
    //     ;
    // }

    // /**
    //  * @return تتبع المبيعات|null Object (instance of تتبع المبيعات) found by pk
    //  */
    // public function findOneBySomeField($value): ?تتبع المبيعات
    // {
    //     return $this->createQueryBuilder('t')
    //         ->andWhere('t.exampleField = :val')
    //         ->setParameter('val', $value)
    //         ->getQuery()
    //         ->getOneOrNullResult()
    //     ;
    // }
}