<?php

declare(strict_types=1);

namespace App\Tests;

use App\Warehouse;
use App\WarehouseRepository;
use PHPUnit\Framework\TestCase;
use Prophecy\Prophecy\ObjectProphecy;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamInterface;

class TestWarehouses extends TestCase
{
    private WarehouseRepository $warehouseRepository;
    private ObjectProphecy $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->prophesize(\PDO::class);
        $this->warehouseRepository = new WarehouseRepository($this->pdo->reveal());
    }

    public function testGetAllWarehouses(): void
    {
        $this->pdo->query('SELECT * FROM warehouses')->willReturn($this->createMock(\PDOStatement::class));
        $warehouses = $this->warehouseRepository->getAllWarehouses();
        $this->assertIsArray($warehouses);
    }

    public function testGetWarehouseById(): void
    {
        $id = 1;
        $this->pdo->prepare('SELECT * FROM warehouses WHERE id = :id')->willReturn($this->createMock(\PDOStatement::class));
        $warehouse = $this->warehouseRepository->getWarehouseById($id);
        $this->assertInstanceOf(Warehouse::class, $warehouse);
    }

    public function testCreateWarehouse(): void
    {
        $data = [
            'name' => 'Test Warehouse',
            'address' => 'Test Address',
        ];
        $this->pdo->prepare('INSERT INTO warehouses (name, address) VALUES (:name, :address)')->willReturn($this->createMock(\PDOStatement::class));
        $warehouse = $this->warehouseRepository->createWarehouse($data);
        $this->assertInstanceOf(Warehouse::class, $warehouse);
    }

    public function testUpdateWarehouse(): void
    {
        $id = 1;
        $data = [
            'name' => 'Updated Test Warehouse',
            'address' => 'Updated Test Address',
        ];
        $this->pdo->prepare('UPDATE warehouses SET name = :name, address = :address WHERE id = :id')->willReturn($this->createMock(\PDOStatement::class));
        $warehouse = $this->warehouseRepository->updateWarehouse($id, $data);
        $this->assertInstanceOf(Warehouse::class, $warehouse);
    }

    public function testDeleteWarehouse(): void
    {
        $id = 1;
        $this->pdo->prepare('DELETE FROM warehouses WHERE id = :id')->willReturn($this->createMock(\PDOStatement::class));
        $this->warehouseRepository->deleteWarehouse($id);
        $this->assertTrue(true);
    }

    public function testGetWarehousesApi(): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);
        $response->method('getBody')->willReturn($stream);
        $this->pdo->query('SELECT * FROM warehouses')->willReturn($this->createMock(\PDOStatement::class));
        $warehouses = $this->warehouseRepository->getWarehousesApi($request, $response);
        $this->assertInstanceOf(ResponseInterface::class, $warehouses);
    }

    public function testCreateWarehouseApi(): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);
        $response->method('getBody')->willReturn($stream);
        $data = [
            'name' => 'Test Warehouse',
            'address' => 'Test Address',
        ];
        $request->method('getParsedBody')->willReturn($data);
        $this->pdo->prepare('INSERT INTO warehouses (name, address) VALUES (:name, :address)')->willReturn($this->createMock(\PDOStatement::class));
        $warehouse = $this->warehouseRepository->createWarehouseApi($request, $response);
        $this->assertInstanceOf(ResponseInterface::class, $warehouse);
    }

    public function testUpdateWarehouseApi(): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);
        $response->method('getBody')->willReturn($stream);
        $id = 1;
        $data = [
            'name' => 'Updated Test Warehouse',
            'address' => 'Updated Test Address',
        ];
        $request->method('getAttribute')->with('id')->willReturn($id);
        $request->method('getParsedBody')->willReturn($data);
        $this->pdo->prepare('UPDATE warehouses SET name = :name, address = :address WHERE id = :id')->willReturn($this->createMock(\PDOStatement::class));
        $warehouse = $this->warehouseRepository->updateWarehouseApi($request, $response);
        $this->assertInstanceOf(ResponseInterface::class, $warehouse);
    }

    public function testDeleteWarehouseApi(): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);
        $response->method('getBody')->willReturn($stream);
        $id = 1;
        $request->method('getAttribute')->with('id')->willReturn($id);
        $this->pdo->prepare('DELETE FROM warehouses WHERE id = :id')->willReturn($this->createMock(\PDOStatement::class));
        $warehouse = $this->warehouseRepository->deleteWarehouseApi($request, $response);
        $this->assertInstanceOf(ResponseInterface::class, $warehouse);
    }
}