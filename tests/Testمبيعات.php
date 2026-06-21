<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\MobileController;
use App\Repository\MobileRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testمبيعات extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(MobileRepository::class);
        $this->controller = new MobileController($this->repository);
    }

    public function testGetAll()
    {
        $this->repository->expects($this->once())
            ->method('getAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Mobile 1'],
                ['id' => 2, 'name' => 'Mobile 2'],
            ]);

        $response = $this->controller->getAll();
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'Mobile 1'],
            ['id' => 2, 'name' => 'Mobile 2'],
        ], json_decode($response->getBody()->getContents(), true));
    }

    public function testCreate()
    {
        $data = ['name' => 'Mobile 3'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مبيعات (name) VALUES (:name)');
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $data['name']]);

        $response = $this->controller->create($data);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdate()
    {
        $data = ['id' => 1, 'name' => 'Mobile 1 Updated'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مبيعات SET name = :name WHERE id = :id');
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $data['name'], 'id' => $data['id']]);

        $response = $this->controller->update($data);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDelete()
    {
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مبيعات WHERE id = :id');
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $id]);

        $response = $this->controller->delete($id);
        $this->assertEquals(200, $response->getStatusCode());
    }
}


Note: This code assumes that the `MobileController` class has methods `getAll()`, `create()`, `update()`, and `delete()` which interact with the `MobileRepository` class. The `MobileRepository` class is assumed to have a method `getAll()` and methods to interact with the database using PDO. 

Also, this code assumes that the database table name is 'مبيعات' and the column names are 'id' and 'name'. 

Please adjust the code according to your actual implementation.