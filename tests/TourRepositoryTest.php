<?php
require_once '../config.php';
require_once '../Repository/TourRepository.php';

use Repository\TourRepository;

class TourRepositoryTest {
    private $repository;
    private $testTourId;
    
    public function __construct() {
        global $pdo;
        $this->repository = new TourRepository($pdo);
    }
    
    public function runAllTests() {
        echo "=== Running TourRepository Tests ===\n\n";
        
        $this->testCreateTour();
        $this->testFindAllTours();
        $this->testFindTourById();
        $this->testUpdateTour();
        $this->testGetStatistics();
        $this->testDeleteTour();
        
        echo "\n=== All Tests Completed ===\n";
    }
    
    private function testCreateTour() {
        echo "Test 1: Create Tour - ";
        $testData = [
            'name' => 'Test Tour ' . time(),
            'description' => 'Test Description',
            'price' => 299.99,
            'duration' => 3,
            'max_capacity' => 10,
            'location' => 'Test Location',
            'category' => 'Test'
        ];
        
        $result = $this->repository->create($testData);
        if ($result) {
            $this->testTourId = $GLOBALS['pdo']->lastInsertId();
            echo "PASSED (ID: {$this->testTourId})\n";
        } else {
            echo "FAILED\n";
        }
    }
    
    private function testFindAllTours() {
        echo "Test 2: Find All Tours - ";
        $tours = $this->repository->findAll();
        
        if (is_array($tours) && count($tours) > 0) {
            echo "PASSED (Found " . count($tours) . " tours)\n";
        } else {
            echo "FAILED\n";
        }
    }
    
    private function testFindTourById() {
        echo "Test 3: Find Tour By ID - ";
        if (!$this->testTourId) {
            echo "SKIPPED (No test tour created)\n";
            return;
        }
        
        $tour = $this->repository->findById($this->testTourId);
        if ($tour && $tour['id'] == $this->testTourId) {
            echo "PASSED\n";
        } else {
            echo "FAILED\n";
        }
    }
    
    private function testUpdateTour() {
        echo "Test 4: Update Tour - ";
        if (!$this->testTourId) {
            echo "SKIPPED\n";
            return;
        }
        
        $updateData = [
            'name' => 'Updated Test Tour',
            'description' => 'Updated Description',
            'price' => 399.99,
            'duration' => 4,
            'max_capacity' => 15,
            'location' => 'Updated Location',
            'category' => 'Updated'
        ];
        
        $result = $this->repository->update($this->testTourId, $updateData);
        echo $result ? "PASSED\n" : "FAILED\n";
    }
    
    private function testGetStatistics() {
        echo "Test 5: Get Statistics - ";
        $stats = $this->repository->getStatistics();
        
        if ($stats && isset($stats['total_tours'])) {
            echo "PASSED (Total tours: {$stats['total_tours']})\n";
        } else {
            echo "FAILED\n";
        }
    }
    
    private function testDeleteTour() {
        echo "Test 6: Delete Tour - ";
        if (!$this->testTourId) {
            echo "SKIPPED\n";
            return;
        }
        
        $result = $this->repository->delete($this->testTourId);
        echo $result ? "PASSED\n" : "FAILED\n";
    }
}

// Run tests if executed directly
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    $test = new TourRepositoryTest();
    $test->runAllTests();
}