<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\DrusController;
use App\Repository\DrusRepository;
use App\Service\DrusService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class TestDrus extends TestCase
{
    private $drusController;
    private $drusRepository;
    private $drusService;
    private $router;

    protected function setUp(): void
    {
        $this->drusRepository = $this->createMock(DrusRepository::class);
        $this->drusService = $this->createMock(DrusService::class);
        $this->router = $this->createMock(RouterInterface::class);

        $this->drusController = new DrusController($this->drusRepository, $this->drusService, $this->router);
    }

    public function testGetAllDrus()
    {
        $this->drusRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Drus 1'],
                ['id' => 2, 'name' => 'Drus 2'],
            ]);

        $request = new Request();
        $response = $this->drusController->getAllDrus($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateDrus()
    {
        $this->drusService->expects($this->once())
            ->method('createDrus')
            ->with(['name' => 'Drus 1'])
            ->willReturn(['id' => 1, 'name' => 'Drus 1']);

        $request = new Request([], [], ['name' => 'Drus 1']);
        $response = $this->drusController->createDrus($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateDrus()
    {
        $this->drusService->expects($this->once())
            ->method('updateDrus')
            ->with(['id' => 1, 'name' => 'Drus 1']);

        $request = new Request([], [], ['id' => 1, 'name' => 'Drus 1']);
        $response = $this->drusController->updateDrus($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteDrus()
    {
        $this->drusRepository->expects($this->once())
            ->method('delete')
            ->with(1);

        $request = new Request([], [], ['id' => 1]);
        $response = $this->drusController->deleteDrus($request);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}