<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\عملاءController;
use App\Repository\عملاءRepository;
use App\Service\عملاءService;
use PDO;

class Testعملاء extends TestCase
{
    private $controller;
    private $repository;
    private $service;

    protected function setUp(): void
    {
        $this->controller = new عملاءController($this->repository = $this->createMock(عملاءRepository::class));
        $this->service = new عملاءService($this->repository);
        $this->controller->setService($this->service);
    }

    public function testGetAll()
    {
        $pdo = $this->createMock(PDO::class);
        $pdo->method('query')->willReturn($this->createMock(\PDOStatement::class));
        $this->repository->method('getAll')->willReturn([
            ['id' => 1, 'name' => 'Customer 1'],
            ['id' => 2, 'name' => 'Customer 2'],
        ]);
        $response = $this->controller->getAll();
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'Customer 1'],
            ['id' => 2, 'name' => 'Customer 2'],
        ], json_decode($response->getContent(), true));
    }

    public function testGetById()
    {
        $pdo = $this->createMock(PDO::class);
        $pdo->method('query')->willReturn($this->createMock(\PDOStatement::class));
        $this->repository->method('getById')->willReturn(['id' => 1, 'name' => 'Customer 1']);
        $response = $this->controller->getById(1);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Customer 1'], json_decode($response->getContent(), true));
    }

    public function testCreate()
    {
        $pdo = $this->createMock(PDO::class);
        $pdo->method('query')->willReturn($this->createMock(\PDOStatement::class));
        $this->repository->method('create')->willReturn(['id' => 1, 'name' => 'Customer 1']);
        $response = $this->controller->create(['name' => 'Customer 1']);
        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Customer 1'], json_decode($response->getContent(), true));
    }

    public function testUpdate()
    {
        $pdo = $this->createMock(PDO::class);
        $pdo->method('query')->willReturn($this->createMock(\PDOStatement::class));
        $this->repository->method('update')->willReturn(['id' => 1, 'name' => 'Customer 1']);
        $response = $this->controller->update(1, ['name' => 'Customer 1']);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Customer 1'], json_decode($response->getContent(), true));
    }

    public function testDelete()
    {
        $pdo = $this->createMock(PDO::class);
        $pdo->method('query')->willReturn($this->createMock(\PDOStatement::class));
        $this->repository->method('delete')->willReturn(true);
        $response = $this->controller->delete(1);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertTrue(json_decode($response->getContent(), true));
    }
}


Note: This code assumes that the `عملاءController` class has methods for CRUD operations, and that the `عملاءRepository` class has methods for interacting with the database. The `عملاءService` class is used to encapsulate the business logic of the application. The `PDO` class is used to simulate database interactions.