<?php

namespace App\Controllers\CoordinatorController;

use App\Controllers\BaseController;
use App\Models\Student;
use App\Models\Supervisor;

class SystemController extends BaseController
{
    private $student, $sv;
    public function __construct(){
        $this->student = new Student();
        $this->sv = new Supervisor();
    }
    public function index()
    {

        $configPath = APPPATH . 'Config/config.json';
        $jsonConfig = json_decode(file_get_contents($configPath), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            log_message('error', 'Failed to parse config.json: ' . json_last_error_msg());
            $jsonConfig = [];
        }

        $batch_id = getCurrentBatch()['batch_id'];
        $numberStu = $this->student->where('batch_id', $batch_id)->countAllResults();
        $numberSv = $this->sv->countAllResults();

        $data = [
            "numberStu" => $numberStu,
            "numberSv" => $numberSv,
            "config" => $jsonConfig,
        ];
//        var_dump($data);exit();
        return view('content/coordinator/control', ['data' => $data]);
    }

    public function updateToggle()
    {
        $input = $this->request->getJSON(true);

        if (!$input) {
            return $this->response->setStatusCode(400)->setJSON([
                'title' => 'Error',
                'message' => 'Invalid input data'
            ]);
        }

        $configPath = APPPATH . 'Config/config.json';

        try {
            // Read and decode config file with associative array flag
            $config = json_decode(file_get_contents($configPath), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \RuntimeException('Invalid JSON config: ' . json_last_error_msg());
            }

            // Handle different update types
            switch ($input['type']) {
                case 'notifications':
                    $config['notifications'][$input['category']][$input['platform']]['enabled'] = (bool)$input['action'];
                    break;

                case 'registration':
                    if ($input['category'] === 'date-limits') {
                        $config['registration']['date-limits']['enabled'] = (bool)$input['action'];
                    }
                    break;

                case 'application':
                    if ($input['category'] === 'date-limits') {
                        $config['application']['date-limits']['enabled'] = (bool)$input['action'];
                    }
                    break;

                default:
                    return $this->response->setStatusCode(400)->setJSON([
                        'title' => 'Error',
                        'message' => 'Invalid update type'
                    ]);
            }

            // Save the updated config
            if (file_put_contents($configPath, json_encode($config, JSON_PRETTY_PRINT)) === false) {
                throw new \RuntimeException('Failed to write config file');
            }

            return $this->response->setJSON([
                'success' => true,
                'csrf_token' => csrf_hash()
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Config update failed: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'title' => 'Error',
                'message' => 'Failed to update configuration',
                'debug' => $e->getMessage()
            ]);
        }
    }

    public function updateDate(){
        $input = $this->request->getJSON(true);
        if (!$input) {
            return $this->response->setStatusCode(400)->setJSON([
                'title' => 'Error',
                'message' => 'Invalid input data'
            ]);
        }

        $configPath = APPPATH . 'Config/config.json';

        try {
            $config = json_decode(file_get_contents($configPath), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \RuntimeException('Invalid JSON config: ' . json_last_error_msg());
            }

            // Use the type to determine which section to update
            if ($input['type'] === 'application') {
                $config['application']['period'][$input['field']] = $input['action'];
            } else if ($input['type'] === 'registration') {
                $config['registration']['period'][$input['field']] = $input['action'];
            } else {
                throw new \RuntimeException('Invalid update type');
            }

            // Save the updated config
            if (file_put_contents($configPath, json_encode($config, JSON_PRETTY_PRINT)) === false) {
                throw new \RuntimeException('Failed to write config file');
            }

            return $this->response->setJSON([
                'success' => true,
                'csrf_token' => csrf_hash()
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Config update failed: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'title' => 'Error',
                'message' => 'Failed to update configuration',
                'debug' => $e->getMessage()
            ]);
        }
    }}