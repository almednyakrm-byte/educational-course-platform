<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\طلابController;
use App\Repository\طلابRepository;
use App\Entity\طلاب;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\RouterInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;

class Testطلاب extends TestCase
{
    private $controller;
    private $repository;
    private $router;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(طلابRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new طلابController($this->repository, $this->entityManager, $this->router);
    }

    public function testGetAll()
    {
        $students = [
            new طلاب('John', 'Doe'),
            new طلاب('Jane', 'Doe'),
        ];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($students);
        $response = $this->controller->getAll();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($students), $response->getContent());
    }

    public function testGetOne()
    {
        $student = new طلاب('John', 'Doe');
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($student);
        $response = $this->controller->getOne(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($student), $response->getContent());
    }

    public function testGetOneNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);
        $this->controller->getOne(1);
    }

    public function testCreate()
    {
        $student = new طلاب('John', 'Doe');
        $this->repository->expects($this->once())
            ->method('save')
            ->with($student);
        $request = new Request([], [], ['json' => json_encode(['name' => 'John', 'email' => 'john@example.com'])]);
        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($student), $response->getContent());
    }

    public function testCreateInvalidData()
    {
        $request = new Request([], [], ['json' => json_encode(['name' => 'John'])]);
        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_BAD_REQUEST, $response->getStatusCode());
    }

    public function testUpdate()
    {
        $student = new طلاب('John', 'Doe');
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($student);
        $this->repository->expects($this->once())
            ->method('save')
            ->with($student);
        $request = new Request([], [], ['json' => json_encode(['name' => 'John', 'email' => 'john@example.com'])]);
        $response = $this->controller->update(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($student), $response->getContent());
    }

    public function testUpdateNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);
        $request = new Request([], [], ['json' => json_encode(['name' => 'John', 'email' => 'john@example.com'])]);
        $this->controller->update(1, $request);
    }

    public function testDelete()
    {
        $student = new طلاب('John', 'Doe');
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($student);
        $this->repository->expects($this->once())
            ->method('remove')
            ->with($student);
        $response = $this->controller->delete(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);
        $this->controller->delete(1);
    }
}


This test file covers the following scenarios:

*   `testGetAll`: Tests the `getAll` method to ensure it returns a list of all students.
*   `testGetOne`: Tests the `getOne` method to ensure it returns a single student by ID.
*   `testGetOneNotFound`: Tests the `getOne` method to ensure it throws a `NotFoundHttpException` when the student is not found.
*   `testCreate`: Tests the `create` method to ensure it creates a new student and returns the created student.
*   `testCreateInvalidData`: Tests the `create` method to ensure it returns a `BadRequestHttpException` when the request data is invalid.
*   `testUpdate`: Tests the `update` method to ensure it updates an existing student and returns the updated student.
*   `testUpdateNotFound`: Tests the `update` method to ensure it throws a `NotFoundHttpException` when the student is not found.
*   `testDelete`: Tests the `delete` method to ensure it deletes an existing student.
*   `testDeleteNotFound`: Tests the `delete` method to ensure it throws a `NotFoundHttpException` when the student is not found.

Note that this test file assumes that the `طلابController` class is correctly implemented and that the `طلابRepository` class is correctly configured.