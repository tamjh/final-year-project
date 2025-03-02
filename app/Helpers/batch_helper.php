<?php
use App\Models\Batch;

function getCurrentBatch()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start(); // Ensure session is started
    }

    if (!isset($_SESSION['batch'])) {
        $batchModel = new Batch();
        $latestBatch = $batchModel->getLatestBatch();

        // Store the entire batch row instead of just batch_id
        $_SESSION['batch'] = $latestBatch ? $latestBatch : null;
    }

    return $_SESSION['batch'];
}