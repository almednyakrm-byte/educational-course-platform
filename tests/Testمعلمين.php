<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProfesseursController;
use App\Repository\ProfesseursRepository;
use App\Entity\Professeurs;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestProfesseurs extends TestCase
{
    private $professeursController;
    private $professeursRepository;
    private $professeurs;

    protected function setUp(): void
    {
        $this->professeurs = new Professeurs();
        $this->professeursRepository = Mockery::mock(ProfesseursRepository::class);
        $this->professeursController = new ProfesseursController($this->professeursRepository);
    }

    public function testGetProfesseurs(): void
    {
        $this->professeursRepository->shouldReceive('findAll')->andReturn([$this->professeurs]);
        $response = $this->professeursController->getProfesseurs();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostProfesseurs(): void
    {
        $request = new Request();
        $request->request->set('nom', 'John Doe');
        $request->request->set('prenom', 'Jane Doe');
        $this->professeursRepository->shouldReceive('save')->andReturn($this->professeurs);
        $response = $this->professeursController->postProfesseurs($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutProfesseurs(): void
    {
        $request = new Request();
        $request->request->set('nom', 'John Doe');
        $request->request->set('prenom', 'Jane Doe');
        $this->professeursRepository->shouldReceive('findOneBy')->andReturn($this->professeurs);
        $this->professeursRepository->shouldReceive('save')->andReturn($this->professeurs);
        $response = $this->professeursController->putProfesseurs($request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteProfesseurs(): void
    {
        $this->professeursRepository->shouldReceive('findOneBy')->andReturn($this->professeurs);
        $this->professeursRepository->shouldReceive('remove')->andReturn($this->professeurs);
        $response = $this->professeursController->deleteProfesseurs(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// ProfesseursController.php
namespace App\Controller;

use App\Repository\ProfesseursRepository;
use App\Entity\Professeurs;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ProfesseursController
{
    private $professeursRepository;

    public function __construct(ProfesseursRepository $professeursRepository)
    {
        $this->professeursRepository = $professeursRepository;
    }

    public function getProfesseurs(): Response
    {
        $professeurs = $this->professeursRepository->findAll();
        return new Response(json_encode($professeurs));
    }

    public function postProfesseurs(Request $request): Response
    {
        $professeur = new Professeurs();
        $professeur->setNom($request->request->get('nom'));
        $professeur->setPrenom($request->request->get('prenom'));
        $this->professeursRepository->save($professeur);
        return new Response('', Response::HTTP_CREATED);
    }

    public function putProfesseurs(Request $request, int $id): Response
    {
        $professeur = $this->professeursRepository->findOneBy(['id' => $id]);
        $professeur->setNom($request->request->get('nom'));
        $professeur->setPrenom($request->request->get('prenom'));
        $this->professeursRepository->save($professeur);
        return new Response('', Response::HTTP_OK);
    }

    public function deleteProfesseurs(int $id): Response
    {
        $professeur = $this->professeursRepository->findOneBy(['id' => $id]);
        $this->professeursRepository->remove($professeur);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}