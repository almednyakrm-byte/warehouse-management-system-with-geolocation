<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use PDO;
use PDOStatement;

class TestShipments extends TestCase
{
    private $shipmentService;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->shipmentService = new ShipmentService($this->pdo);
    }

    public function testGetAllShipments()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([]);

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Shipment 1'],
                ['id' => 2, 'name' => 'Shipment 2'],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM shipments')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $result = $this->shipmentService->getAllShipments($request, $response);

        $this->assertIsArray($result);
        $this->assertCount(2, $result);
    }

    public function testGetShipmentById()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'Shipment 1']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM shipments WHERE id = ?')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->shipmentService->getShipmentById($request, $response);

        $this->assertIsArray($result);
        $this->assertEquals(1, $result['id']);
    }

    public function testCreateShipment()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['Shipment 1']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO shipments (name) VALUES (?)')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'Shipment 1']);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->shipmentService->createShipment($request, $response);

        $this->assertIsArray($result);
        $this->assertEquals(201, $result['status']);
    }

    public function testUpdateShipment()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['Shipment 1', 1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE shipments SET name = ? WHERE id = ?')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'Shipment 1']);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->shipmentService->updateShipment($request, $response);

        $this->assertIsArray($result);
        $this->assertEquals(200, $result['status']);
    }

    public function testDeleteShipment()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM shipments WHERE id = ?')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->shipmentService->deleteShipment($request, $response);

        $this->assertIsArray($result);
        $this->assertEquals(204, $result['status']);
    }
}

class ShipmentService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllShipments(ServerRequestInterface $request, ResponseInterface $response)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM shipments');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getShipmentById(ServerRequestInterface $request, ResponseInterface $response)
    {
        $id = $request->getAttribute('id');
        $stmt = $this->pdo->prepare('SELECT * FROM shipments WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createShipment(ServerRequestInterface $request, ResponseInterface $response)
    {
        $data = $request->getParsedBody();
        $stmt = $this->pdo->prepare('INSERT INTO shipments (name) VALUES (?)');
        $stmt->execute([$data['name']]);
        return ['status' => 201];
    }

    public function updateShipment(ServerRequestInterface $request, ResponseInterface $response)
    {
        $id = $request->getAttribute('id');
        $data = $request->getParsedBody();
        $stmt = $this->pdo->prepare('UPDATE shipments SET name = ? WHERE id = ?');
        $stmt->execute([$data['name'], $id]);
        return ['status' => 200];
    }

    public function deleteShipment(ServerRequestInterface $request, ResponseInterface $response)
    {
        $id = $request->getAttribute('id');
        $stmt = $this->pdo->prepare('DELETE FROM shipments WHERE id = ?');
        $stmt->execute([$id]);
        return ['status' => 204];
    }
}