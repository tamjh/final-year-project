<?php
use App\Models\Batch;

function getCurrentBatch()
{
        $batchModel = new Batch();
        $latestBatch = $batchModel->getLatestBatch() ?? null;


    return $latestBatch;
}

function getAllBatches(): array {
    // Initialize Batch model
    $batchModel = new Batch();

    // Retrieve all batches
    $allBatch = $batchModel->findAll();

    // Ensure the result is always an array
    return is_array($allBatch) ? $allBatch : [];
}
